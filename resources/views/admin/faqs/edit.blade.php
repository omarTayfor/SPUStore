@extends('layouts.admin')

@section('title', 'تعديل السؤال الشائع')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">تعديل السؤال الشائع</h1>
            <p class="text-muted">تعديل السؤال: {{ Str::limit($faq->question, 60) }}</p>
        </div>
        <div>
            <a href="{{ route('admin.faqs.show', $faq) }}" class="btn btn-info me-2">
                <i class="fas fa-eye"></i> عرض
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" id="faq-form">
                @csrf
                @method('PUT')
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">معلومات السؤال الشائع</h5>
                    </div>
                    <div class="card-body">
                        <!-- Question -->
                        <div class="mb-3">
                            <label for="question" class="form-label">
                                السؤال <span class="text-danger">*</span>
                            </label>
                      