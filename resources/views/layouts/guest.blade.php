<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Biblioteca</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2306B6D4'%3E%3Cpath d='M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z'/%3E%3C/svg%3E">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .dark-bg {
            background: linear-gradient(135deg, #020617 0%, #0F172A 50%, #1E293B 100%);
            position: relative;
            overflow: hidden;
        }

        .dark-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(239, 68, 68, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.08) 0%, transparent 50%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            50% {
                transform: scale(1.1) rotate(5deg);
            }
        }

        .glass-card-dark {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(6, 182, 212, 0.3);
            box-shadow: 0 0 40px rgba(6, 182, 212, 0.2),
                0 0 80px rgba(217, 70, 239, 0.1),
                inset 0 0 60px rgba(6, 182, 212, 0.05);
            position: relative;
        }

        .glass-card-dark::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg,
                    transparent 0%,
                    #06B6D4 20%,
                    #3B82F6 40%,
                    #D946EF 60%,
                    #EF4444 80%,
                    transparent 100%);
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .input-dark {
            background: rgba(2, 6, 23, 0.6);
            border: 2px solid rgba(6, 182, 212, 0.3);
            color: #FFFFFF;
            transition: all 0.3s ease;
        }

        .input-dark:focus {
            background: rgba(2, 6, 23, 0.8);
            border-color: #06B6D4;
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.4),
                0 0 40px rgba(6, 182, 212, 0.2);
            transform: translateY(-2px);
        }

        .input-dark::placeholder {
            color: #64748B;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #06B6D4 0%, #3B82F6 50%, #D946EF 100%);
            background-size: 200% 200%;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-gradient:hover {
            background-position: 100% 0;
            box-shadow: 0 0 30px rgba(6, 182, 212, 0.6),
                0 0 60px rgba(217, 70, 239, 0.4),
                0 10px 40px rgba(0, 0, 0, 0.5);
            transform: translateY(-3px);
        }

        .btn-gradient:hover::before {
            left: 100%;
        }

        .logo-glow {
            filter: drop-shadow(0 0 20px rgba(6, 182, 212, 0.8)) drop-shadow(0 0 40px rgba(6, 182, 212, 0.4));
            animation: logoFloat 3s ease-in-out infinite;
        }

        @keyframes logoFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .title-glow {
            background: linear-gradient(135deg, #06B6D4 0%, #3B82F6 50%, #D946EF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 20px rgba(6, 182, 212, 0.5));
        }

        .fade-in-down {
            animation: fadeInDown 1s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .link-glow {
            color: #06B6D4;
            transition: all 0.3s ease;
        }

        .link-glow:hover {
            color: #22D3EE;
            text-shadow: 0 0 10px rgba(6, 182, 212, 0.8);
        }
    </style>
</head>

<body class="antialiased">
    <div class="dark-bg min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">
        <div class="fade-in-down mb-10 relative z-10">
            <div class="text-center">
                <svg class="logo-glow w-20 h-20 mx-auto mb-6 text-accent-cyan" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 2.18l8 3.6v8.55c0 4.45-3.08 8.63-7 9.67-3.92-1.04-7-5.22-7-9.67V7.78l6-2.7V13h2V4.18z" />
                    <path d="M10 11h4v2h-4z" />
                </svg>
                <h1 class="title-glow text-5xl font-black tracking-tight mb-2">BIBLIOTECA</h1>
                <p class="text-text-secondary text-sm font-medium tracking-widest uppercase">Sistema de Gestión Digital
                </p>
            </div>
        </div>

        <div class="fade-in-up w-full sm:max-w-md relative z-10">
            <div class="glass-card-dark px-10 py-12 rounded-2xl">
                {{ $slot }}
            </div>
        </div>

        <!-- Decorative elements -->
        <div class="absolute top-10 left-10 w-32 h-32 bg-accent-cyan opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-40 h-40 bg-accent-magenta opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 right-20 w-24 h-24 bg-accent-blue opacity-10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/3 left-20 w-28 h-28 bg-accent-red opacity-10 rounded-full blur-3xl"></div>
    </div>
</body>

</html>