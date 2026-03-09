<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .sidebar-item-active { background-color: #4f46e5; color: white; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR (UNCHANGED) -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex">
        <div class="p-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white tracking-tight">
                Admin<span class="text-indigo-500">Panel</span>
            </span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium sidebar-item-active transition">Dashboard</a>
            @if(in_array(session('user_level'), [1, 2, 3]))
                <a href="/properties" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">Properties</a>
            @endif
            @if(session('user_level') == 1)
                <a href="/property/newlanchlist" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">Add New Launch</a>
            @endif
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 h-full overflow-y-auto custom-scrollbar">
        
        <!-- TOP NAVBAR (UNCHANGED) -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-50">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Property</span>
                <span class="text-slate-300">/</span>
                <span class="text-xs font-black text-slate-900 uppercase tracking-widest">Dashboard</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs font-black text-slate-800 leading-none">{{ session('user_name') }}</p>
                    <p class="text-[10px] font-bold text-orange-500 uppercase mt-1">Authorized</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-700 px-3 py-2 rounded-lg border border-red-200 hover:border-red-300 transition">Logout</button>
                </form>
            </div>
        </header>

        <!-- CONTENT ROUTING BASED ON USER LEVEL -->
        @if(session('user_level') == 2)
            <!-- VIEW FOR USER LEVEL 2 (Matching provided Image) -->
            <div class="p-10 max-w-[1400px] mx-auto space-y-10">
                <div>
                    <h1 class="text-4xl font-bold text-[#1E293B] tracking-tight">My Tasks</h1>
                    <p class="text-slate-500 mt-2 font-medium">Welcome back, {{ session('user_name', 'Treksbe') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-8 rounded-xl border border-slate-100 shadow-sm flex flex-col gap-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div><p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total Tasks</p><p class="text-4xl font-bold text-slate-800 mt-1">0</p></div>
                    </div>
                    <div class="bg-white p-8 rounded-xl border border-slate-100 shadow-sm flex flex-col gap-4">
                        <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center text-yellow-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div><p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Pending</p><p class="text-4xl font-bold text-slate-800 mt-1">0</p></div>
                    </div>
                    <div class="bg-white p-8 rounded-xl border border-slate-100 shadow-sm flex flex-col gap-4">
                        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 11V9a2 2 0 00-2-2m2 4v4a2 2 0 104 0v-1m-4-3H9m2 0h4m6 1a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div><p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">In Progress</p><p class="text-4xl font-bold text-slate-800 mt-1">0</p></div>
                    </div>
                    <div class="bg-white p-8 rounded-xl border border-slate-100 shadow-sm flex flex-col gap-4">
                        <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center text-green-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div><p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Completed</p><p class="text-4xl font-bold text-slate-800 mt-1">0</p></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-100 shadow-sm min-h-[400px] flex flex-col">
                    <div class="p-6 border-b border-slate-50"><h2 class="text-lg font-bold text-slate-800">Assigned Tasks</h2></div>
                    <div class="flex-1 flex flex-col items-center justify-center py-20">
                        <div class="bg-slate-50 p-6 rounded-2xl mb-4 text-slate-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <p class="text-slate-400 font-medium">No tasks assigned yet</p>
                    </div>
                </div>
            </div>
        @else
            <!-- VIEW FOR OTHER USER LEVELS (Original Analytics Layout) -->
            <div class="p-8 space-y-6">
                <div class="flex justify-between items-center">
                    <h1 class="text-xl font-bold text-gray-800">Dashboard Overview</h1>
                    <a href="/property/create" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">+ Add New Property</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    @foreach([['label' => 'Total Properties', 'value' => '2,454'], ['label' => 'Total Agents', 'value' => '1,854'], ['label' => 'Customers', 'value' => '5,120'], ['label' => 'Revenue', 'value' => '$78.02M']] as $stat)
                    <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div><p class="text-xs font-medium text-gray-500 uppercase">{{ $stat['label'] }}</p><p class="text-2xl font-bold text-gray-800 mt-1">{{ $stat['value'] }}</p></div>
                            <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg></div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm"><h3 class="text-sm font-bold text-gray-800 mb-4">Revenue Analytics</h3><div id="salesChart"></div></div>
                    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm"><h3 class="text-sm font-bold text-gray-800 mb-4">Property Distribution</h3><div id="goalsChart"></div></div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center"><h3 class="text-sm font-bold text-gray-800">Recent Transactions</h3></div>
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-[11px] uppercase text-gray-500 font-bold">
                            <tr><th class="px-6 py-3">Property</th><th class="px-6 py-3">Agent</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Status</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach([1,2,3] as $row)
                            <tr><td class="px-6 py-4 font-medium">Villa Heights, NY</td><td class="px-6 py-4">David Lee</td><td class="px-6 py-4">$12,500</td><td class="px-6 py-4"><span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded">Completed</span></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <script>
                // Only run charts if level is NOT 2
                var salesOptions = { series: [{ name: 'Revenue', data: [30, 40, 35, 50, 49, 60, 70, 91, 125] }], chart: { height: 280, type: 'line', toolbar: { show: false } }, stroke: { curve: 'smooth', width: 4 }, colors: ['#4f46e5'], xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'] } };
                new ApexCharts(document.querySelector("#salesChart"), salesOptions).render();
                var goalsOptions = { series: [44, 55, 13], chart: { type: 'donut', height: 280 }, labels: ['Sale', 'Rent', 'Commercial'], colors: ['#4f46e5', '#818cf8', '#c7d2fe'], legend: { position: 'bottom' } };
                new ApexCharts(document.querySelector("#goalsChart"), goalsOptions).render();
            </script>
        @endif
    </main>
</body>
</html>