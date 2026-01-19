@extends('layouts.admin')

@section('title', 'عرض الدور: ' . $role->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">عرض الدور: {{ $role->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة
                        </a>
                        @can('roles.edit')
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">اسم الدور</th>
                                    <td>{{ $role->name }}</td>
                                </tr>
                                <tr>
                                    <th>الرمز</th>
                                    <td><code>{{ $role->slug }}</code></td>
                                </tr>
                                <tr>
                                    <th>الوصف</th>
                                    <td>{{ $role->description ?? 'لا يوجد وصف' }}</td>
                                </tr>
                                <tr>
                                    <th>الحالة</th>
                                    <td>
                                        @if($role->is_active)
                                            <span class="badge bg-success">نشط</span>
                                        @else
                                            <span class="badge bg-danger">غير نشط</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>عدد المستخدمين</th>
                                    <td>
                                        <span class="badge bg-info">{{ $role->users->count() }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>تاريخ الإنشاء</th>
                                    <td>{{ $role->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>آخر تحديث</th>
                                    <td>{{ $role->updated_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>الصلاحيات ({{ count($role->permissions ?? []) }})</h5>
                            @if(!empty($role->permissions))
                                <div class="row">
                                    @foreach($role->permissions as $permission)
                                    <div class="col-12">
                                        <span class="badge bg-primary mb-1">
                                            {{ $availablePermissions[$permission] ?? $permission }}
                                        </span>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">لا توجد صلاحيات محددة لهذا الدور</p>
                            @endif
                        </div>
                    </div>

                    @if($role->users->count() > 0)
                    <hr>
                    <h5>المستخدمون المرتبطون بهذا الدور</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الحالة</th>
                                    <th>تاريخ التسجيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($role->users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-success">نشط</span>
                                        @else
                                            <span class="badge bg-danger">غير نشط</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection