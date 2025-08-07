<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/images/WEB TOP LOGO-01.png">
    <title>Admin Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* التصميم العام */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1e1e2f; /* خلفية داكنة */
            color: #ffffff; /* نص أبيض */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: #2a2a40; /* لون خلفية داكن */
            padding: 40px; /* زيادة المساحة الداخلية */
            border-radius: 15px;
            box-shadow: 0 6px 30px rgba(0, 0, 0, 0.4); /* ظل أقوى */
            width: 90vh; /* عرض مرن */
            max-width: 500px; /* الحد الأقصى للعرض */
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 25px;
            color: #c9e257; /* لون أخضر */
            font-size: 2rem; /* زيادة حجم العنوان */
        }

        .login-container .form-control {
            background-color: #3a3a5a; /* لون خلفية الحقول */
            border: none;
            color: #ffffff;
            padding: 15px; /* زيادة الارتفاع */
            border-radius: 10px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 1rem; /* زيادة حجم النص */
        }

        .login-container .form-control:focus {
            background-color: #4a4a6a; /* لون خلفية عند التركيز */
            box-shadow: 0 0 10px rgba(198, 222, 62, 0.5); /* ظل أخضر */
        }

        .login-container .form-label {
            color: #a0a0a0; /* لون نص التسمية */
            margin-bottom: 10px;
            display: block;
            text-align: left;
            font-size: 1rem; /* زيادة حجم النص */
        }

        .login-container .btn-primary {
            background-color: #c9e257; /* لون أخضر */
            border: none;
            padding: 15px 20px; /* زيادة الارتفاع */
            border-radius: 10px;
            width: 100%;
            font-size: 1.2rem; /* زيادة حجم النص */
            transition: all 0.3s ease;
        }

        .login-container .btn-primary:hover {
            background-color: #45a049; /* لون أخضر داكن عند التحويم */
            transform: translateY(-3px); /* تحريك الزر لأعلى */
        }

        .login-container .alert {
            margin-top: 25px;
            padding: 15px;
            border-radius: 10px;
            text-align: left;
        }

        .login-container .alert-danger {
            background-color: #f44336; /* لون أحمر */
            color: #ffffff;
            font-size: 1rem; /* زيادة حجم النص */
        }

        /* استعلامات الوسائط للأجهزة الصغيرة */
        @media (max-width: 768px) {
            .login-container {
                padding: 30px; /* تقليل المساحة الداخلية */
                max-width: 50vh; /* جعل العرض يملأ الشاشة */
            }

            .login-container h2 {
                font-size: 1.5rem; /* تقليل حجم العنوان */
            }

            .login-container .form-control,
            .login-container .btn-primary {
                font-size: 0.9rem; /* تقليل حجم النص */
                padding: 12px; /* تقليل الارتفاع */
            }
        }

        /* استعلامات الوسائط للأجهزة المتوسطة */
        @media (max-width: 1024px) {
            .login-container {
                padding: 35px; /* تقليل المساحة الداخلية */
            }
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('admin.login') }}">
        @csrf
        <div class="login-container">
            <h2>Admin Login</h2>

            <!-- عرض رسالة الخطأ -->
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <!-- حقل البريد الإلكتروني -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <!-- حقل كلمة المرور -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <!-- زر تسجيل الدخول -->
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </div>
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>
