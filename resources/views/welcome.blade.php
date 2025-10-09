<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel POS System') }}</title>

    {{-- ✅ Bootstrap 5 (via CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Optional: Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/js/app.js'])
</head>

<body class="bg-light">
    {{-- Vue app mount point --}}
    <div id="app">
        <!-- Vue will render here -->
        <div class="d-flex align-items-center justify-content-center vh-100">
            <div class="text-center text-muted">
                <div class="spinner-border text-success mb-3" role="status"></div>
                <p>Loading app...</p>
            </div>
        </div>
    </div>

    {{-- ✅ Bootstrap JS (optional but recommended for modals, dropdowns, etc.) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
