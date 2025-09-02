<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
  {{-- ###################################################### --}}

    {{-- <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أزرار الصفوف والمواد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> --}}
    <style>
     
  
        
        .container {
            max-width: 900px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            
        }
        
        h1 {
            color: #4e54c8;
            margin-bottom: 30px;
            font-weight: 700;
        }
        
        .btn-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .custom-btn {
            min-width: 200px;
            padding: 18px 25px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-classes {
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            color: white;
            border: none;
        }
        
        .btn-classes:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(78, 84, 200, 0.3);
            color: white;
        }
        
        .btn-subjects {
            background: linear-gradient(to right, #ff6b6b, #ff9e7d);
            color: white;
            border: none;
        }
        
        .btn-subjects:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 107, 107, 0.3);
            color: white;
        }
        
        .icon {
            font-size: 1.5rem;
        }
        
        .description {
            color: #6c757d;
            margin-top: 30px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .footer {
            margin-top: 40px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 576px) {
            .btn-container {
                flex-direction: column;
                align-items: center;
            }
            
            .custom-btn {
                width: 100%;
            }
        }
    </style>

  

        <div class="py-12 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <a href="/posts" class="btn custom-btn btn-classes">
                <i class="fas fa-users icon"></i>
                <span>posts list</span>
            </a>
            <div >
                 <div class="container ">
        <h1><i class="fas fa-chalkboard-teacher"></i> نظام إدارة التعلم</h1>
        
        <p class="description">
            يمكنك الوصول إلى موادك الدراسية وصفوفك من خلال الأزرار أدناه. اختر ما تريد تصفحه أو إدارته.
        </p>
        
        <div class="btn-container">
            <a href="/classes" class="btn custom-btn btn-classes">
                <i class="fas fa-users icon"></i>
                <span>الصفوف</span>
            </a>
            
            <a href="/subjects" class="btn custom-btn btn-subjects">
                <i class="fas fa-book-open icon"></i>
                <span>المواد</span>
            </a>
        </div>
        
        <div class="footer">
            © 2023 نظام إدارة التعلم - جميع الحقوق محفوظة
        </div>
    </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
</x-app-layout>
