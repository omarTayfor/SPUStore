@extends('layouts.admin')

@section('title', 'تعديل الفئة: ' . $category->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">تعديل الفئة: {{ $category->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                            ⬅️ العودة للقائمة
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم الفئة <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $category->name) }}" 
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        الرابط المختصر الحالي: {{ $category->slug }}
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">إحصائيات الفئة</label>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="info-box bg-info">
                                                <span class="info-box-icon">📦</span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">عدد المنتجات</span>
                                                    <span class="info-box-number">{{ $category->products()->count() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="info-box bg-success">
                                                <span class="info-box-icon">📋</span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">الفئات الفرعية</span>
                                                    <span class="info-box-number">{{ $category->children()->count() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="parent_id" class="form-label">الفئة الأب</label>
                                    <select class="form-control @error('parent_id') is-invalid @enderror" 
                                            id="parent_id" 
                                            name="parent_id">
                                        <option value="">فئة رئيسية</option>
                                        @foreach($parentCategories as $parent)
                                            <option value="{{ $parent->id }}" 
                                                    {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        @if($category->parent)
                                            الفئة الأب الحالية: {{ $category->parent->name }}
                                        @else
                                            هذه فئة رئيسية حالياً
                                        @endif
                                    </small>
                                </div>

                                @if($category->children()->count() > 0)
                                    <div class="mb-3">
                                        <label class="form-label">الفئات الفرعية</label>
                                        <div class="list-group">
                                            @foreach($category->children as $child)
                                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $child->name }}
                                                    <span class="badge bg-primary">{{ $child->products()->count() }} منتج</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">وصف الفئة</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3">{{ old('description', $category->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            💾 حفظ التغييرات
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                            ❌ إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection