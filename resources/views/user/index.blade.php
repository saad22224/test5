<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - لوحة تحكم Mazer</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <link rel="stylesheet" href="assets/vendors/iconly/bold.css">

    <link rel="stylesheet" href="assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">
    <style>
        .notifications-container {
            width: 320px;
            height: auto;
            font-size: 0.875rem;
            line-height: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: fixed;
            bottom: 20px;
            right: -400px; /* Start off-screen */
            z-index: 1050;
            transition: right 0.5s ease-in-out;
            direction: rtl; /* For right-to-left layout */
        }

        .notifications-container.show {
            right: 20px; /* Slide in */
        }

        .flex {
            display: flex;
        }

        .flex-shrink-0 {
            flex-shrink: 0;
        }

        .success {
            padding: 1rem;
            border-radius: 0.375rem;
            background-color: rgb(240 253 244);
        }

        .succes-svg {
            color: rgb(74 222 128);
            width: 1.25rem;
            height: 1.25rem;
        }

        .success-prompt-wrap {
            margin-right: 0.75rem; /* Changed from margin-left for RTL */
            margin-left: 0;
        }

        .success-prompt-heading {
            font-weight: bold;
            color: rgb(22 101 52);
        }

        .success-prompt-prompt {
            margin-top: 0.5rem;
            color: rgb(21 128 61);
        }

        .success-button-container {
            display: flex;
            margin-top: 0.875rem;
            margin-bottom: -0.375rem;
        }

        .success-button-secondary {
            padding: 0.375rem 0.5rem;
            background-color: transparent;
            color: #065F46;
            font-size: 0.875rem;
            line-height: 1.25rem;
            border-radius: 0.375rem;
            border: none;
        }
        /* ⬅️ ستايل جديد للهيدر */
        .branch-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .branch-welcome h2 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .branch-welcome p {
            margin: 0.5rem 0 0 0;
            font-size: 1rem;
            opacity: 0.9;
        }

        .logout-btn {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logout-btn:hover {
            background-color: white;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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
                            <a href="/user"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" srcset="" style="width: 150px; height: auto;"></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">القائمة</li>
                        <li class="sidebar-item active ">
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

                        <li class="sidebar-item ">
                            <a href="/student-statistics" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>إحصائيات الطلاب</span>
                            </a>
                        </li>

                        <li class="sidebar-item ">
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
<!-- ⬅️ هيدر جديد مع الترحيب وزرار تسجيل الخروج -->
<div class="branch-header">
                <div class="branch-welcome">
                    <h2>مرحباً بك في فرع {{ $branch->name ?? 'الفرع' }}</h2>
                    <p>المدير: {{ $branch->manager_name ?? 'غير محدد' }}</p>
                </div>
                <a href="{{ route('branch.logout') }}" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    تسجيل الخروج
                </a>
            </div>
            <div class="page-heading">
                <h3>إحصائيات الملف الشخصي</h3>
            </div>
            <div class="page-content">
                <section class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-4">
                                        <label for="batch-filter" class="form-label">اختر الدفعة</label>
                                        <select id="batch-filter" class="form-select">
                                            <option value="" disabled selected>اختر دفعة...</option>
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
                    </div>
                </section>
                <section class="row">
                    <div class="col-12">
                        <div class="row">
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
                                                <h6 class="text-muted font-semibold">اجمالي عدد الطلاب </h6>
                                                <h6 class="font-extrabold mb-0" id="total-students">{{ $totalStudents }}</h6>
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
                                                <h6 class="text-muted font-semibold">الطلاب ال سحبو الاشتراك</h6>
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
                                                <div class="stats-icon purple">
                                                    <i class="iconly-boldAdd-User"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">الاعضاء النشطه</h6>
                                                <h6 id="active-students" class="font-extrabold mb-0">{{ $activeStudents }}</h6>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Notification Toast -->
            <div class="notifications-container" id="welcome-notification">
                <div class="success">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="succes-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="success-prompt-wrap">
                            <p class="success-prompt-heading">تم تسجيل الدخول بنجاح</p>
                            <div class="success-prompt-prompt">
                                <p>مرحباً بعودتك! نتمنى لك يوماً سعيداً.</p>
                            </div>
                            <div class="success-button-container">
                                <button type="button" class="success-button-secondary" id="dismiss-notification">إخفاء</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
            <script src="assets/js/bootstrap.bundle.min.js"></script>

            <script>
document.addEventListener('DOMContentLoaded', function () {
    // عناصر عرض البيانات
    const totalStudentsEl = document.getElementById('total-students');
    const withdrawnStudentsEl = document.getElementById('withdrawn-students');
    const activeStudentsEl = document.getElementById('active-students');
    
    // عنصر القائمة المنسدلة
    const batchFilter = document.getElementById('batch-filter');

    // تحديث البيانات عند تغيير الدفعة
    batchFilter.addEventListener('change', function() {
        const batchId = this.value;
        
        // إظهار loader أثناء التحميل (اختياري)
        totalStudentsEl.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        withdrawnStudentsEl.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        activeStudentsEl.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        
        // إرسال طلب AJAX للحصول على البيانات
        fetch(`/branch/batch-statistics/${batchId}`)
            .then(response => response.json())
            .then(data => {
                // تحديث الأرقام
                totalStudentsEl.innerText = data.totalStudents;
                withdrawnStudentsEl.innerText = data.withdrawnStudents;
                activeStudentsEl.innerText = data.activeStudents;
            })
            .catch(error => {
                console.error('خطأ في تحميل البيانات:', error);
                // إعادة القيم الأصلية في حالة الخطأ
                totalStudentsEl.innerText = '0';
                withdrawnStudentsEl.innerText = '0';
                activeStudentsEl.innerText = '0';
            });
    });

    // Notification logic
    const notification = document.getElementById('welcome-notification');
    const dismissButton = document.getElementById('dismiss-notification');

    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 500);

    // Hide notification on button click
    dismissButton.addEventListener('click', () => {
        notification.classList.remove('show');
    });

    // Auto-hide after 6 seconds
    setTimeout(() => { 
        notification.classList.remove('show'); 
    }, 6000);
});
</script>


            <script src="assets/js/main.js"></script>
    @include('user.partials.pagination')
</body>

</html>
