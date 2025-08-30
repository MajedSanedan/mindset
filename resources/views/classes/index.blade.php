<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الصفوف الدراسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header {
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 20px 20px;
        }

        .page-title {
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            margin-bottom: 25px;
        }

        .card-header {
            background: linear-gradient(to right, #6a11cb 0%, #2575fc 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
            padding: 15px 20px;
        }

        .table th {
            background-color: #eaf2ff;
            color: #4e54c8;
            font-weight: 600;
            border-top: none;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
        }

        .btn-delete {
            background: linear-gradient(to right, #ff6b6b, #ff9e7d);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
            transition: all 0.3s;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(255, 107, 107, 0.3);
        }

        .btn-add {
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 84, 200, 0.4);
        }

        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .badge-success {
            background: linear-gradient(to right, #2ecc71, #27ae60);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .badge-warning {
            background: linear-gradient(to right, #f39c12, #e67e22);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-box input {
            border-radius: 20px;
            padding-left: 45px;
            padding-right: 20px;
            border: 2px solid #e1e5eb;
        }

        .search-box i {
            position: absolute;
            left: 20px;
            top: 12px;
            color: #6c757d;
        }

        .pagination {
            justify-content: center;
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            margin-top: 40px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
            transition: all 0.3s;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(52, 152, 219, 0.3);
        }
    </style>
</head>

<body>
    <div class="header text-center">
        <div class="container">
            <h1 class="page-title"><i class="fas fa-chalkboard me-2"></i>نظام إدارة الصفوف الدراسية</h1>
            <p class="lead">عرض وإدارة جميع الصفوف الدراسية في النظام</p>
        </div>
    </div>

    <div class="container">
        <!-- رسائل التنبيه -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="ابحث عن صف...">
                </div>
            </div>
            <div class="col-md-6 text-start">
                <button class="btn btn-add">
                    <i class="fas fa-plus me-2"></i>إضافة صف جديد
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>قائمة الصفوف الدراسية</span>
                <span class="badge bg-light text-dark">10 صفوف</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>الرقم</th>
                                <th>اسم الصف</th>
                                <th>السعة</th>
                                <th>تاريخ الإنشاء</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($classes as $class)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px;">
                                                <i class="fas fa-chalkboard"> </i>
                                            
                                            </div>
                                            <div >
                                                <strong>{{ $class->name }}</strong>
                                                <div class="text-muted small">{{ $class->section }}</div>
                                            </div>
                                        </div>
                                    

                                    </td>
                                    <td>

                                        <div class="progress" style="height: 8px; width: 80px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: {{ ($class->studentsCount / 30) * 100 }}%"
                                                aria-valuenow="{{ ($class->studentsCount / 30) * 100 }}"
                                                aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                        <small>
                                            الطلاب الحاليين: {{ $class->studentsCount }} -

                                            المقاعد المتبقية: {{ 30 - $class->studentsCount }}
                                        </small>

                                    </td>
                                    <td>{{ $class->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            {{-- <button class="btn btn-edit">
                                                <i class="fas fa-edit"></i> --}}
                                            </button>
                                            <form action="{{ route('classes.delete', $class->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا الصف؟')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- الترقيم -->
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">السابق</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">التالي</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="footer">
        © 2023 نظام إدارة التعليم - جميع الحقوق محفوظة
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // دالة التأكيد على الحذف
        function confirmDelete(classId, className) {
            if (confirm(`هل أنت متأكد من رغبتك في حذف الصف "${className}"؟`)) {
                document.getElementById(`delete-form-${classId}`).submit();
            }
        }

        // البحث في الجدول
        document.querySelector('.search-box input').addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const className = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                if (className.includes(searchText)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>
