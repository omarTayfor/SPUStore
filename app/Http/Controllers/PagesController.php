<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PagesController extends Controller
{
    /**
     * Show the about us page
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Show the contact us page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission
     */
    public function contactSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Here you would typically send an email
        // For now, we'll just show a success message
        
        return redirect()->back()->with('success', __('app.contact_message_sent'));
    }

    /**
     * Show the terms and conditions page
     */
    public function terms()
    {
        return view('pages.terms');
    }

    /**
     * Show the privacy policy page
     */
    public function privacy()
    {
        return view('pages.privacy');
    }

    /**
     * Show the FAQ page
     */
    public function faq()
    {
        $faqs = [
            [
                'question' => __('app.faq_q1'),
                'answer' => __('app.faq_a1')
            ],
            [
                'question' => __('app.faq_q2'),
                'answer' => __('app.faq_a2')
            ],
            [
                'question' => __('app.faq_q3'),
                'answer' => __('app.faq_a3')
            ],
            [
                'question' => __('app.faq_q4'),
                'answer' => __('app.faq_a4')
            ],
            [
                'question' => __('app.faq_q5'),
                'answer' => __('app.faq_a5')
            ],
        ];

        return view('pages.faq', compact('faqs'));
    }
}