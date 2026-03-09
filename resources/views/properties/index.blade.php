<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netify - Discover</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfd; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: 0.75rem; color: #64748b; font-size: 0.875rem; transition: all 0.2s; }
        .sidebar-link.active { background-color: #fcfcfd; color: #0f172a; font-weight: 600; border: 1px solid #f1f5f9; }
        .property-card { background: white; border-radius: 1rem; border: 1px solid #f1f5f9; overflow: hidden; transition: all 0.3s ease; }
        
        /* Search Input Styling */
        .search-input {
            width: 100%; padding: 0.6rem 1rem 0.6rem 2.5rem; border-radius: 0.75rem;
            border: 1px solid #f1f5f9; background-color: white;
            font-size: 0.8rem; font-weight: 600; transition: all 0.3s; outline: none;
        }
        .search-input:focus { border-color: #f97316; box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.05); }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex shrink-0">
        <div class="p-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white tracking-tight">Admin<span class="text-indigo-500">Panel</span></span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="/properties" class="bg-slate-800 text-white border-r-4 border-orange-500 flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Properties
            </a>
            <a href="{{ route('newlaunch.list') }}"
   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Add New Lanch
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 h-full overflow-y-auto custom-scrollbar">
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
    
        <div class="p-8 max-w-7xl mx-auto">
            <!-- TITLE & SEARCH BAR SECTION -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div class="flex items-center gap-6 flex-1 w-full">
                    <h1 class="text-2xl font-bold text-slate-800">Discover</h1>
                    
                    <!-- SEARCH BAR -->
                    <div class="relative flex-1 max-w-md hidden md:block">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" id="propertySearch" placeholder="Search by title, location or price..." class="search-input">
                    </div>
                </div>

                <div class="flex gap-3 w-full md:w-auto">
                     <a href="/property/createcommerical"
                       class="flex-1 md:flex-none text-center bg-orange-500 text-white px-5 py-2 rounded-lg font-bold text-xs shadow-lg shadow-orange-100 hover:bg-orange-600 transition">
                        + Add Commercial
                    </a>

                    <a href="/property/create"
                       class="flex-1 md:flex-none text-center bg-orange-500 text-white px-5 py-2 rounded-lg font-bold text-xs shadow-lg shadow-orange-100 hover:bg-orange-600 transition">
                        + Add Property
                    </a>
                </div>
            </div>

            <!-- GRID AREA -->
            <div id="propertyGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($properties as $p)
                <div class="property-card" data-search-content="{{ strtolower($p->title . ' ' . ($p->address ?? $p->city)) }}">
                    
                    <!-- Image Container with Label -->
                    <div class="p-3 relative">
                        <!-- SALE / RENT BADGE -->
                        <div class="absolute top-6 left-6 z-10">
                            @if(strtolower($p->status ?? $p->type) == 'sale')
                                <span class="bg-indigo-600 text-white text-[9px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-lg">For Sale</span>
                            @else
                                <span class="bg-orange-500 text-white text-[9px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-lg">For Rent</span>
                            @endif
                        </div>

                        @php $images = is_array($p->images) ? $p->images : json_decode($p->images, true); @endphp
                        @if(!empty($images) && count($images) > 0)
                            <img src="{{ url('http://localhost/treaksbe/serverphp/uploads/'.$images[0]) }}" 
                                 class="rounded-xl w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-slate-50 rounded-xl flex items-center justify-center text-slate-300 text-xs font-bold italic">
                                No Image Uploaded
                            </div>
                        @endif
                    </div>

                    <div class="px-5 pb-5 pt-2">
                        <h4 class="font-bold text-slate-800 text-sm truncate uppercase tracking-tight">{{ $p->title }}</h4>
                        <p class="text-[10px] text-gray-400 mb-5 flex items-center gap-1">
                            📍 {{ $p->address ?? $p->city }}
                        </p>
                        
                        <div class="flex gap-2 mb-6">
                            @if($p->bedrooms) <span class="bg-gray-50 text-[10px] font-bold text-gray-500 px-2 py-1 rounded border border-gray-100">🏠 {{ $p->bedrooms }} Bed</span> @endif
                            @if($p->bathrooms) <span class="bg-gray-50 text-[10px] font-bold text-gray-500 px-2 py-1 rounded border border-gray-100">🛁 {{ $p->bathrooms }} Bath</span> @endif
                            @if($p->area_sqft) <span class="bg-gray-50 text-[10px] font-bold text-gray-500 px-2 py-1 rounded border border-gray-100">📏 {{ $p->area_sqft }}ft</span> @endif
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-50">
                            <div>
                                <p class="text-[9px] text-gray-300 font-bold uppercase">Price</p>
                                <p class="text-sm font-black text-slate-800">
                                    {{ is_numeric($p->price) ? '₹' . number_format($p->price) : $p->price }}
                                </p>
                            </div>
                            <a href="/property/{{ $p->id }}" class="text-[10px] font-bold text-orange-500 px-3 py-1.5 border border-orange-100 rounded-lg hover:bg-orange-50">View Details</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- No Results State -->
            <div id="noResults" class="hidden text-center py-20">
                <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <p class="text-slate-500 font-bold">No properties match your search.</p>
            </div>
        </div>
    </main>

    <!-- SEARCH JAVASCRIPT -->
    <script>
        document.getElementById('propertySearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.property-card');
            const noResults = document.getElementById('noResults');
            let hasVisibleCards = false;

            cards.forEach(card => {
                const content = card.getAttribute('data-search-content');
                if (content.includes(searchTerm)) {
                    card.style.display = 'block';
                    hasVisibleCards = true;
                } else {
                    card.style.display = 'none';
                }
            });

            if (hasVisibleCards) {
                noResults.classList.add('hidden');
            } else {
                noResults.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>