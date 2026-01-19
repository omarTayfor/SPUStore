<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class OrderController extends Controller
{
    /**
     * Display a listing of orders with filtering
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items.product', 'shippingMethod'])
                     ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by customer
        if ($request->filled('customer')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%')
                  ->orWhere('email', 'like', '%' . $request->customer . '%');
            });
        }

        $orders = $query->paginate(20);

        // Get statistics
        $stats = [
            'total_orders' => Order::count(),
            'completed_orders' => Order::where('status', 'delivered')->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total_amount')
        ];

        // Get filter options
        $statuses = [
            'pending' => 'قيد الانتظار',
            'processing' => 'قيد التجهيز',
            'shipped' => 'تم الشحن',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغي'
        ];

        $paymentStatuses = [
            'pending' => 'قيد الانتظار',
            'paid' => 'مدفوع',
            'failed' => 'فشل',
            'refunded' => 'مسترد'
        ];

        return view('admin.orders.index', compact('orders', 'statuses', 'paymentStatuses', 'stats'));
    }

    /**
     * Display the specified order with full details
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'items.product', 'shippingMethod', 'coupon']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'notes' => 'nullable|string|max:1000'
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'shipped_at' => $request->status === 'shipped' ? now() : $order->shipped_at,
            'delivered_at' => $request->status === 'delivered' ? now() : $order->delivered_at,
        ]);

        // Log activity
        \App\Models\ActivityLog::log(
            "تحديث حالة الطلب من {$oldStatus} إلى {$request->status}",
            $order,
            ['old_status' => $oldStatus, 'new_status' => $request->status]
        );

        // Send notification to customer
        try {
            $order->user->notify(new \App\Notifications\OrderStatusChanged($order, $oldStatus, $request->status));
            
            // Log notification activity
            \App\Models\ActivityLog::log(
                "تم إرسال إشعار للعميل {$order->user->name} بتحديث حالة الطلب {$order->order_number}",
                $order,
                ['customer_email' => $order->user->email, 'notification_type' => 'order_status_changed']
            );
        } catch (\Exception $e) {
            // Log notification failure but don't break the flow
            \App\Models\ActivityLog::log(
                "فشل في إرسال إشعار للعميل {$order->user->name}: " . $e->getMessage(),
                $order,
                ['error' => $e->getMessage(), 'customer_email' => $order->user->email]
            );
        }

        return redirect()->route('admin.orders.show', $order)
                        ->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    /**
     * Generate PDF invoice for order
     */
    public function generateInvoice(Order $order): Response
    {
        $order->load(['user', 'items.product', 'shippingMethod']);
        
        // Get site settings
        $siteName = \App\Models\Setting::get('site_name', 'متجر قطع الغيار المستعملة');
        $sitePhone = \App\Models\Setting::get('site_phone', '+966501234567');
        $siteEmail = \App\Models\Setting::get('site_email', 'info@autoparts.com');
        
        // Generate PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.orders.invoice', compact(
            'order', 'siteName', 'sitePhone', 'siteEmail'
        ));
        
        // Set PDF options
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'Arial'
        ]);
        
        // Log activity
        \App\Models\ActivityLog::log(
            "تم إنشاء فاتورة PDF للطلب {$order->order_number}",
            $order
        );
        
        // Return PDF download
        return $pdf->download("invoice-{$order->order_number}.pdf");
    }

    /**
     * Export orders to CSV
     */
    public function export(Request $request): Response
    {
        $query = Order::with(['user', 'items.product', 'shippingMethod'])
                     ->orderBy('created_at', 'desc');

        // Apply same filters as index method
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('customer')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%')
                  ->orWhere('email', 'like', '%' . $request->customer . '%');
            });
        }

        $orders = $query->get();

        // Log activity
        \App\Models\ActivityLog::log(
            "تصدير قائمة الطلبات - عدد الطلبات: " . $orders->count(),
            null,
            ['export_type' => 'orders', 'filters' => $request->all()]
        );

        // Generate CSV content
        $csvData = [];
        $csvData[] = [
            'رقم الطلب',
            'اسم العميل',
            'البريد الإلكتروني',
            'الهاتف',
            'المنتجات',
            'المبلغ الإجمالي',
            'طريقة الدفع',
            'حالة الطلب',
            'حالة الدفع',
            'تاريخ الطلب',
            'تاريخ التسليم',
            'ملاحظات'
        ];

        foreach ($orders as $order) {
            $products = $order->items->map(function($item) {
                return $item->product->name . ' (x' . $item->quantity . ')';
            })->implode(', ');

            $csvData[] = [
                $order->order_number,
                $order->user->name ?? 'غير محدد',
                $order->user->email ?? 'غير محدد',
                $order->user->phone ?? 'غير محدد',
                $products,
                number_format($order->total_amount, 2) . ' ريال',
                $order->payment_method ?? 'غير محدد',
                $this->getStatusText($order->status),
                $this->getPaymentStatusText($order->payment_status),
                $order->created_at->format('Y-m-d H:i:s'),
                $order->delivered_at ? $order->delivered_at->format('Y-m-d H:i:s') : 'لم يتم التسليم',
                $order->notes ?? ''
            ];
        }

        // Create CSV file
        $filename = 'orders_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $file = fopen('php://temp', 'w+');
        
        // Add BOM for UTF-8
        fwrite($file, "\xEF\xBB\xBF");
        
        foreach ($csvData as $row) {
            fputcsv($file, $row);
        }
        
        rewind($file);
        $csvContent = stream_get_contents($file);
        fclose($file);

        return response($csvContent)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get status text in Arabic
     */
    private function getStatusText($status): string
    {
        $statuses = [
            'pending' => 'قيد الانتظار',
            'processing' => 'قيد التجهيز',
            'shipped' => 'تم الشحن',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغي'
        ];

        return $statuses[$status] ?? $status;
    }

    /**
     * Get payment status text in Arabic
     */
    private function getPaymentStatusText($status): string
    {
        $statuses = [
            'pending' => 'قيد الانتظار',
            'paid' => 'مدفوع',
            'failed' => 'فشل',
            'refunded' => 'مسترد'
        ];

        return $statuses[$status] ?? $status;
    }

    /**
     * Remove the specified order
     */
    public function destroy(Order $order): RedirectResponse
    {
        // Log activity before deletion
        \App\Models\ActivityLog::log(
            "حذف الطلب رقم {$order->order_number}",
            $order,
            ['order_data' => $order->toArray()]
        );

        $order->delete();

        return redirect()->route('admin.orders.index')
                        ->with('success', 'تم حذف الطلب بنجاح');
    }
}
