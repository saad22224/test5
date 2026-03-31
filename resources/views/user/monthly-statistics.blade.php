<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إحصائيات الشهر - لوحة تحكم</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
    
    <style>
        .download-report-btn {
            margin-top: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .download-report-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .download-report-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .download-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            border: 1px solid #e9ecef;
        }
        
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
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

                        <li class="sidebar-item">
                            <a href="/student-statistics" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>إحصائيات الطلاب</span>
                            </a>
                        </li>

                        <li class="sidebar-item active">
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
                <h3>إحصائيات الشهر</h3>
            </div>
            
            <div class="page-content">
                <!-- Filters -->
                <section class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        <label for="batch-filter" class="form-label">الدفعة</label>
                                        <select id="batch-filter" class="form-select">
                                            <option value="">-- اختر الدفعة --</option>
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
                                            <!-- سيتم ملؤها من JavaScript -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Statistics Cards -->
                <section class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-6 col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon blue">
                                                    <i class="iconly-boldUser"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">مجموع طلاب الدفعة</h6>
                                                <h6 id="total-batch-students" class="font-extrabold mb-0">...</h6>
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
                                                    <i class="iconly-boldAdd-User"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">الطلاب الجدد هذا الشهر</h6>
                                                <h6 id="new-students" class="font-extrabold mb-0">...</h6>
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
                                                <div class="stats-icon dark">
                                                    <i class="bi bi-person-dash-fill" style="font-size: 1.5rem;"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">الطلاب المنسحبون هذا الشهر</h6>
                                                <h6 id="withdrawn-students" class="font-extrabold mb-0">...</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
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
                                                <h6 class="text-muted font-semibold">إجمالي المصروفات</h6>
                                                <h6 id="total-expenses" class="font-extrabold mb-0">...</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Download Section -->
                <section class="row download-section">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="bi bi-download me-2"></i> حفظ تقرير الشهر</h4>
                            </div>
                            <div class="card-body text-center">
                                <p class="text-muted mb-3">يمكنك حفظ التقرير الحالي كصورة لطباعته أو مشاركته</p>
                                
                                <button id="download-report-btn" class="download-report-btn">
                                    <i class="bi bi-image me-2"></i> حفظ التقرير كصورة PNG
                                </button>
                                
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        سيتم حفظ جميع الإحصائيات الظاهرة على الصفحة
                                    </small>
                                </div>
                                
                                <div class="mt-3">
                                    <small class="text-muted">
                                        التاريخ: <span id="report-date">{{ date('Y-m') }}</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    
    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Get all elements
    const monthFilter = document.getElementById('month-filter');
    const batchFilter = document.getElementById('batch-filter');
    const downloadBtn = document.getElementById('download-report-btn');
    const reportDateEl = document.getElementById('report-date');
    
    const totalBatchStudentsEl = document.getElementById('total-batch-students');
    const newStudentsEl = document.getElementById('new-students');
    const withdrawnStudentsEl = document.getElementById('withdrawn-students');
    const totalExpensesEl = document.getElementById('total-expenses');

    // Populate months
    function populateMonths() {
        const months = [
            "يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو",
            "يوليو", "أغسطس", "سبتمبر", "أكتوبر", "نوفمبر", "ديسمبر"
        ];
        
        monthFilter.innerHTML = '<option value="">-- اختر الشهر --</option>';
        months.forEach((month, index) => {
            const option = document.createElement('option');
            option.value = index + 1;
            option.textContent = month;
            monthFilter.appendChild(option);
        });
        
        // Set current month
        const currentMonth = new Date().getMonth() + 1;
        monthFilter.value = currentMonth;
        updateReportDate();
    }

    // Update report date
    function updateReportDate() {
        const month = monthFilter.value;
        const year = new Date().getFullYear();
        const months = [
            "يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو",
            "يوليو", "أغسطس", "سبتمبر", "أكتوبر", "نوفمبر", "ديسمبر"
        ];
        
        if (month && month !== '') {
            reportDateEl.textContent = `${months[month-1]} ${year}`;
        } else {
            reportDateEl.textContent = year;
        }
    }

    // Format currency
    function formatCurrency(amount) {
        const num = parseFloat(amount) || 0;
        return num.toLocaleString('ar-EG', { 
            minimumFractionDigits: 2,
            maximumFractionDigits: 2 
        }) + ' ج.م.';
    }

    // Update statistics
    async function updateStatistics() {
        const month = monthFilter.value;
        const batchId = batchFilter.value;
        const year = new Date().getFullYear();

        console.log('📊 Updating statistics:', { month, batchId, year });

        // Check if both batch and month are selected
        if (!batchId || batchId === '' || !month || month === '') {
            console.log('⚠️ Please select both batch and month');
            resetValues();
            return;
        }

        // Show loading
        showLoading();

        try {
            const url = `/monthly-statistics/data?batch_id=${batchId}&month=${month}&year=${year}`;
            console.log('🌐 Fetching from:', url);
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin'
            });

            console.log('📡 Response status:', response.status);

            if (!response.ok) {
                const errorText = await response.text();
                console.error('❌ Error response:', errorText);
                throw new Error(`فشل في الاتصال بالسيرفر (${response.status})`);
            }

            const data = await response.json();
            console.log('✅ Received data:', data);

            // Check if data is valid
            if (!data || typeof data !== 'object') {
                throw new Error('البيانات المستلمة غير صحيحة');
            }

            if (data.success === false) {
                console.warn('⚠️ Server returned error:', data.message);
                showError(data.message || 'لا توجد بيانات لهذا الشهر');
                resetValues();
                return;
            }

            // Update all values with validation
            totalBatchStudentsEl.textContent = data.totalBatchStudents ?? 0;
            newStudentsEl.textContent = data.newStudents ?? 0;
            withdrawnStudentsEl.textContent = data.withdrawnStudents ?? 0;
            totalExpensesEl.textContent = formatCurrency(data.totalExpenses ?? 0);
            
            console.log('✅ UI updated successfully');

        } catch (error) {
            console.error('❌ Error:', error);
            showError('حدث خطأ: ' + error.message);
            resetValues();
        }
    }

    // Show loading state
    function showLoading() {
        const loadingText = '...';
        totalBatchStudentsEl.textContent = loadingText;
        newStudentsEl.textContent = loadingText;
        withdrawnStudentsEl.textContent = loadingText;
        totalExpensesEl.textContent = loadingText;
    }

    // Reset values
    function resetValues() {
        totalBatchStudentsEl.textContent = '0';
        newStudentsEl.textContent = '0';
        withdrawnStudentsEl.textContent = '0';
        totalExpensesEl.textContent = '0.00 ج.م.';
    }

    // Show error message
    function showError(message) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-danger alert-dismissible fade show position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            <strong>خطأ!</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => toast.remove(), 5000);
    }

    // Show success message
    function showSuccess(message) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            <strong>نجح!</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => toast.remove(), 5000);
    }

    // Download report
    async function downloadReport() {
        if (!window.html2canvas) {
            showError('مكتبة html2canvas غير متوفرة');
            return;
        }

        const originalText = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري التحميل...';
        downloadBtn.disabled = true;

        try {
            const element = document.querySelector('.page-content');
            const canvas = await html2canvas(element, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false
            });

            const link = document.createElement('a');
            const month = monthFilter.value;
            const year = new Date().getFullYear();
            const batchName = batchFilter.options[batchFilter.selectedIndex].text;
            link.download = `تقرير_شهري_${batchName}_${month}_${year}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();

            showSuccess('تم حفظ التقرير بنجاح');
        } catch (error) {
            console.error('Error downloading:', error);
            showError('فشل حفظ التقرير: ' + error.message);
        } finally {
            downloadBtn.innerHTML = originalText;
            downloadBtn.disabled = false;
        }
    }

    // Event listeners
    monthFilter.addEventListener('change', function() {
        console.log('📅 Month changed:', this.value);
        updateReportDate();
        updateStatistics();
    });

    batchFilter.addEventListener('change', function() {
        console.log('📦 Batch changed:', this.value);
        updateStatistics();
    });

    downloadBtn.addEventListener('click', downloadReport);

    // Initialize
    console.log('🚀 Initializing...');
    populateMonths();
    
    // Auto-load if batch is selected
    if (batchFilter.value && batchFilter.value !== '') {
        updateStatistics();
    }
    
    console.log('✅ Initialization complete');
});
    </script>
    @include('user.partials.pagination')
</body>
</html>
