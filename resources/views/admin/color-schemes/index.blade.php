@extends('layouts.admin')

@section('title', 'إدارة أنظمة الألوان')

@section('breadcrumb')
    <li class="breadcrumb-item active">أنظمة الألوان</li>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0"><i class="fas fa-palette me-2"></i>إدارة أنظمة الألوان</h2>
        <p class="text-muted mb-0">إدارة ألوان الموقع وتخصيص المظهر</p>
    </div>
    <div>
        <button type="button" class="admin-btn admin-btn-outline me-2" data-bs-toggle="modal" data-bs-target="#backupModal">
            <i class="fas fa-save me-2"></i>إنشاء نسخة احتياطية
        </button>
        <a href="{{ route('admin.color-schemes.create') }}" class="admin-btn admin-btn-primary">
            <i class="fas fa-plus me-2"></i>إضافة نظام ألوان جديد
        </a>
    </div>
</div>

<!-- Color Schemes Grid -->
<div class="row">
    @if($schemes->count() > 0)
        @foreach($schemes as $scheme)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card color-scheme-card {{ $scheme->is_active ? 'active' : '' }}">
                    <div class="admin-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $scheme->name }}</h5>
                            <div class="scheme-badges">
                                @if($scheme->is_active)
                                    <span class="admin-badge admin-badge-success">نشط</span>
                                @endif
                                @if($scheme->is_default)
                                    <span class="admin-badge admin-badge-primary">افتراضي</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="admin-card-body">
                        @if($scheme->description)
                            <p class="text-muted mb-3">{{ $scheme->description }}</p>
                        @endif
                        
                        <!-- Color Preview -->
                        <div class="color-preview mb-3">
                            <div class="color-row">
                                <div class="color-item" style="background-color: {{ $scheme->colors['primary'] }}" title="اللون الأساسي"></div>
                                <div class="color-item" style="background-color: {{ $scheme->colors['accent'] }}" title="اللون المميز"></div>
                                <div class="color-item" style="background-color: {{ $scheme->colors['background'] }}" title="لون الخلفية"></div>
                                <div class="color-item" style="background-color: {{ $scheme->colors['secondary'] }}" title="اللون الثانوي"></div>
                            </div>
                        </div>
                        
                        <!-- Metadata -->
                        <div class="scheme-metadata">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                {{ $scheme->metadata['created_by'] ?? 'غير محدد' }}
                            </small>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $scheme->created_at->format('Y-m-d') }}
                            </small>
                        </div>
                    </div>
                    
                    <div class="admin-card-footer">
                        <div class="d-flex justify-content-between">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.color-schemes.show', $scheme) }}" 
                                   class="admin-btn admin-btn-outline btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.color-schemes.edit', $scheme) }}" 
                                   class="admin-btn admin-btn-outline btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.color-schemes.preview', $scheme) }}" 
                                   class="admin-btn admin-btn-outline btn-sm" target="_blank">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                            
                            @if(!$scheme->is_active)
                                <form method="POST" action="{{ route('admin.color-schemes.set-active', $scheme) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="admin-btn admin-btn-accent btn-sm">
                                        <i class="fas fa-check"></i> تفعيل
                                    </button>
                                </form>
                            @endif
                        </div>
                        
                        @if(!$scheme->is_active && !$scheme->is_default)
                            <div class="mt-2">
                                <form method="POST" action="{{ route('admin.color-schemes.destroy', $scheme) }}" 
                                      class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا النظام؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn admin-btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="admin-empty-state">
                <i class="fas fa-palette"></i>
                <h4>لا توجد أنظمة ألوان</h4>
                <p>لم يتم إنشاء أي أنظمة ألوان بعد</p>
                <a href="{{ route('admin.color-schemes.create') }}" class="admin-btn admin-btn-primary">
                    <i class="fas fa-plus me-2"></i>إضافة نظام ألوان جديد
                </a>
            </div>
        </div>
    @endif
</div>

<!-- Recent Backups -->
@if($backups->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-history me-2"></i>النسخ الاحتياطية الحديثة</h5>
                </div>
                <div class="admin-card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>اسم النسخة الاحتياطية</th>
                                    <th>الوصف</th>
                                    <th>تاريخ الإنشاء</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($backups as $backup)
                                    <tr>
                                        <td>{{ $backup->backup_name }}</td>
                                        <td>{{ $backup->description ?? 'لا يوجد وصف' }}</td>
                                        <td>{{ $backup->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.color-schemes.restore-backup') }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="backup_id" value="{{ $backup->id }}">
                                                <button type="submit" class="admin-btn admin-btn-outline btn-sm" 
                                                        onclick="return confirm('هل تريد استعادة هذه النسخة الاحتياطية؟')">
                                                    <i class="fas fa-undo me-1"></i>استعادة
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.color-backups.destroy', $backup) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-btn admin-btn-danger btn-sm" 
                                                        onclick="return confirm('هل تريد حذف هذه النسخة الاحتياطية؟')">
                                                    <i class="fas fa-trash me-1"></i>حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Backup Modal -->
<div class="modal fade" id="backupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إنشاء نسخة احتياطية</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.color-schemes.create-backup') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="backup_name" class="form-label">اسم النسخة الاحتياطية *</label>
                        <input type="text" class="form-control" id="backup_name" name="backup_name" 
                               value="نسخة احتياطية - {{ now()->format('Y-m-d H:i') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="admin-btn admin-btn-outline" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="admin-btn admin-btn-primary">إنشاء النسخة الاحتياطية</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.color-scheme-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.color-scheme-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.color-scheme-card.active {
    border-color: var(--accent-color);
    box-shadow: 0 0 20px rgba(255, 193, 7, 0.3);
}

.color-preview {
    background: var(--background-color);
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid var(--border-color);
}

.color-row {
    display: flex;
    gap: 0.5rem;
}

.color-item {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    border: 2px solid var(--border-color);
    cursor: pointer;
    transition: transform 0.2s ease;
}

.color-item:hover {
    transform: scale(1.1);
}

.scheme-badges {
    display: flex;
    gap: 0.5rem;
}

.scheme-metadata {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-light);
}
</style>
@endpush
