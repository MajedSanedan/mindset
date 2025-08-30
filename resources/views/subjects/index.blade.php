<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المواد الدراسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 50px;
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
        
        .badge-primary {
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
        }
        
        .badge-secondary {
            background: linear-gradient(to right, #6c757d, #868e96);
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
        
        .subject-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
        }
        
        .math-bg {
            background: linear-gradient(to right, #4e54c8, #8f94fb);
        }
        
        .science-bg {
            background: linear-gradient(to right, #2ecc71, #27ae60);
        }
        
        .arabic-bg {
            background: linear-gradient(to right, #e74c3c, #c0392b);
        }
        
        .english-bg {
            background: linear-gradient(to right, #3498db, #2980b9);
        }
    </style>
</head>
<body>
    <div class="header text-center">
        <div class="container">
            <h1 class="page-title"><i class="fas fa-book me-2"></i>نظام إدارة المواد الدراسية</h1>
            <p class="lead">عرض وإدارة جميع المواد الدراسية في النظام</p>
        </div>
    </div>

    <div class="container">
        <!-- رسائل التنبيه -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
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
                    <input type="text" class="form-control" placeholder="ابحث عن مادة...">
                </div>
            </div>
            <div class="col-md-6 text-start">
                <button class="btn btn-add">
                    <i class="fas fa-plus me-2"></i>إضافة مادة جديدة
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>قائمة المواد الدراسية</span>
                <span class="badge bg-light text-dark">{{ count($subjects) }} مواد</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>الرقم</th>
                                <th>اسم المادة</th>
                                <th>المستوى</th>
                                <th>عدد الفصول</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $subject)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @php
                                            $iconBg = 'math-bg';
                                            $icon = 'fa-calculator';
                                            if(strpos(strtolower($subject->name), 'عرب') !== false) {
                                                $iconBg = 'arabic-bg';
                                                $icon = 'fa-language';
                                            } elseif(strpos(strtolower($subject->name), 'علوم') !== false) {
                                                $iconBg = 'science-bg';
                                                $icon = 'fa-flask';
                                            } elseif(strpos(strtolower($subject->name), 'انجليز') !== false) {
                                                $iconBg = 'english-bg';
                                                $icon = 'fa-globe';
                                            }
                                        @endphp
                                        <div class="subject-icon {{ $iconBg }} text-white">
                                            <i class="fas {{ $icon }}"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $subject->name }}</strong>
                                            <div class="text-muted small">ID: {{ $subject->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-primary">{{ $subject->level }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ $subject->chapterscount }} فصول</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        {{-- <button class="btn btn-edit">
                                            <i class="fas fa-edit"></i> --}}
                                        </button>
                                        <form action="{{ route('subjects.delete', $subject->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete" onclick="return confirm('هل أنت متأكد من رغبتك في حذف المادة {{ $subject->name }}؟')">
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
        function confirmDelete(subjectId, subjectName) {
            if (confirm(`هل أنت متأكد من رغبتك في حذف المادة "${subjectName}"؟`)) {
                document.getElementById(`delete-form-${subjectId}`).submit();
            }
        }
        
        // البحث في الجدول
        document.querySelector('.search-box input').addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const subjectName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                if (subjectName.includes(searchText)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>