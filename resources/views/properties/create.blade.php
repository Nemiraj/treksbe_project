<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netify Admin - Add Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfd; color: #1e293b; }
        .form-input { 
            width: 100%; padding: 0.7rem 1rem; border-radius: 0.6rem; 
            border: 1px solid #f1f5f9; background-color: #ffffff;
            font-size: 0.875rem; transition: all 0.2s; outline: none;
        }
        .form-input:focus { border-color: #080401; box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.1); }
        .card { background: white; padding: 1.5rem; border-radius: 1rem; border: 1px solid #f1f5f9; margin-bottom: 1.5rem; }
        label { color: #64748b; font-size: 0.75rem; font-weight: 600; margin-bottom: 0.5rem; display: block; }
        
        /* Smooth transition for amenities */
        .amenity-card { transition: all 0.2s ease-in-out; }
        .peer:checked + .amenity-card {
            background-color: #fff7ed;
            border-color: #f97316;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <!-- <aside class="w-64 bg-white border-r border-gray-100 hidden lg:flex flex-col sticky top-0 h-screen">
        <div class="p-6 flex items-center gap-3">
            <div class="bg-orange-500 p-2 rounded-lg text-white">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L4 9v12h16V9l-8-6z"/></svg>
            </div>
            <span class="text-xl font-bold text-slate-800">Netify</span>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <p class="text-[10px] uppercase font-bold text-gray-400 ml-3 mb-2 tracking-widest">Main Menu</p>
            <a href="/dashboard" class="flex items-center gap-3 text-gray-500 p-3 rounded-xl hover:bg-gray-50 text-sm">Dashboard</a>
            <a href="/properties" class="flex items-center gap-3 bg-orange-50 text-orange-600 p-3 rounded-xl font-semibold border border-orange-100 text-sm">Property</a>
        </nav>
    </aside> -->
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
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Agents
            </a>
        </nav>
    </aside>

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
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Property / <span class="text-gray-400 font-medium">Add Property</span></h1>
                <button type="submit" form="propertyForm" class="bg-orange-500 text-white px-8 py-3 rounded-xl font-bold text-xs shadow-lg shadow-orange-100 hover:bg-orange-600 transition uppercase tracking-widest">Publish Property</button>
            </div>

            <form id="propertyForm" action="/property/store" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-8">
                @csrf
                
                <div class="col-span-12 lg:col-span-8">
                    
                    <!-- Basic Info -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-orange-500 rounded-full"></span> About Properties
                        </h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2 md:col-span-1">
                                <label>Property Name</label>
                                <input type="text" name="title" id="input-title" placeholder="e.g. Willow Brook Valley" class="form-input" required>
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label>Property categories</label>
                                <select name="type" class="form-input">
                                    <option value="Apartment">Apartment</option><option value="House">House</option><option value="Villa">Villa</option>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label>Description</label>
                                <textarea name="description" id="input-description" placeholder="Enter property description" class="form-input" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities Section (FIXED PREVIEW LOGIC) -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-orange-500 rounded-full"></span> Property Amenities
                        </h3>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @php
                                $amenityOptions = [
                                    ['id'=>1,'label'=>'Gym/Fitness','icon'=>'<path d="M18 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2zM8 8h8v8H8V8z"/>' ],
                                    ['id'=>2,'label'=>'Swimming Pool','icon'=>'<path d="M2 6c.6 0 1.2.2 1.5.5.3.3.5.9.5 1.5 0 .6-.2 1.2-.5 1.5-.3.3-.9.5-1.5.5s-1.2-.2-1.5-.5C.2 9.2 0 8.6 0 8c0-.6.2-1.2.5-1.5.3-.3.9-.5 1.5-.5z"/>' ],
                                    ['id'=>3,'label'=>'Security 24/7','icon'=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>' ],
                                    ['id'=>4,'label'=>'Power Backup','icon'=>'<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>' ],
                                    ['id'=>5,'label'=>'Lift/Elevator','icon'=>'<path d="M7 15l5 5 5-5M7 9l5-5 5 5"/>' ],
                                    ['id'=>6,'label'=>'Club House','icon'=>'<path d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>' ],
                                    ['id'=>7,'label'=>'Parking','icon'=>'<path d="M7 17L5 17M19 17l-2 0M5 10l14 0M9 10l0-4a3 3 0 016 0v4"/>' ],
                                    ['id'=>8,'label'=>'Garden/Park','icon'=>'<path d="M12 22v-5M9 22v-8M15 22v-8M12 7a5 5 0 110 10 5 5 0 010-10z"/>' ],
                                    ['id'=>9,'label'=>'Play Area','icon'=>'<path d="M6 21v-2a4 4 0 014-4h4a4 4 0 014 4v2M8 7a4 4 0 108 0 4 4 0 00-8 0z"/>' ],
                                    ['id'=>10,'label'=>'Intercom','icon'=>'<path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>' ],
                                    ['id'=>11,'label'=>'WiFi','icon'=>'<path d="M5 12.55a11 11 0 0114.08 0M1.42 9a16 16 0 0121.16 0M8.53 16.11a6 6 0 016.95 0M12 20h.01"/>' ],
                                    ['id'=>12,'label'=>'CCTV Support','icon'=>'<path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2v11zM12 17a4 4 0 100-8 4 4 0 000 8z"/>' ],
                                ];
                            @endphp

                            @foreach($amenityOptions as $amenity)
                            <label class="cursor-pointer group">
                                <!-- data-label is the key to showing the name in preview -->
                                <input type="checkbox"
                                    name="features[]"
                                    value="{{ $amenity['id'] }}"
                                    data-label="{{ $amenity['label'] }}"
                                    class="hidden peer">

                                <div class="amenity-card p-4 rounded-2xl flex flex-col items-center gap-2 text-center border border-gray-100 group-hover:bg-gray-50 transition-all peer-checked:border-orange-500 peer-checked:bg-orange-50">
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-gray-600 peer-checked:text-orange-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        {!! $amenity['icon'] !!}
                                    </svg>
                                    <span class="text-[10px] font-bold text-gray-400 peer-checked:text-orange-600">
                                        {{ $amenity['label'] }}
                                    </span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Media -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-orange-500 rounded-full"></span> Property Media
                        </h3>
                        <div class="border-2 border-dashed border-gray-100 rounded-2xl p-10 flex flex-col items-center justify-center bg-gray-50 cursor-pointer relative hover:bg-gray-100 transition">
                            <input type="file" name="images[]" id="input-image" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                            <div class="bg-orange-100 p-3 rounded-full text-orange-600 mb-2 text-xl">☁️</div>
                            <p class="text-xs font-bold text-slate-700">Drag & Drop or <span class="text-orange-500 underline">Browse Photos</span></p>
                        </div>
                    </div>

                    <!-- Specs -->
                    <div class="card grid grid-cols-3 gap-6">
                      <div class="mb-4">
    <label class="block text-sm font-medium mb-1">Price (₹)</label>

    <input type="number"
           name="price"
           id="input-price"
           placeholder="0"
           class="w-full border rounded-lg px-3 py-2"
           oninput="showPriceInWords(this.value)">

    <p id="price-words" class="text-xs text-gray-500 mt-1"></p>
</div>

                        
                         <div>
        <label class="block text-sm font-medium mb-1">Bathroom</label>
        <input type="number"
               name="bathrooms"
               placeholder="0"
               id="input-bed"
               class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200">
    </div>
                        <div><label>Bathroom</label><input type="number" name="bathrooms" id="input-bath" placeholder="0" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"></div>
                        <div><label>Tolet</label><input type="text" name="Tolet" placeholder="e.g. 5th" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"></div>
                        <div><label>Square Foot</label><input type="text" name="area_sqft" id="input-sqft" placeholder="0" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"></div>
                        <div><label>Floor No.</label><input type="text" name="floor_number" placeholder="e.g. 5th" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"></div>
                        <div><label>Status</label><select name="status" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"><option value="Sale">Sale</option><option value="Rent">Rent</option></select></div>
                    </div>

                    <div class="card">
                        <label>Exact Location / Address</label>
                        <input type="text" name="address" id="input-address" placeholder="123 Luxury Lane, New Delhi" class="form-input">
                    </div>

                    <div class="flex gap-4 pb-20 mt-4">
                        <button type="button" class="px-10 py-3.5 rounded-2xl border border-gray-200 text-[10px] font-black uppercase text-gray-400 bg-white tracking-widest">Discard</button>
                        <button type="submit" class="px-12 py-3.5 rounded-2xl bg-slate-900 text-white text-[10px] font-black uppercase shadow-2xl shadow-slate-200 hover:bg-black transition tracking-widest">Save Property</button>
                    </div>
                </div>

                <!-- RIGHT SIDEBAR (Live Preview) -->
                <div class="col-span-12 lg:col-span-4">
                    <div class="sticky top-28">
                        <h3 class="text-[10px] font-black text-gray-400 mb-4 uppercase tracking-widest">Live Preview</h3>
                        <div class="bg-white rounded-[2.5rem] border border-gray-100 overflow-hidden shadow-2xl shadow-slate-100">
                            <div class="p-4">
                                <div id="preview-container" class="w-full h-56 bg-slate-50 rounded-[2rem] flex items-center justify-center text-slate-300 font-black text-[10px] overflow-hidden relative border border-gray-50">
                                    <span id="placeholder-text">WAITING FOR MEDIA...</span>
                                    <img id="preview-img" class="hidden w-full h-full object-cover">
                                    <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-[9px] font-black text-slate-800 uppercase tracking-widest shadow-sm">Verified Listing</div>
                                </div>
                            </div>
                            <div class="px-8 pb-8 pt-4">
                                <h4 id="preview-title" class="font-black text-slate-900 text-xl mb-1 uppercase tracking-tighter">Property Name</h4>
                                <p id="preview-address" class="text-[11px] text-gray-400 mb-6 font-semibold uppercase">📍 Location pending...</p>
                                
                                <div class="grid grid-cols-3 gap-3 mb-6">
                                    <div class="bg-slate-50 p-3 rounded-2xl text-center"><p class="text-[8px] font-black text-gray-400 uppercase mb-1">Beds</p><p id="preview-bed" class="text-xs font-black text-slate-900">0</p></div>
                                    <div class="bg-slate-50 p-3 rounded-2xl text-center"><p class="text-[8px] font-black text-gray-400 uppercase mb-1">Baths</p><p id="preview-bath" class="text-xs font-black text-slate-900">0</p></div>
                                    <div class="bg-slate-50 p-3 rounded-2xl text-center"><p class="text-[8px] font-black text-gray-400 uppercase mb-1">Sq.Ft</p><p id="preview-sqft" class="text-xs font-black text-slate-900">0</p></div>
                                </div>

                                <!-- AMENITIES PREVIEW (Showing Label Now) -->
                                <div id="preview-amenities" class="flex flex-wrap gap-1.5 mb-8 min-h-[20px]"></div>

                                <div class="flex justify-between items-center pt-6 border-t border-gray-50">
                                    <div><p class="text-[9px] text-gray-300 font-black uppercase tracking-widest">Asking Price</p><p id="preview-price" class="text-2xl font-black text-orange-600 tracking-tighter">₹ 0</p></div>
                                    <div class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white shadow-lg shadow-slate-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
<script>
function showPriceInWords(value) {
    const output = document.getElementById('price-words');

    if (!value || value == 0) {
        output.innerText = '';
        return;
    }

    output.innerText = numberToWords(parseInt(value)) + ' rupees';
}

function numberToWords(num) {
    const ones = ['', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];
    const teens = ['ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];
    const tens = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

    if (num < 10) return ones[num];
    if (num < 20) return teens[num - 10];
    if (num < 100) return tens[Math.floor(num / 10)] + (num % 10 ? ' ' + ones[num % 10] : '');
    if (num < 1000) return ones[Math.floor(num / 100)] + ' hundred ' + numberToWords(num % 100);
    if (num < 100000) return numberToWords(Math.floor(num / 1000)) + ' thousand ' + numberToWords(num % 1000);
    if (num < 10000000) return numberToWords(Math.floor(num / 100000)) + ' lakh ' + numberToWords(num % 100000);

    return numberToWords(Math.floor(num / 10000000)) + ' crore ' + numberToWords(num % 10000000);
}
</script>

    <script>
        // Data input mapping logic
        const inputs = [
            { id: 'input-title', target: 'preview-title', default: 'Property Name' },
            { id: 'input-address', target: 'preview-address', default: '📍 Location pending...', prefix: '📍 ' },
            { id: 'input-price', target: 'preview-price', default: '₹ 0', prefix: '₹ ' },
            { id: 'input-bed', target: 'preview-bed', default: '0' },
            { id: 'input-bath', target: 'preview-bath', default: '0' },
            { id: 'input-sqft', target: 'preview-sqft', default: '0' }
        ];

        inputs.forEach(item => {
            const inputEl = document.getElementById(item.id);
            const targetEl = document.getElementById(item.target);
            inputEl.addEventListener('input', () => {
                let val = inputEl.value;
                if(item.id === 'input-price' && val) val = '₹ ' + Number(val).toLocaleString('en-IN');
                else if(item.id === 'input-address' && val) val = '📍 ' + val;
                targetEl.innerText = val || item.default;
            });
        });

        // Image Preview logic
        document.getElementById('input-image').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.getElementById('preview-img');
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    document.getElementById('placeholder-text').classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        // Amenities Preview logic (Corrected to show Labels)
        const checkboxes = document.querySelectorAll('input[name="features[]"]');
        const previewContainer = document.getElementById('preview-amenities');

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                // filter through all checkboxes and pick only checked ones
                // map the result to extract 'dataset.label' instead of 'value'
                const selectedLabels = Array.from(checkboxes)
                    .filter(c => c.checked)
                    .map(c => c.dataset.label); 

                previewContainer.innerHTML = selectedLabels.map(label => 
                    `<span class="bg-slate-100 text-slate-500 text-[8px] font-black px-3 py-1 rounded-full uppercase tracking-tighter border border-slate-200">${label}</span>`
                ).join('');
            });
        });
    </script>
</body>
</html>