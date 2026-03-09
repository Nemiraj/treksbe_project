<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $property->title }} | Netify Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfd; color: #1e293b; scroll-behavior: smooth; }
        .card-shadow { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.06); }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: 0.75rem; color: #64748b; transition: all 0.2s; font-size: 0.875rem; }
        .sidebar-link:hover { background-color: #f8fafc; color: #f97316; }
        .sidebar-link.active { background-color: #fff7ed; color: #f97316; font-weight: 600; border: 1px solid #ffedd5; }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex">
        <div class="p-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white tracking-tight">Admin<span class="text-indigo-500">Panel</span></span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="#" class="sidebar-item-active flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="/properties" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Properties
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Agents
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col">
         <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
    <div class="text-sm font-medium text-gray-500">Pages / Dashboard</div>

    <div class="flex items-center gap-4">
        <div class="flex items-center gap-3 border-l pl-4">
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-800 leading-none">
                    {{ session('superadmin_name') }}
                </p>
                <p class="text-xs text-gray-400">Admin</p>
            </div>
            <img src="" class="w-8 h-8 rounded-full">
        </div>
    </div>
</header>

        <div class="p-8 max-w-7xl mx-auto w-full">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-800 tracking-tight">Property Details</h1>
                    <p class="text-sm text-gray-400 font-medium">Management view for Listing #NET-{{ 1000 + $property->id }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="/properties" class="bg-white border border-gray-200 text-slate-600 px-5 py-2.5 rounded-xl font-bold text-xs hover:bg-gray-50 transition">← Back to List</a>
                    <a href="{{ route('properties.edit', $property->id) }}" class="bg-orange-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs shadow-lg shadow-orange-200 hover:bg-orange-600 transition">Edit Listing</a>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-8">
                <!-- LEFT CONTENT -->
                <div class="col-span-12 lg:col-span-8 space-y-8">
                    
                    @php 
                        $images = is_array($property->images) ? $property->images : []; 
                        // Consistent Base URL for images
                        $base_img_url = "http://localhost/treaksbe/serverphp/uploads/";
                    @endphp

                    <!-- GALLERY GRID -->
                    @if(count($images) > 0)
                    <div class="grid grid-cols-12 gap-4 h-[450px]">
                        <div class="col-span-12 md:col-span-8 h-full">
                            <img src="{{ $base_img_url . $images[0] }}" class="w-full h-full object-cover rounded-3xl shadow-sm border border-gray-100">
                        </div>
                        <div class="hidden md:grid col-span-4 grid-rows-2 gap-4 h-full">
                            @if(isset($images[1]))
                                <img src="{{ $base_img_url . $images[1] }}" class="w-full h-full object-cover rounded-3xl shadow-sm border border-gray-100">
                            @endif
                            @if(isset($images[2]))
                                <div class="relative h-full">
                                    <img src="{{ $base_img_url . $images[2] }}" class="w-full h-full object-cover rounded-3xl brightness-75 border border-gray-100">
                                    @if(count($images) > 3)
                                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white bg-black/30 rounded-3xl backdrop-blur-[2px]">
                                            <span class="text-2xl font-black">+{{ count($images)-3 }}</span>
                                            <span class="text-[10px] font-bold uppercase tracking-widest">More Photos</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="w-full h-64 bg-slate-50 rounded-3xl flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-200">
                        <svg class="w-12 h-12 mb-2 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.587-1.587a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="font-bold text-sm">No Images Uploaded</p>
                    </div>
                    @endif

                    <!-- BASIC INFO -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="bg-orange-100 text-orange-600 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter">{{ ucfirst($property->type) }}</span>
                            <span class="bg-blue-100 text-blue-600 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter">For {{ ucfirst($property->status) }}</span>
                        </div>
                        <h2 class="text-3xl font-black text-slate-800 leading-tight">{{ $property->title }}</h2>
                        <div class="flex items-center gap-2 text-sm text-gray-500 font-medium bg-white w-fit px-4 py-2 rounded-xl border border-gray-100">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            {{ $property->address }}, {{ $property->city }}
                        </div>
                        
                        <div class="pt-6 border-t border-gray-100">
                            <h3 class="text-base font-bold text-slate-800 mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-6 bg-orange-500 rounded-full"></span> Description
                            </h3>
                            <p class="text-sm text-gray-500 leading-relaxed text-justify">{{ $property->description }}</p>
                        </div>
                    </div>

                    <!-- SPECIFICATIONS GRID -->
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 card-shadow">
                        <h3 class="text-base font-bold text-slate-800 mb-8">Property Specifications</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                            @if($property->bedrooms) 
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Bedrooms</span>
                                    <div class="text-sm text-slate-800 font-bold flex items-center gap-2">🛏️ {{ $property->bedrooms }} Units</div>
                                </div>
                            @endif
                            @if($property->bathrooms) 
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Bathrooms</span>
                                    <div class="text-sm text-slate-800 font-bold flex items-center gap-2">🛁 {{ $property->bathrooms }} Units</div>
                                </div>
                            @endif
                            @if($property->area_sqft) 
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Total Area</span>
                                    <div class="text-sm text-slate-800 font-bold flex items-center gap-2">📏 {{ $property->area_sqft }} Sq.Ft</div>
                                </div>
                            @endif
                            @if($property->floor_number) 
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">Floor Level</span>
                                    <div class="text-sm text-slate-800 font-bold flex items-center gap-2">🏢 Level {{ $property->floor_number }}</div>
                                </div>
                            @endif
                        </div>

                        <!-- AMENITIES -->
                      <!-- SPECIFICATIONS & AMENITIES GRID -->
<div class="bg-white p-8 rounded-3xl border border-gray-100 card-shadow">
    <h3 class="text-base font-bold text-slate-800 mb-8">Property Specifications</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        @if($property->bedrooms) 
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold text-gray-400 uppercase">Bedrooms</span>
                <div class="text-sm text-slate-800 font-bold flex items-center gap-2">🛏️ {{ $property->bedrooms }} Units</div>
            </div>
        @endif
        @if($property->bathrooms) 
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold text-gray-400 uppercase">Bathrooms</span>
                <div class="text-sm text-slate-800 font-bold flex items-center gap-2">🛁 {{ $property->bathrooms }} Units</div>
            </div>
        @endif
        @if($property->area_sqft) 
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold text-gray-400 uppercase">Total Area</span>
                <div class="text-sm text-slate-800 font-bold flex items-center gap-2">📏 {{ $property->area_sqft }} Sq.Ft</div>
            </div>
        @endif
        @if($property->floor_number) 
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold text-gray-400 uppercase">Floor Level</span>
                <div class="text-sm text-slate-800 font-bold flex items-center gap-2">🏢 Level {{ $property->floor_number }}</div>
            </div>
        @endif
    </div>

    <!-- AMENITIES WITH LOGO MAPPING -->
    @php 
        // Ensure features is an array (handle JSON strings or already decoded arrays)
        $features = is_array($property->features) ? $property->features : json_decode($property->features, true) ?? []; 
        
        // Full Mapping: ID from Database => Icon and Label
        $iconMap = [
            '1' => ['icon' => '🏋️‍♂️', 'label' => 'Gymnasium'],
            '2' => ['icon' => '🏊‍♂️', 'label' => 'Swimming Pool'],
            '3' => ['icon' => '🏸', 'label' => 'Kids Play Area'],
            '4' => ['icon' => '🎾', 'label' => 'Tennis Court'],
            '5' => ['icon' => '🏠', 'label' => 'Clubhouse'],
            '6' => ['icon' => '⚡', 'label' => 'Power Backup'],
            '7' => ['icon' => '📹', 'label' => 'CCTV Security'],
            '8' => ['icon' => '🛡️', 'label' => '24x7 Security'],
            '9' => ['icon' => '🏃‍♂️', 'label' => 'Jogging Track'],
            '10' => ['icon' => '🏗️', 'label' => 'Lift / Elevator'],
            '11' => ['icon' => '🌳', 'label' => 'Garden / Park'],
            '12' => ['icon' => '🚗', 'label' => 'Covered Parking'],
            '13' => ['icon' => '🔥', 'label' => 'Gas Pipeline'],
            '14' => ['icon' => '💧', 'label' => 'Water Storage'],
            '15' => ['icon' => '🚨', 'label' => 'Fire Alarm'],
            '16' => ['icon' => '🧹', 'label' => 'Maintenance'],
            '17' => ['icon' => '📚', 'label' => 'Library'],
            '18' => ['icon' => '🧘', 'label' => 'Yoga Studio'],
            '19' => ['icon' => '🎭', 'label' => 'Amphitheater'],
            '20' => ['icon' => '🔋', 'label' => 'EV Charging'],
        ];
    @endphp

    @if(!empty($features))
    <div class="mt-10 pt-8 border-t border-gray-50">
        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6">Premium Amenities</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($features as $id)
                @php 
                    // Match the ID or use a default if ID isn't in our list
                    $data = $iconMap[$id] ?? ['icon' => '✨', 'label' => 'Feature #' . $id];
                @endphp
                <div class="flex items-center gap-3 bg-white border border-slate-100 p-3 rounded-2xl hover:border-orange-200 hover:shadow-sm transition-all group">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-xl group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
                        {{ $data['icon'] }}
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-black text-slate-800 tracking-tight">{{ $data['label'] }}</span>
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Included</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
                    </div>
                </div>

                <!-- RIGHT SIDEBAR -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                     <div class="col-span-12 lg:col-span-4 space-y-6">
                    
                    <!-- 1. MODERATION CARD (APPROVE/REJECT) -->
                <!-- 1. MODERATION CARD (APPROVE/REJECT) -->
<div class="bg-white p-8 rounded-[2rem] border border-gray-100 card-shadow">
    <h3 class="text-sm font-black text-slate-800 mb-6 uppercase tracking-widest">Moderation</h3>

    <div class="space-y-4">

        <!-- Approve -->
        <button onclick="updateStatus(0)"
            class="w-full bg-emerald-500 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-emerald-100 hover:bg-emerald-600 transition flex items-center justify-center gap-2">
            ✅ Approve Property
        </button>

        <!-- Reject -->
        <button onclick="updateStatus(2)"
            class="w-full bg-white border border-rose-100 text-rose-500 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-rose-50 transition flex items-center justify-center gap-2">
            ❌ Reject Listing
        </button>

        <!-- Status Badge -->
        <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between">
            <span class="text-[9px] font-bold text-gray-400 uppercase">Current Status:</span>

            <span id="statusBadge"
                class="text-[9px] font-black px-3 py-1 rounded-full uppercase
                @if($property->approved_status == 0) bg-emerald-50 text-emerald-600
                @elseif($property->approved_status == 2) bg-rose-50 text-rose-600
                @else bg-amber-50 text-amber-600
                @endif">

                @if($property->approved_status == 0)
                    Approved
                @elseif($property->approved_status == 2)
                    Rejected
                @else
                    Pending
                @endif
            </span>
        </div>
    </div>
</div>


                    
                    <!-- PRICING CARD -->
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 card-shadow">
                        <h3 class="text-base font-bold text-slate-800 mb-6">Financial Summary</h3>
                        <div class="space-y-6">
                            <div class="flex items-center justify-between p-4 bg-orange-50 rounded-2xl border border-orange-100">
                                <span class="text-xs font-bold text-orange-600">Verification</span>
                                <span class="flex items-center gap-1 text-[10px] font-black text-orange-600 uppercase tracking-widest">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.64.304 1.25.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812z"></path></svg>
                                    Netify Verified
                                </span>
                            </div>
                            
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Asking Price</label>
                                <div class="text-4xl font-black text-slate-900 tracking-tighter">
                                    ₹{{ is_numeric($property->price) ? number_format($property->price) : $property->price }}
                                </div>
                                <p class="text-[10px] text-gray-400 mt-2 font-medium">Estimated tax: ₹{{ number_format((float)$property->price * 0.05) }} (5%)</p>
                            </div>

                            <div class="pt-6 border-t border-gray-50 space-y-3">
                                <button class="w-full bg-slate-900 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-slate-200 hover:bg-black transition">
                                    Generate Invoice
                                </button>
                                <form action="/property/delete/{{ $property->id }}" method="POST" onsubmit="return confirm('Archive this listing permanently?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full bg-white border border-red-100 text-red-500 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-50 transition">
                                        Archive Listing
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- META INFO -->
                    <div class="bg-slate-900 p-8 rounded-3xl text-white shadow-2xl shadow-slate-200 relative overflow-hidden">
                        <!-- Decorative Circle -->
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-orange-500/20 rounded-full"></div>
                        
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Publishing Details</p>
                        <h4 class="text-xl font-bold mb-6">Property Insights</h4>
                        <div class="space-y-4 opacity-90 text-[11px] font-medium">
                            <div class="flex justify-between items-center pb-3 border-b border-slate-800">
                                <span class="text-slate-400 font-bold uppercase">Listing Date</span> 
                                <span class="font-black">{{ $property->created_at->format('d M, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-slate-800">
                                <span class="text-slate-400 font-bold uppercase">Reference ID</span> 
                                <span class="font-black text-orange-400">#NET-{{ 1000 + $property->id }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 font-bold uppercase">Status</span> 
                                <span class="font-black text-green-400">{{ $property->availability == 1 ? 'Available' : 'Unavailable' }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
<script>
function updateStatus(status) {

    const badge = document.getElementById('statusBadge');
    badge.innerText = "Updating...";

    fetch("/property/{{ $property->id }}/status", {
        method: "PATCH",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ approved_status: status })
    })
    .then(res => res.json())
    .then(data => {

        if(status === 0) {
            badge.innerText = "Approved";
            badge.className = "text-[9px] font-black px-3 py-1 rounded-full uppercase bg-emerald-50 text-emerald-600";

        } else if(status === 2) {
            badge.innerText = "Rejected";
            badge.className = "text-[9px] font-black px-3 py-1 rounded-full uppercase bg-rose-50 text-rose-600";

        } else {
            badge.innerText = "Pending";
            badge.className = "text-[9px] font-black px-3 py-1 rounded-full uppercase bg-amber-50 text-amber-600";
        }

    })
    .catch(err => {
        console.error(err);
        badge.innerText = "Error updating";
    });
}
</script>



</body>
</html>