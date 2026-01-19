<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FAQController extends Controller
{
    /**
     * Display the FAQ page for customers
     */
    public function index(): View
    {
        $faqs = FAQ::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('faqs.index', compact('faqs'));
    }

    /**
     * Search FAQs via AJAX
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'يرجى إدخال كلمة البحث'
            ]);
        }

        $faqs = FAQ::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('question', 'LIKE', "%{$query}%")
                  ->orWhere('answer', 'LIKE', "%{$query}%");
            })
            ->orderBy('sort_order', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'faqs' => $faqs->map(function ($faq) {
                return [
                    'id' => $faq->id,
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                    'sort_order' => $faq->sort_order
                ];
            }),
            'count' => $faqs->count()
        ]);
    }

    /**
     * Get FAQ by ID via AJAX
     */
    public function show(FAQ $faq)
    {
        if (!$faq->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'السؤال غير متاح'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'faq' => [
                'id' => $faq->id,
                'question' => $faq->question,
                'answer' => $faq->answer,
                'sort_order' => $faq->sort_order
            ]
        ]);
    }
}