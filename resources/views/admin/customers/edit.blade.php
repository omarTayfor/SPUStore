@extends('layouts.admin')

@section('title', 'تعديل بيانات العميل - ' . $customer->name)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">تعديل بيانات العميل</h4>
                </div>
                <div class="card-body">
                    <!-- Customer Info Header -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="avatar-md bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-3">
                                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $customer->name }}</h5>
                                    <p class="text-muted mb-0">
                                        ID: {{ $customer->id }} | 
                                        عضو منذ {{ $customer->created_at->format('Y-m-d') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $customer->name) }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $customer->email) }}" 
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $customer->phone) }}" 
                                           placeholder="مثال: 0501234567">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="city" class="form-label">المدينة</label>
                                    <input type="text" 
                                           class="form-control @error('city') is-invalid @enderror" 
                                           id="city" 
                                           name="city" 
                                           value="{{ old('city', $customer->city) }}" 
                                           placeholder="مثال: الرياض">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">العنوان التفصيلي</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3" 
                                      placeholder="العنوان التفصيلي للعميل...">{{ old('address', $customer->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Account Status Info -->
                        <div class="mb-4">
                            <div class="alert alert-info">
                                <h6 class="alert-heading">معلومات الحساب:</h6>
                                <p class="mb-2">
                                    <strong>حالة الحساب:</strong> 
                                    @if($customer->is_active)
                                        <span class="badge badge-success">نشط</span>
                                    @else
                                        <span class="badge badge-danger">غير نشط</span>
                                    @endif
                                </p>
                                <p class="mb-2">
                                    <strong>عدد الطلبات:</strong> {{ $customer->orders->count() }}
                                </p>
                                <p class="mb-0">
                                    <strong>إجمالي المشتريات:</strong> 
                                    {{ number_format($customer->orders->where('status', '!=', 'cancelled')->sum('total_amount'), 2) }} ر.س
                                </p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary px-4">
                                    حفظ التغييرات
                                </button>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-secondary px-4">
                                    إلغاء
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-info px-4">
                                    عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar-md {
    width: 50px;
    height: 50px;
    font-size: 16px;
    font-weight: bold;
}
</style>
@endpush