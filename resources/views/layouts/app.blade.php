<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laris - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Tambahkan di bagian head layout -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        body {
            overflow: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: white;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }

        /* Card shadow utility */
        .card-shadow {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Mobile Sidebar Overlay (toggled by SidebarManager via .hidden class) -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden"></div>
    
    <!-- Layout Container -->
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div id="mainContent" class="flex-1 flex flex-col min-h-0 overflow-hidden">
            <!-- Navbar: tidak ikut scroll karena berada di luar <main> -->
            <div class="navbar flex-shrink-0" id="main-header">
                @include('layouts.navbar')
            </div>

            <!-- Hanya area ini yang scroll, min-h-0 wajib agar tidak tumbuh melebihi viewport -->
            <main class="flex-1 overflow-y-auto min-h-0 p-4 md:p-6 bg-gray-100">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Sidebar toggle logic handled entirely by SidebarManager in sidebar.blade.php --}}
</body>
</html>