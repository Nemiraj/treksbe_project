<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netify Admin - New Launch Projects</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .project-card { 
            background: white; 
            border-radius: 1.5rem; 
            border: 1px solid #f1f5f9; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .project-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.05);
            border-color: #e2e8f0;
        }
        .sidebar-item-active { background-color: #1e293b; color: white; border-right: 4px solid #f97316; }
        .glass-badge {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
     <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex">
        <div class="p-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white tracking-tight">Admin<span class="text-indigo-500">Panel</span></span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="/dashboard" class="sidebar-item-active flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="/properties" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Properties
            </a>
            <a href="/property/newlanchlist" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Add New Lanch
            </a>
        </nav>
    </aside>

    <main class="flex-1 h-full overflow-y-auto custom-scrollbar">
        <!-- HEADER -->
         <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-50">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Property</span>
                <span class="text-slate-300">/</span>
                <span class="text-xs font-black text-slate-900 uppercase tracking-widest">New lanch list</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs font-black text-slate-800 leading-none">{{ session('superadmin_name', 'Super Admin') }}</p>
                    <p class="text-[10px] font-bold text-orange-500 uppercase mt-1">Authorized</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200"></div>
            </div>
        </header>

        <div class="p-10 max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tighter italic">Explore Launches</h1>
                    <p class="text-slate-500 font-medium text-sm">Managing {{ $properties->count() }} active project listings.</p>
                </div>

                <div class="flex gap-3">
                    <button class="bg-white border border-slate-200 text-slate-600 px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-50 transition">
                        Export Report
                    </button>
                    <a href="/property/newlanch" class="bg-slate-900 text-white px-8 py-3 rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-slate-200 hover:bg-black transition">
                        Add New Launch
                    </a>
                </div>
            </div>

            <!-- PROJECTS GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($properties as $p)
                <div class="project-card">
                    <!-- Image Wrapper -->
                    <div class="p-4 relative">
                        @php
                            $images = is_array($p->images) ? $p->images : json_decode($p->images, true);
                        @endphp

                        @if(!empty($images) && count($images) > 0)
                            <img src="http://localhost/treaksbe/serverphp/uploads/{{ $images[0] }}" 
                                 class="rounded-[1.2rem] w-full h-56 object-cover shadow-sm">
                        @else
                            <div class="w-full h-56 bg-slate-50 rounded-[1.2rem] flex items-center justify-center text-slate-300 font-bold uppercase text-[10px] tracking-widest border border-dashed">
                                No Project Image
                            </div>
                        @endif

                        <!-- Status Badge -->
                        <div class="absolute top-8 left-8">
                            <span class="glass-badge text-[9px] font-black text-slate-900 px-3 py-1.5 rounded-full uppercase shadow-sm border border-white/50">
                                {{ $p->status }}
                            </span>
                        </div>
                    </div>

                    <div class="px-7 pb-8 pt-2">
                        <!-- Builder & Title -->
                        <div class="mb-4">
                            <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-1">{{ $p->builder }}</p>
                            <h4 class="font-black text-slate-900 text-xl tracking-tight leading-tight uppercase">{{ $p->title }}</h4>
                        </div>

                        <!-- Location -->
                        <div class="flex items-center gap-1.5 text-slate-400 mb-6">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span class="text-[11px] font-bold uppercase">{{ $p->location }}, {{ $p->city }}</span>
                        </div>
                        
                        <!-- Configuration Tags -->
                        <div class="flex flex-wrap gap-2 mb-8">
                            <span class="bg-slate-50 text-[10px] font-black text-slate-500 px-3 py-1.5 rounded-lg border border-slate-100 uppercase">
                                🏠 {{ $p->configuration }}
                            </span>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-between items-center pt-6 border-t border-slate-50">
                            <div>
                                <p class="text-[9px] text-slate-300 font-black uppercase tracking-widest">Price Starts At</p>
                                <p class="text-lg font-black text-slate-900 tracking-tighter italic">
                                    @if(is_numeric($p->price))
                                        ₹@if($p->price >= 10000000) 
                                            {{ number_format($p->price / 10000000, 2) }} Cr
                                        @else
                                            {{ number_format($p->price / 100000, 2) }} Lacs
                                        @endif
                                    @else
                                        {{ $p->price }}
                                    @endif
                                </p>
                            </div>
                            <a href="/property/{{ $p->id }}" class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white shadow-lg hover:bg-orange-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Empty State -->
            @if($properties->isEmpty())
                <div class="flex flex-col items-center justify-center py-32 opacity-20">
                    <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <p class="text-xl font-black uppercase tracking-widest">No Projects Found</p>
                </div>
            @endif
        </div>
    </main>

</body>
</html>