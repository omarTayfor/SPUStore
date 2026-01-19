<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class FAQController extends Controller
{
    /**
     * Display a listing of FAQs
     */
    public function index(Request $request): View
    {
        $query = FAQ::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('question', 'LIKE', "%{$search}%")
                  ->orWhere('answer', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortDirection = $request->get('sort_direction', 'asc');
        
        if (in_array($sortBy, ['sort_order', 'question', 'created_at', 'updated_at'])) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        $faqs = $query->paginate(20)->withQueryString();

        return view('admin.faqs.index', compact('faqs'));
    }

    /**
     * Show the form for creating a new FAQ
     */
    public function create(): View
    {
        // Get the next sort order
        $nextSortOrder = FAQ::max('sort_order') + 1;
        
        return view('admin.faqs.create', compact('nextSortOrder'));
    }

    /**
     * Store a newly created FAQ
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'boolean'
        ], [
            'question.required' => 'السؤال مطلوب',
            'question.max' => 'السؤال يجب أن يكون أقل من 500 حرف',
            'answer.required' => 'الجواب مطلوب',
            'sort_order.integer' => 'ترتيب العرض يجب أن يكون رقماً',
            'sort_order.min' => 'ترتيب العرض يجب أن يكون 0 أو أكثر',
            'sort_order.max' => 'ترتيب العرض يجب أن يكون أقل من 10000'
        ]);

        // Set default values
        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? (FAQ::max('sort_order') + 1);

        FAQ::create($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'تم إضافة السؤال الشائع بنجاح');
    }

    /**
     * Display the specified FAQ
     */
    public function show(FAQ $faq): View
    {
        return view('admin.faqs.show', compact('faq'));
    }

    /**
     * Show the form for editing the specified FAQ
     */
    public function edit(FAQ $faq): View
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    /**
     * Update the specified FAQ
     */
    public function update(Request $request, FAQ $faq): RedirectResponse
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'boolean'
        ], [
            'question.required' => 'السؤال مطلوب',
            'question.max' => 'السؤال يجب أن يكون أقل من 500 حرف',
            'answer.required' => 'الجواب مطلوب',
            'sort_order.integer' => 'ترتيب العرض يجب أن يكون رقماً',
            'sort_order.min' => 'ترتيب العرض يجب أن يكون 0 أو أكثر',
            'sort_order.max' => 'ترتيب العرض يجب أن يكون أقل من 10000'
        ]);

        // Set default values
        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? $faq->sort_order;

        $faq->update($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'تم تحديث السؤال الشائع بنجاح');
    }

    /**
     * Remove the specified FAQ
     */
    public function destroy(FAQ $faq): RedirectResponse
    {
        $faq->delete();

        // Reorder remaining FAQs
        $this->reorderFAQs();

        return redirect()->route('admin.faqs.index')
            ->with('success', 'تم حذف السؤال الشائع بنجاح');
    }

    /**
     * Toggle FAQ status
     */
    public function toggleStatus(FAQ $faq): RedirectResponse
    {
        $faq->update(['is_active' => !$faq->is_active]);

        $status = $faq->is_active ? 'تم تفعيل' : 'تم إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', $status . ' السؤال الشائع بنجاح');
    }

    /**
     * Bulk update status for multiple FAQs
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $request->validate([
            'faq_ids' => 'required|array',
            'faq_ids.*' => 'exists:faqs,id',
            'status' => 'required|in:active,inactive'
        ]);

        $isActive = $request->status === 'active';
        
        FAQ::whereIn('id', $request->faq_ids)
            ->update(['is_active' => $isActive]);

        $count = count($request->faq_ids);
        $action = $isActive ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$action} {$count} من الأسئلة الشائعة بنجاح");
    }

    /**
     * Update sort order for FAQs (drag and drop)
     */
    public function updateSortOrder(Request $request): JsonResponse
    {
        $request->validate([
            'faq_ids' => 'required|array',
            'faq_ids.*' => 'exists:faqs,id'
        ]);

        foreach ($request->faq_ids as $index => $faqId) {
            FAQ::where('id', $faqId)->update(['sort_order' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث ترتيب الأسئلة بنجاح'
        ]);
    }

    /**
     * Reorder FAQs after deletion
     */
    private function reorderFAQs(): void
    {
        $faqs = FAQ::orderBy('sort_order')->get();
        
        foreach ($faqs as $index => $faq) {
            $faq->update(['sort_order' => $index + 1]);
        }
    }

    /**
     * Duplicate FAQ
     */
    public function duplicate(FAQ $faq): RedirectResponse
    {
        $newFaq = $faq->replicate();
        $newFaq->question = $faq->question . ' (نسخة)';
        $newFaq->sort_order = FAQ::max('sort_order') + 1;
        $newFaq->is_active = false; // Set as inactive by default
        $newFaq->save();

        return redirect()->route('admin.faqs.edit', $newFaq)
            ->with('success', 'تم نسخ السؤال الشائع بنجاح');
    }

    /**
     * Preview FAQ
     */
    public function preview(Request $request): JsonResponse
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string'
        ]);

        return response()->json([
            'success' => true,
            'html' => view('admin.faqs.preview', [
                'question' => $request->question,
                'answer' => $request->answer
            ])->render()
        ]);
    }
}