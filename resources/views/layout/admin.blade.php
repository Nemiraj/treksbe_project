<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col">
        <div class="p-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white">AdminPanel</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm hover:bg-slate-800 rounded">Dashboard</a>
            <a href="{{ route('properties.index') }}" class="block px-4 py-2 text-sm hover:bg-slate-800 rounded">Properties</a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="flex-1">

        <!-- HEADER -->
        <header class="h-16 bg-white border-b flex justify-end items-center px-8">
            <p class="font-semibold">{{ session('superadmin_name') }}</p>
        </header>

        <!-- PAGE CONTENT -->
        <div class="p-8">
            @yield('content')
        </div>

    </main>

</body>
</html>
