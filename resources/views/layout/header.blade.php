<header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-50">

    <div class="flex items-center gap-2">
        <span class="text-xs font-bold text-slate-400 uppercase">Property</span>
        <span class="text-slate-300">/</span>
        <span class="text-xs font-black text-slate-900 uppercase">Dashboard</span>
    </div>

    <div class="flex items-center gap-4">
        <div class="text-right">
            <p class="text-xs font-black text-slate-800 leading-none">
                {{ session('user_name', 'Admin') }}
            </p>
            <p class="text-[10px] font-bold text-orange-500 uppercase mt-1">
                {{ session('user_role') }}
            </p>
        </div>

        <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200"></div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="text-xs font-bold text-red-500 border border-red-200 px-3 py-2 rounded-lg">
                Logout
            </button>
        </form>
    </div>
</header>
