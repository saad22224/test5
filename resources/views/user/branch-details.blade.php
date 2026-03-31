<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الفرع - لوحة تحكم Mazer</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.css">

    <link rel="stylesheet" href="assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/vendors/iconly/bold.css">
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

                        <li class="sidebar-item">
                            <a href="/monthly-statistics" class='sidebar-link'>
                                <i class="bi bi-calendar-date-fill"></i>
                                <span>احصائيات الشهر</span>
                            </a>
                        </li>
                        <li class="sidebar-item ">
                            <a href="student-statistics.html" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>إحصائيات الطلاب</span>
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
                            <h3 id="branch-name"></h3>
                            <p class="text-subtitle text-muted">تفاصيل بيانات الفرع</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">لوحة التحكم</a></li>
                                    <li class="breadcrumb-item" aria-current="page"><a href="index.html#">احصائيات
                                            الفروع</a></li>
                                    <li class="breadcrumb-item active" aria-current="page" id="breadcrumb-branch-name">
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <select id="year-filter" class="form-select">
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="month-filter" class="form-select">
                                <option value="">كل الشهور</option>
                                @for ($m=1; $m<=12; $m++)
                                    <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>شهر {{ $m }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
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
                                            <h6 id="total-students" class="font-extrabold mb-0">...</h6>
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
                                            <h6 id="active-students" class="font-extrabold mb-0">...</h6>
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
                                            <h6 id="withdrawn-students" class="font-extrabold mb-0">...</h6>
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
                                            <h6 id="net-profit" class="font-extrabold mb-0">...</h6>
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
                                    <h4 class="card-title">الدخل والمصروفات الشهرية</h4>
                                </div>
                                <div class="card-body">
                                    <div id="income-expense-chart"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">قائمة الطلاب</h4>
                                    <input type="text" id="student-search" class="form-control mt-2"
                                        placeholder="ابحث عن طالب بالاسم أو الرقم...">
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-lg">
                                            <thead>
                                                <tr>
                                                    <th>الاسم</th>
                                                    <th>رقم الطالب</th>
                                                    <th>رقم ولي الأمر</th>
                                                    <th>تاريخ الانضمام</th>
                                                    <th>اجمالي المبلغ المراد دفعه</th>
                                                    <th>الحالة</th>
                                                    <th>طباعه البطاقه</th>
                                                </tr>
                                            </thead>
                                            <tbody id="students-table-body">
                                                <!-- Student rows will be inserted here by JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="pagination-container" class="mt-4">
                                        <!-- Pagination links will be inserted here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">جدول المصروفات</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-lg">
                                            <thead>
                                                <tr>
                                                    <th>نوع المصروف</th>
                                                    <th>المبلغ</th>
                                                    <th>التاريخ</th>
                                                    <th>ملاحظات</th>
                                                </tr>
                                            </thead>
                                            <tbody id="expenses-table-body">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            
        </div>
    </div>
    <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const yearFilter = document.getElementById('year-filter');
            const monthFilter = document.getElementById('month-filter');
            const studentSearch = document.getElementById('student-search');
            let chart;
            let currentPage = 1;

            function populateStudentsTable(students) {
                const tableBody = document.getElementById('students-table-body');
                tableBody.innerHTML = ''; 
                
                if (students.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="7" class="text-center">لا توجد بيانات طلاب حالياً.</td></tr>';
                    return;
                }

                students.forEach(student => {
                    const row = `<tr>
                        <td>${student.name}</td>
                        <td>${student.id}</td>
                        <td>${student.parent_phone || student.phone || '---'}</td>
                        <td>${new Date(student.created_at).toLocaleDateString('ar-EG')}</td>
                        <td>${(parseFloat(student.paid_amount) || 0).toLocaleString('ar-EG', { style: 'currency', currency: 'EGP' })}</td>
                        <td><span class="badge ${student.status === 'نشط' ? 'bg-success' : 'bg-danger'}">${student.status}</span></td>
                        <td><button class="btn btn-primary btn-sm" onclick="printStudentCard(${student.id})">طباعة</button></td>
                    </tr>`;
                    tableBody.innerHTML += row;
                });
            }

            function renderPagination(data) {
                const container = document.getElementById('pagination-container');
                container.innerHTML = '';

                if (data.last_page <= 1) return;

                let html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
                
                // زر السابق
                html += `<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${data.current_page - 1}">السابق</a>
                </li>`;

                // أرقام الصفحات
                for (let i = 1; i <= data.last_page; i++) {
                    if (i === 1 || i === data.last_page || (i >= data.current_page - 2 && i <= data.current_page + 2)) {
                        html += `<li class="page-item ${i === data.current_page ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
                    } else if (i === data.current_page - 3 || i === data.current_page + 3) {
                        html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }
                }

                // زر التالي
                html += `<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${data.current_page + 1}">التالي</a>
                </li>`;

                html += '</ul></nav>';
                container.innerHTML = html;

                // إضافة أحداث الكليك
                container.querySelectorAll('.page-link').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        const page = parseInt(e.target.dataset.page);
                        if (page && page !== currentPage) {
                            currentPage = page;
                            updatePageData();
                        }
                    });
                });
            }

            function updatePageData() {
                const year = yearFilter.value;
                const month = monthFilter.value;
                const search = studentSearch.value;

                // إظهار حالة التحميل
                document.getElementById('students-table-body').innerHTML = '<tr><td colspan="7" class="text-center"><div class="spinner-border text-primary" role="status"></div></td></tr>';

                fetch(`/branch-details/data?year=${year}&month=${month}&search=${search}&page=${currentPage}`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) return;

                        // تحديث الإحصائيات
                        document.getElementById('total-students').textContent = data.stats.totalStudents;
                        document.getElementById('active-students').textContent = data.stats.activeStudents;
                        document.getElementById('withdrawn-students').textContent = data.stats.withdrawnStudents;
                        document.getElementById('net-profit').textContent = data.stats.netProfit.toLocaleString('ar-EG', { style: 'currency', currency: 'EGP' });
                        
                        document.getElementById('branch-name').textContent = `تفاصيل فرع ${data.branch_name}`;
                        document.getElementById('breadcrumb-branch-name').textContent = data.branch_name;

                        // ملء جدول الطلاب والتقسيم
                        populateStudentsTable(data.students.data);
                        renderPagination(data.students);

                        // ملء جدول المصروفات
                        const expensesTableBody = document.getElementById('expenses-table-body');
                        expensesTableBody.innerHTML = ''; 
                        if (data.expensesDetails.length === 0) {
                            expensesTableBody.innerHTML = '<tr><td colspan="4" class="text-center">لا توجد مصروفات مسجلة لهذه الفترة.</td></tr>';
                        } else {
                            data.expensesDetails.forEach(expense => {
                                const row = `<tr>
                                    <td>${expense.type}</td>
                                    <td>${expense.amount.toLocaleString('ar-EG', { style: 'currency', currency: 'EGP' })}</td>
                                    <td>${expense.date}</td>
                                    <td>${expense.notes || '---'}</td>
                                </tr>`;
                                expensesTableBody.innerHTML += row;
                            });
                        }

                        // تحديث الرسم البياني
                        renderChart(data.chartData);
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                        document.getElementById('students-table-body').innerHTML = '<tr><td colspan="7" class="text-center text-danger">حدث خطأ أثناء تحميل البيانات.</td></tr>';
                    });
            }

            function renderChart(chartData) {
                if (chart) chart.destroy();
                const container = document.querySelector("#income-expense-chart");
                container.innerHTML = '';
                
                if (chartData.labels.length === 0) {
                    container.innerHTML = '<p class="text-center py-5">لا توجد بيانات كافية للرسم البياني.</p>';
                    return;
                }

                const chartOptions = {
                    series: [{ name: 'الدخل', data: chartData.income }, { name: 'المصروفات', data: chartData.expenses }],
                    chart: { type: 'bar', height: 350, fontFamily: 'Nunito' },
                    colors: ['#435ebe', '#ff7976'],
                    plotOptions: { bar: { horizontal: false, columnWidth: '55%', borderRadius: 5 } },
                    dataLabels: { enabled: false },
                    stroke: { show: true, width: 2, colors: ['transparent'] },
                    xaxis: { categories: chartData.labels },
                    yaxis: { title: { text: 'المبلغ (ج.م)' } },
                    fill: { opacity: 1 },
                    tooltip: { y: { formatter: (val) => val.toLocaleString('ar-EG', { style: 'currency', currency: 'EGP' }) } }
                };

                chart = new ApexCharts(container, chartOptions);
                chart.render();
            }

            // أحداث التغيير
            yearFilter.addEventListener('change', () => { currentPage = 1; updatePageData(); });
            monthFilter.addEventListener('change', () => { currentPage = 1; updatePageData(); });
            
            let debounceTimer;
            studentSearch.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    currentPage = 1;
                    updatePageData();
                }, 500);
            });

            // التحميل الأول
            updatePageData();

            // Highlight the active branch in the sidebar
            const params = new URLSearchParams(window.location.search);
            const currentBranch = params.get('branch');
            if (currentBranch) {
                const sidebarLinks = document.querySelectorAll('.sidebar-item.has-sub .submenu .submenu-item a');
                sidebarLinks.forEach(link => {
                    const linkBranch = new URLSearchParams(link.search).get('branch');
                    if (linkBranch === currentBranch) {
                        link.parentElement.classList.add('active');
                    }
                });
            }
        });
    </script>
    @include('user.partials.pagination')
</body>

</html>
