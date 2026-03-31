<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>الاعدادات - لوحة تحكم Mazer</title>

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
            box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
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
    </style>
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <img src="/assets/images/logo/logo.png" alt="Logo" style="width: 150px; height: auto;">
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">القائمة</li>

                        <li class="sidebar-item  ">
                            <a href="/admin" class='sidebar-link'>
                                <i class="iconly-boldCategory"></i>
                                <span>لوحة التحكم</span>
                            </a>
                        </li>

                        <li class="sidebar-item has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="iconly-boldChart"></i>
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

                        <li class="sidebar-item active">
                            <a href="/admin/student-statistics" class='sidebar-link'>
                                <i class="iconly-boldTwo-Users"></i>
                                <span>إحصائيات الطلاب</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="/admin/activities" class='sidebar-link'>
                                <i class="iconly-boldDocument"></i>
                                <span>النشاطات</span>
                            </a>
                        </li>

                        <li class="sidebar-item ">
                            <a href="/admin/settings" class='sidebar-link'>
                                <i class="iconly-boldSetting"></i>
                                <span>الاعدادات</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i class="bi bi-x"></i></button>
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
                <section class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-6 col-lg-4 col-md-6">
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
                                                <h6 id="total-students" class="font-extrabold mb-0">{{ $totalStudents }}
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 col-md-6">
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
                                                <h6 id="active-students" class="font-extrabold mb-0">
                                                    {{ $activeStudents }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 col-md-6">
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
                                                <h6 id="withdrawn-students" class="font-extrabold mb-0">
                                                    {{ $withdrawnStudents }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="card-title mb-0">قائمة الطلاب</h4>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <input type="text" id="student-search" class="form-control mb-3"
                                            placeholder="ابحث عن طالب بالاسم أو رقم الهاتف...">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-lg">
                                                <thead id="students-table-head">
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
                                                    </tr>
                                                </thead>
                                                <tbody id="students-table-body">
                                                    <tr>
                                                        <td colspan="16" class="text-center">
                                                            <div class="spinner-border text-primary" role="status">
                                                            </div>
                                                            <div class="mt-2 text-muted">جاري تحميل البيانات عبر
                                                                السيرفر...</div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- 🆕 حاوية أزرار التنقل (Pagination) -->
                                        <div id="pagination-container" class="mt-4 d-flex justify-content-center"
                                            dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Student Card Modal -->
            <div class="modal fade" id="studentCardModal" tabindex="-1" aria-labelledby="studentCardModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="studentCardModalLabel">بطاقة الطالب</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="student-card-area">
                                <div class="card">
                                    <div class="card-content">
                                        <div class="card-body">
                                            <div class="text-center">
                                                <img id="student-photo" class="img-fluid rounded-circle mb-3"
                                                    style="width:150px;height:150px;object-fit:cover;"
                                                    style="width: 150px; height: 150px; object-fit: cover;"
                                                    alt="صورة الطالب">
                                                <h4 class="card-title" id="student-name"></h4>
                                                <h4 class="card-title" id="student-name-card"></h4>
                                            </div>

                                            <div class="student-card-info">
                                                <div class="info-row">
                                                    <strong>رقم الهاتف:</strong>
                                                    <span id="student-phone"></span>
                                                    <span id="student-phone-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>رقم هاتف ولي الأمر:</strong>
                                                    <span id="student-parent-phone"></span>
                                                    <span id="student-parent-phone-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>تاريخ الاشتراك:</strong>
                                                    <span id="student-card-joinDate"></span>
                                                    <span id="student-card-joinDate-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>اسم الدفعه:</strong>
                                                    <span id="student-card-batch"></span>
                                                    <span id="student-card-batch-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>الرقم القومي:</strong>
                                                    <span id="student-national-id"></span>
                                                    <span id="student-national-id-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>المبلغ الإجمالي:</strong>
                                                    <span id="student-total"></span>
                                                    <span id="student-total-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>المبلغ المدفوع:</strong>
                                                    <span id="student-paid"></span>
                                                    <span id="student-paid-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>المبلغ المتبقي:</strong>
                                                    <span id="student-remaining"></span>
                                                    <span id="student-remaining-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>جدية الحجز:</strong>
                                                    <span id="student-reservation-fee-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>الكورسات:</strong>
                                                    <span id="student-courses-card"></span>
                                                    <span id="student-courses-card-info"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>المبلغ النهائي:</strong>
                                                    <span id="student-final-total-card"
                                                        style="color:#10b981;font-weight:bold;"></span>
                                                    <span id="student-final-total-card"
                                                        style="color: #10b981; font-weight: bold;"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>الحالة:</strong>
                                                    <span id="student-status"></span>
                                                    <span id="student-status-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>حالة المستلزمات:</strong>
                                                    <span id="student-requirements-status"></span>
                                                    <span id="student-requirements-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>استلام الإفادة:</strong>
                                                    <span id="student-lostcard-count"></span>
                                                    <span id="student-certificate-card"></span>
                                                </div>
                                                <div class="info-row">
                                                    <strong>بدل فاقد الكرنيه:</strong>
                                                    <span id="student-lost-cards-info">
                                                        <span class="badge bg-purple">0 مرات - 0.00 ج.م</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-3">
                                <button id="download-card-btn" class="btn btn-success">
                                    <i class="bi bi-download"></i> تحميل الكارت PNG
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Modal -->
            <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentModalLabel">دفع اشتراك طالب</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="payment-search-step">
                                <div class="mb-3">
                                    <label for="payment-student-search" class="form-label">ابحث عن الطالب بالاسم أو رقم
                                        الهاتف</label>
                                    <input type="text" class="form-control" id="payment-student-search"
                                        placeholder="...ابحث هنا">
                                </div>
                                <button id="payment-search-btn" class="btn btn-primary">بحث واستمرار</button>
                                <div id="payment-search-error" class="text-danger mt-2 d-none">لم يتم العثور على الطالب.
                                </div>
                            </div>
                            <div id="payment-details-step" class="d-none">
                                <h5 id="payment-student-name"></h5>
                                <ul class="list-group list-group-flush mt-3">
                                    <li class="list-group-item"><strong>المبلغ الإجمالي:</strong> <span
                                            id="payment-student-total"></span></li>
                                    <li class="list-group-item"><strong>المبلغ المدفوع:</strong> <span
                                            id="payment-student-paid"></span></li>
                                    <li class="list-group-item"><strong>المبلغ المتبقي:</strong> <span
                                            id="payment-student-remaining" class="text-danger fw-bold"></span></li>
                                </ul>
                                <div class="mt-3">
                                    <label for="payment-amount" class="form-label">المبلغ المراد دفعه</label>
                                    <input type="number" class="form-control" id="payment-amount" min="0">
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
            <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addStudentModalLabel">إضافة طالب جديد</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">الاسم</label>
                                            <input type="text" name="name" id="name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="branch_id" class="form-label">الفرع</label>
                                            <select name="branch_id" id="branch_id" class="form-select" required>
                                                <option value="">اختر الفرع</option>
                                                @foreach($branches as $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="batch_id" class="form-label">الدفعة</label>
                                            <select name="batch_id" id="batch_id" class="form-select" required>
                                                <option value="">اختر الفرع أولاً</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">رقم الهاتف</label>
                                            <input type="text" name="phone" id="phone" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="parent_phone" class="form-label">رقم ولي الأمر</label>
                                            <input type="text" name="parent_phone" id="parent_phone"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="national_id" class="form-label">الرقم القومي</label>
                                            <input type="text" name="national_id" id="national_id" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">تاريخ الاشتراك</label>
                                            <input type="text" class="form-control" value="{{ date('Y-m-d') }}" readonly
                                                style="background-color: #e9ecef;">
                                            <small class="text-muted">سيتم تعيين التاريخ تلقائيًا</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="total_amount" class="form-label">المبلغ الإجمالي
                                                للاشتراك</label>
                                            <input type="number" name="total_amount" id="total_amount"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="paid_amount" class="form-label">المبلغ المدفوع للاشتراك</label>
                                            <input type="number" name="paid_amount" id="paid_amount"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">جدية الحجز</label>
                                            <div id="deposit-options">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                        name="deposit_paid_status" id="deposit_paid" value="paid">
                                                    <label class="form-check-label" for="deposit_paid">دفع</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                        name="deposit_paid_status" id="deposit_not_paid"
                                                        value="not_paid" checked>
                                                    <label class="form-check-label" for="deposit_not_paid">لم
                                                        يدفع</label>
                                                </div>
                                            </div>
                                            <input type="hidden" name="deposit_amount" id="deposit_amount" value="0">
                                        </div>
                                    </div>
                                </div>

                                <!-- 🟢 قسم الكورسات الجديد -->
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

                                <!-- 🟢 جديد: حقول المستلزمات -->
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">معلومات المستلزمات</h6>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="form-check form-switch d-inline-block">
                                            <input class="form-check-input" type="checkbox" id="add_requirements_paid"
                                                name="requirements_paid_status">
                                            <label class="form-check-label" for="add_requirements_paid">هل تم دفع
                                                المستلزمات؟</label>
                                        </div>
                                        <input type="hidden" name="requirements_amount" id="add_requirements_amount"
                                            value="0">
                                        <input type="hidden" name="requirements_total_amount" value="1">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="certificate" class="form-label">الافادة</label>
                                            <select name="certificate" id="certificate" class="form-select">
                                                <option value="استلم">استلم</option>
                                                <option value="لا">لا</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="image" class="form-label">صورة الطالب</label>
                                            <input type="file" name="image" id="image" class="form-control"
                                                accept="image/*">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">الحالة</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="نشط">نشط</option>
                                        <option value="منسحب">منسحب</option>
                                    </select>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">إلغاء</button>
                                    <button type="submit" class="btn btn-primary">حفظ</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Student Modal -->
            <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editStudentModalLabel">تعديل بيانات الطالب</h5>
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


                                <!-- Student Photo Preview -->
                                <div class="mb-3 text-center">
                                    <img id="edit-student-current-photo" src="" alt="صورة الطالب"
                                        class="img-fluid rounded-circle mb-2"
                                        style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                                <div id="payment-alert" class="mb-3">
                                    <!-- Payment alerts will be shown here -->
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-name" class="form-label">الاسم <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" id="edit-student-name" class="form-control"
                                            required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-batch" class="form-label">اسم الدفعة <span
                                                class="text-danger">*</span></label>
                                        <select name="batch_id" id="edit-student-batch" class="form-control" required>
                                            <option value="">اختر الدفعة</option>
                                            @foreach($batches as $batch)
                                                <option value="{{ $batch->id }}" data-price="{{ $batch->annual_price }}"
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
                                        <label for="edit-student-phone" class="form-label">رقم الهاتف <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="phone" id="edit-student-phone" class="form-control"
                                            required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-parent-phone" class="form-label">رقم ولي الأمر <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="parent_phone" id="edit-student-parent-phone"
                                            class="form-control" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-national-id" class="form-label">الرقم القومي <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="national_id" id="edit-student-national-id"
                                            class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-subscription-date" class="form-label">تاريخ الاشتراك
                                            <span class="text-danger">*</span></label>
                                        <input type="date" name="subscription_date" id="edit-student-subscription-date"
                                            class="form-control" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-total-amount" class="form-label">المبلغ الإجمالي <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="total_amount" id="edit-student-total-amount"
                                            class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="edit-student-paid" class="form-label">المدفوع <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="paid_amount" id="edit-student-paid"
                                            class="form-control" required>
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
                                    <input type="hidden" name="deposit_amount" id="edit-student-booking-deposit"
                                        value="0">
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
                                            <input class="form-check-input" type="checkbox" id="edit_requirements_paid"
                                                name="requirements_paid_status">
                                            <label class="form-check-label" for="edit_requirements_paid">هل تم دفع
                                                المستلزمات؟</label>
                                        </div>
                                        <input type="hidden" name="requirements_amount" id="edit_requirements_amount"
                                            value="0">
                                        <input type="hidden" name="requirements_total_amount"
                                            id="edit_requirements_total_amount" value="1">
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
                                    <label for="edit-student-image" class="form-label">تغيير صورة الطالب
                                        (اختياري)</label>
                                    <input type="file" name="image" id="edit-student-image" class="form-control"
                                        accept="image/*">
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

            <!-- 🆕 Lost Card Modal -->
            <div class="modal fade" id="lostCardModal" tabindex="-1" aria-labelledby="lostCardModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="lostCardModalLabel">إدارة بدل فاقد الكرنيه</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- معلومات الطالب -->
                            <div id="lost-card-student-info" class="mb-4 p-3 bg-light rounded">
                                <h5 id="lost-card-student-name" class="mb-2"></h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>الدفعة:</strong> <span id="lost-card-batch-name"></span>
                                        </p>
                                        <p class="mb-1"><strong>رقم الهاتف:</strong> <span
                                                id="lost-card-student-phone"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-2 bg-white rounded border">
                                            <div class="d-flex justify-content-between">
                                                <span>سعر النسخة:</span>
                                                <span id="lost-card-price" class="fw-bold text-primary">0.00 ج.م</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>عدد مرات الاستلام:</span>
                                                <span id="lost-card-count-display" class="fw-bold text-dark">0</span>
                                            </div>
                                            <div class="d-flex justify-content-between border-top mt-1 pt-1">
                                                <span>إجمالي التكلفة:</span>
                                                <span id="total-lost-card-cost" class="fw-bold text-danger">0.00
                                                    ج.م</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- زر إضافة جديد -->
                            <div class="mb-3 text-center">
                                <div class="mb-3">
                                    <button class="btn btn-primary add-lost-card-btn w-50" type="button"
                                        id="submit-lost-card-btn">
                                        <i class="bi bi-plus-circle"></i> إصدار بدل فاقد جديد
                                    </button>
                                </div>
                                <small class="text-muted">سيتم إضافة التكلفة تلقائياً للمبلغ المدفوع</small>
                            </div>

                            <!-- قائمة بدل الفاقد -->
                            <div id="lost-cards-list" class="lost-card-modal">
                                <h6 class="mb-3">سجل بدل الفاقد:</h6>
                                <div id="lost-cards-container">
                                    <!-- سيتم تحميل البيانات هنا -->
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

            <!-- 🆕 Exam Retake Modal -->
            <div class="modal fade" id="examRetakeModal" tabindex="-1" aria-labelledby="examRetakeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header"
                            style="background: linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff;">
                            <h5 class="modal-title" id="examRetakeModalLabel"><i
                                    class="bi bi-pencil-square me-2"></i>إضافة إعادة امتحان</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="exam-retake-student-info" class="mb-4 p-3 bg-light rounded">
                                <h5 id="exam-retake-student-name" class="mb-2"></h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>الدفعة:</strong> <span
                                                id="exam-retake-batch-name"></span></p>
                                        <p class="mb-1"><strong>رقم الهاتف:</strong> <span
                                                id="exam-retake-student-phone"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-2 bg-white rounded border">
                                            <div class="d-flex justify-content-between">
                                                <span>سعر الإعادة:</span>
                                                <span id="exam-retake-unit-price" class="fw-bold"
                                                    style="color:#6366f1;">0.00 ج.م</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>عدد مرات الإعادة:</span>
                                                <span id="exam-retake-count-display" class="fw-bold text-dark">0</span>
                                            </div>
                                            <div class="d-flex justify-content-between border-top mt-1 pt-1">
                                                <span>إجمالي التكلفة:</span>
                                                <span id="exam-retake-total-cost" class="fw-bold text-danger">0.00
                                                    ج.م</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 text-center">
                                <button class="btn btn-primary w-50" type="button" id="submit-exam-retake-btn"
                                    style="background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;">
                                    <i class="bi bi-plus-circle"></i> تسجيل إعادة امتحان
                                </button>
                                <div class="mt-2"><small class="text-muted">سيتم إضافة رسوم الإعادة تلقائياً للمبلغ
                                        المدفوع</small></div>
                            </div>
                            <div id="exam-retakes-list">
                                <h6 class="mb-3">سجل إعادات الامتحان:</h6>
                                <div id="exam-retakes-container">
                                    <p class="text-muted text-center">لا توجد إعادات مسجلة</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🆕 Quick Add Lost Card Modal -->
            <div class="modal fade" id="quickLostCardModal" tabindex="-1" aria-labelledby="quickLostCardModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="quickLostCardModalLabel">إضافة بدل فاقد سريع</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>هل تريد إضافة بدل فاقد للطالب: <strong id="quick-student-name"></strong>؟</p>
                            <div class="mb-3">
                                <label for="quick-lost-card-notes" class="form-label">ملاحظات (اختياري)</label>
                                <textarea class="form-control" id="quick-lost-card-notes" rows="2"
                                    placeholder="ملاحظات حول فقدان الكرنيه..."></textarea>
                            </div>
                            <p class="text-muted"><small>سيتم خصم <span id="quick-lost-card-price">50.00</span> ج.م من
                                    سعر البدل الفاقد المحدد في الدفعة</small></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="button" class="btn btn-primary" id="quick-submit-lost-card-btn">إضافة</button>
                        </div>
                    </div>
                </div>
            </div>

            <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
            <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
            <script src="{{ asset('assets/js/main.js') }}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const studentCardModal = new bootstrap.Modal(document.getElementById('studentCardModal'));
                    const editStudentModal = new bootstrap.Modal(document.getElementById('editStudentModal'));

                    // تم تغييرها لتعمل مع الـ API
                    let students = [];
                    let currentPage = 1;
                    let currentSearch = '';

                    let branchCourses = {}; // لتخزين الكورسات حسب الفرع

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
                        editModal.addEventListener('show.bs.modal', function () {
                            const studentId = document.getElementById('edit-student-index').value;
                            const student = findStudentById(studentId);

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
                        editModal.addEventListener('change', function (event) {
                            const triggers = ['deposit_paid_status', 'edit_requirements_paid', 'edit-student-certificate', 'courses[]'];
                            if (triggers.some(name => event.target.name === name || event.target.id === name)) {
                                updatePaymentTotal();
                            }
                        });

                        // دالة تحديث المبلغ المدفوع
                        function updatePaymentTotal() {
                            const studentId = document.getElementById('edit-student-index').value;
                            const student = findStudentById(studentId);

                            if (!student) return;

                            // الحالة الجديدة
                            const newState = {
                                depositPaid: document.querySelector('#editStudentModal input[name="deposit_paid_status"]:checked')?.value === 'paid',
                                requirementsPaid: document.getElementById('edit_requirements_paid')?.checked || false,
                                certificateTaken: document.getElementById('edit-student-certificate')?.value === 'استلم',
                                courses: Array.from(document.querySelectorAll('.edit-course-checkbox:checked')).map(cb => cb.value)
                            };

                            // حساب المبلغ الإضافي
                            const additionalPayment = calculateAdditionalPayment(student, newState);

                            // لا نعدل المبلغ المدفوع تلقائياً؛ يتم تعديله يدوياً فقط
                            // عرض تنبيه بقيمة التغيير على المستحق
                            const alertDiv = document.getElementById('payment-alert');
                            if (additionalPayment > 0) {
                                alertDiv.innerHTML = `<div class="alert alert-info alert-dismissible fade show" role="alert"><i class="bi bi-info-circle me-2"></i>سيتم إضافة <strong>${additionalPayment.toFixed(2)} ج.م</strong> على إجمالي المستحق للطالب<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
                            } else if (additionalPayment < 0) {
                                alertDiv.innerHTML = `<div class="alert alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>سيتم خصم <strong>${Math.abs(additionalPayment).toFixed(2)} ج.م</strong> من إجمالي المستحق للطالب<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
                            } else {
                                alertDiv.innerHTML = '';
                            }
                        }
                    }

                    function findStudentById(studentId) {
                        return students.find(s => s.id == studentId);
                    }

                    function getRequirementsStatus(student) {
                        const paid = (student.requirements_amount || 0) > 0;
                        const badgeClass = paid ? 'bg-success' : 'bg-danger';
                        const statusText = paid ? 'دفع' : 'لم يدفع';

                        return { badgeClass, statusText };
                    }

                    function calculateFinalTotal(student) {
                        const baseAmount = parseFloat(student.total_amount || 0);
                        const reservationFee = student.batch ? parseFloat(student.batch.reservation_fee || 0) : 0;

                        let coursesTotal = 0;
                        if (student.courses && Array.isArray(student.courses)) {
                            coursesTotal = student.courses.reduce((sum, c) => sum + parseFloat(c.price || 0), 0);
                        }

                        // ✅ دعم snake_case و camelCase
                        let lostCardsTotal = 0;
                        const lostCardsData = student.lostCards || student.lost_cards || [];
                        if (Array.isArray(lostCardsData) && lostCardsData.length > 0) {
                            lostCardsTotal = lostCardsData.reduce((sum, card) => sum + parseFloat(card.price || card.lost_card_price || 0), 0);
                        } else if (student.total_lost_card_cost !== undefined) {
                            lostCardsTotal = parseFloat(student.total_lost_card_cost || 0);
                        }

                        let examRetakesTotal = 0;
                        const examRetakesData = student.examRetakes || student.exam_retakes || [];
                        if (Array.isArray(examRetakesData) && examRetakesData.length > 0) {
                            examRetakesTotal = examRetakesData.reduce((sum, r) => sum + parseFloat(r.price || 0), 0);
                        } else if (student.total_exam_retake_cost !== undefined) {
                            examRetakesTotal = parseFloat(student.total_exam_retake_cost || 0);
                        }

                        // ✅ إضافة مبلغ الإفادة للحساب النهائي (بدون المستلزمات ليتوافق مع شاشة الطلاب)
                        const certificateAmount = parseFloat(student.certificate_amount || 0);

                        return baseAmount + reservationFee + coursesTotal + lostCardsTotal + examRetakesTotal + certificateAmount;
                    }

                    async function loadBranchCourses(branchId, containerId, isEdit = false, selectedCourseIds = []) {
                        const container = document.getElementById(containerId);

                        if (!branchId) {
                            container.innerHTML = '<p class="text-muted text-center">اختر الفرع أولاً لعرض الكورسات المتاحة</p>';
                            return;
                        }

                        container.innerHTML = '<p class="text-center"><span class="spinner-border spinner-border-sm"></span> جاري تحميل الكورسات...</p>';

                        try {
                            // جلب الكورسات من الخادم
                            const response = await fetch(`/get-branch-courses/${branchId}`, {
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json'
                                }
                            });

                            if (!response.ok) throw new Error('فشل في جلب الكورسات');

                            const courses = await response.json();
                            branchCourses[branchId] = courses;

                            if (courses.length === 0) {
                                container.innerHTML = '<p class="text-muted text-center">لا توجد كورسات متاحة لهذا الفرع</p>';
                                return;
                            }

                            // عرض الكورسات
                            let html = '';
                            courses.forEach(course => {
                                const isChecked = selectedCourseIds.includes(course.id);
                                html += `
                    <div class="course-item ${isChecked ? 'selected' : ''}">
                        <label class="course-label">
                            <input type="checkbox" 
                                   class="course-checkbox ${isEdit ? 'edit-course-checkbox' : 'add-course-checkbox'}" 
                                   name="courses[]" 
                                   value="${course.id}" 
                                   data-price="${course.price}"
                                   ${isChecked ? 'checked' : ''}>
                            <span>${course.name}</span>
                            <span class="course-price">${parseFloat(course.price).toFixed(2)} ج.م</span>
                        </label>
                    </div>
                `;
                            });

                            container.innerHTML = html;

                            // تحديث الإجمالي
                            updateCoursesTotal(isEdit);

                            // إضافة event listeners للكورسات الجديدة
                            const checkboxes = container.querySelectorAll('.course-checkbox');
                            checkboxes.forEach(checkbox => {
                                checkbox.addEventListener('change', function () {
                                    this.closest('.course-item').classList.toggle('selected', this.checked);
                                    updateCoursesTotal(isEdit);
                                });
                            });

                        } catch (error) {
                            console.error('Error:', error);
                            container.innerHTML = '<p class="text-danger text-center">حدث خطأ في تحميل الكورسات</p>';
                        }
                    }

                    // 🟢 دالة لتحديث إجمالي الكورسات
                    function updateCoursesTotal(isEdit = false) {
                        const prefix = isEdit ? 'edit-' : '';
                        const checkboxes = document.querySelectorAll(`.${prefix}courses-container .course-checkbox:checked, #${prefix}courses-container .course-checkbox:checked`);
                        let total = 0;
                        let count = 0;

                        checkboxes.forEach(cb => {
                            total += parseFloat(cb.dataset.price || 0);
                            count++;
                        });

                        const summaryDiv = document.getElementById(`${prefix}courses-summary`);
                        const countSpan = document.getElementById(`${prefix}selected-courses-count`);
                        const priceSpan = document.getElementById(`${prefix}courses-total-price`);

                        if (count > 0) {
                            summaryDiv.classList.remove('d-none');
                            countSpan.textContent = count;
                            priceSpan.textContent = total.toFixed(2) + ' ج.م';
                        } else {
                            summaryDiv.classList.add('d-none');
                        }
                    }

                    // ✅ تحديث دالة populateStudentsTable
                    function populateStudentsTable(studentsList) {
                        const tableBody = document.getElementById('students-table-body');
                        tableBody.innerHTML = '';

                        if (!studentsList || studentsList.length === 0) {
                            tableBody.innerHTML = '<tr><td colspan="16" class="text-center py-5">لا يوجد طلاب مطابقون لمعايير البحث.</td></tr>';
                            return;
                        }

                        studentsList.forEach(student => {
                            // جدية الحجز المطلوبة من الدفعة
                            const reservationFee = parseFloat(student.batch?.reservation_fee || 0);
                            // الكورسات
                            const coursesTotal = student.courses
                                ? student.courses.reduce((sum, c) => sum + parseFloat(c.price || 0), 0)
                                : 0;

                            // بدل الفاقد - ✅ دعم snake_case و camelCase
                            let lostCardsTotal = 0;
                            let lostCardCount = 0;
                            const lostCardsData = student.lostCards || student.lost_cards || [];
                            if (Array.isArray(lostCardsData) && lostCardsData.length > 0) {
                                lostCardCount = lostCardsData.length;
                                lostCardsTotal = lostCardsData.reduce((sum, card) => {
                                    return sum + parseFloat(card.price || card.lost_card_price || 0);
                                }, 0);
                            } else if (student.total_lost_card_cost !== undefined) {
                                lostCardsTotal = parseFloat(student.total_lost_card_cost || 0);
                                lostCardCount = parseInt(student.lost_card_count || 0);
                            }

                            // إعادة الامتحان - ✅ دعم snake_case و camelCase
                            let examRetakesTotal = 0;
                            let examRetakeCount = 0;
                            const examRetakesData = student.examRetakes || student.exam_retakes || [];
                            if (Array.isArray(examRetakesData) && examRetakesData.length > 0) {
                                examRetakeCount = examRetakesData.length;
                                examRetakesTotal = examRetakesData.reduce((sum, r) => sum + parseFloat(r.price || 0), 0);
                            } else if (student.total_exam_retake_cost !== undefined) {
                                examRetakesTotal = parseFloat(student.total_exam_retake_cost || 0);
                                examRetakeCount = parseInt(student.exam_retake_count || 0);
                            }

                            const subscriptionAmount = parseFloat(student.total_amount || 0);
                            const finalTotal = calculateFinalTotal(student);

                            // 🟢 FIX: المتبقي على الإجمالي النهائي
                            const paidAmount = parseFloat(student.paid_amount || 0);
                            const remainingAmount = finalTotal - paidAmount;

                            const requirementsInfo = getRequirementsStatus(student);

                            const row = `
                <tr>
                    <td>${student.name || ''}</td>
                    <td>${student.batch ? student.batch.name : 'غير محدد'}</td>
                    <td>${student.phone || ''}</td>
                    <td>${student.subscription_date ? student.subscription_date.substring(0, 10) : ''}</td>
                    <td>${student.national_id || ''}</td>
                    <td>${paidAmount.toFixed(2)} ج.م</td>
                    <td>${remainingAmount.toFixed(2)} ج.م</td>
                    <td>${subscriptionAmount.toFixed(2)} ج.م</td>
                    <td>${reservationFee.toFixed(2)} ج.م</td>
                    <td><span class="badge bg-info">${coursesTotal.toFixed(2)} ج.م</span></td>
                    <td>
                        <span class="badge bg-secondary">
                            ${lostCardCount} مرات
                        </span>
                        ${lostCardsTotal > 0 ? `<br><small class="text-muted">${lostCardsTotal.toFixed(2)} ج.م</small>` : ''}
                    </td>
                    <td>
                        <span class="badge" style="background:#6366f1;">
                            ${examRetakeCount} مرات
                        </span>
                        ${examRetakesTotal > 0 ? `<br><small class="text-muted">${examRetakesTotal.toFixed(2)} ج.م</small>` : ''}
                    </td>
                    <td><strong style="color: #10b981;">${finalTotal.toFixed(2)} ج.م</strong></td>
                    <td>
                        <span class="badge ${student.status == 'نشط' ? 'bg-success' : 'bg-danger'}">
                            ${student.status || 'نشط'}
                        </span>
                    </td>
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
                </tr>`;
                            tableBody.innerHTML += row;
                        });
                    }

                    // ✅ **دالة ربط الأحداث - محدثة**
                    function attachEventListeners() {
                        // 🔥 إصلاح: استخدم event delegation للعناصر الديناميكية
                        document.addEventListener('click', function (e) {
                            // زر عرض البطاقة
                            if (e.target.classList.contains('view-card-btn') || e.target.closest('.view-card-btn')) {
                                const btn = e.target.classList.contains('view-card-btn') ?
                                    e.target : e.target.closest('.view-card-btn');
                                const studentId = btn.getAttribute('data-student-id');
                                showStudentCard(studentId);
                            }

                            // زر التعديل
                            if (e.target.classList.contains('edit-student-btn') || e.target.closest('.edit-student-btn')) {
                                const btn = e.target.classList.contains('edit-student-btn') ?
                                    e.target : e.target.closest('.edit-student-btn');
                                const studentId = btn.getAttribute('data-student-id');
                                editStudent(studentId);
                            }

                            // زر إضافة بدل فاقد
                            if (e.target.classList.contains('add-lost-card-btn') || e.target.closest('.add-lost-card-btn')) {
                                const btn = e.target.classList.contains('add-lost-card-btn') ?
                                    e.target : e.target.closest('.add-lost-card-btn');
                                const studentId = btn.getAttribute('data-student-id');
                                addLostCard(studentId);
                            }

                            // زر إعادة الامتحان
                            if (e.target.classList.contains('add-exam-retake-btn') || e.target.closest('.add-exam-retake-btn')) {
                                const btn = e.target.classList.contains('add-exam-retake-btn') ?
                                    e.target : e.target.closest('.add-exam-retake-btn');
                                const studentId = btn.getAttribute('data-student-id');
                                showExamRetakeModal(studentId);
                            }

                            // badge إعادة الامتحان
                            if (e.target.classList.contains('exam-retake-badge') || e.target.closest('.exam-retake-badge')) {
                                e.preventDefault();
                                e.stopPropagation();
                                const badge = e.target.classList.contains('exam-retake-badge') ?
                                    e.target : e.target.closest('.exam-retake-badge');
                                const studentId = badge.getAttribute('data-student-id');
                                showExamRetakeModal(studentId);
                            }

                            // badge بدل الفاقد
                            if (e.target.classList.contains('lost-card-badge') || e.target.closest('.lost-card-badge')) {
                                e.preventDefault();
                                e.stopPropagation();
                                const badge = e.target.classList.contains('lost-card-badge') ?
                                    e.target : e.target.closest('.lost-card-badge');
                                const studentId = badge.getAttribute('data-student-id');
                                showLostCardModal(studentId);
                            }

                            // زر الحذف
                            if (e.target.classList.contains('delete-student-btn') || e.target.closest('.delete-student-btn')) {
                                const btn = e.target.classList.contains('delete-student-btn') ?
                                    e.target : e.target.closest('.delete-student-btn');
                                const studentId = btn.getAttribute('data-student-id');
                                deleteStudent(studentId);
                            }
                        });
                    }

                    // ✅ دالة عرض بطاقة الطالب
                    function showStudentCard(studentId) {
                        const student = findStudentById(studentId);

                        if (!student) {
                            console.error('Student not found:', studentId);
                            return;
                        }

                        const baseAmount = parseFloat(student.total_amount || 0);
                        const reservationFee = student.batch ? parseFloat(student.batch.reservation_fee || 0) : 0;
                        const coursesTotal = student.courses
                            ? student.courses.reduce((sum, c) => sum + parseFloat(c.price || 0), 0)
                            : 0;

                        let lostCardsTotal = 0;
                        let lostCardCount = 0;
                        if (student.lost_cards && Array.isArray(student.lost_cards)) {
                            lostCardCount = student.lost_cards.length;
                            lostCardsTotal = student.lost_cards.reduce((sum, card) => {
                                return sum + parseFloat(card.price || card.lost_card_price || 0);
                            }, 0);
                        } else if (student.lostCards && Array.isArray(student.lostCards)) {
                            lostCardCount = student.lostCards.length;
                            lostCardsTotal = student.lostCards.reduce((sum, card) => {
                                return sum + parseFloat(card.price || card.lost_card_price || 0);
                            }, 0);
                        } else if (student.total_lost_card_cost !== undefined) {
                            lostCardsTotal = parseFloat(student.total_lost_card_cost || 0);
                            lostCardCount = parseInt(student.lost_card_count || 0, 10);
                        }

                        const finalTotal = calculateFinalTotal(student);
                        const paidAmount = parseFloat(student.paid_amount || 0);
                        const remainingAmount = finalTotal - paidAmount;
                        const requirementsInfo = getRequirementsStatus(student);

                        const photoElement = document.getElementById('student-photo');
                        if (photoElement) {
                            photoElement.src = student.image ? `/storage/${student.image}` : '/assets/images/faces/default.jpg';
                        }

                        const setTextContent = (id, value) => {
                            const element = document.getElementById(id);
                            if (element) element.textContent = value;
                        };

                        setTextContent('student-name', student.name);
                        setTextContent('student-phone', student.phone);
                        setTextContent('student-parent-phone', student.parent_phone || 'غير متوفر');
                        setTextContent('student-card-joinDate', (student.subscription_date ? student.subscription_date.substring(0, 10) : '') || 'غير متوفر');
                        setTextContent('student-card-batch', student.batch ? student.batch.name : 'غير محدد');
                        setTextContent('student-national-id', student.national_id || 'غير متوفر');
                        setTextContent('student-total', `${baseAmount.toFixed(2)} ج.م`);
                        setTextContent('student-paid', `${paidAmount.toFixed(2)} ج.م`);
                        setTextContent('student-remaining', `${remainingAmount.toFixed(2)} ج.م`);
                        setTextContent('student-reservation-fee-card', `${reservationFee.toFixed(2)} ج.م`);

                        let coursesText = 'لا يوجد';
                        if (student.courses && student.courses.length > 0) {
                            coursesText = student.courses.map(c => c.name).join(', ') + ` (${coursesTotal.toFixed(2)} ج.م)`;
                        }
                        setTextContent('student-courses-card', coursesText);
                        setTextContent('student-final-total-card', `${finalTotal.toFixed(2)} ج.م`);
                        setTextContent('student-status', student.status || 'نشط');

                        const requirementsElement = document.getElementById('student-requirements-status');
                        if (requirementsElement) {
                            requirementsElement.innerHTML = `<span class="badge ${requirementsInfo.badgeClass}">${requirementsInfo.statusText}</span>`;
                        }

                        setTextContent('student-lostcard-count', student.certificate_taken ? 'تم الاستلام' : 'لم يستلم');

                        const lostCardsInfoElement = document.getElementById('student-lost-cards-info');
                        if (lostCardsInfoElement) {
                            lostCardsInfoElement.innerHTML = `<span class="badge bg-purple">${lostCardCount} مرات - ${lostCardsTotal.toFixed(2)} ج.م</span>`;
                        }

                        studentCardModal.show();
                    }

                    // ✅ دالة تعديل الطالب
                    async function editStudent(studentId) {
                        const student = findStudentById(studentId);

                        if (!student) {
                            alert('الطالب غير موجود');
                            return;
                        }

                        console.log('Editing student:', student);

                        // ✅ ملء البيانات الأساسية
                        document.getElementById('edit-student-index').value = student.id;
                        document.getElementById('edit-student-current-photo').src = student.image ?
                            `/storage/${student.image}` : '/assets/images/faces/default.jpg';
                        document.getElementById('edit-student-name').value = student.name;
                        document.getElementById('edit-student-batch').value = student.batch_id;
                        document.getElementById('edit-student-phone').value = student.phone;
                        document.getElementById('edit-student-parent-phone').value = student.parent_phone;
                        document.getElementById('edit-student-national-id').value = student.national_id;
                        document.getElementById('edit-student-subscription-date').value = student.subscription_date ? student.subscription_date.substring(0, 10) : '';
                        const requirementsAmountValue = parseFloat(student.requirements_amount || 0);
                        document.getElementById('edit-student-total-amount').value = parseFloat(student.total_amount || 0).toFixed(2);
                        document.getElementById('edit-student-paid').value = student.paid_amount;

                        // ✅ تحديث جدية الحجز بناءً على deposit_amount
                        const depositAmount = parseFloat(student.deposit_amount || 0);
                        document.getElementById('edit-student-booking-deposit').value = depositAmount;
                        if (depositAmount > 0) {
                            document.getElementById('edit_deposit_paid').checked = true;
                            document.getElementById('edit_deposit_not_paid').checked = false;
                        } else {
                            document.getElementById('edit_deposit_paid').checked = false;
                            document.getElementById('edit_deposit_not_paid').checked = true;
                        }

                        // ✅ تحديث المستلزمات
                        const requirementsAmount = requirementsAmountValue;
                        document.getElementById('edit_requirements_paid').checked = requirementsAmount > 0;
                        document.getElementById('edit_requirements_amount').value = requirementsAmount;

                        // ✅ تحديث الحالة والإفادة
                        document.getElementById('edit-student-status').value = student.status || 'نشط';
                        document.getElementById('edit-student-certificate').value = student.certificate_taken ? 'استلم' : 'لا';

                        // ✅ جلب معلومات الدفعة وتحديث الأسعار المخفية
                        const batchSelect = document.getElementById('edit-student-batch');
                        const selectedOption = batchSelect.options[batchSelect.selectedIndex];

                        if (selectedOption) {
                            const requirementsPrice = selectedOption.getAttribute('data-requirements-price') || 0;
                            const certificatePrice = selectedOption.getAttribute('data-certificate-price') || 0;
                            const lostCardPrice = selectedOption.getAttribute('data-lost-card-price') || 0;
                            const branchId = selectedOption.getAttribute('data-branch-id');

                            document.getElementById('edit_requirements_price').value = requirementsPrice;
                            document.getElementById('edit_certificate_price').value = certificatePrice;
                            document.getElementById('edit_lost_card_price').value = lostCardPrice;

                            // ✅ تحميل الكورسات مع تفعيل المختارة
                            if (branchId) {
                                const selectedCourseIds = student.courses ? student.courses.map(c => c.id) : [];
                                await loadBranchCourses(branchId, 'edit-courses-container', true, selectedCourseIds);
                            }
                        }

                        editStudentModal.show();
                    }

                    // ✅ دالة حذف الطالب
                    function deleteStudent(studentId) {
                        if (!confirm('هل أنت متأكد من حذف هذا الطالب؟ سيتم حذف جميع البيانات المتعلقة به ولا يمكن التراجع عن هذا الإجراء.')) {
                            return;
                        }

                        fetch(`/students/${studentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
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

                    // ✅ دالة إضافة بدل فاقد
                    function addLostCard(studentId) {
                        showLostCardModal(studentId);
                    }

                    // ✅ دالة عرض modal بدل الفاقد
                    function showLostCardModal(studentId) {
                        const student = findStudentById(studentId);
                        if (!student) return;

                        // تخزين ID الطالب في المودال لاستخدامه عند الإضافة
                        document.getElementById('lostCardModal').setAttribute('data-current-student-id', studentId);

                        // 1. تحديث البيانات الأساسية
                        document.getElementById('lost-card-student-name').textContent = student.name;
                        document.getElementById('lost-card-batch-name').textContent = student.batch ? student.batch.name : 'غير محدد';
                        document.getElementById('lost-card-student-phone').textContent = student.phone;

                        // 2. معالجة قائمة بدل الفاقد وحساب الإجمالي
                        const container = document.getElementById('lost-cards-container');
                        let html = '';
                        let totalCost = 0;

                        // التعامل مع احتمالية اختلاف تسمية العلاقة (camelCase vs snake_case)
                        const lostCards = student.lostCards || student.lost_cards || [];

                        if (lostCards.length > 0) {
                            lostCards.forEach((card, index) => {
                                // التأكد من وجود السعر
                                const price = parseFloat(card.price || card.lost_card_price || 0);
                                totalCost += price;

                                // تنسيق التاريخ
                                const date = card.created_at ? new Date(card.created_at).toLocaleDateString('ar-EG') : 'غير محدد';
                                const notes = card.notes ? `<p class="card-notes mb-0 text-muted small mt-1"><strong>ملاحظات:</strong> ${card.notes}</p>` : '';

                                html += `
                    <div class="card-item mb-2 p-2 border rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>بدل فاقد #${index + 1}</strong>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-primary fw-bold">${price.toFixed(2)} ج.م</span>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger delete-lost-card-btn"
                                        data-student-id="${student.id}"
                                        data-lost-card-id="${card.id}">
                                    حذف
                                </button>
                            </div>
                        </div>
                        <div class="card-date small text-secondary"><i class="bi bi-calendar"></i> ${date}</div>
                        ${notes}
                    </div>
                `;
                            });
                        } else {
                            html = '<p class="text-muted text-center py-3">لا توجد بدل فاقد مسجلة لهذا الطالب</p>';
                        }

                        container.innerHTML = html;

                        // 3. تحديث الإحصائيات في الهيدر
                        document.getElementById('total-lost-card-cost').textContent = totalCost.toFixed(2) + ' ج.م';
                        document.getElementById('lost-card-count-display').textContent = lostCards.length;

                        // سعر البدل الفاقد الافتراضي من الدفعة
                        // نستخدم lost_card_price من الدفعة، وإذا لم يوجد نستخدم 50 كقيمة افتراضية
                        let defaultBatchPrice = (student.batch && student.batch.lost_card_price) ? parseFloat(student.batch.lost_card_price) : 0;
                        if (!defaultBatchPrice || defaultBatchPrice <= 0) defaultBatchPrice = 50;
                        document.getElementById('lost-card-price').textContent = defaultBatchPrice.toFixed(2) + ' ج.م';

                        // 4. عرض الـ Modal
                        const lostCardModal = new bootstrap.Modal(document.getElementById('lostCardModal'));
                        lostCardModal.show();
                    }

                    // ✅ جلب البيانات للعملاء عبر API
                    async function fetchStudents(page = 1) {
                        document.getElementById('students-table-body').innerHTML = '<tr><td colspan="15" class="text-center"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted">جاري تحميل البيانات...</div></td></tr>';

                        try {
                            const url = `/admin/student-statistics/data?page=${page}&search=${encodeURIComponent(currentSearch)}`;
                            const response = await fetch(url);
                            const data = await response.json();

                            students = data.students.data; // تحديث المصفوفة المحلية
                            currentPage = data.students.current_page;

                            // تحديث الإحصائيات بلوحة القيادة
                            document.getElementById('total-students').textContent = data.statistics.total;
                            document.getElementById('active-students').textContent = data.statistics.active;
                            document.getElementById('withdrawn-students').textContent = data.statistics.withdrawn;
                            if (document.getElementById('total-payments')) {
                                document.getElementById('total-payments').textContent = parseFloat(data.statistics.totalPayments).toFixed(2) + ' ج.م';
                            }

                            populateStudentsTable(students);
                            renderPagination(data.students);
                        } catch (error) {
                            console.error("Error fetching students:", error);
                            document.getElementById('students-table-body').innerHTML = '<tr><td colspan="15" class="text-center text-danger">حدث خطأ أثناء جلب البيانات. الرجاء المحاولة مجدداً</td></tr>';
                        }
                    }

                    // 🆕 رسم أزرار التنقل (Pagination Links)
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

                        // أرقام الصفحات
                        let startPage = Math.max(1, paginationData.current_page - 2);
                        let endPage = Math.min(paginationData.last_page, startPage + 4);

                        if (endPage - startPage < 4) {
                            startPage = Math.max(1, endPage - 4);
                        }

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
                            link.addEventListener('click', function (e) {
                                e.preventDefault();
                                const parent = this.closest('.page-item');
                                if (!parent.classList.contains('disabled') && !parent.classList.contains('active')) {
                                    const page = this.getAttribute('data-page');
                                    fetchStudents(page);
                                }
                            });
                        });
                    }

                    let searchTimeout;
                    const studentSearchInput = document.getElementById('student-search');
                    if (studentSearchInput) {
                        studentSearchInput.addEventListener('input', function () {
                            currentSearch = this.value.trim();
                            // استخدام debounce لمنع الإرسال مع كل حرف
                            clearTimeout(searchTimeout);
                            searchTimeout = setTimeout(() => {
                                fetchStudents(1);
                            }, 500);
                        });
                    }

                    // ✅ زر تحميل الكارت
                    document.getElementById('download-card-btn')?.addEventListener('click', function () {
                        const cardArea = document.getElementById('student-card-area');
                        const studentName = document.getElementById('student-name').textContent;

                        html2canvas(cardArea, {
                            useCORS: true,
                            scale: 2,
                            backgroundColor: '#ffffff'
                        }).then(canvas => {
                            const link = document.createElement('a');
                            link.download = `student-card-${studentName.replace(/\s+/g, '-')}.png`;
                            link.href = canvas.toDataURL("image/png");
                            link.click();
                        }).catch(error => {
                            console.error('Error generating card:', error);
                            alert('حدث خطأ في تحميل البطاقة');
                        });
                    });

                    // ✅ تحديث جدول الطلاب عند التحميل عبر API
                    fetchStudents(1);

                    // إصلاح: تحديث قيمة المستلزمات عند التعديل
                    const editForm = document.getElementById('edit-student-form');
                    if (editForm) {
                        editForm.addEventListener('submit', function (e) {
                            e.preventDefault();

                            const studentId = document.getElementById('edit-student-index').value;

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

                            const formData = new FormData(editForm);
                            formData.append('_method', 'PUT');

                            // تحديث مبلغ جدية الحجز بناءً على الاختيار
                            const depositPaidStatus = document.querySelector('#editStudentModal input[name="deposit_paid_status"]:checked').value;
                            const batchSelect = document.getElementById('edit-student-batch');
                            const selectedOption = batchSelect.options[batchSelect.selectedIndex];
                            const reservationFee = selectedOption.getAttribute('data-reservation-fee');

                            if (depositPaidStatus === 'paid' && reservationFee) {
                                document.getElementById('edit-student-booking-deposit').value = reservationFee;
                                formData.set('deposit_amount', reservationFee);
                            } else {
                                document.getElementById('edit-student-booking-deposit').value = 0;
                                formData.set('deposit_amount', '0');
                            }

                            // تحديث قيمة المستلزمات بناءً على السعر الفعلي
                            const requirementsPaidCheckbox = document.getElementById('edit_requirements_paid');
                            const requirementsPrice = document.getElementById('edit_requirements_price').value || 0;

                            if (requirementsPaidCheckbox.checked && requirementsPrice > 0) {
                                formData.set('requirements_amount', requirementsPrice);
                            } else {
                                formData.set('requirements_amount', '0');
                            }

                            const submitBtn = editForm.querySelector('button[type="submit"]');
                            const originalBtnText = submitBtn.innerHTML;
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';

                            fetch(`/students/${studentId}`, {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error(`HTTP error! status: ${response.status}`);
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    if (data.success) {
                                        // تحديث بيانات الطالب في متغير students المحلي
                                        const studentIndex = students.findIndex(s => s.id == studentId);
                                        if (studentIndex !== -1 && data.student) {
                                            students[studentIndex] = { ...students[studentIndex], ...data.student };
                                        }
                                        // إعادة بناء الجدول بالبيانات المحدثة
                                        populateStudentsTable(students);

                                        editStudentModal.hide();
                                        alert('✅ ' + data.message);
                                    } else {
                                        let errorMsg = data.message || 'خطأ غير معروف';
                                        if (data.errors) {
                                            errorMsg += '\n' + Object.values(data.errors).flat().join('\n');
                                        }
                                        alert('❌ ' + errorMsg);
                                        submitBtn.disabled = false;
                                        submitBtn.innerHTML = originalBtnText;
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('❌ حدث خطأ: ' + error.message);
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnText;
                                });
                        });
                    }

                    // 🟢 عند تغيير الفرع في نموذج إضافة طالب
                    const branchSelect = document.getElementById('branch_id');
                    const batchSelect = document.getElementById('batch_id');
                    const totalAmountInput = document.getElementById('total_amount');

                    if (branchSelect) {
                        branchSelect.addEventListener('change', async function () {
                            const branchId = this.value;

                            // إعادة تعيين قائمة الدفعات
                            batchSelect.innerHTML = '<option value="">جاري التحميل...</option>';
                            totalAmountInput.value = '';

                            if (!branchId) {
                                batchSelect.innerHTML = '<option value="">اختر الفرع أولاً</option>';
                                document.getElementById('courses-container').innerHTML = '<p class="text-muted text-center">اختر الفرع أولاً لعرض الكورسات المتاحة</p>';
                                document.getElementById('courses-summary').classList.add('d-none');
                                return;
                            }

                            try {
                                // جلب الدفعات الخاصة بالفرع المختار
                                const response = await fetch(`/get-batches/${branchId}`, {
                                    method: 'GET',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json'
                                    }
                                });

                                if (!response.ok) {
                                    throw new Error('فشل في جلب البيانات');
                                }

                                const data = await response.json();

                                // تحديث قائمة الدفعات
                                batchSelect.innerHTML = '<option value="">اختر الدفعة</option>';

                                if (data && data.length > 0) {
                                    data.forEach(batch => {
                                        const option = document.createElement('option');
                                        option.value = batch.id;
                                        option.textContent = batch.name;
                                        option.setAttribute('data-annual-price', batch.annual_price || 0);
                                        option.setAttribute('data-reservation-fee', batch.reservation_fee || 0);
                                        option.setAttribute('data-requirements-price', batch.requirements_price || 0);
                                        option.setAttribute('data-certificate-price', batch.certificate_price || 0);
                                        option.setAttribute('data-lost-card-price', batch.lost_card_price || 0);
                                        batchSelect.appendChild(option);
                                    });
                                } else {
                                    batchSelect.innerHTML = '<option value="">لا توجد دفعات لهذا الفرع</option>';
                                }

                                // 🟢 تحميل الكورسات الخاصة بالفرع
                                await loadBranchCourses(branchId, 'courses-container', false);

                            } catch (error) {
                                console.error('Error:', error);
                                batchSelect.innerHTML = '<option value="">حدث خطأ في التحميل</option>';
                                alert('❌ حدث خطأ في تحميل الدفعات: ' + error.message);
                            }
                        });
                    }

                    // عند تغيير الدفعة في نموذج إضافة طالب
                    if (batchSelect) {
                        batchSelect.addEventListener('change', function () {
                            const selectedOption = this.options[this.selectedIndex];

                            if (selectedOption && selectedOption.value) {
                                const annualPrice = selectedOption.getAttribute('data-annual-price');
                                const reservationFee = selectedOption.getAttribute('data-reservation-fee');
                                const requirementsPrice = selectedOption.getAttribute('data-requirements-price') || 0;

                                if (annualPrice) {
                                    totalAmountInput.value = annualPrice;
                                }

                                const depositAmountInput = document.getElementById('deposit_amount');
                                if (depositAmountInput) {
                                    depositAmountInput.value = reservationFee || 0;
                                }

                                const requirementsAmountInput = document.getElementById('add_requirements_amount');
                                if (requirementsAmountInput) {
                                    requirementsAmountInput.setAttribute('data-price', requirementsPrice);

                                    const requirementsPaidCheckbox = document.getElementById('add_requirements_paid');
                                    if (requirementsPaidCheckbox.checked) {
                                        requirementsAmountInput.value = requirementsPrice;
                                    }
                                }
                            } else {
                                totalAmountInput.value = '';
                            }
                        });
                    }

                    // تحديث قيمة جدية الحجز عند تغيير الاختيار
                    const depositRadios = document.querySelectorAll('input[name="deposit_paid_status"]');
                    depositRadios.forEach(radio => {
                        radio.addEventListener('change', function () {
                            const depositAmountInput = document.getElementById('deposit_amount');
                            const batchOption = batchSelect.options[batchSelect.selectedIndex];

                            if (this.value === 'paid' && batchOption && batchOption.value) {
                                const reservationFee = batchOption.getAttribute('data-reservation-fee') || 0;
                                depositAmountInput.value = reservationFee;
                            } else {
                                depositAmountInput.value = 0;
                            }
                        });
                    });

                    // تحديث قيمة المستلزمات عند تغيير الـ checkbox في الإضافة
                    const requirementsPaidCheckbox = document.getElementById('add_requirements_paid');
                    if (requirementsPaidCheckbox) {
                        requirementsPaidCheckbox.addEventListener('change', function () {
                            const batchOption = batchSelect.options[batchSelect.selectedIndex];
                            const requirementsAmountInput = document.getElementById('add_requirements_amount');

                            if (this.checked && batchOption && batchOption.value) {
                                const requirementsPrice = batchOption.getAttribute('data-requirements-price') || 0;
                                requirementsAmountInput.value = requirementsPrice;
                            } else {
                                requirementsAmountInput.value = 0;
                            }
                        });
                    }

                    // Handle edit student requirements
                    const editRequirementsCheckbox = document.getElementById('edit_requirements_paid');
                    if (editRequirementsCheckbox) {
                        editRequirementsCheckbox.addEventListener('change', function () {
                            const requirementsPrice = document.getElementById('edit_requirements_price').value || 0;
                            document.getElementById('edit_requirements_amount').value = this.checked ? requirementsPrice : '0';
                        });
                    }

                    // 🟢 عند تغيير الدفعة في التعديل
                    const editBatchSelect = document.getElementById('edit-student-batch');
                    if (editBatchSelect) {
                        editBatchSelect.addEventListener('change', async function () {
                            const selectedOption = this.options[this.selectedIndex];

                            if (selectedOption && selectedOption.value) {
                                // جلب المبلغ السنوي
                                const batchPrice = selectedOption.getAttribute('data-price') || 0;
                                document.getElementById('edit-student-total-amount').value = batchPrice;

                                // جلب أسعار الإضافات
                                const requirementsPrice = selectedOption.getAttribute('data-requirements-price') || 0;
                                const certificatePrice = selectedOption.getAttribute('data-certificate-price') || 0;
                                const lostCardPrice = selectedOption.getAttribute('data-lost-card-price') || 0;
                                const branchId = selectedOption.getAttribute('data-branch-id');

                                // تحديث الحقول المخفية
                                document.getElementById('edit_requirements_price').value = requirementsPrice;
                                document.getElementById('edit_certificate_price').value = certificatePrice;
                                document.getElementById('edit_lost_card_price').value = lostCardPrice;

                                // إذا كانت المستلزمات مدفوعة، ضع القيمة الجديدة
                                const requirementsPaidCheckbox = document.getElementById('edit_requirements_paid');
                                if (requirementsPaidCheckbox.checked) {
                                    document.getElementById('edit_requirements_amount').value = requirementsPrice;
                                }

                                // 🟢 تحميل الكورسات الجديدة للفرع
                                if (branchId) {
                                    await loadBranchCourses(branchId, 'edit-courses-container', true, []);
                                }
                            }
                        });
                    }

                    // Reset add student form on modal close
                    document.getElementById('addStudentModal').addEventListener('hidden.bs.modal', function () {
                        document.querySelector('#addStudentModal form').reset();
                        const batchSelect = document.getElementById('batch_id');
                        batchSelect.innerHTML = '<option value="">اختر الفرع أولاً</option>';
                        document.getElementById('total_amount').value = '';
                        document.getElementById('courses-container').innerHTML = '<p class="text-muted text-center">اختر الفرع أولاً لعرض الكورسات المتاحة</p>';
                        document.getElementById('courses-summary').classList.add('d-none');
                    });

                    // 🔥 استدعاء دالة إعداد التحديث التلقائي
                    setupAutoPaymentUpdate();

                    // =========== بدل الفاقد ===========

                    // 🟢 إرسال من الـ Modal
                    document.getElementById('submit-lost-card-btn')?.addEventListener('click', function () {
                        const modal = document.getElementById('lostCardModal');
                        const studentId = modal.getAttribute('data-current-student-id');
                        const btn = this;

                        if (!studentId) return;

                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري الإصدار...';

                        fetch(`/students/${studentId}/add-lost-card`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({})
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert('✅ ' + data.message);
                                    location.reload();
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
                                btn.innerHTML = '<i class="bi bi-plus-circle"></i> إصدار بدل فاقد جديد';
                            });
                    });

                    // 🗑️ حذف بدل فاقد من نفس المودال
                    document.getElementById('lost-cards-container')?.addEventListener('click', function (event) {
                        const deleteBtn = event.target.closest('.delete-lost-card-btn');
                        if (!deleteBtn) return;

                        const studentId = deleteBtn.getAttribute('data-student-id');
                        const lostCardId = deleteBtn.getAttribute('data-lost-card-id');
                        if (!studentId || !lostCardId) return;

                        if (!confirm('هل أنت متأكد من حذف بدل الفاقد؟')) {
                            return;
                        }

                        deleteBtn.disabled = true;
                        deleteBtn.textContent = 'جاري الحذف...';

                        fetch(`/students/${studentId}/lost-cards/${lostCardId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert('✅ ' + data.message);
                                    location.reload();
                                } else {
                                    alert('❌ ' + (data.message || 'حدث خطأ أثناء حذف بدل الفاقد'));
                                    deleteBtn.disabled = false;
                                    deleteBtn.textContent = 'حذف';
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('❌ حدث خطأ في الاتصال');
                                deleteBtn.disabled = false;
                                deleteBtn.textContent = 'حذف';
                            });
                    });

                    // ========================================
                    // ✅ Payment Modal Logic
                    // ========================================
                    const paymentModalInstance = new bootstrap.Modal(document.getElementById('paymentModal'));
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

                    function findStudentBySearchTerm(searchTerm) {
                        return students.find(s =>
                            s.name.toLowerCase().includes(searchTerm) ||
                            s.phone.includes(searchTerm)
                        );
                    }

                    paymentSearchBtn.addEventListener('click', function () {
                        const searchTerm = paymentSearchInput.value.toLowerCase().trim();
                        if (!searchTerm) return;

                        const foundStudent = findStudentBySearchTerm(searchTerm);

                        if (foundStudent) {
                            currentStudentForPayment = foundStudent;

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

                    paymentSubmitBtn.addEventListener('click', async function () {
                        if (isPaymentProcessing) return;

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
                            const formData = new FormData();
                            formData.append('_token', '{{ csrf_token() }}');
                            formData.append('amount', amount);
                            formData.append('student_id', currentStudentForPayment.id);

                            const response = await fetch(`/admin/students/${currentStudentForPayment.id}/pay`, {
                                method: 'POST',
                                body: formData
                            });

                            const data = await response.json();

                            if (data.success) {
                                alert('✅ تم تسجيل الدفعة بنجاح!');
                                paymentModalInstance.hide();
                                window.location.reload();
                            } else {
                                alert('❌ ' + (data.message || 'حدث خطأ أثناء إتمام الدفع.'));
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

                    console.log('Page loaded in read-only search mode.');

                    // ✅ دالة عرض modal إعادة الامتحان
                    function showExamRetakeModal(studentId) {
                        const student = findStudentById(studentId);
                        if (!student) return;

                        document.getElementById('examRetakeModal').setAttribute('data-current-student-id', studentId);
                        document.getElementById('exam-retake-student-name').textContent = student.name;
                        document.getElementById('exam-retake-batch-name').textContent = student.batch ? student.batch.name : 'غير محدد';
                        document.getElementById('exam-retake-student-phone').textContent = student.phone;

                        // سعر الإعادة من الدفعة
                        const retakePrice = student.batch && student.batch.exam_retake_price
                            ? parseFloat(student.batch.exam_retake_price) : 0;
                        document.getElementById('exam-retake-unit-price').textContent = retakePrice.toFixed(2) + ' ج.م';

                        // قائمة الإعادات
                        const retakes = student.examRetakes || [];
                        let html = '';
                        let totalCost = 0;
                        if (retakes.length > 0) {
                            retakes.forEach((r, i) => {
                                const price = parseFloat(r.price || 0);
                                totalCost += price;
                                const date = r.created_at ? new Date(r.created_at).toLocaleDateString('ar-EG') : 'غير محدد';
                                html += `
                    <div class="card-item mb-2 p-2 border rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>إعادة #${i + 1}</strong>
                                <div class="small text-secondary"><i class="bi bi-calendar"></i> ${date}</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold" style="color:#6366f1;">${price.toFixed(2)} ج.م</span>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger delete-exam-retake-btn"
                                        data-student-id="${student.id}"
                                        data-retake-id="${r.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>`;
                            });
                        } else {
                            html = '<p class="text-muted text-center py-3">لا توجد إعادات مسجلة لهذا الطالب</p>';
                        }
                        document.getElementById('exam-retakes-container').innerHTML = html;
                        document.getElementById('exam-retake-count-display').textContent = retakes.length;
                        document.getElementById('exam-retake-total-cost').textContent = totalCost.toFixed(2) + ' ج.م';

                        const modal = new bootstrap.Modal(document.getElementById('examRetakeModal'));
                        modal.show();
                    }

                    // ✅ زر تسجيل الإعادة
                    document.getElementById('submit-exam-retake-btn')?.addEventListener('click', function () {
                        const modal = document.getElementById('examRetakeModal');
                        const studentId = modal.getAttribute('data-current-student-id');
                        const btn = this;
                        if (!studentId) return;

                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري التسجيل...';

                        fetch(`/students/${studentId}/add-exam-retake`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({})
                        })
                            .then(r => r.json())
                            .then(data => {
                                if (data.success) {
                                    alert('✅ ' + data.message);
                                    bootstrap.Modal.getInstance(modal)?.hide();
                                    fetchStudents(currentPage);
                                } else {
                                    alert('❌ ' + (data.message || 'حدث خطأ'));
                                }
                            })
                            .catch(() => alert('❌ حدث خطأ في الاتصال'))
                            .finally(() => {
                                btn.disabled = false;
                                btn.innerHTML = '<i class="bi bi-plus-circle"></i> تسجيل إعادة امتحان';
                            });
                    });

                    // حذف إعادة الامتحان
                    document.getElementById('exam-retakes-container')?.addEventListener('click', function (event) {
                        const deleteBtn = event.target.closest('.delete-exam-retake-btn');
                        if (!deleteBtn) return;

                        const studentId = deleteBtn.getAttribute('data-student-id');
                        const retakeId = deleteBtn.getAttribute('data-retake-id');
                        if (!studentId || !retakeId) return;

                        if (!confirm('هل أنت متأكد من حذف هذا السجل؟ سيتم خصم المبلغ من مدفوعات الطالب.')) {
                            return;
                        }

                        deleteBtn.disabled = true;
                        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                        fetch(`/students/${studentId}/remove-exam-retake/${retakeId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert('✅ ' + data.message);
                                    const modal = document.getElementById('examRetakeModal');
                                    bootstrap.Modal.getInstance(modal)?.hide();
                                    fetchStudents(currentPage);
                                } else {
                                    alert('❌ ' + (data.message || 'حدث خطأ أثناء الحذف'));
                                    deleteBtn.disabled = false;
                                    deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('❌ حدث خطأ في الاتصال');
                                deleteBtn.disabled = false;
                                deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';
                            });
                    });
                });
            </script>
            @include('admin.partials.pagination')
</body>

</html>