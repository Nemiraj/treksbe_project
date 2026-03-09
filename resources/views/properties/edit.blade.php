<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($property) ? 'Edit Listing' : 'Add New Property' }} | Netify Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: 0.75rem; color: #64748b; transition: all 0.2s; font-size: 0.875rem; font-weight: 500; }
        .sidebar-link:hover { background-color: #f1f5f9; color: #f97316; }
        .sidebar-link.active { background-color: #fff7ed; color: #f97316; font-weight: 700; border: 1px solid #ffedd5; }
        
        .form-card { background: white; padding: 2.5rem; border-radius: 2rem; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); }
        
        .form-label { color: #64748b; font-size: 11px; font-weight: 800; margin-bottom: 0.75rem; display: block; text-transform: uppercase; tracking-wider; }
        
        .form-input { 
            width: 100%; padding: 0.85rem 1.25rem; border-radius: 1rem; 
            border: 1.5px solid #f1f5f9; background-color: #fcfcfd;
            font-size: 0.9rem; font-weight: 600; transition: all 0.3s; outline: none;
        }
        .form-input:focus { border-color: #f97316; background-color: #fff; box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.08); }
        
        /* Custom Checkbox for Amenities */
        .amenity-checkbox { display: none; }
        .amenity-label { 
            padding: 0.6rem 1.2rem; border-radius: 0.75rem; border: 1.5px solid #f1f5f9; 
            font-size: 11px; font-weight: 700; cursor: pointer; transition: all 0.2s; 
            text-transform: uppercase; display: flex; align-items: center; gap: 8px;
        }
        .amenity-checkbox:checked + .amenity-label { background: #1e293b; color: white; border-color: #1e293b; }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-slate-100 hidden lg:flex flex-col sticky top-0 h-screen z-20">
        <div class="p-8 flex items-center gap-3">
            <div class="bg-orange-500 p-2 rounded-xl text-white shadow-lg shadow-orange-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v4a1 1 0 01-1 1H9a1 1 0 01-1-1v-4a1 1 0 001-1m6 0v1h0"></path></svg>
            </div>
            <span class="text-2xl font-black tracking-tight text-slate-800">Netify</span>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <p class="text-[10px] uppercase font-black text-slate-400 ml-4 mb-4 tracking-[0.2em]">Navigation</p>
            <a href="/dashboard" class="sidebar-link">📊 Dashboard</a>
            <a href="/properties" class="sidebar-link active">🏢 Property Management</a>
            <a href="#" class="sidebar-link">👥 Agent Directory</a>
        </nav>
    </aside>

    <main class="flex-1 min-w-0">
        <!-- HEADER -->
       <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-50">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Property</span>
                <span class="text-slate-300">/</span>
                <span class="text-xs font-black text-slate-900 uppercase tracking-widest">Edit property</span>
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
            
            <form action="{{ isset($property) ? route('properties.update', $property->id) : route('properties.store') }}" 
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($property)) @method('PUT') @endif

                <!-- TITLE & TOP ACTIONS -->
                <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
                    <div>
                        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ isset($property) ? 'Edit Listing' : 'Create Property' }}
                        </h1>
                        <p class="text-sm text-slate-500 font-medium">Internal Reference: <span class="text-orange-600 font-bold">#{{ isset($property) ? (1000 + $property->id) : 'NEW' }}</span></p>
                    </div>
                    <div class="flex gap-3">
                        <a href="/properties" class="bg-white border border-slate-200 text-slate-600 px-6 py-3 rounded-xl font-bold text-xs hover:bg-slate-50 transition">Discard Changes</a>
                        <button type="submit" class="bg-slate-900 text-white px-8 py-3 rounded-xl font-bold text-xs shadow-xl shadow-slate-200 hover:bg-black transition-all">
                            {{ isset($property) ? 'Update Listing' : 'Publish Property' }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-10">
                    <!-- LEFT COLUMN: FORM -->
                    <div class="col-span-12 lg:col-span-8 space-y-8">
                        
                        <!-- GENERAL INFO -->
                        <div class="form-card">
                            <h3 class="text-sm font-black text-slate-800 mb-8 flex items-center gap-3 uppercase tracking-widest">
                                <span class="w-1.5 h-5 bg-orange-500 rounded-full"></span> Listing Basics
                            </h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="col-span-2">
                                    <label class="form-label">Property Title</label>
                                    <input type="text" name="title" id="in-title" placeholder="e.g. Penthouse with Panoramic City View" class="form-input" value="{{ $property->title ?? '' }}" required>
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label class="form-label">Property Type</label>
                                    <select name="type" class="form-input">
                                        <option value="Apartment" {{ (isset($property) && $property->type == 'Apartment') ? 'selected' : '' }}>Apartment</option>
                                        <option value="House" {{ (isset($property) && $property->type == 'House') ? 'selected' : '' }}>House</option>
                                        <option value="Villa" {{ (isset($property) && $property->type == 'Villa') ? 'selected' : '' }}>Villa</option>
                                        <option value="Plot" {{ (isset($property) && $property->type == 'Plot') ? 'selected' : '' }}>Plot / Land</option>
                                    </select>
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label class="form-label">Listing Status</label>
                                    <select name="status" class="form-input">
                                        <option value="Sale" {{ (isset($property) && $property->status == 'Sale') ? 'selected' : '' }}>For Sale</option>
                                        <option value="Rent" {{ (isset($property) && $property->status == 'Rent') ? 'selected' : '' }}>For Rent</option>
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="form-label">Detailed Description</label>
                                    <textarea name="description" class="form-input" rows="5" placeholder="Highlight the key selling points, neighborhood, and features...">{{ $property->description ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- SPECIFICATIONS -->
                        <div class="form-card">
                            <h3 class="text-sm font-black text-slate-800 mb-8 flex items-center gap-3 uppercase tracking-widest">
                                <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span> Key Specifications
                            </h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                                <div class="col-span-2 md:col-span-2">
                                    <label class="form-label">Asking Price (₹)</label>
                                    <input type="number" name="price" id="in-price" value="{{ $property->price ?? '' }}" class="form-input font-bold text-orange-600 !text-lg" placeholder="0">
                                </div>
                                <div class="col-span-1">
                                    <label class="form-label">Bedrooms</label>
                                    <input type="number" name="bedrooms" id="in-beds" value="{{ $property->bedrooms ?? '' }}" class="form-input" placeholder="0">
                                </div>
                                <div class="col-span-1">
                                    <label class="form-label">Bathrooms</label>
                                    <input type="number" name="bathrooms" id="in-baths" value="{{ $property->bathrooms ?? '' }}" class="form-input" placeholder="0">
                                </div>
                                <div class="col-span-2">
                                    <label class="form-label">Total Area (Sq.Ft)</label>
                                    <input type="text" name="area_sqft" id="in-sqft" value="{{ $property->area_sqft ?? '' }}" class="form-input" placeholder="e.g. 2400">
                                </div>
                                <div class="col-span-2">
                                    <label class="form-label">Floor Number</label>
                                    <input type="text" name="floor_number" value="{{ $property->floor_number ?? '' }}" class="form-input" placeholder="e.g. Ground or 12th">
                                </div>
                            </div>

                            <div class="mt-10">
                                <label class="form-label">Premium Amenities</label>
                                <div class="flex flex-wrap gap-3">
                                    @php 
                                        $amenities = ['Swimming Pool', 'Gym', 'Parking', 'Security', 'Modular Kitchen', 'Garden', 'Lift', 'Club House'];
                                        $currentFeatures = isset($property) && is_array($property->features) ? $property->features : [];
                                    @endphp
                                    @foreach($amenities as $amenity)
                                    <label>
                                        <input type="checkbox" name="features[]" value="{{ $amenity }}" class="amenity-checkbox" 
                                            {{ in_array($amenity, $currentFeatures) ? 'checked' : '' }}>
                                        <span class="amenity-label">
                                            <span class="dot w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                            {{ $amenity }}
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- LOCATION -->
                        <div class="form-card">
                            <h3 class="text-sm font-black text-slate-800 mb-8 flex items-center gap-3 uppercase tracking-widest">
                                <span class="w-1.5 h-5 bg-emerald-500 rounded-full"></span> Location Info
                            </h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="col-span-2">
                                    <label class="form-label">Street Address</label>
                                    <input type="text" name="address" id="in-addr" value="{{ $property->address ?? '' }}" class="form-input" placeholder="Building name, Street name...">
                                </div>
                                <div class="col-span-1">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" value="{{ $property->city ?? '' }}" class="form-input" placeholder="e.g. Mumbai">
                                </div>
                                <div class="col-span-1">
                                    <label class="form-label">Locality / Landmark</label>
                                    <input type="text" name="locality" value="{{ $property->locality ?? '' }}" class="form-input" placeholder="e.g. Bandra West">
                                </div>
                            </div>
                        </div>

                        <!-- MEDIA MANAGEMENT -->
                        <div class="form-card">
                            <h3 class="text-sm font-black text-slate-800 mb-6 flex items-center gap-3 uppercase tracking-widest">
                                <span class="w-1.5 h-5 bg-purple-500 rounded-full"></span> Media Gallery
                            </h3>
                            
                            @if(isset($property) && $property->images)
                            <div class="mb-6">
                                <label class="form-label">Current Uploads</label>
                                <div class="grid grid-cols-4 md:grid-cols-6 gap-3">
                                    @foreach($property->images as $img)
                                        <div class="relative group h-20 rounded-xl overflow-hidden border border-slate-100 shadow-sm">
                                            <img src="http://localhost/treaksbe/serverphp/uploads/{{ $img }}" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center cursor-pointer">
                                                <span class="text-white text-[10px] font-bold">REMOVE</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div class="border-3 border-dashed border-slate-100 rounded-[2rem] p-12 flex flex-col items-center justify-center bg-slate-50/50 hover:bg-slate-50 hover:border-orange-200 transition-all cursor-pointer relative group">
                                <input type="file" name="images[]" multiple class="absolute inset-0 opacity-0 cursor-pointer" id="in-img">
                                <div class="bg-white p-4 rounded-2xl shadow-sm text-orange-500 mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.587-1.587a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Drop new images here or <span class="text-orange-500">click to browse</span></p>
                                <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase tracking-widest">Supports JPG, PNG, WEBP (Max 10MB)</p>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: PREVIEW CARD -->
                    <div class="col-span-12 lg:col-span-4">
                        <div class="sticky top-28 space-y-6">
                            <div class="flex items-center justify-between px-4">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Live Marketplace Preview</p>
                                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            </div>
                            
                            <!-- ACTUAL PREVIEW CARD -->
                            <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-2xl shadow-slate-200/50">
                                <div class="p-4">
                                    <div class="w-full h-64 bg-slate-100 rounded-[2rem] flex items-center justify-center overflow-hidden relative border border-slate-50">
                                        @php 
                                            $firstImg = isset($property->images) && count($property->images) > 0 ? "http://localhost/treaksbe/serverphp/uploads/".$property->images[0] : '';
                                        @endphp
                                        <img id="prev-img" src="{{ $firstImg }}" class="{{ $firstImg ? '' : 'hidden' }} w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                                        <div id="prev-placeholder" class="{{ $firstImg ? 'hidden' : '' }} flex flex-col items-center gap-3 text-slate-300">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.587-1.587a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="font-black text-[10px] uppercase tracking-widest">Waiting for media...</span>
                                        </div>
                                        <div class="absolute top-4 right-4 bg-orange-500 text-white text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">Live Preview</div>
                                    </div>
                                </div>
                                
                                <div class="px-8 pb-10 pt-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span id="prev-status" class="bg-blue-50 text-blue-600 text-[8px] font-black px-2 py-1 rounded uppercase">{{ $property->status ?? 'Sale' }}</span>
                                    </div>
                                    <h4 id="prev-title" class="font-black text-slate-900 text-2xl mb-2 uppercase tracking-tight leading-tight">{{ $property->title ?? 'Untitled Property' }}</h4>
                                    <p id="prev-addr" class="text-[11px] text-slate-400 mb-8 font-bold uppercase flex items-center gap-1.5">
                                        <svg class="w-3 h-3 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        {{ $property->address ?? 'No Address Provided' }}
                                    </p>
                                    
                                    <div class="grid grid-cols-3 gap-3 mb-10">
                                        <div class="bg-slate-50 p-3 rounded-2xl text-center border border-slate-100">
                                            <p class="text-[8px] font-bold text-slate-400 uppercase mb-1">Beds</p>
                                            <p id="prev-beds" class="text-sm font-black text-slate-800">{{ $property->bedrooms ?? 0 }}</p>
                                        </div>
                                        <div class="bg-slate-50 p-3 rounded-2xl text-center border border-slate-100">
                                            <p class="text-[8px] font-bold text-slate-400 uppercase mb-1">Baths</p>
                                            <p id="prev-baths" class="text-sm font-black text-slate-800">{{ $property->bathrooms ?? 0 }}</p>
                                        </div>
                                        <div class="bg-slate-50 p-3 rounded-2xl text-center border border-slate-100">
                                            <p class="text-[8px] font-bold text-slate-400 uppercase mb-1">Area</p>
                                            <p id="prev-sqft" class="text-sm font-black text-slate-800">{{ $property->area_sqft ?? 0 }}</p>
                                        </div>
                                    </div>

                                    <div class="flex justify-between items-center pt-8 border-t border-slate-50">
                                        <div>
                                            <p class="text-[9px] text-slate-300 font-black uppercase tracking-widest mb-1">Package Price</p>
                                            <p id="prev-price" class="text-3xl font-black text-slate-900 tracking-tighter italic">
                                                ₹ {{ isset($property->price) ? number_format($property->price) : '0' }}
                                            </p>
                                        </div>
                                        <div class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white shadow-xl">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- HELPER BOX -->
                            <div class="bg-orange-600 p-8 rounded-[2rem] text-white shadow-xl shadow-orange-100 relative overflow-hidden group">
                                <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                                <h5 class="text-sm font-black uppercase tracking-widest mb-3 relative z-10">Pro Tip</h5>
                                <p class="text-xs font-medium leading-relaxed opacity-90 relative z-10">Keep your titles short and punchy. Mention the city or a unique feature to increase click-through rates by up to 40%.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Live Preview Logic
        const config = [
            { src: 'in-title', dest: 'prev-title', default: 'Untitled Property' },
            { src: 'in-addr', dest: 'prev-addr', default: 'No Address Provided', prefix: '📍 ' },
            { src: 'in-beds', dest: 'prev-beds', default: '0' },
            { src: 'in-baths', dest: 'prev-baths', default: '0' },
            { src: 'in-sqft', dest: 'prev-sqft', default: '0' },
            { src: 'in-price', dest: 'prev-price', default: '0', prefix: '₹ ' }
        ];

        config.forEach(item => {
            const el = document.getElementById(item.src);
            if(el) {
                el.addEventListener('input', () => {
                    let val = el.value;
                    if(item.src === 'in-price' && val) val = Number(val).toLocaleString('en-IN');
                    document.getElementById(item.dest).innerText = (item.prefix || '') + (val || item.default);
                });
            }
        });

        // Dynamic Status Badge Preview
        const statusSelect = document.querySelector('select[name="status"]');
        statusSelect.addEventListener('change', () => {
            document.getElementById('prev-status').innerText = statusSelect.value;
        });

        // Image Preview Logic
        document.getElementById('in-img').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    const prevImg = document.getElementById('prev-img');
                    prevImg.src = event.target.result;
                    prevImg.classList.remove('hidden');
                    document.getElementById('prev-placeholder').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>