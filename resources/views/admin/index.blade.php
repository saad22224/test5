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
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="/admin/index">
                                <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" srcset="" style="width: 150px; height: auto;">
                            </a>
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
                <h3>إحصائيات الملف الشخصي</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="col-12 col-lg-9">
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
                                                <h6 class="text-muted font-semibold">الاعضاء المتواجدين</h6>
                                                <h6 class="font-extrabold mb-0">{{ $studentsCount }}</h6>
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
                                                    <i class="bi bi-building"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">عدد الفروع</h6>
                                                <h6 class="font-extrabold mb-0">{{ $branchesCount }}</h6>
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
                                                <h6 class="font-extrabold mb-0">{{ $withdrawnStudents }}</h6>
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
                                                <h6 class="font-extrabold mb-0">{{ $activeStudents }}</h6>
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
                                        <h4>إحصائيات الفروع</h4>
                                        <div class="d-flex gap-2">
                                            <select id="branch-filter" class="form-select">
                                                <option value="all">كل الفروع</option>
                                                @foreach($branches as $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                            <select id="year-filter" class="form-select">
                                                <!-- Options will be populated by JS -->
                                            </select>
                                            <select id="month-filter" class="form-select">
                                                <!-- Options will be populated by JS -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div id="branch-statistics-chart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-12 col-lg-3">
                        <div class="card">
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    // 📊 البيانات الحقيقية من الـ Backend
                                    const chartData = @json($chartData);
                                    const branches = @json($branches);

                                    const yearFilter = document.getElementById('year-filter');
                                    const monthFilter = document.getElementById('month-filter');
                                    const branchFilter = document.getElementById('branch-filter');

                                    const branchChartOptions = {
                                        series: [],
                                        chart: {
                                            type: 'bar',
                                            height: 350
                                        },
                                        plotOptions: {
                                            bar: {
                                                horizontal: false,
                                                columnWidth: '55%',
                                                endingShape: 'rounded'
                                            },
                                        },
                                        dataLabels: {
                                            enabled: false
                                        },
                                        stroke: {
                                            show: true,
                                            width: 2,
                                            colors: ['transparent']
                                        },
                                        xaxis: {
                                            categories: branches.map(b => b.name), // أسماء الفروع ديناميكياً
                                        },
                                        yaxis: {
                                            title: {
                                                text: 'القيم'
                                            }
                                        },
                                        fill: {
                                            opacity: 1
                                        },
                                        tooltip: {
                                            y: {
                                                formatter: function (val) {
                                                    return val
                                                }
                                            }
                                        }
                                    };

                                    const branchChart = new ApexCharts(document.querySelector("#branch-statistics-chart"), branchChartOptions);
                                    branchChart.render();

                                    // 1. ملء قائمة السنوات
                                    function populateYears() {
                                        const years = Object.keys(chartData).sort((a, b) => b - a);
                                        yearFilter.innerHTML = '';
                                        
                                        if (years.length === 0) {
                                            const option = document.createElement('option');
                                            option.textContent = new Date().getFullYear();
                                            option.value = new Date().getFullYear();
                                            yearFilter.appendChild(option);
                                        } else {
                                            years.forEach(year => {
                                                const option = document.createElement('option');
                                                option.value = year;
                                                option.textContent = year;
                                                yearFilter.appendChild(option);
                                            });
                                        }
                                        updateMonthFilter();
                                    }

                                    // 2. ملء قائمة الشهور بناءً على السنة المختارة
                                    function updateMonthFilter() {
                                        const selectedYear = yearFilter.value;
                                        const monthsData = chartData[selectedYear] || {};
                                        const months = Object.keys(monthsData).sort((a, b) => a - b);
                                        
                                        monthFilter.innerHTML = '';
                                        
                                        if (months.length === 0) {
                                            const option = document.createElement('option');
                                            option.textContent = 'لا توجد بيانات';
                                            monthFilter.appendChild(option);
                                        } else {
                                            months.forEach(month => {
                                                const option = document.createElement('option');
                                                option.value = month;
                                                option.textContent = `شهر ${month}`;
                                                monthFilter.appendChild(option);
                                            });
                                        }
                                        updateChart();
                                    }

                                    // 3. تحديث الرسم البياني
                                    function updateChart() {
                                        const year = yearFilter.value;
                                        const month = monthFilter.value;
                                        const selectedBranchId = branchFilter.value;

                                        let studentsData = [];
                                        let incomeData = [];
                                        let expensesData = [];

                                        // تجميع البيانات لكل فرع
                                        branches.forEach(branch => {
                                            // إذا تم اختيار فرع محدد، نصفر باقي الفروع
                                            if (selectedBranchId !== 'all' && branch.id != selectedBranchId) {
                                                studentsData.push(0);
                                                incomeData.push(0);
                                                expensesData.push(0);
                                                return;
                                            }

                                            const branchData = (chartData[year] && chartData[year][month] && chartData[year][month][branch.id]) 
                                                ? chartData[year][month][branch.id] 
                                                : { students: 0, income: 0, expenses: 0 };

                                            studentsData.push(branchData.students);
                                            incomeData.push(branchData.income);
                                            expensesData.push(branchData.expenses);
                                        });


                                        branchChart.updateSeries([
                                            { name: 'عدد الطلاب', data: studentsData },
                                            { name: 'الدخل', data: incomeData },
                                            { name: 'المصروفات', data: expensesData }
                                        ]);
                                    }

                                    yearFilter.addEventListener('change', updateMonthFilter);
                                    monthFilter.addEventListener('change', updateChart);
                                    branchFilter.addEventListener('change', updateChart);

                                    // Initial population
                                    populateYears();
                                });
                            </script>
                            <div class="card-body py-4 px-5">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xl">
                                        <img src="https://i.pinimg.com/1200x/4b/c2/de/4bc2de8c19481edc40bdb6f72bc1a2b8.jpg"
                                            alt="Face 1">
                                    </div>
                                    <div class="ms-3 name">
                                        <h5 class="font-bold">مستر وائل</h5>
                                        <h6 class="text-muted mb-0"> </h6>
                                    </div>
                                    <div class="dropdown ms-auto">
                                        <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="{{ route('admin.logout') }}">
    <i class="icon-mid bi bi-box-arrow-left me-2"></i> تسجيل خروج
</a></li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4>الفروع النشطه</h4>
                                @php
                                    use App\Models\Branch;
                                    $branches = Branch::all();
                                @endphp
                            </div>
                            <div class="card-content pb-4">
                                @foreach($branches as $branch)
                                <div class="recent-message d-flex px-4 py-3">
                                    <div class="avatar avatar-lg">
                                    </div>
                                    <div class="name ms-4">
                                        <h5 class="mb-1">فرع {{ $branch->name }}</h5>
                                        <h6 class="text-muted mb-0">{{ $branch->manager_name }}</h6>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                </section>
            </div>
        </div>

    @include('admin.partials.pagination')
    <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>

    <script src="assets/js/main.js"></script>
</body>

</html>
