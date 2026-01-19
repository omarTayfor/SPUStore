@extends('layouts.admin')

@section('title', 'تفاصيل منطقة الشحن')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تفاصيل منطقة الشحن: {{ $shippingZone->name }}</h3>
                    <div>
                        <a href="{{ route('admin.shipping-zones.edit', $shippingZone) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="{{ route('admin.shipping-zones.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">المعلومات الأساسية</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>الاسم:</strong></td>
                                            <td>{{ $shippingZone->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>الوصف:</strong></td>
                                            <td>{{ $shippingZone->description ?: 'لا يوجد وصف' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>تكلفة الشحن:</strong></td>
                                            <td>
                                                <span class="badge bg-warning text-dark fs-6">{{ number_format($shippingZone->shipping_cost, 2) }} ريال</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>ترتيب العرض:</strong></td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $shippingZone->sort_order }}</span>
                                            </td>
                               