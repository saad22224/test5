<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تفاصيل الفرع - لوحة تحكم Mazer</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">

 <style>
    /* أضف هذه الأنماط إلى قسم <style> في الصفحة */
    
    /* تنسيقات المستلزمات */
    .requirements-badge {
        transition: all 0.3s ease;
    }
    
    .requirements-badge:hover {
        transform: scale(1.1);
    }
    
    .requirements-paid {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    }
    
    .requirements-not-paid {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%) !important;
    }
    
    .requirements-partial {
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%) !important;
    }
    
    /* تنسيقات الكورسات */
    .courses-badge {
        background: linear-gradient(135deg, #007bff 0%, #6610f2 100%) !important;
        color: white;
    }
    
    /* تنسيقات بدل الفاقد */
    .lost-card-badge {
        background: linear-gradient(135deg, #9c27b0 0%, #673ab7 100%) !important;
        color: white !important;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 6px 12px !important;
        font-size: 0.85rem !important;
    }
    
    .lost-card-badge:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(156, 39, 176, 0.3);
    }
    
    .add-lost-card-btn {
        background: linear-gradient(135deg, #9c27b0 0%, #673ab7 100%) !important;
        border: none !important;
        transition: all 0.3s ease;
    }
    
    .add-lost-card-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(156, 39, 176, 0.4);
    }
    
    /* تحسينات للجدول */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
    .bg-purple {
    background: linear-gradient(135deg, #9c27b0 0%, #673ab7 100%) !important;
}

.lost-card-modal .card {
    border-left: 4px solid #9c27b0;
    transition: all 0.3s ease;
}

.lost-card-modal .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(156, 39, 176, 0.2);
}

    /* في قسم <style> في الـ blade */
.hover-shadow {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.cursor-pointer {
    cursor: pointer;
}

.courses-list .form-check {
    transition: all 0.2s ease;
}

.courses-list .form-check:hover {
    background-color: #f8f9fa;
}

.courses-summary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-top: 15px;
}


 </style>

</head>
<body>
    <div id="app">
        <!-- Sidebar code remains the same -->
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="/admin/index"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" srcset="" style="width: 150px; height: auto;"></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">القائمة</li>
                        <li class="sidebar-item">
                            <a href="/admin" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>لوحة التحكم</span>
                            </a>
                        </li>
                        <li class="sidebar-item active has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-bar-chart-fill"></i>
                                <span>احصائيات الفروع</span>
                            </a>
                            <ul class="submenu">
                                @foreach ($allBranches as $b)
                                    <li class="submenu-item">
                                        <a href="/admin/branch-details?branch={{ $b->id }}" 
                                           class="{{ $b->id == $branch->id ? 'active' : '' }}">
                                            {{ $b->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/financial-info" class='sidebar-link'>
                                <i class="iconly-boldWallet"></i>
                                <span>معلومات مالية</span>
                            </a>
                        </li>
                        <li class="sidebar-item ">
                            <a href="/admin/student-statistics" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>إحصائيات الطلاب</span>
                            </a>
                        </li>
                        <li class="sidebar-item ">
                            <a href="/admin/activities" class='sidebar-link'>
                                <i class="iconly-boldDocument"></i>
                                <span>النشاطات</span>
                            </a>
                        </li>
                        <li class="sidebar-item ">
                            <a href="/admin/settings" class='sidebar-link'>
                                <i class="bi bi-gear-fill"></i>
                                <span>الاعدادات</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>

        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3 id="branch-name">{{ $branch->name }}</h3>
                            <p class="text-subtitle text-muted">تفاصيل بيانات الفرع</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">لوحة التحكم</a></li>
                                    <li class="breadcrumb-item" aria-current="page"><a href="/admin">احصائيات الفروع</a></li>
                                    <li class="breadcrumb-item active" aria-current="page" id="breadcrumb-branch-name">{{ $branch->name }}</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <section class="section">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="batch-filter" class="form-label fw-bold">اختر الدفعة:</label>
                            <select id="batch-filter" class="form-select">
                                <option value="all">جميع الدفعات</option>
                                @foreach($allBatches as $batch)
                                    <option value="{{ $batch->id }}" 
                                        {{ request('batch') == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row">
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon purple">
                                                <i class="iconly-boldShow"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">إجمالي الطلاب</h6>
                                            <h6 id="total-students" class="font-extrabold mb-0">{{ $totalStudents }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon blue">
                                                <i class="iconly-boldProfile"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">الطلاب النشطين</h6>
                                            <h6 id="active-students" class="font-extrabold mb-0">{{ $activeStudents }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon red">
                                                <i class="iconly-boldLogout"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">سحبوا الاشتراك</h6>
                                            <h6 id="withdrawn-students" class="font-extrabold mb-0">{{ $withdrawnStudents }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon green">
                                               <i class="iconly-boldWallet"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">صافي الربح</h6>
                                            <h6 id="net-profit" class="font-extrabold mb-0">{{ number_format($netProfit, 2) }} ج.م</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Income/Expense Chart -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">الدخل والمصروفات الشهرية</h4>
                                </div>
                                <div class="card-body">
                                    <div id="income-expense-chart"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                   <!-- Students Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">قائمة الطلاب</h4>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                            <i class="bi bi-cash-coin"></i> دفع اشتراك لطالب
                        </button>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                            <i class="bi bi-person-plus"></i> إضافة طالب جديد
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <input type="text" id="student-search" class="form-control mb-3"
                    placeholder="ابحث عن طالب بالاسم أو رقم الهاتف...">
                <div class="table-responsive">
                    <table class="table table-hover table-lg">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>اسم الدفعة</th>
                                <th>رقم الهاتف</th>
                                <th>تاريخ الاشتراك</th>
                                <th>الرقم القومي</th>
                                <th>المبلغ المدفوع</th>
                                <th>المبلغ المتبقي</th>
                                <th>المبلغ الإجمالي</th>
                                <th>جدية الحجز</th>
                                <th>الكورسات</th>
                                <th>بدل فاقد</th>
                                <th>إعادة امتحان</th>
                                <th>المبلغ النهائي</th>
                                <th>الحالة</th>
                                <th>المستلزمات</th>
                                <th>إفادة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="students-table-body">
                            @foreach($students as $student)
                            <tr>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->batch->name ?? '-' }}</td>
                                <td>{{ $student->phone }}</td>
                                <td>{{ $student->subscription_date->format('Y-m-d') }}</td>
                                <td>{{ $student->national_id }}</td>
                                <td>{{ $student->paid_amount }} ج.م</td>
                                <td>
                                    @php
                                        // ✅ حساب المتبقي الصحيح
                                        $remainingAmount = $student->final_total - $student->paid_amount;
                                        if($remainingAmount < 0) { $remainingAmount = 0; }
                                    @endphp
                                    {{ number_format($remainingAmount, 2) }} ج.م
                                </td>
                                <td>{{ $student->total_amount }} ج.م</td>
                                <td>
                                    {{ number_format($student->reservation_fee, 2) }} ج.م
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ number_format($student->courses_total, 2) }} ج.م</span>
                                </td>
                                <td>
                                    <span class="badge lost-card-badge" 
                                          data-student-id="{{ $student->id }}"
                                          data-bs-toggle="modal" 
                                          data-bs-target="#lostCardModal">
                                        {{ $student->lost_card_count }} مرات
                                    </span>
                                    @if($student->total_lost_card_cost > 0)
                                    <br>
                                    <small class="text-muted">{{ number_format($student->total_lost_card_cost, 2) }} ج.م</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge exam-retake-badge" 
                                          data-student-id="{{ $student->id }}"
                                          style="background:#6366f1; cursor:pointer; color:white;">
                                        {{ $student->exam_retake_count }} مرات
                                    </span>
                                    @if($student->total_exam_retake_cost > 0)
                                    <br>
                                    <small class="text-muted">{{ number_format($student->total_exam_retake_cost, 2) }} ج.م</small>
                                    @endif
                                </td>
                                <td>
                                    <strong style="color: #10b981;">{{ number_format($student->final_total, 2) }} ج.م</strong>
                                </td>
                                <td>
                                    <span class="badge {{ $student->status == 'نشط' ? 'bg-success' : 'bg-danger' }}">{{ $student->status }}</span>
                                </td>
                                <td>
                                    @php
                                        $paid = ($student->requirements_amount ?? 0) > 0;
                                        $badgeClass = $paid ? 'bg-success' : 'bg-danger';
                                        $statusText = $paid ? 'دفع' : 'لم يدفع';
                                    @endphp
                                    <span class="badge requirements-badge {{ $badgeClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td>
                                    @if($student->certificate_taken)
                                        <span class="badge bg-info">استلم</span>
                                    @else
                                        <span class="badge bg-secondary">لم يستلم</span>
                                    @endif
                                </td>
                                <td>

                                    <button class="btn btn-sm btn-warning edit-student-btn" data-student-id="{{ $student->id }}">
                                        <i class="bi bi-pencil"></i> تعديل
                                    </button>
                                    <!-- زر إضافة بدل فاقد -->
                                    <button class="btn btn-sm add-lost-card-btn text-white" data-student-id="{{ $student->id }}">
                                        <i class="bi bi-card-image"></i> +
                                    </button>
                                    <!-- زر إعادة امتحان -->
                                    <button class="btn btn-sm add-exam-retake-btn text-white" data-student-id="{{ $student->id }}" style="background:#6366f1;" title="إعادة امتحان">
                                        <i class="bi bi-pencil-square"></i> إعادة
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-student-btn" data-student-id="{{ $student->id }}" title="حذف">
                                        <i class="bi bi-trash"></i>
                                    </button>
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
<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentModalLabel">
                    <i class="bi bi-person-plus"></i> إضافة طالب جديد للفرع
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Hidden field for branch -->
                    <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">الاسم <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="batch_id" class="form-label">الدفعة <span class="text-danger">*</span></label>
                            <select name="batch_id" id="batch_id" class="form-select" required>
                                <option value="">اختر الدفعة</option>
                                @foreach($allBatches as $batch)
                                    <option value="{{ $batch->id }}" 
                                            data-price="{{ $batch->annual_price }}" 
                                            data-reservation-fee="{{ $batch->reservation_fee }}">
                                        {{ $batch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="parent_phone" class="form-label">رقم ولي الأمر <span class="text-danger">*</span></label>
                            <input type="text" name="parent_phone" id="parent_phone" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="national_id" class="form-label">الرقم القومي <span class="text-danger">*</span></label>
                            <input type="text" name="national_id" id="national_id" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">تاريخ الاشتراك</label>
                            <input type="text" class="form-control" value="{{ date('Y-m-d') }}" readonly style="background-color: #e9ecef;">
                            <small class="text-muted">سيتم تعيين التاريخ تلقائيًا</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_amount" class="form-label">المبلغ الإجمالي <span class="text-danger">*</span></label>
                            <input type="number" name="total_amount" id="total_amount" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="paid_amount" class="form-label">المدفوع <span class="text-danger">*</span></label>
                            <input type="number" name="paid_amount" id="paid_amount" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">جدية الحجز</label>
                        <div id="deposit-options">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="deposit_paid_status" id="deposit_paid" value="paid">
                                <label class="form-check-label" for="deposit_paid">دفع</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="deposit_paid_status" id="deposit_not_paid" value="not_paid" checked>
                                <label class="form-check-label" for="deposit_not_paid">لم يدفع</label>
                            </div>
                        </div>
                        <input type="hidden" name="deposit_amount" id="deposit_amount" value="0">
                    </div>

                    <!-- قسم الكورسات -->
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="bi bi-book"></i> اختر الكورسات</h6>
                        </div>
                        <div class="card-body">
                            <div id="courses-container" class="courses-list">
                                <p class="text-muted text-center">اختر الفرع أولاً لعرض الكورسات المتاحة</p>
                            </div>
                            <div id="courses-summary" class="courses-summary d-none">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>إجمالي الكورسات المختارة:</span>
                                    <strong id="selected-courses-count">0</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span>إجمالي المبلغ:</span>
                                    <strong id="courses-total-price">0.00 ج.م</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- قسم المستلزمات -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">معلومات المستلزمات</h6>
                        </div>
                        <div class="card-body text-center">
                            <div class="form-check form-switch d-inline-block">
                                <input class="form-check-input" type="checkbox" id="add_requirements_paid" name="requirements_paid_status" value="1">
                                <label class="form-check-label" for="add_requirements_paid">هل تم دفع المستلزمات؟</label>
                            </div>
                            <input type="hidden" name="requirements_amount" id="add_requirements_amount" value="0">
                            <input type="hidden" name="requirements_total_amount" value="1">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">الحالة</label>
                            <select name="status" id="status" class="form-select">
                                <option value="نشط" selected>نشط</option>
                                <option value="منسحب">منسحب</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">صورة الطالب</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    </div>

                    <!-- قسم الإفادة -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="certificate" class="form-label">الإفادة</label>
                            <select name="certificate" id="certificate" class="form-select">
                                <option value="استلم">استلم</option>
                                <option value="لا" selected>لا</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> إلغاء
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> حفظ الطالب
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="bi bi-cash-coin"></i> دفع اشتراك طالب
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Step 1: Search for student -->
                <div id="payment-search-step">
                    <div class="mb-3">
                        <label for="payment-student-search" class="form-label">ابحث عن الطالب بالاسم أو رقم الهاتف</label>
                        <input type="text" class="form-control" id="payment-student-search" placeholder="ابحث هنا...">
                    </div>
                    <button id="payment-search-btn" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> بحث واستمرار
                    </button>
                    <div id="payment-search-error" class="alert alert-danger mt-3 d-none">
                        <i class="bi bi-exclamation-triangle"></i> لم يتم العثور على الطالب.
                    </div>
                </div>
                
                <!-- Step 2: Payment details -->
                <div id="payment-details-step" class="d-none">
                    <h5 id="payment-student-name" class="mb-3"></h5>
                    <ul class="list-group list-group-flush mt-3">
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>المبلغ الإجمالي:</strong>
                            <span id="payment-student-total"></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>المبلغ المدفوع:</strong>
                            <span id="payment-student-paid"></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>المبلغ المتبقي:</strong>
                            <span id="payment-student-remaining" class="text-danger fw-bold"></span>
                        </li>
                    </ul>
                    <div class="mt-3">
                        <label for="payment-amount" class="form-label">المبلغ المراد دفعه</label>
                        <input type="number" class="form-control" id="payment-amount" min="0">
                        <div id="payment-amount-error" class="text-danger mt-2 d-none"></div>
                    </div>
                    <div class="mt-4 d-flex justify-content-between gap-2">
                        <button id="payment-back-btn" class="btn btn-secondary flex-fill">
                            <i class="bi bi-arrow-right"></i> الرجوع للبحث
                        </button>
                        <button id="payment-submit-btn" class="btn btn-success flex-fill">
                            <i class="bi bi-check-circle"></i> إتمام الدفع
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
                </section>
            </div>



            <!-- بدل الفاقد Modal -->
<div class="modal fade" id="lostCardModal" tabindex="-1" aria-labelledby="lostCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-purple text-white">
                <h5 class="modal-title" id="lostCardModalLabel">
                    <i class="bi bi-card-image"></i> سجل بدل الفاقد
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="lost-card-content">
                    <!-- سيتم تعبئته بالبيانات -->
                </div>
            </div>
        </div>
    </div>
</div>

            <!-- إضافة بدل فاقد سريع -->
            <div class="modal fade" id="quickLostCardModal" tabindex="-1" aria-labelledby="quickLostCardModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="quickLostCardModalLabel">إضافة بدل فاقد سريع</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>إضافة بدل فاقد للطالب: <strong id="quick-student-name"></strong></p>
                            <div class="mb-3">
                                <label for="quick-lost-card-notes" class="form-label">ملاحظات (اختياري)</label>
                                <textarea class="form-control" id="quick-lost-card-notes" rows="2"></textarea>
                            </div>
                            <button id="quick-submit-lost-card-btn" class="btn btn-primary">إضافة</button>
                        </div>
                    </div>
                </div>
            </div>

          <!-- Edit Student Modal -->
            <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editStudentModalLabel">
                                <i class="bi bi-pencil-square"></i> تعديل بيانات الطالب
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="edit-student-form" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <input type="hidden" id="edit-student-index" name="student_id">
                                <input type="hidden" id="edit-current-paid-amount">
                                <input type="hidden" id="edit_requirements_price" name="requirements_price" value="">
                                <input type="hidden" id="edit_certificate_price" name="certificate_price" value="">
                                <input type="hidden" id="edit_lost_card_price" name="lost_card_price" value="">
                                
                                <div id="payment-alert" class="mb-3">
                                    <!-- Payment alerts will be shown here -->
                                </div>

                                <!-- Student Photo Preview -->
                                <div class="mb-3 text-center">
                                    <img id="edit-student-current-photo" src="" alt="صورة الطالب" 
                                         class="img-fluid rounded-circle mb-2" 
                                         style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-name" class="form-label">الاسم <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="edit-student-name" class="form-control" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-batch" class="form-label">اسم الدفعة <span class="text-danger">*</span></label>
                                        <select name="batch_id" id="edit-student-batch" class="form-control" required>
                                            <option value="">اختر الدفعة</option>
                                            @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" 
                                                    data-price="{{ $batch->annual_price }}" 
                                                    data-reservation-fee="{{ $batch->reservation_fee }}"
                                                    data-branch-id="{{ $batch->branch_id }}"
                                                    data-requirements-price="{{ $batch->requirements_price ?? 0 }}"
                                                    data-certificate-price="{{ $batch->certificate_price ?? 0 }}"
                                                    data-lost-card-price="{{ $batch->lost_card_price ?? 0 }}">
                                                {{ $batch->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" id="edit-student-phone" class="form-control" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-parent-phone" class="form-label">رقم ولي الأمر <span class="text-danger">*</span></label>
                                        <input type="text" name="parent_phone" id="edit-student-parent-phone" class="form-control" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-national-id" class="form-label">الرقم القومي <span class="text-danger">*</span></label>
                                        <input type="text" name="national_id" id="edit-student-national-id" class="form-control" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-subscription-date" class="form-label">تاريخ الاشتراك <span class="text-danger">*</span></label>
                                        <input type="date" name="subscription_date" id="edit-student-subscription-date" class="form-control" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-total-amount" class="form-label">المبلغ الإجمالي <span class="text-danger">*</span></label>
                                        <input type="number" name="total_amount" id="edit-student-total-amount" class="form-control" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-paid" class="form-label">المدفوع <span class="text-danger">*</span></label>
                                        <input type="number" name="paid_amount" id="edit-student-paid" class="form-control" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">جدية الحجز</label>
                                    <div id="edit-deposit-options">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="deposit_paid_status" 
                                                   id="edit_deposit_paid" value="paid">
                                            <label class="form-check-label" for="edit_deposit_paid">دفع</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="deposit_paid_status" 
                                                   id="edit_deposit_not_paid" value="not_paid" checked>
                                            <label class="form-check-label" for="edit_deposit_not_paid">لم يدفع</label>
                                        </div>
                                    </div>
                                    <input type="hidden" name="deposit_amount" id="edit-student-booking-deposit" value="0">
                                </div>

                                <!-- قسم الكورسات -->
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="bi bi-book"></i> تعديل الكورسات</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="edit-courses-container" class="courses-list">
                                            <p class="text-muted text-center">جاري تحميل الكورسات...</p>
                                        </div>
                                        <div id="edit-courses-summary" class="courses-summary d-none">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span>إجمالي الكورسات المختارة:</span>
                                                <strong id="edit-selected-courses-count">0</strong>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-2">
                                                <span>إجمالي المبلغ:</span>
                                                <strong id="edit-courses-total-price">0.00 ج.م</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- قسم المستلزمات -->
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">معلومات المستلزمات</h6>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input" type="checkbox" id="edit_requirements_paid" name="requirements_paid_status" value="1">
                                            <label class="form-check-label" for="edit_requirements_paid">هل تم دفع المستلزمات؟</label>
                                        </div>
                                        <input type="hidden" name="requirements_amount" id="edit_requirements_amount" value="0">
                                        <input type="hidden" name="requirements_total_amount" id="edit_requirements_total_amount" value="1">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-status" class="form-label">الحالة</label>
                                        <select name="status" id="edit-student-status" class="form-select">
                                            <option value="نشط">نشط</option>
                                            <option value="منسحب">منسحب</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="edit-student-image" class="form-label">تغيير صورة الطالب (اختياري)</label>
                                    <input type="file" name="image" id="edit-student-image" class="form-control" accept="image/*">
                                    <small class="text-muted">اترك الحقل فارغًا إذا كنت لا تريد تغيير الصورة</small>
                                </div>

                                <!-- قسم الإفادة -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-certificate" class="form-label">الإفادة</label>
                                        <select name="certificate" id="edit-student-certificate" class="form-select">
                                            <option value="استلم">استلم</option>
                                            <option value="لا">لا</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        <i class="bi bi-x-circle"></i> إلغاء
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> حفظ التعديلات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const students = @json($students ?? []);
        const monthlyStats = @json($monthlyStats ?? ['labels' => [], 'income' => [], 'expenses' => []]);
        const params = new URLSearchParams(window.location.search);
        const branchId = params.get('branch');
        const studentSearch = document.getElementById('student-search');

        const editStudentModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
        let chart;

    // 🔥 دالة لحساب المبلغ الإضافي المطلوب دفعه
    function calculateAdditionalPayment(student, newState) {
        let additionalPayment = 0;
        const batchOption = document.querySelector('#editStudentModal option[value="' + student.batch_id + '"]');
        
        if (!batchOption) return 0;
        
        // أسعار البنود من الدفعة
        const reservationFee = parseFloat(batchOption.getAttribute('data-reservation-fee') || 0);
        const certificatePrice = parseFloat(batchOption.getAttribute('data-certificate-price') || 0);
        const requirementsPrice = parseFloat(batchOption.getAttribute('data-requirements-price') || 0);
        
        // الحالة الأصلية للطالب
        const originalState = window.originalStudentState || {};

        // 1. جدية الحجز (إضافة أو خصم)
        if (newState.depositPaid && !originalState.depositPaid) {
            additionalPayment += reservationFee;
        } else if (!newState.depositPaid && originalState.depositPaid) {
            additionalPayment -= reservationFee;
        }
        
        // 2. المستلزمات (إضافة أو خصم)
        if (newState.requirementsPaid && !originalState.requirementsPaid) {
            additionalPayment += requirementsPrice;
        } else if (!newState.requirementsPaid && originalState.requirementsPaid) {
            additionalPayment -= requirementsPrice;
        }
        
        // 3. الإفادة (إضافة أو خصم)
        if (newState.certificateTaken && !originalState.certificateTaken) {
            additionalPayment += certificatePrice;
        } else if (!newState.certificateTaken && originalState.certificateTaken) {
            additionalPayment -= certificatePrice;
        }
        
        // 4. الكورسات (إضافة أو خصم)
        const oldCourseIds = originalState.courses || [];
        const newCourseIds = newState.courses || [];

        // الكورسات المضافة
        const addedCourses = newCourseIds.filter(id => !oldCourseIds.includes(parseInt(id)));
        addedCourses.forEach(courseId => {
            const courseCheckbox = document.querySelector(`.edit-course-checkbox[value="${courseId}"]`);
            if (courseCheckbox) {
                additionalPayment += parseFloat(courseCheckbox.dataset.price || 0);
            }
        });

        // الكورسات المحذوفة (الخصم)
        const removedCourses = oldCourseIds.filter(id => !newCourseIds.includes(String(id)));
        removedCourses.forEach(courseId => {
            const courseCheckbox = document.querySelector(`.edit-course-checkbox[value="${courseId}"]`);
            if (courseCheckbox) {
                additionalPayment -= parseFloat(courseCheckbox.dataset.price || 0);
            } else {
                // محاولة العثور على السعر من بيانات الطالب الأصلية في حال عدم وجود الـ checkbox
                const course = student.courses.find(c => c.id == courseId);
                if (course) {
                    additionalPayment -= parseFloat(course.price || 0);
                }
            }
        });
        
        return additionalPayment;
    }

    // 🔥 دالة لتحديث المبلغ المدفوع تلقائياً عند التغيير
    function setupAutoPaymentUpdate() {
        const editModal = document.getElementById('editStudentModal');
        
        // عند فتح الـ Modal
        editModal.addEventListener('show.bs.modal', function() {
            const studentId = document.getElementById('edit-student-index').value;
            const student = findStudentById(parseInt(studentId));
            
            if (student) {
                const originalPaidAmount = parseFloat(student.paid_amount || 0);
                document.getElementById('edit-current-paid-amount').value = originalPaidAmount;
                
                // حفظ الحالة الأصلية
                window.originalStudentState = {
                    depositPaid: (student.deposit_amount || 0) > 0,
                    requirementsPaid: (student.requirements_amount || 0) > 0,
                    certificateTaken: student.certificate_taken || false,
                    courses: student.courses ? student.courses.map(c => c.id) : []
                };
            }
        });
        
        // عند تغيير أي حقل يسبب دفعة إضافية
        editModal.addEventListener('change', function(event) {
            const triggers = ['deposit_paid_status', 'edit_requirements_paid', 'edit-student-certificate', 'courses[]'];
            if (triggers.some(name => event.target.name === name || event.target.id === name)) {
                updatePaymentTotal();
            }
        });
        
        // دالة تحديث المبلغ المدفوع
        function updatePaymentTotal() {
            const studentId = document.getElementById('edit-student-index').value;
            const student = findStudentById(parseInt(studentId));
            
            if (!student) return;

            const originalPaidAmount = parseFloat(document.getElementById('edit-current-paid-amount').value || 0);
            
            // الحالة الجديدة
            const newState = {
                depositPaid: document.querySelector('#editStudentModal input[name="deposit_paid_status"]:checked')?.value === 'paid',
                requirementsPaid: document.getElementById('edit_requirements_paid')?.checked || false,
                certificateTaken: document.getElementById('edit-student-certificate')?.value === 'استلم',
                courses: Array.from(document.querySelectorAll('.edit-course-checkbox:checked')).map(cb => cb.value)
            };
            
            // حساب المبلغ الإضافي
            const additionalPayment = calculateAdditionalPayment(student, newState);
            
            // تحديث المبلغ المدفوع المعروض
            const newTotalPaid = originalPaidAmount + additionalPayment;
            document.getElementById('edit-student-paid').value = newTotalPaid.toFixed(2);
            
            // عرض تنبيه للمستخدم
            const alertDiv = document.getElementById('payment-alert');
            if (additionalPayment > 0) {
                alertDiv.innerHTML = `<div class="alert alert-info alert-dismissible fade show" role="alert"><i class="bi bi-info-circle me-2"></i>سيتم إضافة <strong>${additionalPayment.toFixed(2)} ج.م</strong> إلى المبلغ المدفوع للطالب<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
            } else if (additionalPayment < 0) {
                alertDiv.innerHTML = `<div class="alert alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>سيتم خصم <strong>${Math.abs(additionalPayment).toFixed(2)} ج.م</strong> من المبلغ المدفوع للطالب<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
            } else {
                alertDiv.innerHTML = '';
            }
        }
    }

        function findStudentById(studentId) {
            return students.find(s => s.id === studentId);
        }

        function calculateFinalTotal(student) {
            const baseAmount = parseFloat(student.total_amount || 0);
            const reservationFee = student.batch ? parseFloat(student.batch.reservation_fee || 0) : 0;
            
            let coursesTotal = 0;
            if (student.courses && Array.isArray(student.courses)) {
                coursesTotal = student.courses.reduce((sum, c) => sum + parseFloat(c.price || 0), 0);
            }

            let lostCardsTotal = 0;
            if (student.lostCards && Array.isArray(student.lostCards)) {
                lostCardsTotal = student.lostCards.reduce((sum, card) => sum + parseFloat(card.price || card.lost_card_price || 0), 0);
            } else if (student.total_lost_card_cost !== undefined) {
                lostCardsTotal = parseFloat(student.total_lost_card_cost || 0);
            }

            let examRetakesTotal = 0;
            if (student.examRetakes && Array.isArray(student.examRetakes)) {
                examRetakesTotal = student.examRetakes.reduce((sum, r) => sum + parseFloat(r.price || 0), 0);
            } else if (student.total_exam_retake_cost !== undefined) {
                examRetakesTotal = parseFloat(student.total_exam_retake_cost || 0);
            }

            return baseAmount + reservationFee + coursesTotal + lostCardsTotal + examRetakesTotal;
        }

        function getRequirementsStatus(student) {
            const paid = (student.requirements_amount || 0) > 0;
            const badgeClass = paid ? 'bg-success' : 'bg-danger';
            const statusText = paid ? 'دفع' : 'لم يدفع';
            
            return { badgeClass, statusText };
        }

        // ✅ تحديث دالة populateStudentsTable
        function populateStudentsTable(studentsList) {
            const tableBody = document.getElementById('students-table-body');
            tableBody.innerHTML = '';
            
            if (!students || students.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="13" class="text-center">لا يوجد طلاب مطابقون لمعايير البحث.</td></tr>';
                return;
            }

            studentsList.forEach(student => {
                // حساب جميع المكونات بشكل منفصل
                const reservationFee = student.batch ? parseFloat(student.batch.reservation_fee || 0) : 0;
                
                // الكورسات
                let coursesTotal = 0;
                if (student.courses && Array.isArray(student.courses)) {
                    coursesTotal = student.courses.reduce((sum, c) => sum + parseFloat(c.price || 0), 0);
                }
                
                // بدل الفاقد
                let lostCardsTotal = 0;
                let lostCardCount = 0;
                if (student.lostCards && Array.isArray(student.lostCards)) {
                    lostCardCount = student.lostCards.length;
                    lostCardsTotal = student.lostCards.reduce((sum, card) => sum + parseFloat(card.price || card.lost_card_price || 0), 0);
                } else if (student.total_lost_card_cost !== undefined) {
                    lostCardsTotal = parseFloat(student.total_lost_card_cost || 0);
                    lostCardCount = parseInt(student.lost_card_count || 0);
                }
                
                // ✅ الإجمالي النهائي (بدون إضافة جدية الحجز مرتين)
                const baseAmount = parseFloat(student.total_amount || 0);
                
                // إعادة امتحان
                let examRetakesTotal = 0;
                let examRetakeCount = 0;
                if (student.examRetakes && Array.isArray(student.examRetakes)) {
                    examRetakeCount = student.examRetakes.length;
                    examRetakesTotal = student.examRetakes.reduce((sum, r) => sum + parseFloat(r.price || 0), 0);
                } else if (student.total_exam_retake_cost !== undefined) {
                    examRetakesTotal = parseFloat(student.total_exam_retake_cost || 0);
                    examRetakeCount = parseInt(student.exam_retake_count || 0);
                }

                const finalTotal = baseAmount + reservationFee + coursesTotal + lostCardsTotal + examRetakesTotal;
                
                // المتبقي
                const paidAmount = parseFloat(student.paid_amount || 0);
                const remainingAmount = finalTotal - paidAmount;
                
                const requirementsInfo = getRequirementsStatus(student);
                
                const row = `<tr>
                    <td>${student.name}</td>
                    <td>${student.batch ? student.batch.name : '-'}</td>
                    <td>${student.phone}</td>
                    <td>${student.subscription_date}</td>
                    <td>${student.national_id}</td>
                    <td>${paidAmount.toFixed(2)} ج.م</td>
                    <td>${remainingAmount.toFixed(2)} ج.م</td>
                    <td>${baseAmount.toFixed(2)} ج.م</td>
                    <td>${reservationFee.toFixed(2)} ج.م</td>
                    <td><span class="badge courses-badge">${coursesTotal.toFixed(2)} ج.م</span></td>
                    <td>
                        <span class="badge lost-card-badge" 
                              data-student-id="${student.id}"
                              data-bs-toggle="modal" 
                              data-bs-target="#lostCardModal">
                            ${lostCardCount} مرات
                        </span>
                        ${lostCardsTotal > 0 ? `<br><small class="text-muted">${lostCardsTotal.toFixed(2)} ج.م</small>` : ''}
                    </td>
                    <td>
                        <span class="badge exam-retake-badge" 
                              data-student-id="${student.id}"
                              style="background:#6366f1; cursor:pointer; color:white;">
                            ${examRetakeCount} مرات
                        </span>
                        ${examRetakesTotal > 0 ? `<br><small class="text-muted">${examRetakesTotal.toFixed(2)} ج.م</small>` : ''}
                    </td>
                    <td><strong style="color: #10b981;">${finalTotal.toFixed(2)} ج.م</strong></td>
                    <td><span class="badge ${student.status === 'نشط' ? 'bg-success' : 'bg-danger'}">${student.status}</span></td>
                    <td>
                        <span class="badge requirements-badge ${requirementsInfo.badgeClass}">
                            ${requirementsInfo.statusText}
                        </span>
                    </td>
                    <td>
                        <span class="badge ${student.certificate_taken ? 'bg-info' : 'bg-secondary'}">
                            ${student.certificate_taken ? 'استلم' : 'لم يستلم'}
                        </span>
                    </td>
                    <td>

                        <button class="btn btn-sm btn-warning edit-student-btn" data-student-id="${student.id}">تعديل</button>
                        <button class="btn btn-sm add-lost-card-btn text-white" data-student-id="${student.id}">
                            <i class="bi bi-card-image"></i> +
                        </button>
                        <button class="btn btn-sm add-exam-retake-btn text-white" data-student-id="${student.id}" style="background:#6366f1;" title="إعادة امتحان">
                            <i class="bi bi-pencil-square"></i> إعادة
                        </button>
                        <button class="btn btn-sm btn-danger delete-student-btn" data-student-id="${student.id}" title="حذف">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>`;
                tableBody.innerHTML += row;
            });

            attachActionListeners();
        }

        function attachActionListeners() {


            document.querySelectorAll('.edit-student-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const studentId = parseInt(this.getAttribute('data-student-id'));
                    const student = findStudentById(studentId);
                    if (student) {
                        openEditModal(student);
                    }
                });
            });

            // زر الحذف
            document.querySelectorAll('.delete-student-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const studentId = parseInt(this.getAttribute('data-student-id'));
                    deleteStudent(studentId);
                });
            });
        }

        // ✅ دالة حذف الطالب
        function deleteStudent(studentId) {
            if (!confirm('هل أنت متأكد من حذف هذا الطالب؟ سيتم حذف جميع البيانات المتعلقة به ولا يمكن التراجع عن هذا الإجراء.')) {
                return;
            }

            fetch(`/students/${studentId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    // تحديث المصفوفة المحلية وحذف الصف
                    const index = students.findIndex(s => s.id == studentId);
                    if (index > -1) {
                        students.splice(index, 1);
                        populateStudentsTable(students); // إعادة رسم الجدول
                    }
                } else {
                    alert('❌ ' + (data.message || 'حدث خطأ أثناء الحذف'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ حدث خطأ في الاتصال');
            });
        }



        // Initial chart render
        const chartOptions = {
            series: [
                { name: 'الدخل', data: monthlyStats.income }, 
                { name: 'المصروفات', data: monthlyStats.expenses }
            ],
            chart: { type: 'bar', height: 350 },
            plotOptions: { 
                bar: { 
                    horizontal: false, 
                    columnWidth: '55%', 
                    endingShape: 'rounded' 
                } 
            },
            dataLabels: { enabled: false },
            stroke: { show: true, width: 2, colors: ['transparent'] },
            xaxis: { categories: monthlyStats.labels },
            yaxis: { title: { text: 'المبلغ (ج.م)' } },
            fill: { opacity: 1 },
            tooltip: { 
                y: { 
                    formatter: (val) => val.toLocaleString('ar-EG', { 
                        style: 'currency', 
                        currency: 'EGP' 
                    }) 
                } 
            }
        };

        chart = new ApexCharts(document.querySelector("#income-expense-chart"), chartOptions);
        chart.render();

        // 🔥 استدعاء دالة إعداد التحديث التلقائي
        setupAutoPaymentUpdate();

        // ✅ تحميل الكورسات عند فتح modal التعديل
function openEditModal(student) {
    document.getElementById('edit-student-index').value = student.id;
    document.getElementById('edit-student-current-photo').src = student.image ? `/storage/${student.image}` : '{{ asset("assets/images/faces/default.jpg") }}';
    document.getElementById('edit-student-name').value = student.name;
    document.getElementById('edit-student-batch').value = student.batch_id;
    document.getElementById('edit-student-phone').value = student.phone;
    document.getElementById('edit-student-parent-phone').value = student.parent_phone;
    document.getElementById('edit-student-national-id').value = student.national_id;
    document.getElementById('edit-student-subscription-date').value = student.subscription_date ? student.subscription_date.substring(0, 10) : '';
    document.getElementById('edit-student-total-amount').value = student.total_amount;
    document.getElementById('edit-student-paid').value = student.paid_amount;
    
    // Set deposit status
    document.getElementById('edit-student-booking-deposit').value = student.deposit_amount;
    if (student.deposit_amount > 0) {
        document.getElementById('edit_deposit_paid').checked = true;
    } else {
        document.getElementById('edit_deposit_not_paid').checked = true;
    }

    // ✅ تحديث حالة المستلزمات
    const requirementsPaid = (student.requirements_amount || 0) > 0;
    document.getElementById('edit_requirements_paid').checked = requirementsPaid;
    document.getElementById('edit_requirements_amount').value = student.requirements_amount || 0;

    // ✅ تحديث حالة الإفادة
    document.getElementById('edit-student-certificate').value = student.certificate_taken ? 'استلم' : 'لا';


    document.getElementById('edit-student-status').value = student.status;
    
    // ✅ تحميل الكورسات للطالب
    loadStudentCourses(student);
    
    editStudentModal.show();
}

// ✅ دالة لتحميل كورسات الطالب
function loadStudentCourses(student) {
    const coursesContainer = document.getElementById('edit-courses-container');
    const coursesSummary = document.getElementById('edit-courses-summary');
    
    if (!student.batch_id) {
        coursesContainer.innerHTML = '<p class="text-muted text-center">اختر الدفعة أولاً</p>';
        coursesSummary.classList.add('d-none');
        return;
    }
    
    // عرض مؤشر التحميل
    coursesContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">جاري تحميل الكورسات...</p></div>';
    
    // جلب الكورسات من الـ API
    fetch(`/get-branch-courses/${student.batch.branch_id}`)
        .then(response => response.json())
        .then(data => {
            if (data && data.length > 0) {
                // تحديد الكورسات المسجلة للطالب
                const studentCourseIds = student.courses ? student.courses.map(c => c.id) : [];
                
                let html = '<div class="row">';
                data.forEach(course => {
                    const isChecked = studentCourseIds.includes(course.id);
                    html += `
                        <div class="col-md-6 mb-3">
                            <div class="form-check course-item">
                                <input class="form-check-input edit-course-checkbox" 
                                       type="checkbox" 
                                       name="courses[]" 
                                       value="${course.id}" 
                                       data-price="${course.price}"
                                       id="edit_course_${course.id}"
                                       ${isChecked ? 'checked' : ''}>
                                <label class="form-check-label" for="edit_course_${course.id}">
                                    <strong>${course.name}</strong>
                                    <br>
                                    <small class="text-muted">${parseFloat(course.price).toFixed(2)} ج.م</small>
                                </label>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                
                coursesContainer.innerHTML = html;
                coursesSummary.classList.remove('d-none');
                
                // حساب الإجمالي
                updateEditCoursesTotals();
                
                // إضافة مستمع للتغييرات
                document.querySelectorAll('.edit-course-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', updateEditCoursesTotals);
                });
                
            } else {
                coursesContainer.innerHTML = '<p class="text-muted text-center">لا توجد كورسات متاحة لهذا الفرع</p>';
                coursesSummary.classList.add('d-none');
            }
        })
        .catch(error => {
            console.error('Error loading courses:', error);
            coursesContainer.innerHTML = '<p class="text-danger text-center">حدث خطأ في تحميل الكورسات</p>';
            coursesSummary.classList.add('d-none');
        });
}

// ✅ تحديث إجماليات الكورسات في Edit Modal
function updateEditCoursesTotals() {
    const checkboxes = document.querySelectorAll('.edit-course-checkbox:checked');
    let count = checkboxes.length;
    let total = 0;
    
    checkboxes.forEach(cb => {
        total += parseFloat(cb.getAttribute('data-price') || 0);
    });
    
    document.getElementById('edit-selected-courses-count').textContent = count;
    document.getElementById('edit-courses-total-price').textContent = `${total.toFixed(2)} ج.م`;
}

        // Edit Student Form Submission
        document.getElementById('edit-student-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('edit-student-index').value;
            const formData = new FormData(this);
            
            const submitBtn = this.querySelector('button[type="submit"]');

            // 🆕 حساب المبلغ الإضافي وتأكيده
            const originalPaidAmount = parseFloat(document.getElementById('edit-current-paid-amount').value || 0);
            const newPaidAmount = parseFloat(document.getElementById('edit-student-paid').value || 0);
            const additionalPayment = newPaidAmount - originalPaidAmount;

            if (additionalPayment !== 0) {
                const action = additionalPayment > 0 ? 'إضافة' : 'خصم';
                const amount = Math.abs(additionalPayment).toFixed(2);
                if (!confirm(`سيتم ${action} ${amount} ج.م من المبلغ المدفوع للطالب. هل أنت متأكد؟`)) {
                    return; // إيقاف الإرسال إذا ألغى المستخدم
                }
            }

            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';
            
            fetch(`/students/${studentId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    editStudentModal.hide();
                    alert('✅ ' + data.message);
                    window.location.reload();
                } else {
                    alert('❌ حدث خطأ أثناء حفظ البيانات: ' + (data.message || 'خطأ غير معروف'));
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ حدث خطأ أثناء الاتصال بالخادم');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });

        studentSearch.addEventListener('input', () => {
            const searchTerm = studentSearch.value.toLowerCase().trim();
            const filtered = students.filter(student => 
                student.name.toLowerCase().includes(searchTerm) || 
                student.phone.includes(searchTerm)
            );
            populateStudentsTable(filtered);
        });

        // Initial attachment of event listeners
        attachActionListeners();

        document.getElementById('batch-filter').addEventListener('change', function() {
            const branchId = new URLSearchParams(window.location.search).get('branch');
            const batchId = this.value;
            window.location.href = `/admin/branch-details?branch=${branchId}&batch=${batchId}`;
        });

        // ✅ تحميل الكورسات عند تغيير الدفعة في Edit Modal
        document.getElementById('edit-student-batch').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const branchId = selectedOption.getAttribute('data-branch-id');
            
            if (!branchId) {
                document.getElementById('edit-courses-container').innerHTML = '<p class="text-muted text-center">اختر دفعة صحيحة</p>';
                return;
            }
            
            // إنشاء كائن طالب مؤقت للتحميل
            const tempStudent = {
                batch_id: this.value,
                batch: { branch_id: branchId },
                courses: [] // فارغ لأننا غيرنا الدفعة
            };
            
            loadStudentCourses(tempStudent);
        });
        // ========================================
        // ✅ Payment Modal Logic
        // ========================================
        const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
        const paymentSearchStep = document.getElementById('payment-search-step');
        const paymentDetailsStep = document.getElementById('payment-details-step');
        const paymentSearchInput = document.getElementById('payment-student-search');
        const paymentSearchBtn = document.getElementById('payment-search-btn');
        const paymentSearchError = document.getElementById('payment-search-error');
        const paymentBackBtn = document.getElementById('payment-back-btn');
        const paymentSubmitBtn = document.getElementById('payment-submit-btn');
        const paymentAmountInput = document.getElementById('payment-amount');
        const paymentAmountError = document.getElementById('payment-amount-error');

        function findStudentBySearchTerm(searchTerm) {
            return students.find(s => 
                s.name.toLowerCase().includes(searchTerm) || 
                s.phone.includes(searchTerm) ||
                s.national_id.includes(searchTerm)
            );
        }

        let currentStudentForPayment = null;
        let isPaymentProcessing = false;

        paymentSearchBtn.addEventListener('click', function() {
            const searchTerm = paymentSearchInput.value.toLowerCase().trim();
            if (!searchTerm) return;

            const foundStudent = findStudentBySearchTerm(searchTerm);

            if (foundStudent) {
                currentStudentForPayment = foundStudent;
                
                // ✅ حساب المبلغ النهائي الصحيح
                const finalTotal = calculateFinalTotal(foundStudent);
                const alreadyPaid = parseFloat(foundStudent.paid_amount || 0);
                const remainingAmount = finalTotal - alreadyPaid > 0 ? finalTotal - alreadyPaid : 0;
                
                document.getElementById('payment-student-name').textContent = foundStudent.name;
                document.getElementById('payment-student-total').textContent = `${finalTotal.toFixed(2)} ج.م`;
                document.getElementById('payment-student-paid').textContent = `${alreadyPaid.toFixed(2)} ج.م`;
                document.getElementById('payment-student-remaining').textContent = `${remainingAmount.toFixed(2)} ج.م`;
                paymentAmountInput.max = remainingAmount;
                showPaymentStep('details');
            } else {
                paymentSearchError.classList.remove('d-none');
            }
        });

        paymentBackBtn.addEventListener('click', () => showPaymentStep('search'));

        function showPaymentStep(step) {
            if (step === 'search') {
                paymentSearchStep.classList.remove('d-none');
                paymentDetailsStep.classList.add('d-none');
                paymentSearchInput.value = '';
                paymentAmountInput.value = '';
                paymentSearchError.classList.add('d-none');
                paymentAmountError.classList.add('d-none');
                currentStudentForPayment = null;
            } else if (step === 'details') {
                paymentSearchStep.classList.add('d-none');
                paymentDetailsStep.classList.remove('d-none');
            }
        }

        function playSuccessSound() {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
            
            setTimeout(() => {
                const osc2 = audioContext.createOscillator();
                const gain2 = audioContext.createGain();
                osc2.connect(gain2);
                gain2.connect(audioContext.destination);
                osc2.frequency.value = 1000;
                osc2.type = 'sine';
                gain2.gain.setValueAtTime(0.3, audioContext.currentTime);
                gain2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
                osc2.start(audioContext.currentTime);
                osc2.stop(audioContext.currentTime + 0.3);
            }, 200);
        }

        paymentSubmitBtn.addEventListener('click', async function() {
    if (isPaymentProcessing) {
        console.log('عملية دفع جارية بالفعل...');
        return;
    }

    // ✅ حساب المتبقي الصحيح
    const finalTotal = calculateFinalTotal(currentStudentForPayment);
    const alreadyPaid = parseFloat(currentStudentForPayment.paid_amount || 0);
    const remainingAmount = finalTotal - alreadyPaid > 0 ? finalTotal - alreadyPaid : 0;
    
    const amount = parseFloat(paymentAmountInput.value);

    if (!amount || amount <= 0 || amount > remainingAmount) {
        paymentAmountError.textContent = `المبلغ غير صحيح. يجب أن يكون بين 1 و ${remainingAmount.toFixed(2)}.`;
        paymentAmountError.classList.remove('d-none');
        return;
    }

    paymentAmountError.classList.add('d-none');
    isPaymentProcessing = true;
    const originalBtnText = this.innerHTML;
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الدفع...';

    try {
        // 🔥 هنا نستخدم Fetch مع FormData عشان نسجل Transaction
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('amount', amount);
        formData.append('student_id', currentStudentForPayment.id);

        const response = await fetch(`/admin/students/${currentStudentForPayment.id}/pay`, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (result.success) {
            playSuccessSound();
            alert('✅ تم تسجيل الدفعة بنجاح!');
            paymentModal.hide();
            window.location.reload();
        } else {
            alert('❌ ' + (result.message || 'حدث خطأ أثناء إتمام الدفع.'));
        }
    } catch (error) {
        console.error('Payment Error:', error);
        alert('❌ حدث خطأ فني أثناء محاولة الدفع.');
    } finally {
        isPaymentProcessing = false;
        this.disabled = false;
        this.innerHTML = originalBtnText;
    }
});
        // ========================================
        // ✅ Add Student Modal - Auto-fill batch price & deposit
        // ========================================
        const batchSelectAdd = document.getElementById('batch_id');
        const totalAmountAdd = document.getElementById('total_amount');
        const depositOptionsAdd = document.getElementById('deposit-options');
        const depositAmountAdd = document.getElementById('deposit_amount');

        if (batchSelectAdd) {
            batchSelectAdd.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const annualPrice = selectedOption.getAttribute('data-price');
                const reservationFee = selectedOption.getAttribute('data-reservation-fee');

                if (annualPrice && totalAmountAdd) {
                    totalAmountAdd.value = annualPrice;
                }

                if (depositOptionsAdd && depositAmountAdd && reservationFee) {
                    updateDepositAmount(depositOptionsAdd, depositAmountAdd, reservationFee);
                }
            });

            if (depositOptionsAdd) {
                depositOptionsAdd.addEventListener('change', function () {
                    const selectedOption = batchSelectAdd.options[batchSelectAdd.selectedIndex];
                    const reservationFee = selectedOption.getAttribute('data-reservation-fee');
                    updateDepositAmount(depositOptionsAdd, depositAmountAdd, reservationFee);
                });
            }
        }

        function updateDepositAmount(depositContainer, depositInput, reservationFee) {
            const depositPaidRadio = depositContainer.querySelector('input[value="paid"]');
            
            if (depositPaidRadio && depositPaidRadio.checked && reservationFee) {
                depositInput.value = reservationFee;
            } else {
                depositInput.value = 0;
            }
        }

        // ========================================
        // ✅ Download Student Card as PNG
        // ========================================


        // 🟢 نظام إدارة بدل الفاقد وإعادة الامتحان (Event Delegation)
        document.addEventListener('click', function(e) {
            const target = e.target;

            // --- 1. فتح سجل بدل الفاقد (من الزر أو الشارة) ---
            if (target.classList.contains('add-lost-card-btn') || target.closest('.add-lost-card-btn') ||
                target.classList.contains('lost-card-badge') || target.closest('.lost-card-badge')) {
                
                e.preventDefault();
                e.stopPropagation();
                
                const element = target.classList.contains('add-lost-card-btn') || target.classList.contains('lost-card-badge') ? 
                               target : (target.closest('.add-lost-card-btn') || target.closest('.lost-card-badge'));
                
                const studentId = element.getAttribute('data-student-id');
                const student = findStudentById(parseInt(studentId));
                
                if (student) {
                    const lostCards = student.lostCards || student.lost_cards || [];
                    let content = `
                        <div class="mb-4 text-center">
                            <button id="modal-add-lost-card" class="btn btn-primary w-50 shadow-sm" data-student-id="${student.id}">
                                <i class="bi bi-plus-circle"></i> إصدار بدل فاقد جديد
                            </button>
                            <div class="mt-2 text-muted small">سيتم إضافة التكلفة تلقائياً للمبلغ المدفوع</div>
                        </div>
                        <h6 class="mb-3 fw-bold"><i class="bi bi-clock-history"></i> سجل بدل الفاقد:</h6>`;
                    
                    if (lostCards.length === 0) {
                        content += '<div class="text-center py-4 bg-light rounded mb-3"><p class="text-muted mb-0">لا توجد بدل فاقد مسجلة</p></div>';
                    } else {
                        let totalCost = 0;
                        lostCards.forEach((card, index) => {
                            const cardPrice = parseFloat(card.price || card.lost_card_price || 0);
                            totalCost += cardPrice;
                            let dateStr = card.created_at ? new Date(card.created_at).toLocaleDateString('ar-EG') : 'غير محدد';
                            
                            content += `
                                <div class="card mb-2 shadow-sm border-0 bg-light">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1 text-dark fw-bold">بدل فاقد #${index + 1}</h6>
                                                <p class="mb-0 text-muted small"><i class="bi bi-calendar"></i> ${dateStr}</p>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="badge bg-white px-2 py-1" style="color:#9333ea; border:1px solid #9333ea;">${cardPrice.toFixed(2)} ج.م</span>
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-lost-card-btn"
                                                        data-student-id="${student.id}" data-lost-card-id="${card.id}">
                                                    <i class="bi bi-trash"></i> حذف
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>`;
                        });
                        
                        content += `
                            <div class="alert alert-info border-0 mt-3 p-2 bg-purple text-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-center px-2">
                                    <span>إجمالي التكلفة المتراكمة:</span>
                                    <strong class="fs-5">${totalCost.toFixed(2)} ج.م</strong>
                                </div>
                            </div>`;
                    }
                    
                    const modalEl = document.getElementById('lostCardModal');
                    modalEl.querySelector('.modal-title').innerHTML = '<i class="bi bi-card-image me-2"></i>إدارة بدل فاقد الكرنيه';
                    modalEl.querySelector('.modal-header').className = 'modal-header bg-purple text-white';
                    modalEl.querySelector('.modal-header').style.backgroundColor = '';
                    
                    document.getElementById('lost-card-content').innerHTML = content;
                    new bootstrap.Modal(modalEl).show();
                }
                return;
            }

            // --- 2. فتح سجل إعادة الامتحان (من الزر أو الشارة) ---
            if (target.classList.contains('add-exam-retake-btn') || target.closest('.add-exam-retake-btn') ||
                target.classList.contains('exam-retake-badge') || target.closest('.exam-retake-badge')) {

                e.preventDefault();
                e.stopPropagation();

                const element = target.classList.contains('add-exam-retake-btn') || target.classList.contains('exam-retake-badge') ? 
                               target : (target.closest('.add-exam-retake-btn') || target.closest('.exam-retake-badge'));
                
                const studentId = element.getAttribute('data-student-id');
                const student = findStudentById(parseInt(studentId));
                
                if (student) {
                    const retakes = student.examRetakes || student.exam_retakes || [];
                    let content = `
                        <div class="mb-4 text-center">
                            <button id="modal-add-exam-retake" class="btn btn-primary w-50 shadow-sm" style="background:#6366f1; border:none;" data-student-id="${student.id}">
                                <i class="bi bi-plus-circle"></i> تسجيل إعادة امتحان جديدة
                            </button>
                            <div class="mt-2 text-muted small">سيتم إضافة الرسوم تلقائياً للمبلغ المدفوع</div>
                        </div>
                        <h6 class="mb-3 fw-bold"><i class="bi bi-clock-history"></i> سجل إعادات الامتحان:</h6>`;
                    
                    if (retakes.length === 0) {
                        content += '<div class="text-center py-4 bg-light rounded mb-3"><p class="text-muted mb-0">لا توجد إعادات مسجلة</p></div>';
                    } else {
                        let totalCost = 0;
                        retakes.forEach((retake, index) => {
                            const retakePrice = parseFloat(retake.price || 0);
                            totalCost += retakePrice;
                            let dateStr = retake.created_at ? new Date(retake.created_at).toLocaleDateString('ar-EG') : 'غير محدد';
                            
                            content += `
                                <div class="card mb-2 shadow-sm border-0 bg-light">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge text-white" style="background:#6366f1;">#${index + 1}</span>
                                                <span class="ms-2 fw-bold text-dark">إعادة امتحان</span>
                                                <p class="mb-0 text-muted small mt-1"><i class="bi bi-calendar"></i> ${dateStr}</p>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="badge bg-white px-2 py-1" style="color:#6366f1; border:1px solid #6366f1;">${retakePrice.toFixed(2)} ج.م</span>
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-exam-retake-btn"
                                                        data-student-id="${student.id}" data-retake-id="${retake.id}">
                                                    <i class="bi bi-trash"></i> حذف
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>`;
                        });
                        
                        content += `
                            <div class="alert alert-info border-0 mt-3 p-2 shadow-sm" style="background:#e0e7ff; color:#4338ca;">
                                <div class="d-flex justify-content-between align-items-center px-2">
                                    <span>إجمالي رسوم الإعادة:</span>
                                    <strong class="fs-5">${totalCost.toFixed(2)} ج.م</strong>
                                </div>
                            </div>`;
                    }
                    
                    const modalEl = document.getElementById('lostCardModal');
                    modalEl.querySelector('.modal-title').innerHTML = '<i class="bi bi-pencil-square me-2"></i>إدارة إعادات الامتحان';
                    modalEl.querySelector('.modal-header').className = 'modal-header text-white';
                    modalEl.querySelector('.modal-header').style.backgroundColor = '#6366f1';
                    
                    document.getElementById('lost-card-content').innerHTML = content;
                    new bootstrap.Modal(modalEl).show();
                }
                return;
            }

            // --- 3. حذف سجل (بدل فاقد أو إعادة امتحان) ---
            const deleteBtn = target.closest('.delete-lost-card-btn, .delete-exam-retake-btn');
            if (deleteBtn) {
                const isLostCard = deleteBtn.classList.contains('delete-lost-card-btn');
                const studentId = deleteBtn.getAttribute('data-student-id');
                const recordId = isLostCard ? deleteBtn.getAttribute('data-lost-card-id') : deleteBtn.getAttribute('data-retake-id');
                const url = isLostCard ? `/students/${studentId}/lost-cards/${recordId}` : `/students/${studentId}/remove-exam-retake/${recordId}`;

                if (confirm(`هل أنت متأكد من حذف هذا السجل؟ سيتم تحديث رصيد الطالب تلقائياً.`)) {
                    const originalHTML = deleteBtn.innerHTML;
                    deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                    deleteBtn.disabled = true;

                    fetch(url, {
                        method: isLostCard ? 'DELETE' : 'DELETE',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            location.reload();
                        } else {
                            alert('❌ ' + data.message);
                            deleteBtn.innerHTML = originalHTML;
                            deleteBtn.disabled = false;
                        }
                    })
                    .catch(() => {
                        alert('❌ حدث خطأ في الاتصال');
                        deleteBtn.innerHTML = originalHTML;
                        deleteBtn.disabled = false;
                    });
                }
                return;
            }

            // --- 4. إضافة سجل جديد من داخل المودال ---
            const addBtn = target.closest('#modal-add-lost-card, #modal-add-exam-retake');
            if (addBtn) {
                const isLostCard = addBtn.id === 'modal-add-lost-card';
                const studentId = addBtn.getAttribute('data-student-id');
                const url = isLostCard ? `/students/${studentId}/add-lost-card` : `/students/${studentId}/add-exam-retake`;
                
                const originalHTML = addBtn.innerHTML;
                addBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري التنفيذ...';
                addBtn.disabled = true;

                fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({})
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        location.reload();
                    } else {
                        alert('❌ ' + data.message);
                        addBtn.innerHTML = originalHTML;
                        addBtn.disabled = false;
                    }
                })
                .catch(() => {
                    alert('❌ حدث خطأ في الاتصال');
                    addBtn.innerHTML = originalHTML;
                    addBtn.disabled = false;
                });
                return;
            }
        });
    });
</script>
@include('admin.partials.pagination')
</body>
</html>
