
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Inventory Control')
    </title>

    @vite('resources/css/app.css')
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #111827;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            color: #cbd5e1;
            transition: .2s;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #263449;
            color: white;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
        }

        @media(max-width: 768px) {
            .sidebar {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="flex min-h-screen">

    @include('layouts.sidebar')

    <div class="main-content">

        @include('layouts.navbar')

        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

<script>
    lucide.createIcons();
</script>

@stack('scripts')

</body>
</html>
