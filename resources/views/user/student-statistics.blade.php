<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إحصائيات الطلاب - لوحة تحكم Mazer</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
    
    <style>
        /* تحسينات لعرض المستلزمات */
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
        
        .requirements-amount {
            font-size: 0.85rem;
            font-weight: bold;
            margin-top: 3px;
            padding: 2px 8px;
            border-radius: 4px;
            background: rgba(0, 0, 0, 0.1);
            display: inline-block;
        }
        
        /* تحسينات للجدول */
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }
        
        /* تحسينات للبطاقة */
        .student-card-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .student-card-info .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }
        
        .student-card-info .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        /* أنيميشن للأزرار */
        .btn {
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* تنسيقات الكورسات */
        .course-item {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .course-item:hover {
            border-color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.2);
        }
        
        .course-item.selected {
            border-color: #28a745;
            background: #d4edda;
        }
        
        .course-checkbox {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .course-label {
            cursor: pointer;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .course-price {
            font-weight: bold;
            color: #28a745;
            margin-right: auto;
        }

        .courses-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .courses-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .courses-list::-webkit-scrollbar {
            width: 6px;
        }

        .courses-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .courses-list::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        .courses-list::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    /* 🆕 تنسيقات لبدل الفاقد */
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
    
    .lost-card-modal .card-item {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
        background: #f9f9f9;
        transition: all 0.3s ease;
    }
    
    .lost-card-modal .card-item:hover {
        background: #f0f0f0;
        border-color: #9c27b0;
    }
    
    .lost-card-modal .card-date {
        font-size: 0.85rem;
        color: #666;
    }
    
    .lost-card-modal .card-notes {
        font-size: 0.9rem;
        color: #555;
        margin-top: 5px;
    }
    
    /* زر إضافة بدل فاقد */
    .add-lost-card-btn {
        background: linear-gradient(135deg, #9c27b0 0%, #673ab7 100%) !important;
        border: none !important;
        transition: all 0.3s ease;
    }
    
    .add-lost-card-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(156, 39, 176, 0.4);
    }

    .student-photo {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 50%;
    }

    /* تحسينات للإفادة */
    .certificate-badge {
        transition: all 0.3s ease;
    }
    
    .certificate-badge:hover {
        transform: scale(1.1);
    }
    
    .certificate-received {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
    }
    
    .certificate-not-received {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%) !important;
    }
    
    </style>
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active" style="box-shadow: 0 0 15px rgba(0,0,0,0.1);">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="/user"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" style="width: 150px; height: auto;"></a>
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
                            <a href="/user" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>لوحة التحكم</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="/financial-info" class='sidebar-link'>
                                <i class="iconly-boldWallet"></i>
                                <span>معلومات مالية</span>
                            </a>
                        </li>

                        <li class="sidebar-item active">
                            <a href="/student-statistics" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>إحصائيات الطلاب</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="/monthly-statistics" class='sidebar-link'>
                                <i class="bi bi-calendar-date-fill"></i>
                                <span>احصائيات الشهر</span>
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
                <h3>إحصائيات الطلاب</h3>
            </div>

            <div class="page-content">
                <!-- فلترة حسب الدفعة -->
                <section class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="batch-filter" class="form-label">فلترة حسب الدفعة</label>
                                    <select id="batch-filter" class="form-select">
                                        <option value="">جميع الدفعات</option>
                                        @foreach($batches as $batch)
                                            @if($batch->status == 'active')
                                                <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- الإحصائيات -->
                <section class="row mb-4">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon purple">
                                                    <i class="iconly-boldUser"></i>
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
                                                <h6 class="text-muted font-semibold">الطلاب المنسحبين</h6>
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
                                                <h6 class="text-muted font-semibold">إجمالي التحصيل</h6>
                                                <h6 id="total-payments" class="font-extrabold mb-0">
                                                    {{ number_format($students->sum('paid_amount'), 2) }} ج.م
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- جدول الطلاب -->
                <section class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">قائمة الطلاب</h4>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">دفع اشتراك</button>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">إضافة طالب</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <input type="text" id="student-search" class="form-control mb-3" placeholder="ابحث عن طالب...">
                                <div class="table-responsive">
                                    <table class="table table-hover table-lg">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>الاسم</th>
                                                <th>الدفعة</th>
                                                <th>رقم الهاتف</th>
                                                <th>تاريخ الاشتراك</th>
                                                <th>المبلغ النهائي</th>
                                                <th>المبلغ المدفوع</th>
                                                <th>المبلغ المتبقي</th>
                                                <th>جدية الحجز</th>
                                                <th>الكورسات</th>
                                                <th>بدل فاقد</th>
                                                <th>إعادة امتحان</th>
                                                <th>المستلزمات</th>
                                                <th>الإفادة</th>
                                                <th>الحالة</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody id="students-table-body">
                                            <tr>
                                                <td colspan="15" class="text-center py-5">
                                                    <div class="spinner-border text-primary" role="status"></div>
                                                    <div class="mt-2 text-muted">جاري تحميل البيانات...</div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- 🆕 حاوية أزرار التنقل (Pagination) -->
                                <div id="pagination-container" class="mt-4 d-flex justify-content-center" dir="ltr"></div>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <!-- =========== Modals =========== -->

    <!-- Student Card Modal -->
    <div class="modal fade" id="studentCardModal" tabindex="-1" aria-labelledby="studentCardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentCardModalLabel">بطاقة الطالب</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="student-card-area">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 text-center">
                                            <img id="student-photo" class="img-fluid rounded-circle mb-3 shadow-sm"
                                                style="width: 200px; height: 200px; object-fit: cover;" 
                                                alt="صورة الطالب">
                                        </div>
                                        <div class="col-md-8">
                                            <h3 id="student-name" class="mb-3"></h3>
                                            <div class="row">
                                                <div class="col-md-6 mb-2">
                                                    <strong><i class="bi bi-telephone me-2"></i>رقم الهاتف:</strong>
                                                    <span id="student-phone" class="d-block"></span>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <strong><i class="bi bi-telephone-plus me-2"></i>رقم ولي الأمر:</strong>
                                                    <span id="student-parent-phone" class="d-block"></span>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <strong><i class="bi bi-calendar me-2"></i>تاريخ الاشتراك:</strong>
                                                    <span id="student-card-joinDate" class="d-block"></span>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <strong><i class="bi bi-people me-2"></i>الدفعة:</strong>
                                                    <span id="student-card-batch" class="d-block"></span>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <strong><i class="bi bi-credit-card me-2"></i>الرقم القومي:</strong>
                                                    <span id="student-national-id" class="d-block"></span>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <strong><i class="bi bi-info-circle me-2"></i>الحالة:</strong>
                                                    <span id="student-status" class="d-block"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <h5 class="mb-3"><i class="bi bi-wallet2 me-2"></i>المعلومات المالية</h5>
                                            <div class="list-group">
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>المبلغ الإجمالي:</span>
                                                    <strong id="student-total"></strong>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>المبلغ المدفوع:</span>
                                                    <strong id="student-paid" class="text-success"></strong>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>المبلغ المتبقي:</span>
                                                    <strong id="student-remaining" class="text-danger"></strong>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>جدية الحجز:</span>
                                                    <strong id="student-reservation-fee-card"></strong>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>إجمالي الكورسات:</span>
                                                    <strong id="student-courses-total"></strong>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>إجمالي بدل الفاقد:</span>
                                                    <strong id="student-lost-cards-total"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="mb-3"><i class="bi bi-list-check me-2"></i>التفاصيل الإضافية</h5>
                                            <div class="list-group">
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>المبلغ النهائي:</span>
                                                    <strong id="student-final-total-card" style="color: var(--success-color);"></strong>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>حالة المستلزمات:</span>
                                                    <span id="student-requirements-status"></span>
                                                </div>
                                                <div class="list-group-item d-flex justify-content-between">
                                                    <span>الإفادة:</span>
                                                    <span id="student-certificate-status"></span>
                                                </div>
                                                <div class="list-group-item">
                                                    <strong>الكورسات المسجلة:</strong>
                                                    <div id="student-courses-list" class="mt-2"></div>
                                                </div>
                                                <div class="list-group-item">
                                                    <strong>بدل الفاقد:</strong>
                                                    <div id="student-lost-cards-list" class="mt-2"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <div class="progress" style="height: 20px;">
                                            <div id="student-payment-progress" class="progress-bar" 
                                                 role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-2">
                                            <small id="student-payment-percentage"></small>
                                            <small>نسبة السداد</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <button id="download-card-btn" class="btn btn-success btn-lg">
                            <i class="bi bi-download me-2"></i>تحميل البطاقة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">دفع اشتراك طالب</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="payment-search-step">
                        <div class="mb-3">
                            <label for="payment-student-search" class="form-label">ابحث عن الطالب بالاسم أو رقم الهاتف</label>
                            <input type="text" class="form-control" id="payment-student-search"
                                   placeholder="...ابحث هنا">
                        </div>
                        <button id="payment-search-btn" class="btn btn-primary">بحث واستمرار</button>
                        <div id="payment-search-error" class="text-danger mt-2 d-none">لم يتم العثور على الطالب.</div>
                    </div>
                    <div id="payment-details-step" class="d-none">
                        <h5 id="payment-student-name"></h5>
                        <ul class="list-group list-group-flush mt-3">
                            <li class="list-group-item"><strong>المبلغ الإجمالي:</strong> <span id="payment-student-total"></span></li>
                            <li class="list-group-item"><strong>المبلغ المدفوع:</strong> <span id="payment-student-paid"></span></li>
                            <li class="list-group-item"><strong>المبلغ المتبقي:</strong> <span id="payment-student-remaining" class="text-danger fw-bold"></span></li>
                        </ul>
                        <div class="mt-3">
                            <label for="payment-amount" class="form-label">المبلغ المراد دفعه</label>
                            <input type="number" class="form-control" id="payment-amount" min="0" step="0.01">
                            <div id="payment-amount-error" class="text-danger mt-2 d-none"></div>
                        </div>
                        <div class="mt-4 d-flex justify-content-between">
                            <button id="payment-back-btn" class="btn btn-secondary">الرجوع للبحث</button>
                            <button id="payment-submit-btn" class="btn btn-success">إتمام الدفع</button>
                        </div>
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
                    <h5 class="modal-title" id="addStudentModalLabel">إضافة طالب جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="add-student-alert" class="alert alert-danger d-none"></div>
                    <form id="add-student-form" action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="branch_id" value="{{ $branch->id }}">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">الاسم <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="batch_id" class="form-label">الدفعة <span class="text-danger">*</span></label>
                                <select name="batch_id" id="batch_id" class="form-select" required>
                                    <option value="">-- اختر الدفعة --</option>
                                    @foreach($batches as $batch)
                                        @if($batch->status == 'active')
                                        <option value="{{ $batch->id }}" 
                                                data-price="{{ $batch->annual_price }}" 
                                                data-reservation-fee="{{ $batch->reservation_fee }}"
                                                data-requirements-price="{{ $batch->requirements_price ?? 0 }}"
                                                data-certificate-price="{{ $batch->certificate_price ?? 0 }}"
                                                data-lost-card-price="{{ $batch->lost_card_price ?? 0 }}">
                                            {{ $batch->name }}
                                        </option>
                                        @endif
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
                                <label for="total_amount" class="form-label">مبلغ الاشتراك الأساسي <span class="text-danger">*</span></label>
                                <input type="number" name="total_amount" id="total_amount" class="form-control" required readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="paid_amount" class="form-label">المبلغ المدفوع <span class="text-danger">*</span></label>
                                <input type="number" name="paid_amount" id="paid_amount" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">جدية الحجز</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="deposit_paid_status"
                                           id="deposit_paid" value="1">
                                    <label class="form-check-label" for="deposit_paid">
                                        دفع جدية الحجز
                                    </label>
                                </div>
                                <input type="hidden" name="deposit_amount" id="deposit_amount" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="نشط">نشط</option>
                                    <option value="منسحب">منسحب</option>
                                </select>
                            </div>
                        </div>

                        <!-- قسم الكورسات -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-book me-2"></i>الكورسات</h6>
                            </div>
                            <div class="card-body">
                                <div id="courses-container" class="courses-list">
                                    <p class="text-muted">سيتم تحميل الكورسات بعد اختيار الدفعة...</p>
                                </div>
                                <div id="courses-summary" class="mt-3 d-none">
                                    <div class="alert alert-info">
                                        <div class="d-flex justify-content-between">
                                            <span>عدد الكورسات المختارة:</span>
                                            <strong id="selected-courses-count">0</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <span>إجمالي سعر الكورسات:</span>
                                            <strong id="courses-total-price">0.00 ج.م</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- قسم المستلزمات والإفادة -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <!-- 🔧 إصلاح: إزالة name attribute لمنع إرسال القيمة تلقائياً، سنستخدم JavaScript فقط -->
                                    <input class="form-check-input" type="checkbox"
                                           id="add_requirements_paid" value="1">
                                    <label class="form-check-label" for="add_requirements_paid">
                                        دفع المستلزمات
                                    </label>
                                </div>
                                <input type="hidden" name="requirements_amount" id="add_requirements_amount" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="certificate" class="form-label">الإفادة</label>
                                <select name="certificate" id="certificate" class="form-select">
                                    <option value="لا">لم يستلم</option>
                                    <option value="استلم">استلم</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">صورة الطالب (اختياري)</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">حفظ الطالب</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editStudentModalLabel">تعديل بيانات الطالب</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-student-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- سيتم استخدام POST مع _method=PUT في الـ JS --}}
                        <input type="hidden" id="edit-student-id" name="student_id">
                        
                        <div class="text-center mb-4">
                            <img id="edit-student-photo" src="" class="student-photo" style="width: 100px; height: 100px;" alt="صورة الطالب">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-name" class="form-label">الاسم <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit-name" class="form-control" required disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-batch_id" class="form-label">الدفعة <span class="text-danger">*</span></label>
                                <select name="batch_id" id="edit-batch_id" class="form-select" required disabled>
                                    <option value="">اختر الدفعة</option>
                                    @foreach($batches as $batch)
                                        @if($batch->status == 'active')
                                        <option value="{{ $batch->id }}"
                                                data-price="{{ $batch->annual_price }}" 
                                                data-reservation-fee="{{ $batch->reservation_fee }}" 
                                                data-requirements-price="{{ $batch->requirements_price ?? 0 }}" 
                                                data-certificate-price="{{ $batch->certificate_price ?? 0 }}" 
                                                data-lost-card-price="{{ $batch->lost_card_price ?? 0 }}">
                                            {{ $batch->name }}
                                        </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="edit-phone" class="form-control" required disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-parent_phone" class="form-label">رقم ولي الأمر <span class="text-danger">*</span></label>
                                <input type="text" name="parent_phone" id="edit-parent_phone" class="form-control" required disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-national_id" class="form-label">الرقم القومي <span class="text-danger">*</span></label>
                                <input type="text" name="national_id" id="edit-national_id" class="form-control" required disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-subscription_date" class="form-label">تاريخ الاشتراك <span class="text-danger">*</span></label>
                                <input type="date" name="subscription_date" id="edit-subscription_date" class="form-control" required disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-total_amount" class="form-label">مبلغ الاشتراك الأساسي <span class="text-danger">*</span></label>
                                <input type="number" name="total_amount" id="edit-total_amount" class="form-control" required readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-paid_amount" class="form-label">المبلغ المدفوع <span class="text-danger">*</span></label>
                                <input type="number" name="paid_amount" id="edit-paid_amount" class="form-control" required disabled>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="deposit_paid_status" 
                                            id="edit-deposit_paid" value="1">
                                    <label class="form-check-label" for="edit-deposit_paid">
                                        دفع جدية الحجز
                                    </label>
                                </div>
                                <input type="hidden" name="deposit_amount" id="edit-deposit_amount" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="edit-status" class="form-label">الحالة <span class="text-danger">*</span></label>
                                <select name="status" id="edit-status" class="form-select" required disabled>
                                    <option value="نشط">نشط</option>
                                    <option value="منسحب">منسحب</option>
                                </select>
                            </div>
                        </div>

                        <!-- قسم الكورسات في التعديل -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="bi bi-book me-2"></i>الكورسات</h6>
                            </div>
                            <div class="card-body">
                                <div id="edit-courses-container" class="courses-list">
                                    <p class="text-muted">جاري تحميل الكورسات...</p>
                                </div>
                                <div id="edit-courses-summary" class="mt-3 d-none">
                                    <div class="alert alert-info">
                                        <div class="d-flex justify-content-between">
                                            <span>عدد الكورسات المختارة:</span>
                                            <strong id="edit-selected-courses-count">0</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <span>إجمالي سعر الكورسات:</span>
                                            <strong id="edit-courses-total-price">0.00 ج.م</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- قسم المستلزمات والإفادة في التعديل -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <!-- 🔧 إصلاح: إزالة name attribute لمنع إرسال القيمة تلقائياً، سنستخدم JavaScript فقط -->
                                    <input class="form-check-input" type="checkbox"
                                           id="edit-requirements_paid" value="1">
                                    <label class="form-check-label" for="edit-requirements_paid">
                                        دفع المستلزمات
                                    </label>
                                </div>
                                <input type="hidden" name="requirements_amount" id="edit-requirements_amount" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="edit-student-certificate" class="form-label">الإفادة</label>
                                <select name="certificate" id="edit-student-certificate" class="form-select">
                                    <option value="لا">لم يستلم</option>
                                    <option value="استلم">استلم</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit-image" class="form-label">تغيير صورة الطالب</label>
                            <input type="file" name="image" id="edit-image" class="form-control" accept="image/*" disabled>
                            <small class="text-muted">لا يمكن تغيير الصورة من هنا.</small>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Lost Card Modal -->
    <div class="modal fade" id="lostCardModal" tabindex="-1" aria-labelledby="lostCardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lostCardModalLabel">إدارة بدل فاقد الكرنيه</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="lost-card-student-info" class="mb-4 p-3 bg-light rounded">
                        <h5 id="lost-card-student-name" class="mb-2"></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>الدفعة:</strong> <span id="lost-card-batch-name"></span></p>
                                <p class="mb-1"><strong>رقم الهاتف:</strong> <span id="lost-card-student-phone"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>سعر البدل الفاقد:</strong> <span id="lost-card-price" class="fw-bold text-primary">0.00</span> ج.م</p>
                                <p class="mb-1"><strong>إجمالي التكلفة:</strong> <span id="total-lost-card-cost" class="fw-bold text-danger">0.00</span> ج.م</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mb-4">
                        <button class="btn btn-primary" id="show-add-lost-card-form">
                            <i class="bi bi-plus-circle me-2"></i>إضافة بدل فاقد جديد
                        </button>
                    </div>
                    
                    <div id="add-lost-card-form" class="d-none mb-4 p-3 border rounded bg-light">
                        <h6 class="mb-3"><i class="bi bi-card-image me-2"></i>إضافة بدل فاقد جديد</h6>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" id="cancel-lost-card-btn">إلغاء</button>
                            <button type="button" class="btn btn-success" id="submit-lost-card-btn">
                                <i class="bi bi-save me-2"></i>إضافة
                            </button>
                        </div>
                    </div>
                    
                    <div id="lost-cards-list">
                        <h6 class="mb-3"><i class="bi bi-clock-history me-2"></i>سجل بدل الفاقد</h6>
                        <div id="lost-cards-container">
                            <p class="text-muted text-center">لا توجد بدل فاقد مسجلة</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM fully loaded and parsed');
    
    // Initialize modals
    const studentCardModal = new bootstrap.Modal(document.getElementById('studentCardModal'));
    const editStudentModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
    const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    const addStudentModal = new bootstrap.Modal(document.getElementById('addStudentModal'));
    const lostCardModal = new bootstrap.Modal(document.getElementById('lostCardModal'));
    
    let students = [];
    let currentPage = 1;
    let currentSearch = '';
    let currentBatchFilter = '';
    let filteredStudents = [];
    let currentLostCardStudent = null;

    // ✅ دالة حساب المبالغ الموحدة
    function calculateStudentTotals(student) {
        const totalAmount = parseFloat(student.total_amount || 0);
        const reservationFee = student.batch ? parseFloat(student.batch.reservation_fee || 0) : 0;
        const courses = student.courses || [];
        const coursesTotal = courses.reduce((sum, c) => sum + parseFloat(c.price || 0), 0);
        
        const lostCards = student.lostCards || student.lost_cards || [];
        const lostCardsTotal = lostCards.reduce((sum, card) => sum + parseFloat(card.price || 0), 0);
        
        const retakes = student.examRetakes || student.exam_retakes || [];
        const retakesTotal = retakes.reduce((sum, r) => sum + parseFloat(r.price || 0), 0);
        
        const certificateAmount = parseFloat(student.certificate_amount || 0);
        
        // المبلغ الإجمالي النهائي = الاشتراك + جدية الحجز + الكورسات + بدل فاقد + إعادة امتحان + الإفادة
        const finalTotal = totalAmount + reservationFee + coursesTotal + lostCardsTotal + retakesTotal + certificateAmount;
        
        const paidAmount = parseFloat(student.paid_amount || 0);
        const remainingAmount = Math.max(0, finalTotal - paidAmount);
        
        return {
            totalAmount,
            reservationFee,
            coursesTotal,
            lostCardsTotal,
            retakesTotal,
            certificateAmount,
            finalTotal,
            paidAmount,
            remainingAmount
        };
    }

    // ✅ دالة فتح واتساب مع رسالة مخصصة
    function sendWhatsAppMessage(student, actionType, actionDetails = {}) {
        const date = new Date().toLocaleDateString('ar-EG');
        const totals = calculateStudentTotals(student);
        
        // القيم المعروضة (يمكن تجاوزها في حالة التعديل لعرض القيم الجديدة)
        const displayTotal = actionDetails.overrideTotal !== undefined ? actionDetails.overrideTotal : totals.finalTotal;
        const displayPaid = actionDetails.overridePaid !== undefined ? actionDetails.overridePaid : totals.paidAmount;
        const displayRemaining = actionDetails.overrideRemaining !== undefined ? actionDetails.overrideRemaining : totals.remainingAmount;
        
        let header = `*السلام عليكم ورحمة الله وبركاته*

عزيزي/عزيزتي *${student.name}*

`;
        let body = "";

        switch(actionType) {
            case 'newStudent':
                body = `🎉 *تم تسجيل اشتراك جديد بنجاح!*

*تفاصيل الاشتراك:*
▬▬▬▬▬▬▬▬▬▬▬▬
📅 تاريخ الاشتراك: ${date}
💰 مبلغ الاشتراك: *${totals.totalAmount} ج.م*
`;
                if (totals.reservationFee > 0) body += `🎫 جدية الحجز: *${totals.reservationFee} ج.م*\n`;
                if (totals.requirementsFee > 0) body += `📦 المستلزمات: *${totals.requirementsFee} ج.م*\n`;
                break;

            case 'payment':
                body = `💰 *تم استلام دفعة جديدة بنجاح!*

*تفاصيل الدفعة:*
▬▬▬▬▬▬▬▬▬▬▬▬
💵 المبلغ المدفوع: *${parseFloat(actionDetails.amount || 0).toFixed(2)} ج.م*
📅 التاريخ: ${date}
`;
                break;

            case 'lostCard':
                body = `🆔 *تم إضافة بدل فاقد الكرنيه*

*التفاصيل:*
▬▬▬▬▬▬▬▬▬▬▬▬
💳 رسوم البدل: *${parseFloat(actionDetails.price || 0).toFixed(2)} ج.م*
📅 التاريخ: ${date}
`;
                break;

            case 'requirements':
                body = `📦 *تم دفع رسوم المستلزمات*

*التفاصيل:*
▬▬▬▬▬▬▬▬▬▬▬▬
💰 المبلغ: *${parseFloat(actionDetails.price || 0).toFixed(2)} ج.م*
`;
                break;

            case 'deposit':
                body = `🎫 *تم دفع جدية الحجز*

*التفاصيل:*
▬▬▬▬▬▬▬▬▬▬▬▬
💰 المبلغ: *${parseFloat(actionDetails.price || 0).toFixed(2)} ج.م*
`;
                break;

            case 'course':
                body = `📚 *تم تسجيلك في كورس جديد!*

*تفاصيل الكورس:*
▬▬▬▬▬▬▬▬▬▬▬▬
📖 اسم الكورس: *${actionDetails.courseName || 'غير محدد'}*
💰 سعر الكورس: *${parseFloat(actionDetails.price || 0).toFixed(2)} ج.م*
⚠️ *ملاحظة:* سعر الكورس غير مضاف للمجموع النهائي (حساب منفصل).
`;
                break;
            
            case 'multiPayment':
                body = `💰 *تم تسجيل مدفوعات جديدة*

*التفاصيل:*
▬▬▬▬▬▬▬▬▬▬▬▬
`;
                if (actionDetails.payments) {
                    actionDetails.payments.forEach(p => {
                        body += `✅ تم دفع *${p.name}* بقيمة: *${p.price.toFixed(2)} ج.م*\n`;
                    });
                }
                break;
        }

        let footer = `
*الملخص المالي:*
▬▬▬▬▬▬▬▬▬▬▬▬
💵 المبلغ الإجمالي: *${displayTotal.toFixed(2)} ج.م*
✅ المبلغ المدفوع: *${displayPaid.toFixed(2)} ج.م*
⏳ المبلغ المتبقي: *${displayRemaining.toFixed(2)} ج.م*

_شكراً لثقتكم بنا_`;

        if (totals.coursesTotal > 0) {
            footer += `\n\n📚 *تم دفع كورسات:* ${totals.coursesTotal.toFixed(2)} ج.م`;
        }

        const message = header + body + footer;
        const phone = String(student.phone).replace(/^0/, '20');
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');
    }

    // ===============================
    // إحصائيات التحديث
    // ===============================
    function updateStatistics(studentsList) {
        const total = studentsList.length;
        const active = studentsList.filter(s => s.status === 'نشط').length;
        const withdrawn = studentsList.filter(s => s.status === 'منسحب').length;
        const totalPayments = studentsList.reduce((sum, s) => sum + parseFloat(s.paid_amount || 0), 0);
        
        document.getElementById('total-students').textContent = total;
        document.getElementById('active-students').textContent = active;
        document.getElementById('withdrawn-students').textContent = withdrawn;
        document.getElementById('total-payments').textContent = totalPayments.toFixed(2) + ' ج.م';
    }

    // ===============================
    // جلب البيانات عبر الخادم (API) والتنقل (Pagination)
    // ===============================
    async function fetchStudentsData(page = 1) {
        document.getElementById('students-table-body').innerHTML = '<tr><td colspan="16" class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">جاري تحميل البيانات عبر السيرفر...</div></td></tr>';
        
        try {
            const url = `/student-statistics/data?page=${page}&search=${encodeURIComponent(currentSearch)}&batch_id=${currentBatchFilter}`;
            const response = await fetch(url);
            const data = await response.json();
            
            students = data.students.data;
            filteredStudents = [...students]; // للتوافق مع باقي الجافاسكريبت
            currentPage = data.students.current_page;
            
            // تحديث الإحصائيات التي تأتي من الخادم
            document.getElementById('total-students').textContent = data.statistics.total;
            document.getElementById('active-students').textContent = data.statistics.active;
            document.getElementById('withdrawn-students').textContent = data.statistics.withdrawn;
            document.getElementById('total-payments').textContent = parseFloat(data.statistics.totalPayments).toFixed(2) + ' ج.م';
            
            populateStudentsTable(students);
            renderPagination(data.students);
        } catch (error) {
            console.error("Error fetching students:", error);
            document.getElementById('students-table-body').innerHTML = '<tr><td colspan="15" class="text-center text-danger py-5">حدث خطأ أثناء تحميل البيانات عبر الخادم</td></tr>';
        }
    }

    // ===============================
    // رسم أزرار التنقل (Pagination Links)
    // ===============================
    function renderPagination(paginationData) {
        const container = document.getElementById('pagination-container');
        if (paginationData.last_page <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '<ul class="pagination pagination-primary">';
        
        // زر السابق
        html += `<li class="page-item ${paginationData.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${paginationData.current_page - 1}"><i class="bi bi-chevron-left"></i></a>
                 </li>`;
                 
        let startPage = Math.max(1, paginationData.current_page - 2);
        let endPage = Math.min(paginationData.last_page, startPage + 4);
        if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);

        for (let i = startPage; i <= endPage; i++) {
            html += `<li class="page-item ${i === paginationData.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                     </li>`;
        }

        // زر التالي
        html += `<li class="page-item ${paginationData.current_page === paginationData.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${paginationData.current_page + 1}"><i class="bi bi-chevron-right"></i></a>
                 </li>`;
                 
        html += '</ul>';
        container.innerHTML = html;

        // إضافة أحداث التنقل
        container.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.closest('.page-item');
                if (!parent.classList.contains('disabled') && !parent.classList.contains('active')) {
                    const page = this.getAttribute('data-page');
                    fetchStudentsData(page);
                }
            });
        });
    }

    // ===============================
    // البحث والفلترة (تم التعديل ليستخدم API)
    // ===============================
    const batchFilter = document.getElementById('batch-filter');
    const studentSearch = document.getElementById('student-search');
    let searchTimeout;
    
    function triggerServerFilter() {
        if (batchFilter) currentBatchFilter = batchFilter.value;
        if (studentSearch) currentSearch = studentSearch.value.trim();
        fetchStudentsData(1);
    }
    
    if (batchFilter) {
        batchFilter.addEventListener('change', triggerServerFilter);
    }
    
    if (studentSearch) {
        studentSearch.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                triggerServerFilter();
            }, 500);
        });
    }

    // تحميل البيانات الأولية
    fetchStudentsData(1);

    // ===============================
    // تحديث جدول الطلاب
    // ===============================
    function populateStudentsTable(studentsList) {
        const tableBody = document.getElementById('students-table-body');
        
        if (!studentsList || studentsList.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="16" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3"></i>
                            لا يوجد طلاب مطابقون لمعايير البحث.
                        </div>
                    </td>
                </tr>`;
            return;
        }
        
        tableBody.innerHTML = studentsList.map(student => {
            const totals = calculateStudentTotals(student);
            const depositPaid = parseFloat(student.deposit_amount || 0) > 0;
            const lostCards = student.lostCards || student.lost_cards || [];
            const lostCardCount = lostCards.length;
            const retakes = student.examRetakes || student.exam_retakes || [];
            const examRetakeCount = retakes.length;
            
            const requirementsPaid = parseFloat(student.requirements_amount || 0) > 0;
            const isCertificateTaken = student.certificate_taken == 1 || student.certificate_taken == '1' || student.certificate_taken === true;
            const finalTotal = totals.finalTotal;
            const remainingAmount = totals.remainingAmount;
            const paidPercentage = finalTotal > 0 ? (totals.paidAmount / finalTotal) * 100 : 0;
            
            return `
                <tr data-student-id="${student.id}" data-batch-id="${student.batch_id}">
                    <td>
                        <img src="${student.image ? '/storage/' + student.image : '/assets/images/faces/default.jpg'}" 
                             class="student-photo" alt="${student.name}">
                    </td>
                    <td><strong class="text-dark">${student.name}</strong></td>
                    <td>${student.batch ? student.batch.name : 'غير محدد'}</td>
                    <td>${student.phone || ''}</td>
                    <td>${student.subscription_date ? student.subscription_date.substring(0, 10) : ''}</td>
                    <td>
                        <strong style="color: var(--bs-success);">
                            ${finalTotal.toFixed(2)} ج.م
                        </strong>
                    </td>
                    <td>
                        <span class="badge bg-light-success">
                            ${totals.paidAmount.toFixed(2)} ج.م
                        </span>
                        <div class="progress mt-1" style="height: 5px;">
                            <div class="progress-bar bg-success" 
                                 style="width: ${paidPercentage}%">
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge ${remainingAmount > 0 ? 'bg-danger' : 'bg-success'}">
                            ${remainingAmount.toFixed(2)} ج.م
                        </span>
                    </td>
                    <td>
                        <span class="badge ${depositPaid ? 'bg-info' : 'bg-secondary'}">
                            ${totals.reservationFee.toFixed(2)} ج.م
                        </span>
                    </td>
                    <td>
                        ${totals.coursesTotal > 0 ?
                            `<span class="badge bg-primary" title="إجمالي الكورسات">
                                ${totals.coursesTotal.toFixed(2)} ج.م
                            </span>` :
                            '<span class="text-muted">-</span>'
                        }
                    </td>
                    <td>
                        ${lostCardCount > 0 ? 
                            `<span class="badge lost-card-badge" 
                                  data-student-id="${student.id}"
                                  data-bs-toggle="modal" 
                                  data-bs-target="#lostCardModal"
                                  style="cursor:pointer;">
                                ${lostCardCount} مرات
                            </span>
                            <small class="text-muted d-block">${totals.lostCardsTotal.toFixed(2)} ج.م</small>` 
                            : 
                            '<span class="text-muted">-</span>'
                        }
                    </td>
                    <td>
                        ${examRetakeCount > 0 ? 
                            `<span class="badge exam-retake-badge" 
                                  data-student-id="${student.id}"
                                  style="background:#6366f1; cursor:pointer; color:white;">
                                ${examRetakeCount} مرات
                            </span>
                            <small class="text-muted d-block">${totals.retakesTotal.toFixed(2)} ج.م</small>` 
                            : 
                            '<span class="text-muted">-</span>'
                        }
                    </td>
                    <td>
                        <span class="badge requirements-badge ${requirementsPaid ? 'requirements-paid' : 'requirements-not-paid'}">
                            ${requirementsPaid ? 'دفع' : 'لم يدفع'}
                        </span>
                    </td>
                    <td>
                        <span class="badge ${isCertificateTaken ? 'bg-info' : 'bg-secondary'}">
                            ${isCertificateTaken ? 'استلم' : 'لم يستلم'}
                        </span>
                        ${isCertificateTaken && totals.certificateAmount > 0 ? 
                            `<small class="text-muted d-block">${totals.certificateAmount.toFixed(2)} ج.م</small>` : ''
                        }
                    </td>
                    <td>
                        <span class="badge ${student.status == 'نشط' ? 'bg-success' : 'bg-danger'}">
                            ${student.status}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-info view-card-btn" 
                                    data-student-id="${student.id}"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top"
                                    title="عرض البطاقة">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-warning edit-student-btn" 
                                    data-student-id="${student.id}"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top"
                                    title="تعديل">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-success payment-btn" 
                                    data-student-id="${student.id}"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top"
                                    title="دفع اشتراك">
                                <i class="bi bi-cash-coin"></i>
                            </button>
                            <button type="button" class="btn add-lost-card-btn text-white" 
                                    data-student-id="${student.id}"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top"
                                    title="إضافة بدل فاقد">
                                <i class="bi bi-card-image"></i>
                            </button>
                            <button type="button" class="btn add-exam-retake-btn text-white" 
                                    style="background:#6366f1;"
                                    data-student-id="${student.id}"
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top"
                                    title="إضافة إعادة امتحان">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
        }).join('');
        
        // Setup event delegation
        setupEventDelegation();
        initializeTooltips();
    }

    // ===============================
    // تهيئة أدوات التلميحات
    // ===============================
    function initializeTooltips() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // ===============================
    // Event Delegation Setup
    // ===============================
    function setupEventDelegation() {
        const tableBody = document.getElementById('students-table-body');
        
        if (!tableBody) return;
        
        // Remove old event listener if exists
        tableBody.removeEventListener('click', handleTableClick);
        
        // Add new event listener
        tableBody.addEventListener('click', handleTableClick);
    }

    // ===============================
    // Handle Table Click Events
    // ===============================
    function handleTableClick(event) {
        console.log('Table clicked:', event.target);
        
        // Check if a button was clicked
        const button = event.target.closest('button');
        if (button) {
            const studentId = button.getAttribute('data-student-id');
            if (!studentId) return;
            
            console.log('Button class:', button.className);
            console.log('Student ID:', studentId);
            
            if (button.classList.contains('view-card-btn')) {
                console.log('View card button clicked');
                event.preventDefault();
                event.stopPropagation();
                showStudentCard(studentId);
            } 
            else if (button.classList.contains('edit-student-btn')) {
                console.log('Edit button clicked');
                event.preventDefault();
                event.stopPropagation();
                editStudent(studentId);
            }
            else if (button.classList.contains('payment-btn')) {
                console.log('Payment button clicked');
                event.preventDefault();
                event.stopPropagation();
                startPaymentProcess(studentId);
            }
            else if (button.classList.contains('add-lost-card-btn')) {
                console.log('Add lost card button clicked');
                event.preventDefault();
                event.stopPropagation();
                showLostCardModal(studentId);
            }
            else if (button.classList.contains('add-exam-retake-btn')) {
                console.log('Add exam retake button clicked');
                event.preventDefault();
                event.stopPropagation();
                addExamRetake(studentId);
            }
        }
        
        // Check if a badge was clicked
        const lostBadge = event.target.closest('.lost-card-badge');
        if (lostBadge) {
            console.log('Lost card badge clicked');
            event.preventDefault();
            event.stopPropagation();
            const studentId = lostBadge.getAttribute('data-student-id');
            showLostCardModal(studentId);
            return;
        }

        const retakeBadge = event.target.closest('.exam-retake-badge');
        if (retakeBadge) {
            console.log('Exam retake badge clicked');
            event.preventDefault();
            event.stopPropagation();
            const studentId = retakeBadge.getAttribute('data-student-id');
            showExamRetakeModalFromBadge(studentId);
            return;
        }
    }

    // ===============================
    // إظهار بطاقة الطالب
    // ===============================
    function showStudentCard(studentId) {
        console.log('showStudentCard called with ID:', studentId);
        
        const student = students.find(s => s.id == studentId);
        if (!student) {
            console.error('Student not found:', studentId);
            alert('❌ الطالب غير موجود');
            return;
        }
        
        console.log('Found student:', student.name);
        
        const totals = calculateStudentTotals(student);
        const lostCards = student.lostCards || student.lost_cards || [];
        const paidPercentage = totals.finalTotal > 0 ? (totals.paidAmount / totals.finalTotal) * 100 : 0;
        const isCertificateTaken = student.certificate_taken == 1 || student.certificate_taken == '1' || student.certificate_taken === true;
        
        // تحديث الصورة
        const photoUrl = student.image ? '/storage/' + student.image : '/assets/images/faces/default.jpg';
        document.getElementById('student-photo').src = photoUrl;
        
        // تحديث المعلومات الأساسية
        document.getElementById('student-name').textContent = student.name;
        document.getElementById('student-phone').textContent = student.phone || 'غير متوفر';
        document.getElementById('student-parent-phone').textContent = student.parent_phone || 'غير متوفر';
        document.getElementById('student-card-joinDate').textContent = student.subscription_date ? student.subscription_date.substring(0, 10) : '';
        document.getElementById('student-card-batch').textContent = student.batch ? student.batch.name : 'غير محدد';
        document.getElementById('student-national-id').textContent = student.national_id || 'غير متوفر';
        document.getElementById('student-status').textContent = student.status;
        
        // تحديث المعلومات المالية
        document.getElementById('student-total').textContent = totals.finalTotal.toFixed(2) + ' ج.م';
        document.getElementById('student-paid').textContent = totals.paidAmount.toFixed(2) + ' ج.م';
        document.getElementById('student-remaining').textContent = totals.remainingAmount.toFixed(2) + ' ج.م';
        document.getElementById('student-reservation-fee-card').textContent = totals.reservationFee.toFixed(2) + ' ج.م';
        document.getElementById('student-courses-total').textContent = totals.coursesTotal.toFixed(2) + ' ج.م';
        document.getElementById('student-lost-cards-total').textContent = totals.lostCardsTotal.toFixed(2) + ' ج.م';
        document.getElementById('student-final-total-card').textContent = totals.finalTotal.toFixed(2) + ' ج.م';
        
        // تحديث حالة المستلزمات والإفادة
        const requirementsStatus = document.getElementById('student-requirements-status');
        requirementsStatus.innerHTML = parseFloat(student.requirements_amount || 0) > 0 ? 
            '<span class="badge requirements-paid">دفع</span>' : 
            '<span class="badge requirements-not-paid">لم يدفع</span>';
        
        const certificateStatus = document.getElementById('student-certificate-status');
        certificateStatus.innerHTML = isCertificateTaken ? 
            '<span class="badge bg-info">تم الاستلام</span>' : 
            '<span class="badge bg-secondary">لم يستلم</span>';
        
        // تحديث قائمة الكورسات
        const coursesList = document.getElementById('student-courses-list');
        if (student.courses && student.courses.length > 0) {
            coursesList.innerHTML = student.courses.map(course => 
                `<div class="mb-1">
                    <span class="badge bg-primary">${course.name} - ${parseFloat(course.price).toFixed(2)} ج.م</span>
                </div>`
            ).join('');
        } else {
            coursesList.innerHTML = '<span class="text-muted">لا يوجد كورسات</span>';
        }
        
        // تحديث قائمة بدل الفاقد
        const lostCardsList = document.getElementById('student-lost-cards-list');
        if (lostCards.length > 0) {
            lostCardsList.innerHTML = lostCards.map(card => 
                `<div class="mb-2 p-2 border rounded">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">${parseFloat(card.price || 0).toFixed(2)} ج.م</span>
                        <small class="text-muted">${new Date(card.created_at).toLocaleDateString('ar-SA')}</small>
                    </div>
                    ${card.notes ? `<div class="mt-1"><small>${card.notes}</small></div>` : ''}
                </div>`
            ).join('');
        } else {
            lostCardsList.innerHTML = '<span class="text-muted">لا يوجد بدل فاقد</span>';
        }
        
        // تحديث شريط التقدم
        const progressBar = document.getElementById('student-payment-progress');
        progressBar.style.width = `${paidPercentage}%`;
        progressBar.classList.remove('bg-success', 'bg-warning', 'bg-danger');
        progressBar.classList.add(paidPercentage >= 100 ? 'bg-success' : paidPercentage >= 50 ? 'bg-warning' : 'bg-danger');
        progressBar.textContent = `${paidPercentage.toFixed(1)}%`;
        document.getElementById('student-payment-percentage').textContent = `${paidPercentage.toFixed(1)}%`;
        
        studentCardModal.show();
    }

    // ===============================
    // تحميل الكورسات حسب الفرع
    // ===============================
    async function loadBranchCourses(branchId, containerId, isEdit = false, selectedCourseIds = [], disabledCourseIds = []) {
        const container = document.getElementById(containerId);
        
        if (!branchId) {
            container.innerHTML = '<p class="text-muted">اختر الدفعة أولاً</p>';
            return;
        }
        
        // Show loading
        container.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">جاري التحميل...</span>
                </div>
                <span class="ms-2">جاري تحميل الكورسات...</span>
            </div>
        `;
        
        try {
            const response = await fetch(`/get-branch-courses/${branchId}`);
            if (!response.ok) {
                throw new Error('فشل في تحميل الكورسات');
            }
            
            const result = await response.json();
            
            // Handle different response formats
            let coursesArray = [];
            if (Array.isArray(result)) {
                coursesArray = result;
            } else if (result && result.courses && Array.isArray(result.courses)) {
                coursesArray = result.courses;
            } else if (result && result.data && Array.isArray(result.data)) {
                coursesArray = result.data;
            }
            
            console.log('Courses loaded:', coursesArray);
            
            if (!coursesArray.length) {
                container.innerHTML = `
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        لا توجد كورسات متاحة لهذه الدفعة حالياً
                    </div>`;
                return;
            }
            
            let html = '<div class="courses-list">';
            
            coursesArray.forEach((course, index) => {
                const courseId = course.id;
                if (!courseId) return;
                const courseName = course.name || course.course_name || `كورس ${index + 1}`;
                const coursePrice = parseFloat(course.price || course.course_price || 0);
                const isChecked = selectedCourseIds.includes(courseId);
                const isDisabled = isEdit && disabledCourseIds.includes(courseId);
                
                html += `
                    <div class="course-item ${isChecked ? 'selected' : ''}">
                        <div class="form-check">
                            <input class="form-check-input course-checkbox" 
                                   type="checkbox" 
                                   value="${courseId}" 
                                   id="course-${containerId}-${courseId}"
                                   name="courses[]"
                                   data-price="${coursePrice}"
                                   ${isChecked ? 'checked' : ''}
                                   ${isDisabled ? 'disabled' : ''}>
                            <label class="form-check-label course-label" for="course-${containerId}-${courseId}">
                                <span class="course-name">${courseName}</span>
                                <span class="course-price">${coursePrice.toFixed(2)} ج.م</span>
                            </label>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            container.innerHTML = html;
            
            // Add events to checkboxes
            const checkboxes = container.querySelectorAll('.course-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const courseItem = this.closest('.course-item');
                    if (this.checked) {
                        courseItem.classList.add('selected');
                    } else {
                        courseItem.classList.remove('selected');
                    }
                    
                    // تحديث المبلغ المدفوع تلقائياً عند اختيار/إلغاء كورس
                    const price = parseFloat(this.dataset.price || 0);
                    const paidInput = document.getElementById(isEdit ? 'edit-paid_amount' : 'paid_amount');
                    if (paidInput) {
                        let currentPaid = parseFloat(paidInput.value || 0);
                        // إذا تم الاختيار نضيف السعر، وإذا تم الإلغاء نخصمه
                        paidInput.value = (this.checked ? currentPaid + price : Math.max(0, currentPaid - price)).toFixed(2);
                    }

                    updateCoursesTotal(isEdit);
                });
            });
            
            updateCoursesTotal(isEdit);
            
        } catch (error) {
            console.error('Error loading courses:', error);
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    حدث خطأ في تحميل الكورسات
                </div>`;
        }
    }

    // ===============================
    // تحديث إجمالي الكورسات
    // ===============================
    function updateCoursesTotal(isEdit = false) {
        const prefix = isEdit ? 'edit-' : '';
        const checkboxes = document.querySelectorAll(`#${prefix}courses-container .course-checkbox:checked`);
        
        let total = 0;
        checkboxes.forEach(cb => {
            total += parseFloat(cb.dataset.price || 0);
        });
        
        const summaryDiv = document.getElementById(`${prefix}courses-summary`);
        const countSpan = document.getElementById(`${prefix}selected-courses-count`);
        const priceSpan = document.getElementById(`${prefix}courses-total-price`);
        
        if (checkboxes.length > 0) {
            summaryDiv.classList.remove('d-none');
            countSpan.textContent = checkboxes.length;
            priceSpan.textContent = total.toFixed(2) + ' ج.م';
        } else {
            summaryDiv.classList.add('d-none');
        }
        
        // total_amount يظل مبلغ الاشتراك الأساسي للدفعة فقط (لا يتغير مع الكورسات)
    }

    // ===============================
    // إضافة طالب جديد
    // ===============================
    const addStudentForm = document.getElementById('add-student-form');
    const batchSelect = document.getElementById('batch_id');
    const totalAmountInput = document.getElementById('total_amount');
    
    if (batchSelect) {
        batchSelect.addEventListener('change', async function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const batchPrice = parseFloat(selectedOption.getAttribute('data-price') || 0);
                const reservationFee = parseFloat(selectedOption.getAttribute('data-reservation-fee') || 0);
                const requirementsPrice = parseFloat(selectedOption.getAttribute('data-requirements-price') || 0);
                
                // تحديث المبلغ الأساسي
                totalAmountInput.value = batchPrice.toFixed(2);
                
                // تحديث قيمة جدية الحجز والمبلغ المدفوع
                const depositCheckbox = document.getElementById('deposit_paid');
                const paidInput = document.getElementById('paid_amount');
                let currentPaid = parseFloat(paidInput.value || 0);
                
                if (depositCheckbox && depositCheckbox.checked) {
                    const oldReservationFee = parseFloat(document.getElementById('deposit_amount').value || 0);
                    document.getElementById('deposit_amount').value = reservationFee;
                    // تحديث المبلغ المدفوع: طرح القديم وإضافة الجديد
                    currentPaid = currentPaid - oldReservationFee + reservationFee;
                    paidInput.value = Math.max(0, currentPaid).toFixed(2);
                }
                
                // تحديث قيمة المستلزمات والمبلغ المدفوع
                const requirementsCheckbox = document.getElementById('add_requirements_paid');
                if (requirementsCheckbox && requirementsCheckbox.checked) {
                    const oldRequirementsPrice = parseFloat(document.getElementById('add_requirements_amount').value || 0);
                    document.getElementById('add_requirements_amount').value = requirementsPrice;
                    // تحديث المبلغ المدفوع: طرح القديم وإضافة الجديد
                    currentPaid = parseFloat(paidInput.value || 0);
                    currentPaid = currentPaid - oldRequirementsPrice + requirementsPrice;
                    paidInput.value = Math.max(0, currentPaid).toFixed(2);
                }
                
                // تحميل الكورسات
                const branchId = {{ $branch->id ?? 'null' }};
                if (branchId) {
                    await loadBranchCourses(branchId, 'courses-container', false);
                }
            }
        });
    }
    
    // تحديث المستلزمات عند التغيير
    const requirementsCheckbox = document.getElementById('add_requirements_paid');
    if (requirementsCheckbox) {
        requirementsCheckbox.addEventListener('change', function() {
            const paidInput = document.getElementById('paid_amount');
            if (!paidInput) return;
            
            let currentPaid = parseFloat(paidInput.value || 0);
            const selectedOption = batchSelect ? batchSelect.options[batchSelect.selectedIndex] : null;
            
            if (this.checked && batchSelect && batchSelect.value && selectedOption) {
                const requirementsPrice = parseFloat(selectedOption.getAttribute('data-requirements-price') || 0);
                document.getElementById('add_requirements_amount').value = requirementsPrice;
                // إضافة سعر المستلزمات إلى المبلغ المدفوع
                paidInput.value = (currentPaid + requirementsPrice).toFixed(2);
            } else {
                const oldRequirementsPrice = parseFloat(document.getElementById('add_requirements_amount').value || 0);
                document.getElementById('add_requirements_amount').value = 0;
                // طرح سعر المستلزمات من المبلغ المدفوع
                paidInput.value = Math.max(0, currentPaid - oldRequirementsPrice).toFixed(2);
            }
        });
    }
    
    // تحديث سعر الإفادة عند التغيير (إضافة)
    const certificateSelect = document.getElementById('certificate');
    if (certificateSelect) {
        certificateSelect.addEventListener('change', function() {
            const batchSelect = document.getElementById('batch_id');
            const paidInput = document.getElementById('paid_amount');
            
            if (batchSelect && batchSelect.value) {
                const selectedOption = batchSelect.options[batchSelect.selectedIndex];
                const certPrice = parseFloat(selectedOption.getAttribute('data-certificate-price') || 0);
                let currentPaid = parseFloat(paidInput.value || 0);
                
                if (this.value === 'استلم') {
                    paidInput.value = (currentPaid + certPrice).toFixed(2);
                } else {
                    paidInput.value = Math.max(0, currentPaid - certPrice).toFixed(2);
                }
            }
        });
    }

    // تحديث جدية الحجز عند التغيير
    const depositCheckbox = document.getElementById('deposit_paid');
    if (depositCheckbox) {
        depositCheckbox.addEventListener('change', function() {
            const paidInput = document.getElementById('paid_amount');
            if (!paidInput) return;
            
            let currentPaid = parseFloat(paidInput.value || 0);
            const selectedOption = batchSelect ? batchSelect.options[batchSelect.selectedIndex] : null;
            
            if (this.checked && batchSelect && batchSelect.value && selectedOption) {
                const reservationFee = parseFloat(selectedOption.getAttribute('data-reservation-fee') || 0);
                document.getElementById('deposit_amount').value = reservationFee;
                // إضافة جدية الحجز إلى المبلغ المدفوع
                paidInput.value = (currentPaid + reservationFee).toFixed(2);
            } else {
                const oldReservationFee = parseFloat(document.getElementById('deposit_amount').value || 0);
                document.getElementById('deposit_amount').value = 0;
                // طرح جدية الحجز من المبلغ المدفوع
                paidInput.value = Math.max(0, currentPaid - oldReservationFee).toFixed(2);
            }
        });
    }
    
    // إرسال نموذج إضافة طالب
   // 🔥 الحل النهائي لمشكلة إضافة الطالب

// ✅ استبدل كود إرسال نموذج إضافة الطالب بهذا:

if (addStudentForm) {
    addStudentForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);

        // ✅ الكورسات يتم إرسالها تلقائياً من الـ checkboxes
        // لأن الـ checkboxes لها name="courses[]" بالفعل
        // لا تفعل شيء هنا - FormData ستجمعهم تلقائياً!

        // ضبط قيم مربعات الاختيار بشكل صريح
        const depositChecked = document.getElementById('deposit_paid')?.checked;
        const requirementsChecked = document.getElementById('add_requirements_paid')?.checked;
        
        formData.set('deposit_paid_status', depositChecked ? 'paid' : 'not_paid');
        // التأكد من إرسال deposit_amount بشكل صحيح
        const depositAmount = document.getElementById('deposit_amount')?.value || '0';
        formData.set('deposit_amount', depositAmount);
        formData.set('requirements_paid_status', requirementsChecked ? '1' : '0');
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // إخفاء رسائل الخطأ السابقة
        const alertBox = document.getElementById('add-student-alert');
        if (alertBox) {
            alertBox.classList.add('d-none');
            alertBox.innerHTML = '';
        }

        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الحفظ...';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const textResponse = await response.text();
                console.error('❌ Server Response (not JSON):', textResponse);
                throw new Error("الخادم أرجع استجابة غير صالحة. راجع console للتفاصيل.");
            }

            const data = await response.json();
            
            if (response.ok && data.success) {
                // إرسال رسالة واتساب
                try {
                    const name = document.getElementById('name').value;
                    const phone = document.getElementById('phone').value;
                    const paidAmount = parseFloat(document.getElementById('paid_amount').value || 0);
                    const totalAmount = parseFloat(document.getElementById('total_amount').value || 0);
                    const depositAmount = parseFloat(document.getElementById('deposit_amount').value || 0);
                    const requirementsAmount = parseFloat(document.getElementById('add_requirements_amount').value || 0);

                    // جمع الكورسات المختارة للعرض
                    const selectedCourses = [];
                    document.querySelectorAll('#courses-container .course-checkbox:checked').forEach(cb => {
                         selectedCourses.push({ price: parseFloat(cb.dataset.price || 0) });
                    });

                    const newStudent = {
                        name: name,
                        phone: phone,
                        total_amount: totalAmount + requirementsAmount, // إضافة المستلزمات للمجموع ليتوافق مع هيكل الداتابيز
                        deposit_amount: depositAmount,
                        requirements_amount: requirementsAmount,
                        paid_amount: paidAmount,
                        courses: selectedCourses
                    };
                    
                    sendWhatsAppMessage(newStudent, 'newStudent');
                } catch (e) { console.error('WhatsApp Error:', e); }

                alert('✅ تم إضافة الطالب بنجاح');
                addStudentModal.hide();
                location.reload();
            } else {
                let errorMsg = data.message || 'حدث خطأ';
                
                if (data.errors) {
                    if (alertBox) {
                        let errorHtml = '<strong>⚠️ يرجى التحقق من البيانات التالية:</strong><ul class="mb-0 mt-2">';
                        Object.values(data.errors).flat().forEach(err => {
                            errorHtml += `<li>${err}</li>`;
                        });
                        errorHtml += '</ul>';
                        alertBox.innerHTML = errorHtml;
                        alertBox.classList.remove('d-none');
                        document.querySelector('#addStudentModal .modal-body').scrollTop = 0;
                        return;
                    }
                    
                    errorMsg = 'يرجى التحقق من البيانات:\n';
                    Object.values(data.errors).flat().forEach(err => {
                        errorMsg += `- ${err}\n`;
                    });
                }
                throw new Error(errorMsg);
            }
        } catch (error) {
            console.error('❌ Error:', error);
            alert('❌ ' + error.message);
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

    // ===============================
    // تعديل طالب
    // ===============================
    async function editStudent(studentId) {
        console.log('editStudent called with ID:', studentId);
        
        const student = students.find(s => s.id == studentId);
        if (!student) {
            console.error('Student not found:', studentId);
            alert('❌ الطالب غير موجود');
            return;
        }
        
        console.log('Editing student:', student.name);
        
        // تعبئة البيانات الأساسية
        document.getElementById('edit-student-id').value = student.id;
        document.getElementById('edit-name').value = student.name;
        document.getElementById('edit-batch_id').value = student.batch_id;
        document.getElementById('edit-phone').value = student.phone || '';
        document.getElementById('edit-parent_phone').value = student.parent_phone || '';
        document.getElementById('edit-national_id').value = student.national_id || '';
        
        const formattedDate = student.subscription_date ? student.subscription_date.substring(0, 10) : '';
        document.getElementById('edit-subscription_date').value = formattedDate;
        
        document.getElementById('edit-total_amount').value = parseFloat(student.total_amount || 0).toFixed(2);
        document.getElementById('edit-paid_amount').value = parseFloat(student.paid_amount || 0).toFixed(2);
        document.getElementById('edit-status').value = student.status;
        
        // تحديث الصورة
        const photoUrl = student.image ? '/storage/' + student.image : '/assets/images/faces/default.jpg';
        document.getElementById('edit-student-photo').src = photoUrl;
        
        // تحديث جدية الحجز
        const depositCheckbox = document.getElementById('edit-deposit_paid');
        const depositPaid = parseFloat(student.deposit_amount || 0) > 0;
        depositCheckbox.checked = depositPaid;
        depositCheckbox.disabled = depositPaid; // قفل الخيار إذا تم دفعه
        document.getElementById('edit-deposit_amount').value = depositPaid ? student.deposit_amount : 0;
        
        // تحديث المستلزمات
        const requirementsCheckbox = document.getElementById('edit-requirements_paid');
        const requirementsPaid = parseFloat(student.requirements_amount || 0) > 0;
        requirementsCheckbox.checked = requirementsPaid;
        requirementsCheckbox.disabled = false; // يظل الزر نشطاً دائماً
        document.getElementById('edit-requirements_amount').value = requirementsPaid ? student.requirements_amount : 0;
        
        // تحديث الإفادة
        const certificateSelect = document.getElementById('edit-student-certificate');
        const isCertificateTaken = student.certificate_taken == 1 || student.certificate_taken == '1' || student.certificate_taken === true;
        certificateSelect.value = isCertificateTaken ? 'استلم' : 'لا';
        certificateSelect.disabled = isCertificateTaken;
        
        // تحميل الكورسات
        const batchSelect = document.getElementById('edit-batch_id');
        if (batchSelect && student.batch_id) {
            batchSelect.value = student.batch_id;
            
            // تحميل الكورسات الحالية
            const selectedCourseIds = student.courses ? student.courses.map(c => c.id) : [];
            
            // استخدام branch_id المباشر
            const branchId = {{ $branch->id ?? 'null' }};
            if (branchId) {
                await loadBranchCourses(branchId, 'edit-courses-container', true, selectedCourseIds, selectedCourseIds);
            }
        }
        
        editStudentModal.show();
    }
    
    // تحديث سعر الإفادة عند التغيير (تعديل)
    const editCertificateSelect = document.getElementById('edit-student-certificate');
    if (editCertificateSelect) {
        editCertificateSelect.addEventListener('change', function() {
            const batchSelect = document.getElementById('edit-batch_id');
            const paidInput = document.getElementById('edit-paid_amount');
            
            if (batchSelect && batchSelect.value) {
                const selectedOption = batchSelect.options[batchSelect.selectedIndex];
                const certPrice = parseFloat(selectedOption.getAttribute('data-certificate-price') || 0);
                let currentPaid = parseFloat(paidInput.value || 0);
                
                if (this.value === 'استلم') {
                    paidInput.value = (currentPaid + certPrice).toFixed(2);
                } else {
                    paidInput.value = Math.max(0, currentPaid - certPrice).toFixed(2);
                }
            }
        });
    }
    
    // تحديث جدية الحجز عند التغيير (تعديل)
    const editDepositCheckbox = document.getElementById('edit-deposit_paid');
    if (editDepositCheckbox) {
        editDepositCheckbox.addEventListener('change', function() {
            // لا نفعل شيء إذا كان معطلاً (أي تم دفعه مسبقاً)
            if (this.disabled) return;
            
            const paidInput = document.getElementById('edit-paid_amount');
            const batchSelect = document.getElementById('edit-batch_id');
            if (!paidInput || !batchSelect || !batchSelect.value) return;
            
            let currentPaid = parseFloat(paidInput.value || 0);
            const selectedOption = batchSelect.options[batchSelect.selectedIndex];
            const reservationFee = parseFloat(selectedOption.getAttribute('data-reservation-fee') || 0);
            
            if (this.checked) {
                document.getElementById('edit-deposit_amount').value = reservationFee;
                // إضافة جدية الحجز إلى المبلغ المدفوع
                paidInput.value = (currentPaid + reservationFee).toFixed(2);
            } else {
                const oldReservationFee = parseFloat(document.getElementById('edit-deposit_amount').value || 0);
                document.getElementById('edit-deposit_amount').value = 0;
                // طرح جدية الحجز من المبلغ المدفوع
                paidInput.value = Math.max(0, currentPaid - oldReservationFee).toFixed(2);
            }
        });
    }
    
    // تحديث المستلزمات عند التغيير (تعديل)
    const editRequirementsCheckbox = document.getElementById('edit-requirements_paid');
    if (editRequirementsCheckbox) {
        editRequirementsCheckbox.addEventListener('change', function() {
            // لا نفعل شيء إذا كان معطلاً (أي تم دفعه مسبقاً)
            if (this.disabled) return;
            
            const paidInput = document.getElementById('edit-paid_amount');
            const batchSelect = document.getElementById('edit-batch_id');
            if (!paidInput || !batchSelect || !batchSelect.value) return;
            
            let currentPaid = parseFloat(paidInput.value || 0);
            const selectedOption = batchSelect.options[batchSelect.selectedIndex];
            const requirementsPrice = parseFloat(selectedOption.getAttribute('data-requirements-price') || 0);
            
            if (this.checked) {
                document.getElementById('edit-requirements_amount').value = requirementsPrice;
                // إضافة سعر المستلزمات إلى المبلغ المدفوع
                paidInput.value = (currentPaid + requirementsPrice).toFixed(2);
            } else {
                const oldRequirementsPrice = parseFloat(document.getElementById('edit-requirements_amount').value || 0);
                document.getElementById('edit-requirements_amount').value = 0;
                // طرح سعر المستلزمات من المبلغ المدفوع
                paidInput.value = Math.max(0, currentPaid - oldRequirementsPrice).toFixed(2);
            }
        });
    }

    // تحديث المبلغ عند تغيير الدفعة في التعديل
    const editBatchSelect = document.getElementById('edit-batch_id');
    if (editBatchSelect) {
        editBatchSelect.addEventListener('change', async function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const batchPrice = parseFloat(selectedOption.getAttribute('data-price') || 0);
                document.getElementById('edit-total_amount').value = batchPrice.toFixed(2);
                
                // استخدام branch_id المباشر
                const branchId = {{ $branch->id ?? 'null' }};
                if (branchId) {
                    await loadBranchCourses(branchId, 'edit-courses-container', true);
                }
            }
        });
    }
    
    // إرسال نموذج التعديل
    const editForm = document.getElementById('edit-student-form');
    if (editForm) {
        editForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('edit-student-id').value;
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // 🟢 تجميع المدفوعات الجديدة لإرسال الرسالة
            const student = students.find(s => s.id == studentId);
            const newPayments = [];
            let addedAmount = 0;

            if (student) {
                // 1. المستلزمات
                const reqCheckbox = document.getElementById('edit-requirements_paid');
                if (reqCheckbox.checked && !reqCheckbox.disabled) {
                    const price = parseFloat(document.getElementById('edit-requirements_amount').value || 0);
                    newPayments.push({ name: 'المستلزمات', price: price });
                    addedAmount += price;
                }
                
                // 2. جدية الحجز
                const depCheckbox = document.getElementById('edit-deposit_paid');
                if (depCheckbox.checked && !depCheckbox.disabled) {
                    const price = parseFloat(document.getElementById('edit-deposit_amount').value || 0);
                    newPayments.push({ name: 'جدية الحجز', price: price });
                    addedAmount += price;
                }

                // 3. الإفادة
                const certSelect = document.getElementById('edit-student-certificate');
                if (certSelect.value === 'استلم' && !certSelect.disabled) {
                    const batchSelect = document.getElementById('edit-batch_id');
                    const selectedOption = batchSelect.options[batchSelect.selectedIndex];
                    const price = parseFloat(selectedOption.getAttribute('data-certificate-price') || 0);
                    newPayments.push({ name: 'الإفادة', price: price });
                    addedAmount += price;
                }

                // 4. الكورسات
                const courseCheckboxes = document.querySelectorAll('#edit-courses-container .course-checkbox');
                courseCheckboxes.forEach(cb => {
                    if (cb.checked && !cb.disabled) {
                        const name = cb.closest('.course-item').querySelector('.course-name').textContent;
                        const price = parseFloat(cb.dataset.price || 0);
                        newPayments.push({ name: name, price: price });
                        addedAmount += price;
                    }
                });
            }

            // العثور على جميع العناصر المعطلة داخل النموذج
            const disabledElements = Array.from(this.querySelectorAll('[disabled]'));
            
            try {
                // تمكينها مؤقتًا لتضمينها في الإرسال
                disabledElements.forEach(el => { if(el.id !== 'edit-image') el.disabled = false; });

                const formData = new FormData(this);
                formData.append('_method', 'PUT');

                // ضمان إرسال قيم مربعات الاختيار بشكل صحيح (paid/not_paid) حتى لو كانت معطلة
                const depositChecked = document.getElementById('edit-deposit_paid').checked;
                const batchSelect = document.getElementById('edit-batch_id');
                const selectedOption = batchSelect.options[batchSelect.selectedIndex];
                const reservationFee = parseFloat(selectedOption.getAttribute('data-reservation-fee') || 0);
                
                formData.set('deposit_paid_status', depositChecked ? 'paid' : 'not_paid');
                if (depositChecked && reservationFee > 0) {
                    formData.set('deposit_amount', reservationFee);
                } else {
                    formData.set('deposit_amount', '0');
                }
                formData.set('requirements_paid_status', document.getElementById('edit-requirements_paid').checked ? '1' : '0');

                // لا نرسل الصورة إذا لم يتم اختيار ملف جديد
                const imageInput = document.getElementById('edit-image');
                if (imageInput && imageInput.files.length === 0) {
                    formData.delete('image');
                }

                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الحفظ...';
                submitBtn.disabled = true;

                const response = await fetch(`/students/${studentId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // 🟢 إرسال رسالة واتساب إذا كان هناك مدفوعات جديدة
                    if (newPayments.length > 0 && student) {
                        const totals = calculateStudentTotals(student);
                        const messageData = {
                            payments: newPayments,
                            overrideTotal: totals.finalTotal + addedAmount,
                            overridePaid: totals.paidAmount + addedAmount,
                            overrideRemaining: totals.remainingAmount // المتبقي لا يتأثر
                        };
                        sendWhatsAppMessage(student, 'multiPayment', messageData);
                    }

                    alert('✅ تم تحديث بيانات الطالب بنجاح');
                    editStudentModal.hide();
                    location.reload();
                } else {
                    let errorMsg = data.message || 'حدث خطأ';
                    if (data.errors) {
                        errorMsg += '\n' + Object.values(data.errors).flat().join('\n');
                    }
                    alert('❌ ' + errorMsg);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('❌ حدث خطأ في الاتصال بالخادم');
            } finally {
                // إعادة تعطيل العناصر
                disabledElements.forEach(el => el.disabled = true);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    // ===============================
    // نظام الدفع الكامل
    // ===============================
    const paymentSearchStep = document.getElementById('payment-search-step');
    const paymentDetailsStep = document.getElementById('payment-details-step');
    const paymentSearchInput = document.getElementById('payment-student-search');
    const paymentSearchBtn = document.getElementById('payment-search-btn');
    const paymentSearchError = document.getElementById('payment-search-error');
    const paymentBackBtn = document.getElementById('payment-back-btn');
    const paymentSubmitBtn = document.getElementById('payment-submit-btn');
    const paymentAmountInput = document.getElementById('payment-amount');
    const paymentAmountError = document.getElementById('payment-amount-error');

    let currentStudentForPayment = null;
    let isPaymentProcessing = false;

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

    if (paymentSearchBtn) {
        paymentSearchBtn.addEventListener('click', function() {
            const searchTerm = paymentSearchInput.value.toLowerCase().trim();
            if (!searchTerm) return;

            const foundStudent = students.find(s => 
                s.name.toLowerCase().includes(searchTerm) || 
                s.phone.includes(searchTerm)
            );

            if (foundStudent) {
                currentStudentForPayment = foundStudent;
                
                const totals = calculateStudentTotals(foundStudent);
                const finalTotal = totals.finalTotal;
                const alreadyPaid = totals.paidAmount;
                const remainingAmount = totals.remainingAmount;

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
    }

    if (paymentBackBtn) {
        paymentBackBtn.addEventListener('click', () => showPaymentStep('search'));
    }

    if (paymentSubmitBtn) {
        paymentSubmitBtn.addEventListener('click', function() {
            if (isPaymentProcessing) return;

            const totals = calculateStudentTotals(currentStudentForPayment);
            const finalTotal = totals.finalTotal;
            const alreadyPaid = totals.paidAmount;
            const remainingAmount = totals.remainingAmount;
            
            const amount = parseFloat(paymentAmountInput.value);

            // التحقق من صحة المبلغ
            if (!amount || amount <= 0) {
                paymentAmountError.textContent = 'الرجاء إدخال مبلغ صحيح';
                paymentAmountError.classList.remove('d-none');
                return;
            }

            if (amount > remainingAmount) {
                paymentAmountError.textContent = `المبلغ المدخل يتجاوز المبلغ المتبقي (${remainingAmount.toFixed(2)} ج.م)`;
                paymentAmountError.classList.remove('d-none');
                return;
            }

            paymentAmountError.classList.add('d-none');
            isPaymentProcessing = true;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الدفع...';

            fetch(`/branch/students/${currentStudentForPayment.id}/pay`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ amount: amount })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // إرسال رسالة واتساب
                    try {
                        const amount = parseFloat(paymentAmountInput.value);
                        const oldPaid = parseFloat(currentStudentForPayment.paid_amount || 0);
                        const newPaid = oldPaid + amount;
                        
                        const updatedStudent = {
                            ...currentStudentForPayment,
                            paid_amount: newPaid
                        };
                        
                        sendWhatsAppMessage(updatedStudent, 'payment', { amount: amount });
                    } catch (e) { console.error('WhatsApp Error:', e); }

                    alert('✅ تم تسجيل الدفعة بنجاح!');
                    window.location.reload();
                } else {
                    alert('❌ ' + (data.message || 'حدث خطأ أثناء إتمام الدفع.'));
                }
            })
            .catch(error => {
                console.error('Payment Error:', error);
                alert('❌ حدث خطأ فني أثناء محاولة الدفع.');
            }).finally(() => {
                isPaymentProcessing = false;
                this.disabled = false;
                this.innerHTML = '<i class="bi bi-check-circle"></i> إتمام الدفع';
            });
        });
    }
    
    // دالة قديمة للتوافق مع الأزرار الموجودة
    function startPaymentProcess(studentId) {
        const student = students.find(s => s.id == studentId);
        if (!student) {
            alert('❌ الطالب غير موجود');
            return;
        }
        
        // فتح المودال والبحث عن الطالب
        paymentModal.show();
        paymentSearchInput.value = student.name;
        paymentSearchBtn.click();
    }

    // ===============================
    // نظام بدل الفاقد
    // ===============================
    function showLostCardModal(studentId) {
        console.log('showLostCardModal called with ID:', studentId);
        
        const student = students.find(s => s.id == studentId);
        if (!student) {
            console.error('Student not found:', studentId);
            alert('❌ الطالب غير موجود');
            return;
        }
        
        console.log('Showing lost card modal for:', student.name);
        
        currentLostCardStudent = student;
        
        const lostCards = student.lostCards || student.lost_cards || [];
        const lostCardsTotal = lostCards.reduce((sum, c) => sum + parseFloat(c.price || 0), 0);
        const lostCardCount = lostCards.length;
        const lostCardPrice = student.batch ? parseFloat(student.batch.lost_card_price || 50) : 50;
        
        document.getElementById('lost-card-student-name').textContent = student.name;
        document.getElementById('lost-card-batch-name').textContent = student.batch ? student.batch.name : 'غير محدد';
        document.getElementById('lost-card-student-phone').textContent = student.phone || '';
        document.getElementById('lost-card-price').textContent = lostCardPrice.toFixed(2);
        document.getElementById('total-lost-card-cost').textContent = lostCardsTotal.toFixed(2);
        
        // تحديث قائمة بدل الفاقد
        const container = document.getElementById('lost-cards-container');
        if (lostCards.length > 0) {
            container.innerHTML = lostCards.map(card => `
                <div class="card mb-2">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>${parseFloat(card.price || 0).toFixed(2)} ج.م</strong>
                                ${card.notes ? `<p class="mb-0 mt-2"><small>${card.notes}</small></p>` : ''}
                            </div>
                            <small class="text-muted">${new Date(card.created_at).toLocaleDateString('ar-SA')}</small>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p class="text-muted text-center">لا توجد بدل فاقد مسجلة</p>';
        }
        
        lostCardModal.show();
    }
    
    // إضافة بدل فاقد
    document.getElementById('submit-lost-card-btn').addEventListener('click', async function() {
        if (!currentLostCardStudent) {
            alert('❌ لم يتم اختيار طالب');
            return;
        }
        
        const notes = '';
        const studentId = currentLostCardStudent.id;
        const lostCardPrice = currentLostCardStudent.batch ? 
            parseFloat(currentLostCardStudent.batch.lost_card_price || 50) : 50;
        
        const submitBtn = this;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الإضافة...';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch(`/students/${studentId}/add-lost-card`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    price: lostCardPrice,
                    notes: notes
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // إرسال رسالة واتساب
                try {
                    const lostCardPrice = parseFloat(document.getElementById('lost-card-price').textContent);
                    const newLostCard = { price: lostCardPrice };
                    // ✅ إصلاح: التأكد من جلب الكروت القديمة سواء كانت lostCards أو lost_cards
                    const existingLostCards = currentLostCardStudent.lostCards || currentLostCardStudent.lost_cards || [];
                    const updatedLostCards = [...existingLostCards, newLostCard];
                    
                    // ✅ تحديث المدفوع ليعتبر أن بدل الفاقد تم دفعه
                    const oldPaid = parseFloat(currentLostCardStudent.paid_amount || 0);
                    const newPaid = oldPaid + lostCardPrice;

                    const updatedStudent = {
                        ...currentLostCardStudent,
                        lostCards: updatedLostCards,
                        paid_amount: newPaid
                    };
                    
                    sendWhatsAppMessage(updatedStudent, 'lostCard', { price: lostCardPrice });
                } catch (e) { console.error('WhatsApp Error:', e); }

                alert('✅ تم إضافة بدل فاقد بنجاح');
                lostCardModal.hide();
                location.reload();
            } else {
                alert('❌ ' + (data.message || 'حدث خطأ أثناء الإضافة'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال بالخادم');
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
    
    // إضافة بدل فاقد مباشرة
    async function addLostCardDirectly(studentId) {
        const student = allStudents.find(s => s.id == studentId);
        if (!student) return;
        
        if (!confirm(`هل تريد إضافة بدل فاقد للطالب: ${student.name}؟`)) return;
        
        try {
            const response = await fetch(`/students/${studentId}/add-lost-card`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            });
            
            const data = await response.json();
            if (data.success) {
                alert('✅ ' + data.message);
                location.reload();
            } else {
                alert('❌ ' + (data.message || 'حدث خطأ'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال');
        }
    }

    // إضافة إعادة امتحان مباشرة
    async function addExamRetakeDirectly(studentId) {
        const student = allStudents.find(s => s.id == studentId);
        if (!student) return;
        
        if (!confirm(`هل تريد تسجيل إعادة امتحان للطالب: ${student.name}؟`)) return;
        
        try {
            const response = await fetch(`/students/${studentId}/add-exam-retake`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            });
            
            const data = await response.json();
            if (data.success) {
                alert('✅ ' + data.message);
                location.reload();
            } else {
                alert('❌ ' + (data.message || 'حدث خطأ'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال');
        }
    }

    // دالة جلب بيانات بدل فاقد للمودال
    function populateLostCardModal(studentId) {
        const student = allStudents.find(s => s.id == studentId);
        if (!student) return;
        
        currentLostCardStudent = student;
        const lostCards = student.lostCards || student.lost_cards || [];
        let content = '<h6 class="mb-3 text-purple"><i class="bi bi-card-image"></i> سجل بدل الفاقد:</h6>';
        
        if (lostCards.length === 0) {
            content += '<p class="text-muted text-center py-3">لا توجد سجلات</p>';
        } else {
            let total = 0;
            lostCards.forEach((card, idx) => {
                const price = parseFloat(card.price || 0);
                total += price;
                const date = card.created_at ? new Date(card.created_at).toLocaleDateString('ar-EG') : 'غير محدد';
                content += `
                    <div class="card mb-2 shadow-sm border-0 bg-light">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>#${idx + 1}</strong>
                                <span class="badge bg-purple">${price.toFixed(2)} ج.م</span>
                                <span class="text-muted small">${date}</span>
                            </div>
                        </div>
                    </div>`;
            });
            content += `
                <div class="alert alert-purple mt-3 mb-0">
                    <div class="d-flex justify-content-between">
                        <strong>الإجمالي:</strong>
                        <strong>${total.toFixed(2)} ج.م</strong>
                    </div>
                </div>`;
        }
        
        const modalEl = document.getElementById('lostCardModal');
        const modalTitle = modalEl.querySelector('.modal-title');
        modalTitle.innerHTML = '<i class="bi bi-card-image"></i> سجل بدل الفاقد';
        modalEl.querySelector('.modal-header').style.backgroundColor = '';
        modalEl.querySelector('.modal-header').classList.add('bg-purple');
        
        document.getElementById('lost-card-list-content').innerHTML = content;
        document.getElementById('add-lost-card-form').classList.add('d-none');
        document.getElementById('show-add-lost-card-form').classList.remove('d-none');
        
        // ضبط سعر بدل الفاقد من الدفعة
        const lostCardPrice = student.batch ? parseFloat(student.batch.lost_card_price || 0) : 0;
        document.getElementById('lost-card-price').textContent = lostCardPrice.toFixed(2);
    }

    // دالة عرض مودال إعادة الامتحان من التاج (البادج)
    function showExamRetakeModalFromBadge(studentId) {
        const student = students.find(s => s.id == studentId);
        if (!student) return;
        
        const retakes = student.examRetakes || student.exam_retakes || [];
        let content = '<h6 class="mb-3" style="color:#6366f1;"><i class="bi bi-pencil-square"></i> سجل إعادة الامتحان:</h6>';
        
        if (retakes.length === 0) {
            content += '<p class="text-muted text-center py-3">لا توجد إعادات مسجلة</p>';
        } else {
            let total = 0;
            retakes.forEach((retake, idx) => {
                const price = parseFloat(retake.price || 0);
                total += price;
                const date = retake.created_at ? new Date(retake.created_at).toLocaleDateString('ar-EG') : 'غير محدد';
                content += `
                    <div class="card mb-2 shadow-sm border-0" style="background:#f8faff;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>#${idx + 1}</strong>
                                <span class="badge" style="background:#6366f1;">${price.toFixed(2)} ج.م</span>
                                <span class="text-muted small">${date}</span>
                            </div>
                        </div>
                    </div>`;
            });
            content += `
                <div class="alert mt-3 mb-0" style="background:#e0e7ff; color:#4338ca; border:none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>إجمالي إعادة الامتحان:</strong>
                        <strong style="font-size: 1.1rem;">${total.toFixed(2)} ج.م</strong>
                    </div>
                </div>`;
        }
        
        const modalEl = document.getElementById('lostCardModal');
        const modalTitle = modalEl.querySelector('.modal-title');
        modalTitle.innerHTML = '<i class="bi bi-pencil-square"></i> سجل إعادة الامتحان';
        modalEl.querySelector('.modal-header').classList.remove('bg-purple');
        modalEl.querySelector('.modal-header').style.backgroundColor = '#6366f1';
        
        document.getElementById('lost-card-list-content').innerHTML = content;
        document.getElementById('add-lost-card-form').classList.add('d-none');
        document.getElementById('show-add-lost-card-form').classList.add('d-none'); // لا نسمح بالإضافة من سجل التاج هنا
        
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
        
        // إعادة ضبط المودال عند الإغلاق ليبقى للبدل فاقد
        modalEl.addEventListener('hidden.bs.modal', function () {
            modalTitle.innerHTML = '<i class="bi bi-card-image"></i> سجل بدل الفاقد';
            modalEl.querySelector('.modal-header').classList.add('bg-purple');
            modalEl.querySelector('.modal-header').style.backgroundColor = '';
        }, { once: true });
    }

    // دالة إضافة إعادة امتحان
    function addExamRetake(studentId) {
        const student = students.find(s => s.id == studentId);
        const name = student ? student.name : 'الطالب';
        
        if (!confirm(`هل تريد تسجيل إعادة امتحان للطالب: ${name}؟`)) return;

        const btn = document.querySelector(`.add-exam-retake-btn[data-student-id="${studentId}"]`);
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch(`/students/${studentId}/add-exam-retake`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.message);
                fetchStudentsData(currentPage); // تحديث الجدول
            } else {
                alert('❌ ' + (data.message || 'حدث خطأ'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    // إظهار/إخفاء نموذج إضافة بدل فاقد
    document.getElementById('show-add-lost-card-form')?.addEventListener('click', function() {
        document.getElementById('add-lost-card-form').classList.remove('d-none');
        this.classList.add('d-none');
    });
    
    document.getElementById('cancel-lost-card-btn')?.addEventListener('click', function() {
        document.getElementById('add-lost-card-form').classList.add('d-none');
        document.getElementById('show-add-lost-card-form').classList.remove('d-none');
    });

    // ===============================
    // تحميل البطاقة
    // ===============================
    document.getElementById('download-card-btn')?.addEventListener('click', function() {
        const cardArea = document.getElementById('student-card-area');
        const studentName = document.getElementById('student-name').textContent;
        
        const downloadBtn = this;
        const originalText = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري التحميل...';
        downloadBtn.disabled = true;
        
        html2canvas(cardArea, {
            useCORS: true,
            scale: 2,
            backgroundColor: '#ffffff',
            logging: false
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = `بطاقة-${studentName.replace(/\s+/g, '-')}-${Date.now()}.png`;
            link.href = canvas.toDataURL("image/png");
            link.click();
            
            downloadBtn.innerHTML = originalText;
            downloadBtn.disabled = false;
            
            alert('✅ تم تحميل بطاقة الطالب بنجاح');
        }).catch(error => {
            console.error('Error downloading card:', error);
            downloadBtn.innerHTML = originalText;
            downloadBtn.disabled = false;
            alert('❌ حدث خطأ أثناء تحميل البطاقة');
        });
    });

    // ===============================
    // التهيئة الأولية
    // ===============================
    console.log('Initializing page...');
    populateStudentsTable(filteredStudents);
    updateStatistics(filteredStudents);
    initializeTooltips();
    
    // إضافة حدث للدفع من زر الدفع الرئيسي
    document.querySelector('button[data-bs-target="#paymentModal"]')?.addEventListener('click', function() {
        document.getElementById('payment-search-step').classList.remove('d-none');
        document.getElementById('payment-details-step').classList.add('d-none');
        document.getElementById('payment-student-search').value = '';
        document.getElementById('payment-search-results').innerHTML = '';
        document.getElementById('payment-search-error').classList.add('d-none');
    });
    
    console.log('Page initialization complete');
});

</script>
    @include('user.partials.pagination')
</body>
</html>
