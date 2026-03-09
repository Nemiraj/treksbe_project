<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netify Admin - Add New Listing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .form-input { 
            width: 100%; padding: 0.85rem 1.25rem; border-radius: 1rem; 
            border: 1.5px solid #f1f5f9; background-color: #fcfcfd;
            font-size: 0.9rem; font-weight: 600; transition: all 0.3s; outline: none;
        }
        .form-input:focus { border-color: #f97316; background-color: #fff; box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.08); }
        .card { background: white; padding: 2.5rem; border-radius: 2rem; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); }
        label { color: #64748b; font-size: 11px; font-weight: 800; margin-bottom: 0.75rem; display: block; text-transform: uppercase; tracking-wider; }
        .sidebar-item-active { background-color: #1e293b; color: white; border-right: 4px solid #f97316; }
        
        /* Custom scrollbar for a cleaner look */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<!-- Added h-screen and overflow-hidden here -->
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR - Now naturally fixed because parent is overflow-hidden -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex shrink-0">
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

    <!-- MAIN CONTENT - Added h-full and overflow-y-auto here -->
    <main class="flex-1 h-full overflow-y-auto custom-scrollbar">
        <!-- HEADER - Sticky top-0 will now work within the main scroll area -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-50">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Property</span>
                <span class="text-slate-300">/</span>
                <span class="text-xs font-black text-slate-900 uppercase tracking-widest">Add New Launch</span>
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
           <form method="POST" action="{{ route('properties.newlanchs.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tighter italic">Add New Launch</h1>
                        <p class="text-sm text-slate-500 font-medium">Create a new property listing based on database specifications.</p>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" class="px-8 py-3.5 rounded-2xl border-2 border-slate-100 font-black text-[11px] uppercase tracking-widest text-slate-400 hover:bg-slate-50 transition">Discard</button>
                        <button type="submit" class="px-10 py-3.5 rounded-2xl bg-slate-900 text-white font-black text-[11px] uppercase tracking-widest shadow-2xl shadow-slate-200 hover:bg-black transition">Publish Property</button>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-10">
                    <div class="col-span-12 lg:col-span-8 space-y-8">
                        
                        <!-- Section 1: Identity -->
                        <div class="card">
                            <h3 class="text-xs font-black text-slate-800 mb-8 flex items-center gap-3 uppercase tracking-[0.2em]">
                                <span class="w-2 h-2 bg-orange-500 rounded-full"></span> Basic Information
                            </h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="col-span-2">
                                    <label>Property Title</label>
                                    <input type="text" name="title" id="input-title" placeholder="e.g. Prestige Falcon City" class="form-input" required>
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label>Builder / Developer</label>
                                    <input type="text" name="builder" id="input-builder" placeholder="e.g. Sobha Developers" class="form-input" required>
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label>Listing Status</label>
                                    <select name="status" id="input-status" class="form-input">
                                        <option value="New Launch">New Launch</option>
                                        <option value="Under Construction">Under Construction</option>
                                        <option value="Ready to Move">Ready to Move</option>
                                        <option value="Sold Out">Sold Out</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Location & URL -->
                        <div class="card">
                            <h3 class="text-xs font-black text-slate-800 mb-8 flex items-center gap-3 uppercase tracking-[0.2em]">
                                <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Location & Links
                            </h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="col-span-2 md:col-span-1">
                                    <label>City</label>
                                    <input type="text" name="city" id="input-city" placeholder="e.g. Bangalore" class="form-input" required>
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label>Exact Location</label>
                                    <input type="text" name="location" id="input-location" placeholder="e.g. Kanakapura Road" class="form-input" required>
                                </div>
                                <div class="col-span-2">
                                    <label>External Website URL</label>
                                    <input type="url" name="url" id="input-url" placeholder="https://property-website.com" class="form-input">
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Configuration & Media -->
                        <div class="card">
                            <h3 class="text-xs font-black text-slate-800 mb-8 flex items-center gap-3 uppercase tracking-[0.2em]">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full"></span> Pricing & Specs
                            </h3>
                            <div class="grid grid-cols-2 gap-6 mb-8">
                                <div class="col-span-2 md:col-span-1">
                                    <label>Package Price (₹)</label>
                                    <input type="number" name="price" id="input-price" placeholder="0.00" class="form-input" required>
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label>Configuration</label>
                                    <input type="text" name="configuration" id="input-config" placeholder="e.g. 2, 3 & 4 BHK Apartments" class="form-input" required>
                                </div>
                            </div>
                            
                            <label>Property Media Gallery</label>
                            <div class="mt-6">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Add Image URL
                                </label>

                                <input type="text"
                                    id="image-url"
                                    name="image_url"
                                    placeholder="Paste image URL here..."
                                    class="form-input">

                                <!-- Small Local Preview -->
                                <div class="mt-4 hidden" id="image-preview-wrapper">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Input Preview:</p>
                                    <img id="image-preview"
                                        class="w-40 h-40 object-cover rounded-xl border border-slate-200 shadow-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LIVE PREVIEW SIDEBAR -->
                    <div class="col-span-12 lg:col-span-4">
                        <div class="sticky top-28 space-y-6">
                            <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] px-4 flex items-center justify-between">
                                Marketplace Preview
                                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            </h3>

                            <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-2xl shadow-slate-200/50 group">
                                <div class="p-4">
                                    <div id="preview-container" class="w-full h-64 bg-slate-50 rounded-[2rem] flex items-center justify-center overflow-hidden relative border border-slate-100">
                                        <img id="preview-img" class="hidden w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                        <div id="placeholder-text" class="text-slate-300 flex flex-col items-center gap-2">
                                            <svg class="w-10 h-10 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"></path></svg>
                                            <span class="font-black text-[10px] uppercase tracking-widest">Waiting for media</span>
                                        </div>
                                        <div id="preview-status-badge" class="absolute top-4 right-4 bg-orange-500 text-white text-[9px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">New Launch</div>
                                    </div>
                                </div>
                                
                                <div class="px-8 pb-10 pt-4">
                                    <p id="preview-builder" class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-1">Developer Name</p>
                                    <h4 id="preview-title" class="font-black text-slate-900 text-2xl mb-2 uppercase tracking-tight leading-tight">Untitled Listing</h4>
                                    
                                    <p id="preview-location" class="text-[11px] text-slate-400 mb-8 font-bold uppercase flex items-center gap-2">
                                        <svg class="w-3 h-3 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        City, Location Details
                                    </p>
                                    
                                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 mb-8">
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Specs</p>
                                        <p id="preview-config" class="text-xs font-black text-slate-700">Property Configuration pending...</p>
                                    </div>

                                    <div class="flex justify-between items-center pt-8 border-t border-slate-50">
                                        <div>
                                            <p class="text-[9px] text-slate-300 font-black uppercase tracking-widest mb-1">Package Price</p>
                                            <p id="preview-price" class="text-3xl font-black text-slate-900 tracking-tighter italic">₹ 0</p>
                                        </div>
                                        <div class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white shadow-xl shadow-slate-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-slate-900 p-8 rounded-[2.5rem] text-white shadow-2xl shadow-slate-200">
                                <h5 class="text-xs font-black uppercase tracking-widest mb-4 text-orange-500">Netify Admin Tip</h5>
                                <p class="text-xs font-medium leading-relaxed opacity-70 italic">"Configuration" fields that specify bedroom counts (e.g., 2, 3 BHK) typically result in 40% higher lead generation.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        // IMAGE URL PREVIEW LOGIC
        const imageUrlInput = document.getElementById("image-url");
        const smallPreview = document.getElementById("image-preview");
        const smallPreviewWrapper = document.getElementById("image-preview-wrapper");
        
        const mainPreviewImg = document.getElementById("preview-img");
        const mainPlaceholder = document.getElementById("placeholder-text");

        imageUrlInput.addEventListener("input", function () {
            const url = this.value.trim();

            if (url) {
                smallPreview.src = url;
                smallPreviewWrapper.classList.remove("hidden");
                mainPreviewImg.src = url;
                mainPreviewImg.classList.remove("hidden");
                mainPlaceholder.classList.add("hidden");
            } else {
                resetImagePreview();
            }
        });

        mainPreviewImg.onerror = function() { resetImagePreview(); };

        function resetImagePreview() {
            smallPreviewWrapper.classList.add("hidden");
            mainPreviewImg.classList.add("hidden");
            mainPlaceholder.classList.remove("hidden");
            mainPreviewImg.src = "";
            smallPreview.src = "";
        }

        // TEXT DATA PREVIEW LOGIC
        const inputs = [
            { id: 'input-title', target: 'preview-title', default: 'Untitled Listing' },
            { id: 'input-builder', target: 'preview-builder', default: 'Developer Name' },
            { id: 'input-city', target: 'preview-location', default: 'City, Location Details', customLogic: true },
            { id: 'input-location', target: 'preview-location', default: 'City, Location Details', customLogic: true },
            { id: 'input-price', target: 'preview-price', default: '₹ 0', prefix: '₹ ' },
            { id: 'input-config', target: 'preview-config', default: 'Property Configuration pending...' },
            { id: 'input-status', target: 'preview-status-badge', default: 'New Launch' }
        ];

        inputs.forEach(item => {
            const inputEl = document.getElementById(item.id);
            const targetEl = document.getElementById(item.target);
            
            inputEl.addEventListener('input', () => {
                let val = inputEl.value;
                if(item.id === 'input-price' && val) {
                    val = '₹ ' + Number(val).toLocaleString('en-IN');
                }
                if(item.customLogic) {
                    const city = document.getElementById('input-city').value;
                    const loc = document.getElementById('input-location').value;
                    targetEl.innerText = (city || loc) ? `${city}${city && loc ? ', ' : ''}${loc}` : item.default;
                    return;
                }
                targetEl.innerText = val || item.default;
            });
        });
    </script>
</body>
</html>