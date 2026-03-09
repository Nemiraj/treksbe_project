<aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex">
    <div class="p-6 border-b border-slate-800">
        <span class="text-xl font-bold text-white tracking-tight">
            Admin<span class="text-indigo-500">Panel</span>
        </span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">

        {{-- Dashboard (ALL USERS) --}}
        <a href="/dashboard"
           class="sidebar-item-active flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
            Dashboard
        </a>

        {{-- Properties (SUPERADMIN + ADMIN) --}}
        @if(in_array(session('user_role'), ['superadmin', 'admin']))
        <a href="/properties"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            Properties
        </a>
        @endif

        {{-- Add New Lanch (ONLY SUPERADMIN) --}}
        @if(session('user_role') === 'superadmin')
        <a href="/property/newlanchlist"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            Add New Lanch
        </a>
        @endif

    </nav>
</aside>
