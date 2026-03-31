<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>النشاطات - لوحة تحكم Mazer</title>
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

                        <li class="sidebar-item active">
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
                <h3>النشاطات</h3>
                <p class="text-muted">سجل كل التعاملات من جميع الفروع</p>
            </div>

            <div class="page-content">
                <section class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-body">
                                <form method="GET" action="/admin/activities" class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">الفرع</label>
                                        <select name="branch_id" class="form-select">
                                            <option value="all">كل الفروع</option>
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                                    {{ $branch->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">النوع</label>
                                        <select name="type" class="form-select">
                                            <option value="all">الكل</option>
                                            <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>دخل</option>
                                            <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>مصروف</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">من تاريخ</label>
                                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">إلى تاريخ</label>
                                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end gap-2">
                                        <button type="submit" class="btn btn-primary">تطبيق</button>
                                        <a href="/admin/activities" class="btn btn-light">إعادة ضبط</a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="text-muted">عدد التعاملات</h6>
                                        <h4>{{ number_format((int) ($summary->total_records ?? 0)) }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="text-muted">إجمالي الدخل</h6>
                                        <h4 class="text-success">{{ number_format((float) ($summary->total_income ?? 0), 2) }} ج.م</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="text-muted">إجمالي المصروف</h6>
                                        <h4 class="text-danger">{{ number_format((float) ($summary->total_expense ?? 0), 2) }} ج.م</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>التاريخ</th>
                                                <th>الفرع</th>
                                                <th>النوع</th>
                                                <th>الفئة</th>
                                                <th>القيمة</th>
                                                <th>الطالب</th>
                                                <th>الدفعة</th>
                                                <th>ملاحظات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($activities as $activity)
                                                <tr>
                                                    <td>{{ $activity->id }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($activity->transaction_date)->format('Y-m-d') }}</td>
                                                    <td>{{ $activity->branch->name ?? '-' }}</td>
                                                    <td>
                                                        @if ($activity->type === 'income')
                                                            <span class="badge bg-success">دخل</span>
                                                        @else
                                                            <span class="badge bg-danger">مصروف</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $categoryLabels = [
                                                                'reservation_fee' => 'جدية الحجز',
                                                                'reservation_fee_cancelled' => 'إلغاء جدية الحجز',
                                                                'requirements' => 'المستلزمات',
                                                                'requirements_cancelled' => 'إلغاء المستلزمات',
                                                                'certificate' => 'الإفادة',
                                                                'certificate_cancelled' => 'إلغاء الإفادة',
                                                                'courses' => 'الكورسات',
                                                                'courses_added' => 'إضافة كورسات',
                                                                'courses_cancelled' => 'إلغاء كورسات',
                                                                'subscription_initial' => 'اشتراك عند الإضافة',
                                                                'subscription_payment' => 'دفع اشتراك',
                                                                'additional_payment' => 'دفعة إضافية',
                                                                'student_created' => 'إضافة طالب',
                                                                'lost_card' => 'بدل فاقد',
                                                                'subscription' => 'دفع اشتراك',
                                                            ];
                                                        @endphp
                                                        {{ $categoryLabels[$activity->category] ?? ($activity->category ?? '-') }}
                                                    </td>
                                                    <td>{{ number_format((float) $activity->amount, 2) }} ج.م</td>
                                                    <td>
                                                        @php
                                                            $studentName = $activity->student->name ?? null;
                                                            if (!$studentName && !empty($activity->notes)) {
                                                                if (preg_match('/للطالب:\s*(.+)$/u', $activity->notes, $m)) {
                                                                    $studentName = trim($m[1]);
                                                                } elseif (preg_match('/الطالب(?:\s*عند\s*الإضافة)?:\s*(.+)$/u', $activity->notes, $m)) {
                                                                    $studentName = trim($m[1]);
                                                                } elseif (preg_match('/بدل فاقد كرنيه\s*-\s*(.+)$/u', $activity->notes, $m)) {
                                                                    $studentName = trim($m[1]);
                                                                }
                                                            }
                                                        @endphp

                                                        @if($studentName)
                                                            {{ $studentName }}
                                                        @elseif($activity->student_id)
                                                            طالب محذوف
                                                        @elseif(in_array($activity->category, ['subscription_payment', 'subscription', 'subscription_initial']))
                                                            <span class="badge bg-warning text-dark">غير مسجل (سجل قديم)</span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ $activity->batch->name ?? '-' }}</td>
                                                    <td>{{ $activity->notes ?? '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">لا توجد تعاملات مطابقة للفلاتر</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                @include('admin.partials.pagination', ['paginator' => $activities])
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>
