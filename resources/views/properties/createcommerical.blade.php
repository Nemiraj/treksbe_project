<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netify Admin - Add Commercial Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfd; color: #1e293b; }
        .form-input { 
            width: 100%; padding: 0.7rem 1rem; border-radius: 0.6rem; 
            border: 1px solid #f1f5f9; background-color: #ffffff;
            font-size: 0.875rem; transition: all 0.2s; outline: none;
        }
        .form-input:focus { border-color: #f97316; box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.1); }
        .card { background: white; padding: 1.5rem; border-radius: 1rem; border: 1px solid #f1f5f9; margin-bottom: 1.5rem; }
        label { color: #64748b; font-size: 0.75rem; font-weight: 600; margin-bottom: 0.5rem; display: block; }
        
        /* Toggle Bar Styling */
        .toggle-container { display: flex; background: #f1f5f9; padding: 4px; border-radius: 0.75rem; gap: 4px; }
        .toggle-btn { flex: 1; padding: 8px; font-size: 11px; font-weight: 800; border-radius: 0.5rem; text-transform: uppercase; transition: all 0.2s; cursor: pointer; text-align: center; }
        .toggle-btn.active { background: white; color: #f97316; shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .toggle-input { display: none; }

        .amenity-card { transition: all 0.2s ease-in-out; }
        .peer:checked + .amenity-card { background-color: #fff7ed; border-color: #f97316; transform: translateY(-1px); }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden lg:flex shrink-0">
        <div class="p-6 border-b border-slate-800">
            <span class="text-xl font-bold text-white tracking-tight">Admin<span class="text-indigo-500">Panel</span></span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 transition">Dashboard</a>
            <a href="/properties" class="bg-slate-800 text-white border-r-4 border-orange-500 flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition">Properties</a>
        </nav>
    </aside>

    <main class="flex-1 h-full overflow-y-auto custom-scrollbar">
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-50">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Commercial</span>
                <span class="text-slate-300">/</span>
                <span class="text-xs font-black text-slate-900 uppercase tracking-widest">New Listing</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs font-black text-slate-800 leading-none">{{ session('user_name') }}</p>
                    <p class="text-[10px] font-bold text-orange-500 uppercase mt-1">Authorized</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200"></div>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight italic">Publish Commercial Property</h1>
                <button type="submit" form="propertyForm" class="bg-slate-900 text-white px-8 py-3 rounded-xl font-bold text-xs shadow-xl hover:bg-black transition uppercase tracking-widest">Publish Listing</button>
            </div>

            <form id="propertyForm" action="/property/store" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-8">
                @csrf
                
                <div class="col-span-12 lg:col-span-8">
                    
                    <!-- Step 1: Category & Basic Info -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-orange-500 rounded-full"></span> Basic Classification
                        </h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2 md:col-span-1">
                                <label>Listing Category</label>
                                <div class="toggle-container">
                                    <label class="toggle-btn active" data-type="category">Residential <input type="radio" name="category" value="Residential" class="toggle-input"></label>
                                    <label class="toggle-btn" data-type="category">Commercial <input type="radio" name="category" value="Commercial" class="toggle-input" checked></label>
                                </div>
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label>Listing Type</label>
                                <div class="toggle-container">
                                    <label class="toggle-btn active" data-type="status">Sale <input type="radio" name="status" value="Sale" class="toggle-input" checked></label>
                                    <label class="toggle-btn" data-type="status">Rent <input type="radio" name="status" value="Rent" class="toggle-input"></label>
                                </div>
                            </div>
                            <div class="col-span-2">
                                <label>Property Title</label>
                                <input type="text" name="title" id="input-title" placeholder="e.g. Modern Tech Park Office Space" class="form-input" required>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Commercial Specifications -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-blue-500 rounded-full"></span> Commercial Specs
                        </h3>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label>Usage Type</label>
                                <select name="type" id="input-type" class="form-input">
                                    <option>Office</option><option>Retail</option><option>Showroom</option><option>Warehouse</option>
                                </select>
                            </div>
                            <div>
                                <label>Max Seats</label>
                                <input type="number" name="max_seats" placeholder="0" class="form-input">
                            </div>
                            <div>
                                <label>Negotiable?</label>
                                <div class="toggle-container">
                                    <label class="toggle-btn active" data-type="neg">Yes <input type="radio" name="is_negotiable" value="Yes" class="toggle-input" checked></label>
                                    <label class="toggle-btn" data-type="neg">No <input type="radio" name="is_negotiable" value="No" class="toggle-input"></label>
                                </div>
                            </div>
                            <div>
                                <label>Carpet Area (sqft)</label>
                                <input type="number" name="carpet_area" id="input-sqft" placeholder="0" class="form-input">
                            </div>
                            <div>
                                <label>Cabins</label>
                                <input type="number" name="cabins" id="input-cabins" placeholder="0" class="form-input">
                            </div>
                            <div>
                                <label>Availability</label>
                                <select name="availability" id="avail-toggle" class="form-input">
                                    <option value="1">Ready to Move</option>
                                    <option value="2">Under Construction</option>
                                </select>
                            </div>
                            <div id="age-group">
                                <label>Property Age (Yrs)</label>
                                <input type="number" name="age_of_property" class="form-input">
                            </div>
                            <div id="date-group" class="hidden">
                                <label>Possession Date</label>
                                <input type="date" name="possession_date" class="form-input">
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Financials -->
                    <div class="card bg-orange-50/30 border-orange-100">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-emerald-500 rounded-full"></span> Pricing Details
                        </h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label>Total Price (₹)</label>
                                <input type="number" name="price" id="input-price" class="form-input" placeholder="0" oninput="showPriceInWords(this.value)">
                                <p id="price-words" class="text-[10px] font-bold text-orange-500 mt-2 uppercase"></p>
                            </div>
                            <div>
                                <label>Booking Amount (₹)</label>
                                <input type="number" name="booking_amount" class="form-input" placeholder="0">
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Amenities -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-purple-500 rounded-full"></span> Amenities
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach([
                                ['id'=>'gym','label'=>'Gym/Fitness','icon'=>'🏋️‍♂️'],
                                ['id'=>'security','label'=>'24/7 Security','icon'=>'🛡️'],
                                ['id'=>'power','label'=>'Power Backup','icon'=>'⚡'],
                                ['id'=>'lift','label'=>'Lift/Elevator','icon'=>'🛗'],
                                ['id'=>'parking','label'=>'Parking','icon'=>'🚗'],
                                ['id'=>'wifi','label'=>'High Speed WiFi','icon'=>'📶'],
                                ['id'=>'cctv','label'=>'CCTV Support','icon'=>'📹']
                            ] as $amenity)
                            <label class="cursor-pointer group">
                                <input type="checkbox" name="features[]" value="{{ $amenity['id'] }}" data-label="{{ $amenity['label'] }}" class="hidden peer">
                                <div class="amenity-card p-4 rounded-xl flex flex-col items-center gap-2 text-center border border-gray-100 peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all">
                                    <span class="text-xl">{{ $amenity['icon'] }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 peer-checked:text-orange-600">{{ $amenity['label'] }}</span>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 5: Media -->
                    <div class="card">
                        <h3 class="text-sm font-bold text-slate-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-pink-500 rounded-full"></span> Property Photos
                        </h3>
                        <div class="border-2 border-dashed border-gray-100 rounded-2xl p-8 flex flex-col items-center justify-center bg-gray-50 cursor-pointer relative hover:bg-gray-100 transition">
                            <input type="file" name="images[]" id="input-image" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                            <p class="text-xs font-bold text-slate-700">Drop photos or <span class="text-orange-500">Browse</span></p>
                        </div>
                    </div>

                    <div class="card">
                        <label>Exact Business Address</label>
                        <textarea name="address" id="input-address" class="form-input" rows="2" placeholder="Building, Street, Landmark..."></textarea>
                    </div>
                </div>

                <!-- RIGHT SIDEBAR: LIVE PREVIEW -->
                <div class="col-span-12 lg:col-span-4">
                    <div class="sticky top-28">
                        <div class="bg-white rounded-[2.5rem] border border-gray-100 overflow-hidden shadow-2xl shadow-slate-100">
                            <div class="p-4">
                                <div id="preview-container" class="w-full h-52 bg-slate-50 rounded-[2rem] flex items-center justify-center relative overflow-hidden border border-gray-50">
                                    <span id="placeholder-text" class="text-[10px] font-black text-slate-300">MEDIA PREVIEW</span>
                                    <img id="preview-img" class="hidden w-full h-full object-cover">
                                    <div class="absolute top-4 right-4 bg-orange-500 text-white text-[8px] font-black px-3 py-1 rounded-full uppercase">Commercial</div>
                                </div>
                            </div>
                            <div class="px-8 pb-8 pt-4">
                                <h4 id="preview-title" class="font-black text-slate-900 text-lg mb-1 uppercase tracking-tight">Untitled Property</h4>
                                <p id="preview-address" class="text-[10px] text-gray-400 mb-6 font-semibold truncate">📍 Address pending...</p>
                                
                                <div class="grid grid-cols-3 gap-2 mb-6">
                                    <div class="bg-slate-50 p-2.5 rounded-xl text-center">
                                        <p class="text-[8px] font-black text-gray-400 uppercase">Type</p>
                                        <p id="preview-type" class="text-[10px] font-black text-slate-800">Office</p>
                                    </div>
                                    <div class="bg-slate-50 p-2.5 rounded-xl text-center">
                                        <p class="text-[8px] font-black text-gray-400 uppercase">Sq.Ft</p>
                                        <p id="preview-sqft" class="text-[10px] font-black text-slate-800">0</p>
                                    </div>
                                    <div class="bg-slate-50 p-2.5 rounded-xl text-center">
                                        <p class="text-[8px] font-black text-gray-400 uppercase">Cabins</p>
                                        <p id="preview-cabins" class="text-[10px] font-black text-slate-800">0</p>
                                    </div>
                                </div>

                                <div id="preview-amenities" class="flex flex-wrap gap-1 mb-6"></div>

                                <div class="flex justify-between items-center pt-6 border-t border-gray-50">
                                    <div>
                                        <p class="text-[9px] text-gray-300 font-black uppercase">Asking Price</p>
                                        <p id="preview-price" class="text-xl font-black text-slate-900 tracking-tighter">₹ 0</p>
                                    </div>
                                    <div class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-white shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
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
        // Toggle Logic for Category, Status, Negotiable
        document.querySelectorAll('.toggle-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const group = this.dataset.type;
                document.querySelectorAll(`.toggle-btn[data-type="${group}"]`).forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                this.querySelector('input').checked = true;
            });
        });

        // Availability Field Switch
        document.getElementById('avail-toggle').addEventListener('change', function() {
            const ageGroup = document.getElementById('age-group');
            const dateGroup = document.getElementById('date-group');
            if (this.value == "1") {
                ageGroup.classList.remove('hidden');
                dateGroup.classList.add('hidden');
            } else {
                ageGroup.classList.add('hidden');
                dateGroup.classList.remove('hidden');
            }
        });

        // Live Preview Logic
        const mapping = [
            { id: 'input-title', target: 'preview-title', default: 'Untitled Property' },
            { id: 'input-address', target: 'preview-address', default: '📍 Address pending...', prefix: '📍 ' },
            { id: 'input-price', target: 'preview-price', default: '₹ 0', prefix: '₹ ' },
            { id: 'input-sqft', target: 'preview-sqft', default: '0' },
            { id: 'input-type', target: 'preview-type', default: 'Office' },
            { id: 'input-cabins', target: 'preview-cabins', default: '0' }
        ];

        mapping.forEach(item => {
            const el = document.getElementById(item.id);
            if(el) {
                el.addEventListener('input', () => {
                    let val = el.value;
                    if(item.id === 'input-price' && val) val = '₹ ' + Number(val).toLocaleString('en-IN');
                    document.getElementById(item.target).innerText = val || item.default;
                });
            }
        });

        // Image Preview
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

        // Amenities Preview
        const cbxs = document.querySelectorAll('input[name="features[]"]');
        cbxs.forEach(cb => {
            cb.addEventListener('change', () => {
                const selected = Array.from(cbxs).filter(c => c.checked).map(c => c.dataset.label);
                document.getElementById('preview-amenities').innerHTML = selected.map(l => 
                    `<span class="bg-slate-100 text-slate-500 text-[7px] font-bold px-2 py-0.5 rounded-full border border-slate-200 uppercase">${l}</span>`
                ).join('');
            });
        });

        // Price to Words (Reusable function from your snippet)
        function showPriceInWords(v) {
            document.getElementById('price-words').innerText = v > 0 ? numberToWords(parseInt(v)) + " Rupees" : "";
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
</body>
</html>