<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>معلومات مالية - لوحة تحكم الفرع</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="/user"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" style="width: 150px; height: auto;"></a>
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
                        <li class="sidebar-item active">
                            <a href="/financial-info" class='sidebar-link'>
                                <i class="iconly-boldWallet"></i>
                                <span>معلومات مالية</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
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
            </div>
        </div>

        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <h3>نظرة عامة مالية - فرع {{ auth('branch')->user()->name ?? 'غير معروف' }}</h3>
            </div>

            <div class="page-content">
                <section class="row">
                    <div class="col-12">
                        <!-- الفلاتر -->
                        <div class="row mb-4 g-2 align-items-end">
                            <div class="col-md-4">
                                <label for="batch_id" class="form-label">الدفعة</label>
                                <select id="batch_id" class="form-select">
                                    <option value="">كل الدفعات</option>
                                    @foreach($batches as $batch)
                                        @if($batch->status == 'active')
                                            <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="month-filter" class="form-label">الشهر</label>
                                <select id="month-filter" class="form-select">
                                    <option value="">كل الشهور</option>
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
                            <div class="col-md-4">
                                <label for="date-filter" class="form-label">تاريخ محدد</label>
                                <input type="date" id="date-filter" class="form-control">
                            </div>
                        </div>

                        <!-- البطاقات الإحصائية -->
                        <div class="row">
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
                                                <h6 class="text-muted font-semibold">إجمالي المصروفات</h6>
                                                <h6 id="total-overall-expenses" class="font-extrabold mb-0">0 ج.م</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- جدول المصروفات -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4>تفاصيل المصروفات</h4>
                                        <button class="btn btn-success btn-sm" onclick="addExpenseRow()">
                                            <i class="bi bi-plus-circle"></i> إضافة مصروف
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-lg">
                                                <thead>
                                                    <tr>
                                                        <th>نوع المصروف</th>
                                                        <th>المبلغ</th>
                                                        <th>ملاحظات</th>
                                                        <th>التاريخ</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="expenses-table-body">
                                                    <tr><td colspan="4" class="text-center">جاري التحميل...</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.44.0/apexcharts.min.js"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        // دالة لجلب البيانات المالية
        async function updateFinancialData() {
            const batchId = document.getElementById('batch_id').value;
            const month = document.getElementById('month-filter').value;
            const date = document.getElementById('date-filter').value;
            
            let params = new URLSearchParams();
            if (batchId) params.append('batch_id', batchId);
            if (month) params.append('month', month);
            if (date) {
                params.append('date', date);
            }
            try {
                const response = await fetch(`/branch/financial-data?${params.toString()}`);
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('total-overall-expenses').textContent = formatCurrency(data.totalExpenses);
                    
                    updateExpensesTable(data.expenses);
                }
            } catch (error) {
                console.error('خطأ في جلب البيانات:', error);
                alert('حدث خطأ في جلب البيانات المالية');
            }
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('ar-EG', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(amount) + ' ج.م';
        }

        function updateExpensesTable(expenses) {
            const tbody = document.getElementById('expenses-table-body');
            tbody.innerHTML = '';
            
            if (!expenses || expenses.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">لا توجد مصروفات</td></tr>';
                return;
            }
            
            expenses.forEach(expense => {
                const row = document.createElement('tr');
                const isSalary = expense.category === 'رواتب الموظفين';
                const blurStyle = isSalary ? 'style="filter: blur(6px); user-select: none; pointer-events: none;"' : '';

                row.innerHTML = `
                    <td>${ expense.category || 'غير محدد' }</td>
                    <td ${blurStyle}>${ formatCurrency(expense.amount) }</td>
                    <td>${ expense.notes || '-' }</td>
                    <td>${ new Date(expense.transaction_date).toLocaleDateString('ar-EG') }</td>
                `;
                tbody.appendChild(row);
            });
        }

function addExpenseRow() {
            const tbody = document.getElementById('expenses-table-body');
            const existingNew = document.querySelector('.new-expense-row');
            if (existingNew) existingNew.remove();

            // بناء خيارات الدفعات من الداتا اللي موجودة في select الدفعات
            let batchOptions = '<option value="">اختر الدفعة</option>';
            const batchesSelect = document.getElementById('batch_id');
            Array.from(batchesSelect.options).forEach(opt => {
                if(opt.value) batchOptions += `<option value="${opt.value}">${opt.text}</option>`;
            });

            const row = document.createElement('tr');
            row.className = 'new-expense-row';
            row.innerHTML = `
                <td>
                    <select class="form-select form-select-sm" id="new-category">
                        <option value="">اختر نوع المصروف</option>
                        <option value="رواتب الموظفين">رواتب الموظفين</option>
                        <option value="إيجار">إيجار</option>
                        <option value="مياه">مياه</option>
                        <option value="كهرباء">كهرباء</option>
                        <option value="ادخار">ادخار</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </td>
                <td><input type="number" class="form-control form-control-sm" id="new-amount" placeholder="المبلغ" min="0" step="0.01"></td>
                <td><input type="text" class="form-control form-control-sm" id="new-notes" placeholder="ملاحظات"></td>
                <td><input type="date" class="form-control form-control-sm" id="new-date" value="${new Date().toISOString().split('T')[0]}" disabled></td>
                <td>
                    <select class="form-select form-select-sm" id="new-batch">
                        ${batchOptions}
                    </select>
                </td>
                <td>
                    <button class="btn btn-success btn-sm" onclick="saveNewExpense()">
                        <i class="bi bi-check-circle"></i>
                    </button>
                    <button class="btn btn-secondary btn-sm" onclick="cancelNewExpense()">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </td>
            `;
            tbody.insertBefore(row, tbody.firstChild);
        }

        async function saveNewExpense() {
            const category = document.getElementById('new-category').value;
            const amount = document.getElementById('new-amount').value;
            const notes = document.getElementById('new-notes').value;
            const date = document.getElementById('new-date').value;
            const batchId = document.getElementById('new-batch').value;

            
            try {
                const response = await fetch('/branch/expenses/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        category: category,
                        amount: amount,
                        notes: notes,
                        transaction_date: date,
                        batch_id: batchId
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    cancelNewExpense();
                    updateFinancialData();
                    alert('تم حفظ المصروف بنجاح');
                } else {
                    alert(result.message || 'حدث خطأ أثناء الحفظ');
                }
            } catch (error) {
                console.error('خطأ:', error);
                alert('حدث خطأ أثناء الحفظ');
            }
        }

        function cancelNewExpense() {
            const row = document.querySelector('.new-expense-row');
            if (row) row.remove();
        }

        async function deleteExpense(id) {
            if (!confirm('هل أنت متأكد من حذف هذا المصروف؟')) return;
            
            try {
                const response = await fetch(`/branch/expenses/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    updateFinancialData();
                    alert('تم حذف المصروف بنجاح');
                } else {
                    alert(result.message || 'حدث خطأ أثناء الحذف');
                }
            } catch (error) {
                console.error('خطأ:', error);
                alert('حدث خطأ أثناء الحذف');
            }
        }

        // التهيئة
        document.addEventListener('DOMContentLoaded', function() {
            updateFinancialData();
            document.getElementById('batch_id').addEventListener('change', updateFinancialData);
            document.getElementById('month-filter').addEventListener('change', updateFinancialData);
            document.getElementById('date-filter').addEventListener('change', updateFinancialData);
        });
    </script>
    @include('user.partials.pagination')
</body>
</html>
