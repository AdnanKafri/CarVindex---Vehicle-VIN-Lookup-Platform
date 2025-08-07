<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/images/WEB TOP LOGO-01.png">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    @yield('styles')
    <style>
        /* تخصيص عام */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1e1e2f;
            color: #ffffff;
            padding-left: 250px;
            transition: padding-left 0.3s ease;
        }

        /* السايدبار */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #2a2a40;
            color: white;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            z-index: 1000;
            /* تأكد من أن السايد بار فوق المحتوى */
        }

        .sidebar h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #c9e257;
            text-align: center;
        }

        .sidebar h4 {
            margin: 15px 0;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #3a3a5a;
            transform: translateX(5px);
        }

        .logout-section {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #3a3a5a;
        }

        .logout-button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .logout-button:hover {
            background-color: #d32f2f;
            transform: translateY(-2px);
        }

        .logout-button i {
            margin-right: 10px;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        /* المحتوى الرئيسي */
        .content {
            padding: 20px;
            background-color: #2a2a40;
            border-radius: 10px;
            margin: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
            /* تأكد من أن المحتوى تحت السايد بار */
        }

        /* زر القائمة للشاشات الصغيرة */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #c9e257;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            z-index: 1001;
            /* تأكد من أن الزر فوق السايد بار */
        }

        /* التصميم العام للزر */
        .btn-success {
            background-color: #c9e257;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background-color: #45a049;
            transform: translateY(-2px);
        }

        /* التصميم العام للروابط */
        a {
            color: #c9e257;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        a:hover {
            color: #45a049;
        }

        /* التصميم العام للأزرار */
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        /* التصميم العام للجدول */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table-responsive {
            overflow-x: auto;
            /* إضافة شريط تمرير أفقي للجدول */
        }


        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #3a3a5a;
            white-space: nowrap;
            /* منع النص من الانتقال إلى سطر جديد */
        }

        table th {
            background-color: #3a3a5a;
            color: white;
        }

        table tr:hover {
            background-color: #3a3a5a;
        }

        /* تنسيق الأزرار داخل الجدول */
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        /* التصميم العام للفورم */
        .form-control {
            background-color: #3a3a5a;
            border: none;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .form-control:focus {
            background-color: #4a4a6a;
            box-shadow: 0 0 5px rgba(163, 175, 76, 0.5);
        }

        /* التصميم العام للتنبيهات */
        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #c9e257;
            color: white;
        }

        .alert-error {
            background-color: #f44336;
            color: white;
        }

        /* التصميم العام للباجينيشن */
        /* التصميم العام للباجينيشن */
        .pagination-container {
            display: flex;
            justify-content: center;
            /* توسيط الباجينيشن */
            margin-top: 20px;
            overflow-x: auto;
            /* إضافة شريط تمرير أفقي إذا لزم الأمر */
        }

        .pagination {
            display: flex;
            gap: 10px;
            flex-wrap: nowrap;
            /* منع العناصر من الانتقال إلى صف جديد */
        }

        .page-link {
            padding: 5px 10px;
            background-color: #3a3a5a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s ease;
            white-space: nowrap;
            /* منع النص من الانتقال إلى سطر جديد */
        }

        .page-link.disabled {
            background-color: #2a2a40;
            cursor: not-allowed;
        }

        .page-link:hover {
            background-color: #c9e257;
            transform: translateY(-2px);
        }

        /* تنسيق عدد السيارات الكلي */
        .total-cars {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: #fff;
        }

        /* Media Queries للشاشات الصغيرة */
        @media (max-width: 768px) {
            body {
                padding-left: 0;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .menu-toggle {
                display: block;
            }

            .content {
                margin: 20px 10px;
            }

            .pagination {
                gap: 5px;
                /* تقليل المسافة بين الأزرار */
            }

            .page-link {
                padding: 4px 8px;
                /* تقليل حجم الأزرار */
                font-size: 12px;
                /* تقليل حجم الخط */
            }

            .pagination-container {
                justify-content: center;
                /* توسيط الباجينيشن في الشاشات الصغيرة */
            }

            table th,
            table td {
                padding: 8px;
                /* تقليل حجم الخلايا في الشاشات الصغيرة */
                font-size: 12px;
                /* تقليل حجم الخط في الشاشات الصغيرة */
            }

            .btn-sm {
                padding: 4px 8px;
                /* تقليل حجم الأزرار في الشاشات الصغيرة */
                font-size: 10px;
                /* تقليل حجم الخط في الأزرار */
            }
        }
    </style>
</head>

<body>
    <!-- زر القائمة للشاشات الصغيرة -->
    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- السايدبار -->
    <div class="sidebar" id="sidebar">
        <!-- العنوان -->
        <h1>CarVindex Dashboard</h1>
        <br>

        <!-- روابط التنقل -->
        <h4><a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"><i class="fas fa-home"></i>&nbsp;Main Site</a></h4>
        <h4><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> &nbsp;Dashboard</a></h4>
        <h4><a href="{{ route('admin.upload') }}"><i class="fas fa-upload"></i> &nbsp;Upload Files</a></h4>
        <h5><a href="{{ route('admin.vins') }}"><i class="fas fa-car"></i> &nbsp;All Vins (Private)</a></h5>
        <h5><a href="{{ route('hidden.cars') }}"><i class="fas fa-car"></i> &nbsp;All Vins (Public)</a></h5>



        <!-- زر تسجيل الخروج -->
        <div class="logout-section">
            <form method="POST" action="{{ route('admin.logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
    </script>
    @yield('scripts')
</body>

</html>
