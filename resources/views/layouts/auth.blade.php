<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Judiciary of Kenya - Sports Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        /* --------------------
           Primary Color Palette
           -------------------- */
        :root {
            --primary-color: #004423; /* Deep Forest Green */
            --accent-color: #FFD700; /* Vibrant Gold */
            --secondary-color: #3b6b4e; /* Lighter Green */
            --background-color: #f0f2f5;
            --text-color-dark: #212529;
            --text-color-light: #ffffff;
            --danger-color: #dc3545;
        }

        /* --------------------
           Global Styling
           -------------------- */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--background-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --------------------
           Authentication Container
           -------------------- */
        .auth-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 50px 20px;
            background: rgba(0, 68, 35, 0.05);
            backdrop-filter: blur(10px);
        }

        .auth-box {
            background-color: var(--text-color-light);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            transition: transform 0.3s ease;
        }
        .auth-box:hover {
            transform: translateY(-5px);
        }

        /* --------------------
           Header & Branding
           -------------------- */
        .header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }

        .header .logo {
            width: 70px;
            height: 70px;
            margin-bottom: 15px;
        }

        .header .logo-text {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .header .portal-text {
            color: var(--accent-color);
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* --------------------
           Form Elements
           -------------------- */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border: 2px solid #ddd;
            border-radius: 8px;
            height: 50px;
            padding: 10px 15px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 68, 35, 0.2);
            outline: none;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            height: 50px;
            font-weight: bold;
            font-size: 18px;
            letter-spacing: 0.5px;
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #e9ecef;
            border-color: #e9ecef;
            color: var(--text-color-dark);
            font-weight: bold;
            border-radius: 8px;
            height: 50px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #d8dbe0;
            border-color: #d8dbe0;
        }

        .forgot-password {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .forgot-password:hover {
            color: var(--accent-color);
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: var(--danger-color);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 20px;
        }

        /* --------------------
           Animations
           -------------------- */
        .animate__animated {
            animation-duration: 0.8s;
        }
    </style>
</head>
<body>
<div class="auth-container">
    <div class="auth-box">
        <div class="header">
            <img src="{{ asset('images/judiciary-logo.png') }}" alt="Judiciary of Kenya Logo" class="logo">
            <div>
                <div class="logo-text">Judiciary of Kenya</div>
                <div class="portal-text">Sports Portal</div>
            </div>
        </div>

        @yield('content')

    </div>
</div>
</body>
</html>
