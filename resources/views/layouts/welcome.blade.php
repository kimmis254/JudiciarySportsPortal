<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Judiciary Sports Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        /* --------------------
           Primary Color Palette
           -------------------- */
        :root {
            --primary-color: #004423; /* Deep Forest Green */
            --accent-color: #FFD700; /* Vibrant Gold */
            --secondary-color: #3b6b4e; /* Lighter Green */
            --text-color-light: #ffffff;
            --background-color-body: #004423;
            --button-text-color: #004423;
        }

        /* --------------------
           Global & Layout
           -------------------- */
        body {
            font-family: Arial, sans-serif;
            background-color: var(--background-color-body);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-color-light);
            text-align: center;
        }

        .welcome-container {
            padding: 4rem;
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 2px solid var(--accent-color);
        }

        /* --------------------
           Branding
           -------------------- */
        .logo {
            max-width: 150px;
            margin-bottom: 2rem;
            animation: fadeInDown 1s;
        }
        .main-heading {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--text-color-light);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0;
            animation: fadeInUp 1s;
        }
        .sub-heading {
            font-size: 1.5rem;
            color: var(--accent-color);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s 0.2s;
        }

        /* --------------------
           Buttons
           -------------------- */
        .btn-golden {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: var(--button-text-color);
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-golden:hover {
            background-color: #e5c100;
            border-color: #e5c100;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        .btn-light {
            background-color: #fff;
            color: var(--button-text-color);
            border-color: #fff;
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-light:hover {
            background-color: #f0f0f0;
            border-color: #f0f0f0;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
        }

        .animate__animated {
            animation-duration: 1s;
        }
    </style>
</head>
<body>
<div class="welcome-container animate__animated animate__zoomIn">
    @yield('content')
</div>
</body>
</html>
