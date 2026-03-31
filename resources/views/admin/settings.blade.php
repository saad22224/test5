<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الاعدادات - لوحة تحكم Mazer</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
    
    <style>
        /* تحسينات التصميم */
        .card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-body.text-center i {
            color: #667eea;
        }
        
        /* تحسينات للجداول */
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .badge-status {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
        }
        
        /* تحسينات للمودالات */
        .modal-content {
            border-radius: 12px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        /* تخصيص الأقسام */
        .price-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .price-section h6 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #dee2e6;
        }
        
        /* تحسينات للأزرار */
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        /* تحسينات للـ Forms */
        .form-label {
            font-weight: 600;
            color: #495057;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* رسائل التنبيه */
        .alert-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }
    </style>
</head>

<body>
    <div id="app">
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

                        <li class="sidebar-item has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-bar-chart-fill"></i>
                                <span>احصائيات الفروع</span>
                            </a>
                            <ul class="submenu">
                                @foreach ($branches as $branch)
                                    <li class="submenu-item">
                                        <a href="/admin/branch-details?branch={{ $branch->id }}">{{ $branch->name }}</a>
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

                        <li class="sidebar-item">
                            <a href="/admin/student-statistics" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>إحصائيات الطلاب</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="/admin/activities" class='sidebar-link'>
                                <i class="iconly-boldDocument"></i>
                                <span>النشاطات</span>
                            </a>
                        </li>

                        <li class="sidebar-item active">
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
                <h3>الاعدادات</h3>
            </div>
            
            <div class="page-content">
                <!-- بطاقات الاختصارات -->
                <section class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="bi bi-plus-circle-fill" style="font-size: 3rem; color: #28a745;"></i>
                                        <h5 class="card-title mt-3">اضافه فرع جديد</h5>
                                        <p class="card-text">إضافة فرع جديد إلى النظام.</p>
                                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addBranchModal">اذهب</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="bi bi-pencil-square" style="font-size: 3rem; color: #ffc107;"></i>
                                        <h5 class="card-title mt-3">تعديل بيانات فرع</h5>
                                        <p class="card-text">تحديث معلومات الفروع الحالية.</p>
                                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#editBranchModal">اذهب</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="bi bi-collection-fill" style="font-size: 3rem; color: #17a2b8;"></i>
                                        <h5 class="card-title mt-3">اضافه دفعه جديده</h5>
                                        <p class="card-text">إضافة دفعة طلابية جديدة.</p>
                                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#addBatchModal">اذهب</button>
                                    </div>
                                </div>
                            </div>
                            <!-- أضف هذا الكارد بعد بطاقة "اضافه دفعه جديده" -->

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="bi bi-book-fill" style="font-size: 3rem; color: #9b59b6;"></i>
                                        <h5 class="card-title mt-3">إدارة الكورسات</h5>
                                        <p class="card-text">إضافة وتعديل الكورسات داخل الدفعات.</p>
                                        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#coursesManagementModal">اذهب</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- حالة الدفعات -->
                <section class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">حالة الدفعات</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-lg">
                                        <thead>
                                            <tr>
                                                <th><i class="bi bi-collection me-2"></i>اسم الدفعة</th>
                                                <th><i class="bi bi-building me-2"></i>الفرع</th>
                                                <th><i class="bi bi-toggle-on me-2"></i>الحالة</th>
                                                <th class="text-end"><i class="bi bi-gear me-2"></i>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($branches as $branch)
                                                @foreach ($branch->batches ?? [] as $batch)
                                                    <tr id="batch-row-{{ $batch->id }}">
                                                        <td class="batch-name">{{ $batch->name }}</td>
                                                        <td class="batch-branch-name">{{ $branch->name }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="form-check form-switch m-0">
                                                                <input class="form-check-input batch-status-toggle" 
                                                                       type="checkbox" 
                                                                       id="batch-status-{{ $batch->id }}" 
                                                                       data-batch-id="{{ $batch->id }}"
                                                                       {{ $batch->status == 'active' ? 'checked' : '' }}>
                                                                </div>
                                                                <span class="badge {{ $batch->status == 'active' ? 'bg-success' : 'bg-danger' }} ms-2" id="status-label-{{ $batch->id }}">
                                                                    {{ $batch->status == 'active' ? 'نشط' : 'غير نشط' }}
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <button class="btn btn-sm btn-outline-primary edit-batch-btn"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#editBatchModal"
                                                                    data-batch-id="{{ $batch->id }}"
                                                                    data-batch-name="{{ $batch->name }}"
                                                                    data-branch-id="{{ $batch->branch_id }}"
                                                                    data-annual-price="{{ $batch->annual_price }}"
                                                                    data-periodic-amount="{{ $batch->periodic_amount }}"
                                                                    data-reservation-fee="{{ $batch->reservation_fee ?? 0 }}"
                                                                    data-period-months="{{ $batch->period_months }}"
                                                                    data-certificate-price="{{ $batch->certificate_price ?? 0 }}"
                                                                    data-lost-card-price="{{ $batch->lost_card_price ?? 0 }}"
                                                                    data-exam-retake-price="{{ $batch->exam_retake_price ?? 0 }}"
                                                                    data-requirements-price="{{ $batch->requirements_price ?? 0 }}">
                                                                <i class="bi bi-pencil-square"></i> تعديل
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-danger delete-batch-btn" data-batch-id="{{ $batch->id }}">
                                                                <i class="bi bi-trash"></i> حذف
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center">لا توجد فروع.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

              
        <!-- ======================================== -->
        <!-- Modals -->
        <!-- ======================================== -->

        <!-- Modal إدارة الكورسات -->
        <div class="modal fade" id="coursesManagementModal" tabindex="-1" aria-labelledby="coursesManagementModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="coursesManagementModalLabel">إدارة الكورسات</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- اختيار الدفعة -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">اختر الدفعة</label>
                                <select id="coursesBatchSelect" class="form-select">
                                    <option value="">-- اختر الدفعة --</option>
                                    @foreach ($branches as $branch)
                                        @foreach ($branch->batches ?? [] as $batch)
                                            <option value="{{ $batch->id }}">{{ $batch->name }} - {{ $branch->name }}</option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-success w-100" id="addNewCourseBtn" disabled>
                                    <i class="bi bi-plus-circle"></i> إضافة كورس جديد
                                </button>
                            </div>
                        </div>

                        <!-- جدول الكورسات -->
                        <div id="coursesTableContainer" style="display: none;">
                            <div class="table-responsive">
                                <table class="table table-hover table-lg">
                                    <thead>
                                        <tr>
                                            <th>اسم الكورس</th>
                                            <th>السعر</th>
                                            <th>الحالة</th>
                                            <th>عدد الطلاب</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="coursesTableBody">
                                        <!-- سيتم ملؤها ديناميكياً -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- رسالة عدم وجود كورسات -->
                        <div id="noCoursesMessage" style="display: none;">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle"></i> لا توجد كورسات لهذه الدفعة
                            </div>
                        </div>

                        <!-- رسالة اختيار دفعة -->
                        <div id="selectBatchMessage">
                            <div class="alert alert-secondary text-center">
                                <i class="bi bi-arrow-up-circle"></i> الرجاء اختيار دفعة لعرض الكورسات
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal إضافة كورس -->
        <div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addCourseModalLabel">إضافة كورس جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="addCourseForm">
                        @csrf
                        <input type="hidden" name="batch_id" id="addCourseBatchId">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">اسم الكورس <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="addCourseName" class="form-control" placeholder="مثال: كورس البرمجة" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">السعر <span class="text-danger">*</span></label>
                                <input type="number" name="price" id="addCoursePrice" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                                <small class="text-muted">السعر الإضافي للطالب عند الاشتراك في هذا الكورس</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> إضافة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal تعديل كورس -->
        <div class="modal fade" id="editCourseModal" tabindex="-1" aria-labelledby="editCourseModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCourseModalLabel">تعديل الكورس</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editCourseForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="editCourseId">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">اسم الكورس <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="editCourseName" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">السعر <span class="text-danger">*</span></label>
                                <input type="number" name="price" id="editCoursePrice" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Message Modal -->
        <div class="modal fade" id="editMessageModal" tabindex="-1" aria-labelledby="editMessageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editMessageModalLabel">تعديل الرسالة</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="edit-message-form">
                            <input type="hidden" id="edit-message-index">
                            <div class="mb-3">
                                <label for="edit-message-title" class="form-label">عنوان الرسالة</label>
                                <input type="text" class="form-control" id="edit-message-title">
                            </div>
                            <div class="mb-3">
                                <label for="edit-message-content" class="form-label">محتوى الرسالة</label>
                                <textarea class="form-control" id="edit-message-content" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="edit-message-expiry" class="form-label">مدة صلاحية الرسالة</label>
                                <select class="form-select" id="edit-message-expiry">
                                    <option value="never">لا تتمسح تلقائياً</option>
                                    <option value="1_hour">ساعة واحدة</option>
                                    <option value="1_day">يوم واحد</option>
                                    <option value="1_week">أسبوع واحد</option>
                                    <option value="1_month">شهر واحد</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="button" class="btn btn-primary" id="save-message-changes">حفظ التغييرات</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Batch Modal -->
        <div class="modal fade" id="editBatchModal" tabindex="-1" aria-labelledby="editBatchModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editBatchModalLabel">تعديل بيانات الدفعة</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="edit-batch-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit-batch-id" name="id">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="edit-batch-name" class="form-label">اسم الدفعة</label>
                                        <input type="text" name="name" class="form-control" id="edit-batch-name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="edit-batch-branch" class="form-label">الفرع</label>
                                        <select name="branch_id" class="form-select" id="edit-batch-branch" required>
                                            <option value="" disabled>اختر الفرع</option>
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- قسم الأسعار الأساسية -->
                            <div class="price-section">
                                <h6>الأسعار الأساسية</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="edit-batch-annual-price" class="form-label">السعر السنوي</label>
                                            <input type="number" name="annual_price" class="form-control" id="edit-batch-annual-price" required min="0" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="edit-reservation-fee-batch" class="form-label">جدية الحجز</label>
                                            <input type="number" id="edit-reservation-fee-batch" name="reservation_fee" class="form-control" min="0" step="0.01" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="edit-requirements-price-batch" class="form-label">سعر المستلزمات</label>
                                            <input type="number" id="edit-requirements-price-batch" name="requirements_price" class="form-control" min="0" step="0.01">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- قسم الأسعار الإضافية -->
                            <div class="price-section">
                                <h6>الأسعار الإضافية</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="edit-certificate-price-batch" class="form-label">سعر الإفادة</label>
                                            <input type="number" id="edit-certificate-price-batch" name="certificate_price" class="form-control" min="0" step="0.01">
                                            <small class="text-muted">سعر إصدار الإفادة للطالب</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="edit-lost-card-price-batch" class="form-label">سعر بدل الفاقد</label>
                                            <input type="number" id="edit-lost-card-price-batch" name="lost_card_price" class="form-control" min="0" step="0.01">
                                            <small class="text-muted">سعر إصدار كارنية بدل فاقد</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="edit-exam-retake-price-batch" class="form-label">سعر إعادة الامتحان</label>
                                            <input type="number" id="edit-exam-retake-price-batch" name="exam_retake_price" class="form-control" min="0" step="0.01">
                                            <small class="text-muted">رسوم إعادة الامتحان للطالب</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- قسم الدفعات الدورية -->
                            <div class="price-section">
                                <h6>جدولة الدفعات الدورية (اختياري)</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="edit-installment-amount" class="form-label">مبلغ الدفعة الدورية</label>
                                            <input type="number" name="periodic_amount" class="form-control" id="edit-installment-amount" min="0" step="0.01">
                                            <small class="text-muted">المبلغ المطلوب دفعه بشكل دوري</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="edit-installment-interval" class="form-label">الفاصل الزمني (شهور)</label>
                                            <input type="number" name="period_months" class="form-control" id="edit-installment-interval" min="1" max="12">
                                            <small class="text-muted">عدد الشهور بين كل دفعة</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add Batch Modal -->
        <div class="modal fade" id="addBatchModal" tabindex="-1" aria-labelledby="addBatchModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addBatchModalLabel">إضافة دفعة جديدة</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.batches.store') }}" method="POST" id="add-batch-form">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="batch-name" class="form-label">اسم الدفعة</label>
                                        <input type="text" name="name" class="form-control" id="batch-name" placeholder="اسم الدفعة" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="batch-branch" class="form-label">الفرع</label>
                                        <select name="branch_id" class="form-select" id="batch-branch" required>
                                            <option value="" selected disabled>اختر الفرع</option>
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- قسم الأسعار الأساسية -->
                            <div class="price-section">
                                <h6>الأسعار الأساسية</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="batch-annual-price" class="form-label">السعر السنوي</label>
                                            <input type="number" name="annual_price" class="form-control" id="batch-annual-price" placeholder="السعر السنوي" required min="0" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="reservation-fee" class="form-label">جدية الحجز</label>
                                            <input type="number" name="reservation_fee" class="form-control" id="reservation-fee" placeholder="جدية الحجز" min="0" step="0.01" required>
                                            <small class="text-muted">المبلغ المطلوب كجدية حجز</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="requirements-price" class="form-label">سعر المستلزمات</label>
                                            <input type="number" name="requirements_price" class="form-control" id="requirements-price" placeholder="سعر المستلزمات" min="0" step="0.01">
                                            <small class="text-muted">سعر حزمة المستلزمات</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- قسم الأسعار الإضافية -->
                            <div class="price-section">
                                <h6>الأسعار الإضافية</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="certificate-price" class="form-label">سعر الإفادة</label>
                                            <input type="number" name="certificate_price" class="form-control" id="certificate-price" placeholder="سعر الإفادة" min="0" step="0.01">
                                            <small class="text-muted">سعر إصدار الإفادة للطالب</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="lost-card-price" class="form-label">سعر بدل الفاقد</label>
                                            <input type="number" name="lost_card_price" class="form-control" id="lost-card-price" placeholder="سعر بدل الفاقد" min="0" step="0.01">
                                            <small class="text-muted">سعر إصدار كارنية بدل فاقد</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="exam-retake-price-batch" class="form-label">سعر إعادة الامتحان</label>
                                            <input type="number" name="exam_retake_price" class="form-control" id="exam-retake-price-batch" placeholder="سعر الإعادة" min="0" step="0.01">
                                            <small class="text-muted">رسوم إعادة الامتحان للطالب</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- قسم الدفعات الدورية -->
                            <div class="price-section">
                                <h6>جدولة الدفعات الدورية (اختياري)</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="installment-amount" class="form-label">مبلغ الدفعة الدورية</label>
                                            <input type="number" name="periodic_amount" class="form-control" id="installment-amount" placeholder="المبلغ الدوري" min="0" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="installment-interval" class="form-label">الفاصل الزمني (شهور)</label>
                                            <input type="number" name="period_months" class="form-control" id="installment-interval" placeholder="عدد الشهور" min="1" max="12">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add Branch Modal -->
        <div class="modal fade" id="addBranchModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">إضافة فرع جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.branch.store') }}" method="POST" id="add-branch-form">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">اسم الفرع</label>
                                <input type="text" name="branch_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">اسم المدير</label>
                                <input type="text" name="manager_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">رقم الهاتف</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">كلمة المرور</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Branch Modal -->
        <div class="modal fade" id="editBranchModal" tabindex="-1" aria-labelledby="editBranchModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editBranchModalLabel">تعديل بيانات فرع</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- قائمة الفروع -->
                        <div id="branches-list-view">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>اسم الفرع</th>
                                            <th>المدير</th>
                                            <th class="text-end">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody id="branches-table-body">
                                        @foreach ($branches as $branch)
                                            <tr id="branch-row-{{ $branch->id }}">
                                                <td>{{ $branch->name }}</td>
                                                <td>{{ $branch->manager_name }}</td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-primary edit-branch-btn-select"
                                                            data-id="{{ $branch->id }}"
                                                            data-name="{{ $branch->name }}"
                                                            data-manager="{{ $branch->manager_name }}"
                                                            data-phone="{{ $branch->phone }}">
                                                        <i class="bi bi-pencil"></i> تعديل
                                                    </button>
                                                    <button class="btn btn-sm btn-danger delete-branch-btn"
                                                            data-id="{{ $branch->id }}">
                                                        <i class="bi bi-trash"></i> حذف
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- نموذج التعديل (مخفي افتراضياً) -->
                        <div id="branch-edit-view" class="d-none">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <h5 class="mb-0">تعديل بيانات الفرع</h5>
                                <button type="button" class="btn btn-secondary btn-sm" id="back-to-branches-list">
                                    <i class="bi bi-arrow-right"></i> عودة للقائمة
                                </button>
                            </div>

                            <form id="edit-branch-form" method="POST" 
                              data-base-action="{{ route('admin.branch.update', '__BRANCH_ID__') }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="edit-branch-id" name="branch_id">
                            
                            <div class="mb-3">
                                <label class="form-label">اسم الفرع</label>
                                <input type="text" id="edit-branch-name" name="branch_name" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">اسم المدير</label>
                                <input type="text" id="edit-manager-name" name="manager_name" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">رقم الهاتف</label>
                                <input type="text" id="edit-branch-phone" name="phone" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">كلمة المرور (اختياري)</label>
                                <input type="password" id="edit-branch-password" name="password" class="form-control">
                                <small class="text-muted">اتركه فارغاً إذا كنت لا تريد تغيير كلمة المرور</small>
                            </div>
                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    // ============================================
    // INITIALIZATION
    // ============================================
    let currentBatchId = null;
    let sentMessagesData = [];

    // Initialize Bootstrap Modals
    const coursesManagementModal = document.getElementById('coursesManagementModal') ? 
        new bootstrap.Modal(document.getElementById('coursesManagementModal')) : null;
    const addCourseModal = document.getElementById('addCourseModal') ? 
        new bootstrap.Modal(document.getElementById('addCourseModal')) : null;
    const editCourseModal = document.getElementById('editCourseModal') ? 
        new bootstrap.Modal(document.getElementById('editCourseModal')) : null;
    const editBatchModal = document.getElementById('editBatchModal') ? 
        new bootstrap.Modal(document.getElementById('editBatchModal')) : null;
    const editMessageModal = document.getElementById('editMessageModal') ? 
        new bootstrap.Modal(document.getElementById('editMessageModal')) : null;

    // ============================================
    // HELPER FUNCTIONS
    // ============================================
    
    function showAlert(message, type) {
        const alertId = 'alert-' + Date.now();
        const alertHtml = `
            <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3" 
                 style="z-index: 9999; min-width: 300px;" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}-fill me-2"></i>
                    <div>${message}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', alertHtml);
        
        setTimeout(() => {
            const alert = document.getElementById(alertId);
            if (alert) {
                alert.remove();
            }
        }, 5000);
    }

    // ============================================
    // COURSES MANAGEMENT
    // ============================================
    
    // Elements
    const coursesBatchSelect = document.getElementById('coursesBatchSelect');
    const addNewCourseBtn = document.getElementById('addNewCourseBtn');
    const addCourseForm = document.getElementById('addCourseForm');
    const editCourseForm = document.getElementById('editCourseForm');

    // 1. عند اختيار دفعة
    if (coursesBatchSelect) {
        coursesBatchSelect.addEventListener('change', function() {
            currentBatchId = this.value;
            console.log('Batch selected:', currentBatchId);
            
            if (addNewCourseBtn) {
                addNewCourseBtn.disabled = !currentBatchId;
            }
            
            if (currentBatchId) {
                loadCourses(currentBatchId);
            } else {
                toggleCourseSections('selectBatch');
            }
        });
    }

    // 2. زر إضافة كورس جديد
    if (addNewCourseBtn) {
        addNewCourseBtn.addEventListener('click', function() {
            console.log('Add course button clicked');
            
            if (!currentBatchId) {
                showAlert('يرجى اختيار دفعة أولاً', 'warning');
                return;
            }
            
            // تعبئة النموذج
            const batchIdInput = document.getElementById('addCourseBatchId');
            if (batchIdInput) {
                batchIdInput.value = currentBatchId;
            }
            
            // إعادة تعيين النموذج
            if (addCourseForm) {
                addCourseForm.reset();
            }
            
            // عرض المودال
            if (addCourseModal) {
                addCourseModal.show();
            }
        });
    }

    // 3. تحميل الكورسات
    function loadCourses(batchId) {
        console.log('Loading courses for batch:', batchId);
        
        fetch(`/admin/courses/batch/${batchId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                               document.querySelector('input[name="_token"]')?.value
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Courses data:', data);
            
            if (data && data.length > 0) {
                renderCoursesTable(data);
                toggleCourseSections('hasCourses');
            } else {
                toggleCourseSections('noCourses');
            }
        })
        .catch(error => {
            console.error('Error loading courses:', error);
            showAlert('حدث خطأ أثناء تحميل الكورسات', 'danger');
            toggleCourseSections('error');
        });
    }

    // 4. عرض الكورسات في الجدول
    function renderCoursesTable(courses) {
        const tbody = document.getElementById('coursesTableBody');
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        courses.forEach(course => {
            const row = `
                <tr>
                    <td><strong>${course.name}</strong></td>
                    <td>${parseFloat(course.price).toFixed(2)} جنيه</td>
                    <td>
                        <div class="form-check form-switch d-inline-block">
                            <input class="form-check-input course-status-toggle" type="checkbox" 
                                   data-course-id="${course.id}" ${course.is_active ? 'checked' : ''}>
                        </div>
                    </td>
                    <td>${course.students_count || 0} طالب</td>
                    <td>
                        <button class="btn btn-sm btn-warning edit-course-btn" 
                                data-course-id="${course.id}"
                                data-course-name="${course.name}"
                                data-course-price="${course.price}">
                            <i class="bi bi-pencil"></i> تعديل
                        </button>
                        <button class="btn btn-sm btn-danger delete-course-btn" 
                                data-course-id="${course.id}">
                            <i class="bi bi-trash"></i> حذف
                        </button>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
        
        attachCourseEventListeners();
    }

    // 5. التحكم في عرض أقسام الكورسات
    function toggleCourseSections(state) {
        const coursesTable = document.getElementById('coursesTableContainer');
        const noCoursesMsg = document.getElementById('noCoursesMessage');
        const selectBatchMsg = document.getElementById('selectBatchMessage');
        
        if (!coursesTable || !noCoursesMsg || !selectBatchMsg) return;
        
        coursesTable.style.display = 'none';
        noCoursesMsg.style.display = 'none';
        selectBatchMsg.style.display = 'none';
        
        switch(state) {
            case 'hasCourses':
                coursesTable.style.display = 'block';
                break;
            case 'noCourses':
                noCoursesMsg.style.display = 'block';
                break;
            case 'selectBatch':
            case 'error':
                selectBatchMsg.style.display = 'block';
                break;
        }
    }

    // 6. إضافة Event Listeners للكورسات
    function attachCourseEventListeners() {
        // تعديل كورس
        document.querySelectorAll('.edit-course-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const courseId = this.dataset.courseId;
                const courseName = this.dataset.courseName;
                const coursePrice = this.dataset.coursePrice;

                const editCourseId = document.getElementById('editCourseId');
                const editCourseName = document.getElementById('editCourseName');
                const editCoursePrice = document.getElementById('editCoursePrice');
                
                if (editCourseId) editCourseId.value = courseId;
                if (editCourseName) editCourseName.value = courseName;
                if (editCoursePrice) editCoursePrice.value = coursePrice;

                if (editCourseModal) {
                    editCourseModal.show();
                }
            });
        });

        // تفعيل/إيقاف كورس
        document.querySelectorAll('.course-status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const courseId = this.dataset.courseId;
                const isActive = this.checked;

                fetch(`/admin/courses/${courseId}/toggle-status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                       document.querySelector('input[name="_token"]')?.value,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ is_active: isActive })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                    } else {
                        this.checked = !isActive;
                        showAlert(data.message || 'حدث خطأ', 'danger');
                    }
                })
                .catch(error => {
                    this.checked = !isActive;
                    showAlert('حدث خطأ أثناء تغيير الحالة', 'danger');
                });
            });
        });

        // حذف كورس
        document.querySelectorAll('.delete-course-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const courseId = this.dataset.courseId;

                if (confirm('هل أنت متأكد من حذف هذا الكورس؟\nملحوظة: لا يمكن حذف كورس به طلاب مشتركين')) {
                    fetch(`/admin/courses/${courseId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                           document.querySelector('input[name="_token"]')?.value,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showAlert(data.message, 'success');
                            loadCourses(currentBatchId);
                        } else {
                            showAlert(data.message || 'حدث خطأ أثناء الحذف', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('حدث خطأ أثناء الحذف', 'danger');
                    });
                }
            });
        });
    }

    // 7. إضافة كورس جديد
    if (addCourseForm) {
        addCourseForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الإضافة...';

            fetch('/admin/courses', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                   document.querySelector('input[name="_token"]')?.value,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Add course response:', data);
                if (data.success) {
                    if (addCourseModal) addCourseModal.hide();
                    this.reset();
                    showAlert(data.message, 'success');
                    loadCourses(currentBatchId);
                } else {
                    showAlert(data.message || 'حدث خطأ أثناء الإضافة', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('حدث خطأ أثناء الإضافة', 'danger');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> إضافة';
            });
        });
    }

    // 8. تعديل كورس
    if (editCourseForm) {
        editCourseForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const courseId = document.getElementById('editCourseId').value;
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';

            fetch(`/admin/courses/${courseId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                   document.querySelector('input[name="_token"]')?.value,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (editCourseModal) editCourseModal.hide();
                    showAlert(data.message, 'success');
                    loadCourses(currentBatchId);
                } else {
                    showAlert(data.message || 'حدث خطأ أثناء التعديل', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('حدث خطأ أثناء التعديل', 'danger');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-save"></i> حفظ التعديلات';
            });
        });
    }

    // ============================================
    // BRANCH MANAGEMENT
    // ============================================

    // إضافة فرع
    const addBranchForm = document.getElementById('add-branch-form');
    if (addBranchForm) {
        addBranchForm.addEventListener('submit', function(e) {
            const branchName = this.querySelector('input[name="branch_name"]').value.trim();
            const managerName = this.querySelector('input[name="manager_name"]').value.trim();
            const phone = this.querySelector('input[name="phone"]').value.trim();
            const password = this.querySelector('input[name="password"]').value.trim();

            if (!branchName || !managerName || !phone || !password) {
                e.preventDefault();
                showAlert('يرجى ملء جميع الحقول المطلوبة!', 'warning');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                showAlert('كلمة المرور يجب أن تكون 6 أحرف على الأقل', 'warning');
                return false;
            }

            return true;
        });
    }

    // تعديل فرع
    const editBranchForm = document.getElementById('edit-branch-form');
    const branchesListView = document.getElementById('branches-list-view');
    const branchEditView = document.getElementById('branch-edit-view');
    const backToBranchesListBtn = document.getElementById('back-to-branches-list');
    
    // التعامل مع أزرار التعديل والحذف في القائمة
    document.addEventListener('click', function(e) {
        // زر التعديل
        if (e.target.classList.contains('edit-branch-btn-select') || e.target.closest('.edit-branch-btn-select')) {
            const btn = e.target.classList.contains('edit-branch-btn-select') ? e.target : e.target.closest('.edit-branch-btn-select');
            
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const manager = btn.dataset.manager;
            const phone = btn.dataset.phone;

            document.getElementById('edit-branch-id').value = id;
            document.getElementById('edit-branch-name').value = name;
            document.getElementById('edit-manager-name').value = manager;
            document.getElementById('edit-branch-phone').value = phone;
            document.getElementById('edit-branch-password').value = '';

            const baseAction = editBranchForm.getAttribute('data-base-action');
            editBranchForm.action = baseAction.replace('__BRANCH_ID__', id);

            branchesListView.classList.add('d-none');
            branchEditView.classList.remove('d-none');
        }
        
        // زر حذف الدفعة
        if (e.target.classList.contains('delete-batch-btn') || e.target.closest('.delete-batch-btn')) {
            const btn = e.target.classList.contains('delete-batch-btn') ? e.target : e.target.closest('.delete-batch-btn');
            const batchId = btn.dataset.batchId;
            
            if (confirm('هل أنت متأكد من حذف هذه الدفعة؟ سيتم حذف جميع الطلاب والبيانات المالية المرتبطة بها!')) {
                fetch(`/admin/batches/${batchId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                       document.querySelector('input[name="_token"]')?.value,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message || 'تم حذف الدفعة بنجاح', 'success');
                        const row = document.getElementById(`batch-row-${batchId}`);
                        if (row) row.remove();
                    } else {
                        showAlert(data.error || 'حدث خطأ أثناء الحذف', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('حدث خطأ في الاتصال', 'danger');
                });
            }
        }
        
        // زر الحذف
        if (e.target.classList.contains('delete-branch-btn') || e.target.closest('.delete-branch-btn')) {
            const btn = e.target.classList.contains('delete-branch-btn') ? e.target : e.target.closest('.delete-branch-btn');
            const id = btn.dataset.id;
            
            if (confirm('هل أنت متأكد من حذف هذا الفرع؟ سيتم حذف جميع البيانات المرتبطة به!')) {
                fetch(`/admin/branch/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                       document.querySelector('input[name="_token"]')?.value,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.success, 'success');
                        const row = document.getElementById(`branch-row-${id}`);
                        if (row) row.remove();
                    } else {
                        showAlert(data.error || 'حدث خطأ أثناء الحذف', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('حدث خطأ في الاتصال', 'danger');
                });
            }
        }
    });

    // زر العودة للقائمة
    if (backToBranchesListBtn) {
        backToBranchesListBtn.addEventListener('click', function() {
            branchEditView.classList.add('d-none');
            branchesListView.classList.remove('d-none');
        });
    }

    if (editBranchForm) {
        editBranchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const url = this.action;
            const submitBtn = this.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                   document.querySelector('input[name="_token"]')?.value,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.success, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else if (data.error) {
                    showAlert(data.error, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('حدث خطأ أثناء تحديث البيانات', 'danger');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'حفظ التغييرات';
            });
        });
    }

    // ============================================
    // BATCH MANAGEMENT
    // ============================================

    // إضافة دفعة
    const addBatchForm = document.getElementById('add-batch-form');
    if (addBatchForm) {
        addBatchForm.addEventListener('submit', function(e) {
            const batchName = document.getElementById('batch-name').value.trim();
            const selectedBranch = document.getElementById('batch-branch').value;
            const annualPrice = document.getElementById('batch-annual-price').value;
            const reservationFee = document.getElementById('reservation-fee').value;
            
            if (!batchName || !selectedBranch || !annualPrice || !reservationFee) {
                e.preventDefault();
                showAlert('يرجى ملء جميع الحقول المطلوبة!', 'warning');
                return false;
            }
            
            return true;
        });
    }

    // تعديل دفعة
    const editBatchForm = document.getElementById('edit-batch-form');
    if (editBatchModal) {
        document.getElementById('editBatchModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            document.getElementById('edit-batch-id').value = button.getAttribute('data-batch-id');
            document.getElementById('edit-batch-name').value = button.getAttribute('data-batch-name');
            document.getElementById('edit-batch-branch').value = button.getAttribute('data-branch-id');
            document.getElementById('edit-batch-annual-price').value = button.getAttribute('data-annual-price');
            document.getElementById('edit-reservation-fee-batch').value = button.getAttribute('data-reservation-fee');
            document.getElementById('edit-installment-amount').value = button.getAttribute('data-periodic-amount');
            document.getElementById('edit-installment-interval').value = button.getAttribute('data-period-months');
            
            // الأسعار الجديدة
            document.getElementById('edit-certificate-price-batch').value = button.getAttribute('data-certificate-price');
            document.getElementById('edit-lost-card-price-batch').value = button.getAttribute('data-lost-card-price');
            document.getElementById('edit-exam-retake-price-batch').value = button.getAttribute('data-exam-retake-price');
            document.getElementById('edit-requirements-price-batch').value = button.getAttribute('data-requirements-price');
        });
    }

    if (editBatchForm) {
        editBatchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const batchId = document.getElementById('edit-batch-id').value;
            const formData = new FormData(this);
            
            formData.append('_method', 'PUT');
            
            const url = `/admin/batches/${batchId}`;
            
            const submitButton = this.querySelector('button[type="submit"]');
            
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                   document.querySelector('input[name="_token"]')?.value,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || errorData.error || `HTTP error! status: ${response.status}`);
                    }).catch(() => {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const row = document.getElementById(`batch-row-${batchId}`);
                    if (row) {
                        row.querySelector('.batch-name').textContent = document.getElementById('edit-batch-name').value;
                        
                        const branchSelect = document.getElementById('edit-batch-branch');
                        const selectedBranch = branchSelect.options[branchSelect.selectedIndex].text;
                        row.querySelector('.batch-branch-name').textContent = selectedBranch;
                        
                        const editBtn = row.querySelector('.edit-batch-btn');
                        if (editBtn) {
                            editBtn.setAttribute('data-batch-name', document.getElementById('edit-batch-name').value);
                            editBtn.setAttribute('data-branch-id', 
                                document.getElementById('edit-batch-branch').value);
                            editBtn.setAttribute('data-annual-price', 
                                document.getElementById('edit-batch-annual-price').value);
                            editBtn.setAttribute('data-reservation-fee', 
                                document.getElementById('edit-reservation-fee-batch').value);
                            editBtn.setAttribute('data-requirements-price', 
                                document.getElementById('edit-requirements-price-batch').value || 0);
                            editBtn.setAttribute('data-certificate-price', 
                                document.getElementById('edit-certificate-price-batch').value || 0);
                            editBtn.setAttribute('data-lost-card-price', 
                                document.getElementById('edit-lost-card-price-batch').value || 0);
                            editBtn.setAttribute('data-exam-retake-price', 
                                document.getElementById('edit-exam-retake-price-batch').value || 0);
                        }
                    }
                    
                    showAlert(data.message || 'تم تحديث البيانات بنجاح', 'success');
                    if (editBatchModal) editBatchModal.hide();
                    
                } else {
                    showAlert(data.error || 'حدث خطأ غير متوقع', 'danger');
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                showAlert('حدث خطأ أثناء تحديث البيانات: ' + error.message, 'danger');
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.textContent = 'حفظ التغييرات';
            });
        });
    }

    // تبديل حالة الدفعة
    document.querySelectorAll('.batch-status-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const batchId = this.getAttribute('data-batch-id');
            const isActive = this.checked;
            const label = document.getElementById(`status-label-${batchId}`);
            
            fetch(`/admin/batches/${batchId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                                   document.querySelector('input[name="_token"]')?.value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: isActive ? 'active' : 'inactive'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    label.textContent = isActive ? 'نشط' : 'غير نشط';
                    label.className = `badge ms-2 ${isActive ? 'bg-success' : 'bg-danger'}`;
                    showAlert(data.message, 'success');
                } else {
                    this.checked = !isActive;
                    showAlert(data.error || 'حدث خطأ أثناء تغيير الحالة', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = !isActive;
                showAlert('حدث خطأ في الاتصال بالخادم', 'danger');
            });
        });
    });

    // ============================================
    // MESSAGES FUNCTIONALITY
    // ============================================

    const sentMessagesTableBody = document.getElementById('sent-messages-table-body');
    const sendMessageForm = document.getElementById('send-message-form');

    function populateMessagesTable() {
        if (!sentMessagesTableBody) return;
        
        sentMessagesTableBody.innerHTML = '';
        if (sentMessagesData.length === 0) {
            sentMessagesTableBody.innerHTML = '<tr><td colspan="5" class="text-center">لم يتم إرسال أي رسائل بعد.</td></tr>';
            return;
        }
        
        sentMessagesData.forEach((msg, index) => {
            const row = `<tr>
                <td>${msg.title}</td>
                <td>${msg.content.substring(0, 30)}...</td>
                <td>${msg.branches.join(', ')}</td>
                <td>${msg.expiryText}</td>
                <td>
                    <button class="btn btn-sm btn-warning edit-message-btn" data-index="${index}">تعديل</button>
                    <button class="btn btn-sm btn-danger delete-message-btn" data-index="${index}">حذف</button>
                </td>
            </tr>`;
            sentMessagesTableBody.innerHTML += row;
        });

        document.querySelectorAll('.edit-message-btn').forEach(button => {
            button.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const message = sentMessagesData[index];

                document.getElementById('edit-message-index').value = index;
                document.getElementById('edit-message-title').value = message.title;
                document.getElementById('edit-message-content').value = message.content;
                document.getElementById('edit-message-expiry').value = message.expiryValue;

                if (editMessageModal) {
                    editMessageModal.show();
                }
            });
        });

        document.querySelectorAll('.delete-message-btn').forEach(button => {
            button.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                if (confirm('هل أنت متأكد من رغبتك في حذف هذه الرسالة؟')) {
                    sentMessagesData.splice(index, 1);
                    populateMessagesTable();
                    showAlert('تم حذف الرسالة بنجاح', 'success');
                }
            });
        });
    }

    // تهيئة جدول الرسائل
    populateMessagesTable();

    // إرسال رسالة
    if (sendMessageForm) {
        sendMessageForm.addEventListener('submit', function (e) {
            e.preventDefault();
            
            const selectedBranches = [...document.querySelectorAll('.branch-checkbox:checked')]
                .map(cb => cb.dataset.name);
            const messageTitle = document.getElementById('message-title').value;
            const messageContent = document.getElementById('message-content').value;
            const expirySelect = document.getElementById('message-expiry');
            const expiryText = expirySelect.options[expirySelect.selectedIndex].text;
            const expiryValue = expirySelect.value;

            if (selectedBranches.length === 0 || !messageContent) {
                showAlert('يرجى اختيار فرع واحد على الأقل وكتابة محتوى الرسالة', 'warning');
                return;
            }

            const newMessage = {
                title: messageTitle || 'بدون عنوان',
                content: messageContent,
                branches: selectedBranches,
                expiryText: expiryText,
                expiryValue: expiryValue
            };
            
            sentMessagesData.unshift(newMessage);
            populateMessagesTable();
            
            showAlert(`تم إرسال الرسالة إلى ${selectedBranches.length} فرع`, 'success');
            document.querySelectorAll('.branch-checkbox:checked').forEach(cb => cb.checked = false);
            this.reset();
        });
    }

    // حفظ تعديلات الرسالة
    const saveMessageBtn = document.getElementById('save-message-changes');
    if (saveMessageBtn) {
        saveMessageBtn.addEventListener('click', function() {
            const index = document.getElementById('edit-message-index').value;
            const expirySelect = document.getElementById('edit-message-expiry');

            sentMessagesData[index].title = document.getElementById('edit-message-title').value;
            sentMessagesData[index].content = document.getElementById('edit-message-content').value;
            sentMessagesData[index].expiryValue = expirySelect.value;
            sentMessagesData[index].expiryText = expirySelect.options[expirySelect.selectedIndex].text;

            populateMessagesTable();
            if (editMessageModal) editMessageModal.hide();
            showAlert('تم تعديل الرسالة بنجاح', 'success');
        });
    }

    // Check All functionality
    const checkAll = document.getElementById('check-all');
    const branchCheckboxes = document.querySelectorAll('.branch-checkbox');
    
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            branchCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }

    // ============================================
    // INITIAL LOGS FOR DEBUGGING
    // ============================================
    console.log('Courses management initialized');
    console.log('addNewCourseBtn exists:', !!addNewCourseBtn);
    console.log('coursesBatchSelect exists:', !!coursesBatchSelect);
    console.log('currentBatchId:', currentBatchId);
});
    </script>
    </script>    
    @include('admin.partials.pagination')
</body>
</html>
