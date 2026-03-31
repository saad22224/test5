<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الاعدادات - لوحة تحكم Mazer</title>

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
                            <a href="/user"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" srcset="" style="width: 150px; height: auto;"></a>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <div class="sidebar-menu">
                        <li class="sidebar-title">القائمة</li>

                        <li class="sidebar-item  ">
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

                        <li class="sidebar-item active">
                            <a href="/settings" class='sidebar-link'>
                                <i class="bi bi-gear-fill"></i>
                                <span>الاعدادات</span>
                            </a>
                        </li>
                        </div>
                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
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
                    <section class="row">
                        <div class="col-12">
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="bi bi-plus-circle-fill text-success" style="font-size: 3rem;"></i>
                                            <h5 class="card-title mt-3">اضافه فرع جديد</h5>
                                            <p class="card-text">إضافة فرع جديد إلى النظام.</p>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBranchModal">اذهب</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="bi bi-pencil-square text-warning" style="font-size: 3rem;"></i>
                                            <h5 class="card-title mt-3">تعديل علي بيانات فرع</h5>
                                            <p class="card-text">تحديث معلومات الفروع الحالية.</p>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editBranchModal">اذهب</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="bi bi-collection-fill text-info" style="font-size: 3rem;"></i>
                                            <h5 class="card-title mt-3">اضافه دفعه جديده</h5>
                                            <p class="card-text">إضافة دفعة طلابية جديدة.</p>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBatchModal">اذهب</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="bi bi-calendar-plus-fill text-primary" style="font-size: 3rem;"></i>
                                            <h5 class="card-title mt-3">اضافه سنه دراسيه جديده</h5>
                                            <p class="card-text">إضافة سنة دراسية جديدة للنظام.</p>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addYearModal">اضافة</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title">إدارة الموظفين</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-lg">
                                                    <thead>
                                                        <tr>
                                                            <th>اسم الموظف</th>
                                                            <th>الفرع</th>
                                                            <th>رقم الهاتف</th>
                                                            <th>الإجراءات</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="employees-table-body">
                                                        <!-- Employee rows will be inserted here by JS -->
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

                <!-- Add Year Modal -->
                <div class="modal fade" id="addYearModal" tabindex="-1" aria-labelledby="addYearModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addYearModalLabel">إضافة سنة دراسية جديدة</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="add-year-form">
                                    <div class="mb-3">
                                        <label for="new-academic-year" class="form-label">السنة الدراسية</label>
                                        <input type="number" class="form-control" id="new-academic-year" placeholder="مثال: 2026" required>
                                        <div class="form-text">أدخل السنة بصيغة رقمية (مثل 2026).</div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                <button type="button" class="btn btn-primary" id="save-year-btn">حفظ</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Branch Modal -->
                <div class="modal fade" id="addBranchModal" tabindex="-1" aria-labelledby="addBranchModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addBranchModalLabel">إضافة فرع جديد</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="add-branch-form">
                                    <div class="mb-3">
                                        <label for="new-branch-name" class="form-label">اسم الفرع</label>
                                        <input type="text" class="form-control" id="new-branch-name" placeholder="مثال: القاهرة" required>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                <button type="button" class="btn btn-primary" id="save-branch-btn">حفظ</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Branch Modal -->
                <div class="modal fade" id="editBranchModal" tabindex="-1" aria-labelledby="editBranchModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editBranchModalLabel">تعديل بيانات فرع</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="edit-branch-form">
                                    <div class="mb-3">
                                        <label for="select-branch-to-edit" class="form-label">اختر الفرع</label>
                                        <select class="form-select" id="select-branch-to-edit">
                                            <option value="tanta">طنطا</option>
                                            <option value="alexandria">الإسكندرية</option>
                                            <option value="basyoun">بسيون</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit-branch-name" class="form-label">الاسم الجديد للفرع</label>
                                        <input type="text" class="form-control" id="edit-branch-name" required>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                <button type="button" class="btn btn-primary" id="update-branch-btn">حفظ التعديلات</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Batch Modal -->
                <div class="modal fade" id="addBatchModal" tabindex="-1" aria-labelledby="addBatchModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addBatchModalLabel">إضافة دفعة جديدة</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="add-batch-form">
                                    <div class="mb-3">
                                        <label for="new-batch-name" class="form-label">اسم الدفعة</label>
                                        <input type="text" class="form-control" id="new-batch-name" placeholder="مثال: دفعة A - 2026" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="select-batch-year" class="form-label">السنة الدراسية</label>
                                        <select class="form-select" id="select-batch-year">
                                            <option value="2026">2026</option>
                                            <option value="2025">2025</option>
                                            <option value="2024">2024</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                <button type="button" class="btn btn-primary" id="save-batch-btn">حفظ</button>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/main.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const fakeEmployeesData = [
                    { name: 'أحمد علي', branch: 'طنطا', phone: '01012345678' },
                    { name: 'محمد حسن', branch: 'اسكندريه', phone: '01123456789' },
                    { name: 'محمود السيد', branch: 'بسيون', phone: '01234567890' },
                ];

                const employeesTableBody = document.getElementById('employees-table-body');

                function populateEmployeesTable(employees) {
                    employeesTableBody.innerHTML = '';
                    if (employees.length === 0) {
                        employeesTableBody.innerHTML = '<tr><td colspan="4" class="text-center">لا يوجد موظفين.</td></tr>';
                        return;
                    }
                    employees.forEach(employee => {
                        const row = `<tr>
                        <td>${employee.name}</td>
                        <td>${employee.branch}</td>
                        <td>${employee.phone}</td>
                        <td>
                            <button class="btn btn-sm btn-warning">تعديل</button>
                            <button class="btn btn-sm btn-danger">حذف</button>
                        </td>
                    </tr>`;
                        employeesTableBody.innerHTML += row;
                    });
                }

                populateEmployeesTable(fakeEmployeesData);

                // Handle Add Year Modal
                const addYearModal = new bootstrap.Modal(document.getElementById('addYearModal'));
                const saveYearBtn = document.getElementById('save-year-btn');
                const newYearInput = document.getElementById('new-academic-year');

                saveYearBtn.addEventListener('click', function() {
                    const newYear = newYearInput.value;
                    if (newYear && !isNaN(newYear)) {
                        // In a real app, you'd send this to the server.
                        console.log(`Saving new academic year: ${newYear}`);
                        alert(`تمت إضافة السنة الدراسية ${newYear} بنجاح!`);
                        addYearModal.hide();
                        document.getElementById('add-year-form').reset();
                    } else {
                        alert('الرجاء إدخال سنة دراسية صالحة.');
                    }
                });

                // Handle Add Branch Modal
                const addBranchModal = new bootstrap.Modal(document.getElementById('addBranchModal'));
                document.getElementById('save-branch-btn').addEventListener('click', function() {
                    const branchName = document.getElementById('new-branch-name').value;
                    if (branchName.trim()) {
                        console.log(`Saving new branch: ${branchName}`);
                        alert(`تمت إضافة فرع "${branchName}" بنجاح!`);
                        addBranchModal.hide();
                        document.getElementById('add-branch-form').reset();
                    } else {
                        alert('الرجاء إدخال اسم الفرع.');
                    }
                });

                // Handle Edit Branch Modal
                const editBranchModal = new bootstrap.Modal(document.getElementById('editBranchModal'));
                document.getElementById('update-branch-btn').addEventListener('click', function() {
                    const selectedBranch = document.getElementById('select-branch-to-edit').value;
                    const newBranchName = document.getElementById('edit-branch-name').value;
                    if (newBranchName.trim()) {
                        console.log(`Updating branch "${selectedBranch}" to "${newBranchName}"`);
                        alert(`تم تعديل فرع "${selectedBranch}" إلى "${newBranchName}" بنجاح!`);
                        editBranchModal.hide();
                        document.getElementById('edit-branch-form').reset();
                    } else {
                        alert('الرجاء إدخال الاسم الجديد للفرع.');
                    }
                });

                // Handle Add Batch Modal
                const addBatchModal = new bootstrap.Modal(document.getElementById('addBatchModal'));
                document.getElementById('save-batch-btn').addEventListener('click', function() {
                    const batchName = document.getElementById('new-batch-name').value;
                    const batchYear = document.getElementById('select-batch-year').value;
                    if (batchName.trim()) {
                        console.log(`Saving new batch: ${batchName} for year ${batchYear}`);
                        alert(`تمت إضافة دفعة "${batchName}" للسنة الدراسية ${batchYear} بنجاح!`);
                        addBatchModal.hide();
                        document.getElementById('add-batch-form').reset();
                    } else {
                        alert('الرجاء إدخال اسم الدفعة.');
                    }
                });

            });
        </script>
    @include('user.partials.pagination')
</body>

</html>
