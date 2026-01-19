@extends('layouts.admin')

@section('title', 'تفاصيل النشاط')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">تفاصيل النشاط #{{ $activityLog->id }}</h1>
        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> العودة للقائمة
        </a>
    </div>

    <div class="row">
        <!-- Main Details -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">معلومات النشاط</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>المستخدم:</strong>
                        </div>
                        <div class="col-md-9">
                            @if($activityLog->user)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <span class="avatar-initial rounded-circle bg-primary">
                                            {{ substr($activityLog->user->name, 0, 1) }}
                                        </span>
                                    </div>
                                    {{ $activityLog->user->name }}
                                    <small class="text-muted ms-2">({{ $activityLog->user->email }})</small>
                                </div>
                            @else
                                <span class="text-muted">System</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>النشاط:</strong>
                        </div>
                        <div class="col-md-9">
                            <span class="badge bg-{{ $activityLog->action === 'created' ? 'success' : ($activityLog->action === 'updated' ? 'warning' : ($activityLog->action === 'deleted' ? 'danger' : 'info')) }} fs-6">
                                {{ $activityLog->action }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>النموذج:</strong>
                        </div>
                        <div class="col-md-9">
                            @if($activityLog->model_type)
                                <code>{{ class_basename($activityLog->model_type) }}</code>
                                @if($activityLog->model_id)
                                    <small class="text-muted">(ID: {{ $activityLog->model_id }})</small>
                                @endif
                                
                                @if($activityLog->model)
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <strong>تفاصيل النموذج:</strong>
                                            @if(method_exists($activityLog->model, 'name'))
                                                {{ $activityLog->model->name }}
                                            @elseif(method_exists($activityLog->model, 'title'))
                                                {{ $activityLog->model->title }}
                                            @else
                                                {{ class_basename($activityLog->model_type) }} #{{ $activityLog->model_id }}
                                            @endif
                                        </small>
                                    </div>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>التاريخ والوقت:</strong>
                        </div>
                        <div class="col-md-9">
                            <div>{{ $activityLog->created_at->format('Y-m-d H:i:s') }}</div>
                            <small class="text-muted">{{ $activityLog->created_at->diffForHumans() }}</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>عنوان IP:</strong>
                        </div>
                        <div class="col-md-9">
                            <code>{{ $activityLog->ip_address ?? 'غير محدد' }}</code>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>متصفح المستخدم:</strong>
                        </div>
                        <div class="col-md-9">
                            <small class="text-muted">{{ $activityLog->user_agent ?? 'غير محدد' }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Changes Details -->
            @if($activityLog->changes && count($activityLog->changes) > 0)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">تفاصيل التغييرات</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>الحقل</th>
                                        <th>القيمة القديمة</th>
                                        <th>القيمة الجديدة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($activityLog->changes['old']) && isset($activityLog->changes['new']))
                                        @foreach($activityLog->changes['old'] as $field => $oldValue)
                                            <tr>
                                                <td><strong>{{ $field }}</strong></td>
                                                <td>
                                                    @if(is_array($oldValue))
                                                        <pre class="mb-0"><code>{{ json_encode($oldValue, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                    @else
                                                        <span class="text-danger">{{ $oldValue ?? 'NULL' }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(is_array($activityLog->changes['new'][$field] ?? null))
                                                        <pre class="mb-0"><code>{{ json_encode($activityLog->changes['new'][$field], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                    @else
                                                        <span class="text-success">{{ $activityLog->changes['new'][$field] ?? 'NULL' }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        @foreach($activityLog->changes as $key => $value)
                                            <tr>
                                                <td colspan="3">
                                                    <strong>{{ $key }}:</strong>
                                                    @if(is_array($value))
                                                        <pre class="mt-2 mb-0"><code>{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                    @else
                                                        <span class="ms-2">{{ $value }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">إجراءات سريعة</h6>
                </div>
                <div class="card-body">
                    @if($activityLog->user)
                        <a href="{{ route('admin.activity-logs.index', ['user_id' => $activityLog->user_id]) }}" 
                           class="btn btn-outline-primary btn-sm mb-2 w-100">
                            <i class="fas fa-user"></i> عرض نشاطات هذا المستخدم
                        </a>
                    @endif

                    @if($activityLog->model_type)
                        <a href="{{ route('admin.activity-logs.index', ['model_type' => $activityLog->model_type]) }}" 
                           class="btn btn-outline-info btn-sm mb-2 w-100">
                            <i class="fas fa-database"></i> عرض نشاطات هذا النموذج
                        </a>
                    @endif

                    <a href="{{ route('admin.activity-logs.index', ['action' => $activityLog->action]) }}" 
                       class="btn btn-outline-secondary btn-sm mb-2 w-100">
                        <i class="fas fa-filter"></i> عرض نشاطات مشابهة
                    </a>

                    <a href="{{ route('admin.activity-logs.index', ['date_from' => $activityLog->created_at->format('Y-m-d'), 'date_to' => $activityLog->created_at->format('Y-m-d')]) }}" 
                       class="btn btn-outline-warning btn-sm mb-2 w-100">
                        <i class="fas fa-calendar"></i> عرض نشاطات نفس اليوم
                    </a>
                </div>
            </div>

            <!-- Activity Summary -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">ملخص النشاط</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-{{ $activityLog->action === 'created' ? 'plus-circle text-success' : ($activityLog->action === 'updated' ? 'edit text-warning' : ($activityLog->action === 'deleted' ? 'trash text-danger' : 'eye text-info')) }} fa-3x"></i>
                        </div>
                        <h5>{{ ucfirst($activityLog->action) }}</h5>
                        <p class="text-muted">
                            @if($activityLog->model_type)
                                على {{ class_basename($activityLog->model_type) }}
                            @else
                                نشاط عام
                            @endif
                        </p>
                        <small class="text-muted">
                            بواسطة {{ $activityLog->user->name ?? 'System' }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Related Activities -->
            @if($activityLog->model_type && $activityLog->model_id)
                @php
                    $relatedActivities = \App\Models\ActivityLog::where('model_type', $activityLog->model_type)
                        ->where('model_id', $activityLog->model_id)
                        ->where('id', '!=', $activityLog->id)
                        ->with('user')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp

                @if($relatedActivities->count() > 0)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">نشاطات مرتبطة</h6>
                        </div>
                        <div class="card-body">
                            @foreach($relatedActivities as $related)
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar avatar-xs me-2">
                                        <span class="avatar-initial rounded-circle bg-secondary">
                                            {{ substr($related->user->name ?? 'S', 0, 1) }}
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold">{{ $related->action }}</div>
                                        <small class="text-muted">
                                            {{ $related->user->name ?? 'System' }} - 
                                            {{ $related->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <a href="{{ route('admin.activity-logs.show', $related) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar {
    width: 2rem;
    height: 2rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.avatar-xs {
    width: 1.5rem;
    height: 1.5rem;
    font-size: 0.75rem;
}

.avatar-sm {
    width: 2rem;
    height: 2rem;
    font-size: 0.875rem;
}

.avatar-initial {
    color: #fff;
    font-weight: 600;
}

pre code {
    font-size: 0.8rem;
    max-height: 200px;
    overflow-y: auto;
}
</style>
@endpush