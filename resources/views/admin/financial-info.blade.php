<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معلومات مالية - لوحة تحكم Mazer</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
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

                        <li class="sidebar-item active">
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

                        <li class="sidebar-item">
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
                <h3>نظرة عامة مالية</h3>
            </div>
            <div class="page-content">
                <section class="row">
                    <div class="col-12">
                        <!-- الفلاتر -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="branch-filter" class="form-label">الفرع</label>
                                <select id="branch-filter" class="form-select">
                                    <option value="all">كل الفروع</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="batch-filter" class="form-label">الدفعة</label>
                                <select id="batch-filter" class="form-select">
                                    <option value="all">كل الدفعات</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="month-filter" class="form-label">الشهر</label>
                                <select id="month-filter" class="form-select">
                                    <option value="all">كل الشهور</option>
                                    <option value="1">يناير</option>
                                    <option value="2">فبراير</option>
                                    <option value="3">مارس</option>
                                    <option value="4">أبريل</option>
                                    <option value="5">مايو</option>
                                    <option value="6">يونيو</option>
                                    <option value="7">يوليو</option>
                                    <option value="8">أغسطس</option>
                                    <option value="9">سبتمبر</option>
                                    <option value="10">أكتوبر</option>
                                    <option value="11">نوفمبر</option>
                                    <option value="12">ديسمبر</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="date-filter" class="form-label">تاريخ محدد</label>
                                <input type="date" id="date-filter" class="form-control">
                            </div>
                        </div>

                        <!-- البطاقات الإحصائية -->
                        <div class="row">
                            <!-- 🆕 المجموع المطلوب -->
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon blue">
                                                    <i class="iconly-boldDocument"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">المجموع المطلوب</h6>
                                                <h6 id="total-required-amount" class="font-extrabold mb-0">...</h6>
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
                                                <div class="stats-icon green">
                                                    <i class="iconly-boldWallet"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">إجمالي الدخل الكلي</h6>
                                                <h6 id="total-overall-income" class="font-extrabold mb-0">...</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 🆕 المتبقي من المجموع -->
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon red">
                                                    <i class="iconly-boldTime-Circle"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">المتبقي من المجموع</h6>
                                                <h6 id="total-remaining-amount" class="font-extrabold mb-0">...</h6>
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
                                                <h6 class="text-muted font-semibold">إجمالي المصروفات الكلية</h6>
                                                <h6 id="total-overall-expenses" class="font-extrabold mb-0">...</h6>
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
                                                    <i class="iconly-boldBookmark"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">صافي الربح</h6>
                                                <h6 id="amount-in-branch" class="font-extrabold mb-0">...</h6>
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
                                                <div class="stats-icon purple">
                                                    <i class="iconly-boldBuy"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">البنك</h6>
                                                <h6 id="saved-amount" class="font-extrabold mb-0">...</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- جدول تفاصيل الفروع المالية -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>تفاصيل الفروع المالية</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-lg">
                                                <thead>
                                                    <tr>
                                                        <th>الفرع</th>
                                                        <th>الدخل</th>
                                                        <th>المصروفات</th>
                                                        <th>صافي الربح</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="financial-branches-table-body">
                                                    <tr>
                                                        <td colspan="4" class="text-center">جاري تحميل البيانات...</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- جدول المصروفات الفعلية -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>تفاصيل المصروفات (اللي اتصرف)</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-lg">
                                                <thead>
                                                    <tr>
                                                        <th>التاريخ</th>
                                                        <th>الفرع</th>
                                                        <th>الدفعة</th>
                                                        <th>التصنيف</th>
                                                        <th>الوصف</th>
                                                        <th>المبلغ</th>
                                                        <th>الإجراءات</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="expense-details-table-body">
                                                    <tr>
                                                        <td colspan="7" class="text-center">جاري تحميل البيانات...</td>
                                                    </tr>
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

                        <!-- الرسم البياني -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>توزيع الدخل والمصروفات</h4>
                                    </div>
                                    <div class="card-body">
                                        <div id="income-expense-chart"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

        </div>
    </div>

    <!-- Modal تعديل مصروف -->
    <div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editExpenseModalLabel">تعديل المصروف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-expense-id">
                    <div class="mb-3">
                        <label for="edit-expense-amount" class="form-label">المبلغ</label>
                        <input type="number" class="form-control" id="edit-expense-amount" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-expense-category" class="form-label">التصنيف</label>
                        <input type="text" class="form-control" id="edit-expense-category" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-expense-description" class="form-label">الوصف</label>
                        <textarea class="form-control" id="edit-expense-description" rows="2"></textarea>
                    </div>
                    <div>
                        <label for="edit-expense-date" class="form-label">التاريخ (غير قابل للتعديل)</label>
                        <input type="date" class="form-control" id="edit-expense-date" disabled>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="save-expense-edit-btn">حفظ التعديلات</button>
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
    const branchFilter = document.getElementById('branch-filter');
    const batchFilter = document.getElementById('batch-filter');
    const monthFilter = document.getElementById('month-filter');
    const dateFilter = document.getElementById('date-filter');
    const totalOverallIncomeEl = document.getElementById('total-overall-income');
    const totalOverallExpensesEl = document.getElementById('total-overall-expenses');
    const totalRequiredAmountEl = document.getElementById('total-required-amount');
    const totalRemainingAmountEl = document.getElementById('total-remaining-amount');
    const amountInBranchEl = document.getElementById('amount-in-branch');
    const savedAmountEl = document.getElementById('saved-amount');
    const financialBranchesTableBody = document.getElementById('financial-branches-table-body');
    const expenseDetailsTableBody = document.getElementById('expense-details-table-body');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const editExpenseModalEl = document.getElementById('editExpenseModal');
    const editExpenseModal = editExpenseModalEl ? new bootstrap.Modal(editExpenseModalEl) : null;
    const saveExpenseEditBtn = document.getElementById('save-expense-edit-btn');
    let currentExpenses = [];

    let chart;
    let allBatches = [];
    let availableMonths = [];
    let currentPage = 1;

    // 🔥 دالة تنسيق المبالغ بالعربي
    function formatCurrency(amount) {
        const num = parseFloat(amount) || 0;
        return num.toLocaleString('ar-EG', { 
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' ج.م';
    }

    function formatDate(dateValue) {
        if (!dateValue) return '-';
        const date = new Date(dateValue);
        if (Number.isNaN(date.getTime())) return dateValue;
        return date.toLocaleDateString('ar-EG');
    }

    // تحميل جميع الدفعات
    async function loadAllBatches() {
        try {
            const branches = @json($branches);
            allBatches = [];
            
            for (const branch of branches) {
                try {
                    const response = await fetch(`/get-batches/${branch.id}`);
                    if (response.ok) {
                        const branchBatches = await response.json();
                        
                        branchBatches.forEach(batch => {
                            batch.branch_id = branch.id;
                            batch.branch_name = branch.name;
                        });
                        
                        allBatches = allBatches.concat(branchBatches);
                    }
                } catch (e) {
                    console.warn(`تخطي الفرع ${branch.name}:`, e);
                }
            }
            
            updateBatchFilter('all');
        } catch (error) {
            console.error('خطأ في جلب الدفعات:', error);
        }
    }

    // تحديث قائمة الدفعات
    function updateBatchFilter(branchId) {
        const currentBatchValue = batchFilter.value;
        batchFilter.innerHTML = '<option value="all">كل الدفعات</option>';
        
        let filteredBatches = allBatches;
        if (branchId !== 'all') {
            filteredBatches = allBatches.filter(batch => batch.branch_id == branchId);
        }

        filteredBatches.forEach(batch => {
            const option = document.createElement('option');
            option.value = batch.id;
            option.textContent = batch.name;
            batchFilter.appendChild(option);
        });

        const batchExists = Array.from(batchFilter.options).some(opt => opt.value === currentBatchValue);
        if (batchExists && branchId === 'all') {
            batchFilter.value = currentBatchValue;
        } else {
            batchFilter.value = 'all';
        }
    }

    // جلب الشهور المتاحة
    async function loadAvailableMonths() {
        const branchId = branchFilter.value;
        const batchId = batchFilter.value;

        try {
            let url = `/admin/api/available-months?branch_id=${branchId}&batch_id=${batchId}`;
            const response = await fetch(url);
            
            if (response.ok) {
                const data = await response.json();
                availableMonths = Array.isArray(data) ? data : [];
            } else {
                availableMonths = [];
            }
            
            updateMonthFilter();
        } catch (error) {
            console.error('خطأ في جلب الشهور:', error);
            availableMonths = [];
            updateMonthFilter();
        }
    }

    // تحديث قائمة الشهور
    function updateMonthFilter() {
        const currentMonthValue = monthFilter.value;
        const monthNames = {
            1: 'يناير', 2: 'فبراير', 3: 'مارس', 4: 'أبريل',
            5: 'مايو', 6: 'يونيو', 7: 'يوليو', 8: 'أغسطس',
            9: 'سبتمبر', 10: 'أكتوبر', 11: 'نوفمبر', 12: 'ديسمبر'
        };

        monthFilter.innerHTML = '<option value="all">كل الشهور</option>';

        if (!availableMonths || availableMonths.length === 0) {
            Object.keys(monthNames).forEach(month => {
                const option = document.createElement('option');
                option.value = month;
                option.textContent = monthNames[month];
                monthFilter.appendChild(option);
            });
        } else {
            availableMonths.sort((a, b) => a - b).forEach(month => {
                const option = document.createElement('option');
                option.value = month;
                option.textContent = monthNames[month];
                monthFilter.appendChild(option);
            });
        }

        const monthExists = Array.from(monthFilter.options).some(opt => opt.value === currentMonthValue);
        if (monthExists) {
            monthFilter.value = currentMonthValue;
        } else {
            monthFilter.value = 'all';
        }
    }

    // جلب البيانات المالية
    async function loadFinancialData(page = 1) {
        currentPage = page;
        const branchId = branchFilter.value;
        const batchId = batchFilter.value;
        const month = monthFilter.value;
        const date = dateFilter.value;

        // 🔥 عرض رسالة تحميل
        totalOverallIncomeEl.textContent = 'جاري التحميل...';
        totalOverallExpensesEl.textContent = 'جاري التحميل...';
        if(totalRequiredAmountEl) totalRequiredAmountEl.textContent = 'جاري التحميل...';
        if(totalRemainingAmountEl) totalRemainingAmountEl.textContent = 'جاري التحميل...';
        amountInBranchEl.textContent = 'جاري التحميل...';
        savedAmountEl.textContent = 'جاري التحميل...';

        try {
            const params = new URLSearchParams();
            params.append('branch_id', branchId);
            params.append('batch_id', batchId);
            params.append('month', month);
            params.append('page', currentPage);
            if (date) {
                params.append('date', date);
            }

            const url = `/admin/api/financial-data?${params.toString()}`;

            console.log('📊 جلب البيانات من:', url);

            const response = await fetch(url);
            
            if (!response.ok) {
                console.error('❌ خطأ في الاستجابة:', response.status, response.statusText);
                const errorText = await response.text();
                console.error('تفاصيل الخطأ:', errorText);
                resetFinancialData();
                return;
            }

            const data = await response.json();
            console.log('✅ البيانات المستلمة:', data);

            // 🔥 FIX: التحقق فقط من وجود الـ data object نفسه
            if (!data || data.error) {
                console.warn('⚠️ خطأ في البيانات:', data?.error || 'لا توجد بيانات');
                resetFinancialData();
                return;
            }

            // ✅ عرض البيانات حتى لو كانت صفر
            updateFinancialUI(data);
            
        } catch (error) {
            console.error('❌ خطأ في جلب البيانات المالية:', error);
            resetFinancialData();
        }
    }

    function resetFinancialData() {
        totalOverallIncomeEl.textContent = formatCurrency(0);
        totalOverallExpensesEl.textContent = formatCurrency(0);
        if(totalRequiredAmountEl) totalRequiredAmountEl.textContent = formatCurrency(0);
        if(totalRemainingAmountEl) totalRemainingAmountEl.textContent = formatCurrency(0);
        amountInBranchEl.textContent = formatCurrency(0);
        savedAmountEl.textContent = formatCurrency(0);
        financialBranchesTableBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-info-circle me-2"></i>لا توجد بيانات مالية</td></tr>';
        if (expenseDetailsTableBody) {
            expenseDetailsTableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-info-circle me-2"></i>لا توجد مصروفات</td></tr>';
        }
        currentExpenses = [];
        const container = document.getElementById('pagination-container');
        if (container) container.innerHTML = '';
        
        if (chart) {
            chart.destroy();
        }
        document.getElementById('income-expense-chart').innerHTML = '<div class="text-center text-muted py-5"><i class="bi bi-bar-chart fs-1 d-block mb-3 opacity-25"></i><p>لا توجد بيانات لعرض الرسم البياني</p></div>';
    }

    function updateFinancialUI(data) {
        console.log('🎨 تحديث الواجهة بالبيانات:', data);

        // 🔥 تحديث البطاقات - حتى لو القيم صفر
        const totalOverallIncome = parseFloat(data.all_branches_income) || 0;
        const totalOverallExpenses = parseFloat(data.all_branches_expenses) || 0;
        const totalRequired = parseFloat(data.total_required_amount) || 0;
        const totalRemaining = parseFloat(data.total_remaining_amount) || 0;
        const netProfit = totalOverallIncome - totalOverallExpenses;
        const savedAmount = parseFloat(data.saved_amount) || 0;

        console.log('💰 القيم المحسوبة:', {
            income: totalOverallIncome,
            expenses: totalOverallExpenses,
            required: totalRequired,
            remaining: totalRemaining,
            profit: netProfit,
            saved: savedAmount
        });

        totalOverallIncomeEl.textContent = formatCurrency(totalOverallIncome);
        totalOverallExpensesEl.textContent = formatCurrency(totalOverallExpenses);
        if(totalRequiredAmountEl) totalRequiredAmountEl.textContent = formatCurrency(totalRequired);
        if(totalRemainingAmountEl) totalRemainingAmountEl.textContent = formatCurrency(totalRemaining);
        amountInBranchEl.textContent = formatCurrency(netProfit);
        savedAmountEl.textContent = formatCurrency(savedAmount);

        // تحديث جدول الفروع
        financialBranchesTableBody.innerHTML = '';
        if (data.branches && data.branches.length > 0) {
            data.branches.forEach(branch => {
                const income = parseFloat(branch.income) || 0;
                const expenses = parseFloat(branch.expenses) || 0;
                const profit = income - expenses;
                
                const row = `<tr>
                    <td><strong>${branch.name}</strong></td>
                    <td class="text-success fw-semibold">${formatCurrency(income)}</td>
                    <td class="text-danger fw-semibold">${formatCurrency(expenses)}</td>
                    <td class="${profit >= 0 ? 'text-success' : 'text-danger'} fw-bold">${formatCurrency(profit)}</td>
                </tr>`;
                financialBranchesTableBody.innerHTML += row;
            });
        } else {
            financialBranchesTableBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4"><i class="bi bi-info-circle me-2"></i>لا توجد فروع</td></tr>';
        }

        if (expenseDetailsTableBody) {
            expenseDetailsTableBody.innerHTML = '';
            currentExpenses = Array.isArray(data.expenses.data) ? data.expenses.data : [];
            if (data.expenses.data && data.expenses.data.length > 0) {
                data.expenses.data.forEach(expense => {
                    const row = `<tr>
                        <td>${formatDate(expense.transaction_date)}</td>
                        <td>${expense.branch_name || '-'}</td>
                        <td>${expense.batch_name || 'كل الدفعات'}</td>
                        <td>${expense.category || '-'}</td>
                        <td>${expense.description || '-'}</td>
                        <td class="text-danger fw-semibold">${formatCurrency(expense.amount)}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary edit-expense-btn" data-id="${expense.id}">تعديل</button>
                            <button type="button" class="btn btn-sm btn-danger delete-expense-btn" data-id="${expense.id}">حذف</button>
                        </td>
                    </tr>`;
                    expenseDetailsTableBody.innerHTML += row;
                });
            } else {
                expenseDetailsTableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-info-circle me-2"></i>لا توجد مصروفات مطابقة للفلاتر</td></tr>';
            }
            renderPagination(data.expenses);
        }

        updateChart(data);
    }

    function renderPagination(data) {
        const container = document.getElementById('pagination-container');
        if (!container) return;
        container.innerHTML = '';

        if (!data || data.last_page <= 1) return;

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
                    loadFinancialData(page);
                }
            });
        });
    }

    function updateChart(data) {
        if (chart) {
            chart.destroy();
            chart = null;
        }
        
        const chartContainer = document.getElementById('income-expense-chart');
        if (!chartContainer) return;
        chartContainer.innerHTML = '';

        if (!data.branches || data.branches.length === 0) {
            chartContainer.innerHTML = '<div class="text-center text-muted py-5"><i class="bi bi-bar-chart fs-1 d-block mb-3 opacity-25"></i><p>لا توجد بيانات لعرض الرسم البياني</p></div>';
            return;
        }

        const categories = data.branches.map(b => b.name);
        const incomeData = data.branches.map(b => parseFloat(b.income) || 0);
        const expensesData = data.branches.map(b => parseFloat(b.expenses) || 0);

        const chartOptions = {
            series: [
                { name: 'الدخل', data: incomeData },
                { name: 'المصروفات', data: expensesData }
            ],
            chart: { 
                type: 'bar', 
                height: 350,
                toolbar: { show: true },
                fontFamily: 'Nunito, sans-serif'
            },
            plotOptions: { 
                bar: { 
                    horizontal: false, 
                    columnWidth: '55%', 
                    endingShape: 'rounded' 
                } 
            },
            dataLabels: { enabled: false },
            stroke: { show: true, width: 2, colors: ['transparent'] },
            xaxis: { 
                categories: categories,
                labels: { 
                    style: { 
                        fontSize: '12px',
                        fontFamily: 'Nunito, sans-serif'
                    } 
                }
            },
            yaxis: { 
                title: { text: 'المبلغ (ج.م)' },
                labels: { 
                    formatter: (val) => {
                        return parseFloat(val).toLocaleString('ar-EG', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                        });
                    }
                }
            },
            fill: { opacity: 1 },
            tooltip: { 
                y: { 
                    formatter: (val) => formatCurrency(val)
                } 
            },
            colors: ['#28a745', '#dc3545'],
            legend: { 
                position: 'top', 
                horizontalAlign: 'center',
                fontFamily: 'Nunito, sans-serif'
            }
        };

        chart = new ApexCharts(chartContainer, chartOptions);
        chart.render();
    }

    // Event Listeners
    branchFilter.addEventListener('change', async function() {
        console.log('🔄 تغيير الفرع إلى:', this.value, this.options[this.selectedIndex].text);
        updateBatchFilter(this.value);
        await loadAvailableMonths();
        await loadFinancialData();
    });

    batchFilter.addEventListener('change', async function() {
        console.log('🔄 تغيير الدفعة إلى:', this.value, this.options[this.selectedIndex].text);
        await loadAvailableMonths();
        await loadFinancialData();
    });

    monthFilter.addEventListener('change', function() {
        console.log('🔄 تغيير الشهر إلى:', this.value, this.options[this.selectedIndex].text);
        loadFinancialData(1);
    });

    dateFilter.addEventListener('change', function() {
        console.log('🔄 تغيير التاريخ إلى:', this.value);
        loadFinancialData(1);
    });

    if (expenseDetailsTableBody) {
        expenseDetailsTableBody.addEventListener('click', async function(event) {
            const editBtn = event.target.closest('.edit-expense-btn');
            if (editBtn) {
                const expenseId = parseInt(editBtn.dataset.id, 10);
                openEditExpenseModal(expenseId);
                return;
            }

            const deleteBtn = event.target.closest('.delete-expense-btn');
            if (deleteBtn) {
                const expenseId = parseInt(deleteBtn.dataset.id, 10);
                await deleteExpense(expenseId);
            }
        });
    }

    function openEditExpenseModal(expenseId) {
        const expense = currentExpenses.find(item => Number(item.id) === Number(expenseId));
        if (!expense || !editExpenseModal) return;

        document.getElementById('edit-expense-id').value = expense.id;
        document.getElementById('edit-expense-amount').value = parseFloat(expense.amount) || 0;
        document.getElementById('edit-expense-category').value = expense.category || '';
        document.getElementById('edit-expense-description').value = expense.description || '';
        document.getElementById('edit-expense-date').value = (expense.transaction_date || '').toString().slice(0, 10);

        editExpenseModal.show();
    }

    async function saveExpenseEdit() {
        const id = document.getElementById('edit-expense-id').value;
        const expense = currentExpenses.find(item => Number(item.id) === Number(id));
        const amount = document.getElementById('edit-expense-amount').value;
        const category = document.getElementById('edit-expense-category').value.trim();
        const notes = document.getElementById('edit-expense-description').value.trim();
        const transactionDate = (expense?.transaction_date || '').toString().slice(0, 10);

        if (!id || !amount || !category || !transactionDate) {
            alert('من فضلك أدخل المبلغ والتصنيف');
            return;
        }

        saveExpenseEditBtn.disabled = true;
        saveExpenseEditBtn.textContent = 'جاري الحفظ...';

        try {
            const response = await fetch(`/admin/expenses/${id}/update`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    amount: amount,
                    category: category,
                    notes: notes,
                    transaction_date: transactionDate
                })
            });

            const result = await response.json();
            if (!response.ok || !result.success) {
                alert(result.message || 'حدث خطأ أثناء التعديل');
                return;
            }

            if (editExpenseModal) editExpenseModal.hide();
            await loadFinancialData();
            alert('تم تعديل المصروف بنجاح');
        } catch (error) {
            console.error('خطأ في تعديل المصروف:', error);
            alert('حدث خطأ أثناء التعديل');
        } finally {
            saveExpenseEditBtn.disabled = false;
            saveExpenseEditBtn.textContent = 'حفظ التعديلات';
        }
    }

    async function deleteExpense(expenseId) {
        if (!expenseId) return;
        if (!confirm('هل أنت متأكد من حذف هذا المصروف؟')) return;

        try {
            const response = await fetch(`/admin/expenses/${expenseId}/delete`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();
            if (!response.ok || !result.success) {
                alert(result.message || 'حدث خطأ أثناء الحذف');
                return;
            }

            await loadFinancialData();
            alert('تم حذف المصروف بنجاح');
        } catch (error) {
            console.error('خطأ في حذف المصروف:', error);
            alert('حدث خطأ أثناء الحذف');
        }
    }

    if (saveExpenseEditBtn) {
        saveExpenseEditBtn.addEventListener('click', saveExpenseEdit);
    }

    // التحميل الأولي
    async function initialize() {
        console.log('🚀 بدء التحميل الأولي...');
        await loadAllBatches();
        await loadAvailableMonths();
        await loadFinancialData();
        console.log('✅ اكتمل التحميل الأولي');
    }

    initialize();
    });
    </script>

    @include('admin.partials.pagination')
</body>

</html>
