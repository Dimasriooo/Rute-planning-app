<div class="absolute bottom-4 left-4 right-4 top-auto w-auto max-h-[35vh] md:max-h-none md:top-20 md:right-4 md:bottom-4 md:left-auto md:w-96 bg-slate-900/90 backdrop-blur-md border border-slate-800 rounded-t-3xl rounded-b-xl md:rounded-3xl shadow-2xl z-[1000] flex flex-col no-print overflow-hidden transition-all duration-300">
    <!-- Panel Header -->
    <div class="p-5 border-b border-slate-800/80 flex items-center justify-between">
        <div>
            <h2 class="font-heading font-bold text-base text-white flex items-center gap-2">
                <span>📍</span> Saved Locations
            </h2>
            <p class="text-xs text-slate-400 mt-0.5" id="panel-desc">Kelola rute dan daftar titik lokasi Anda</p>
        </div>
        <span class="px-2.5 py-1 text-xs font-bold bg-primary/20 text-primary border border-primary/20 rounded-full" id="panel-location-count">
            0 Lokasi
        </span>
    </div>

    <!-- Locations Tab Content -->
    <div x-show="activeTab === 'locations'" class="flex-1 flex flex-col overflow-hidden">
        <!-- Quick Add Button -->
        <div class="px-5 pt-4">
            <button @click="isModalOpen = true" class="w-full py-2.5 px-4 bg-primary/10 hover:bg-primary border border-primary/30 hover:border-primary text-primary hover:text-white font-semibold text-sm rounded-xl transition-all duration-200 flex items-center justify-center gap-1.5 shadow-sm group">
                <svg class="h-4 w-4 transform group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Lokasi Baru</span>
            </button>
        </div>

        <!-- Location Card List Container -->
        <div class="flex-1 overflow-y-auto p-5 space-y-3" id="locations-card-list">
            <!-- Loader / Empty State (populated via JS) -->
            <div class="flex flex-col items-center justify-center py-12 text-slate-500 text-center">
                <svg class="h-10 w-10 text-slate-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <p class="text-sm font-medium">Belum ada lokasi tersimpan</p>
                <p class="text-xs text-slate-600 mt-1 max-w-[200px]">Klik tombol di atas atau klik langsung di peta untuk menambahkan</p>
            </div>
        </div>
    </div>

    <!-- Routes Tab Content -->
    <div x-show="activeTab === 'routes'" class="flex-1 flex flex-col overflow-hidden" x-cloak>
        <div class="p-5 border-b border-slate-800 bg-slate-950/20">
            <h3 class="font-semibold text-sm text-slate-200">Custom Route Planner</h3>
            <p class="text-xs text-slate-400 mt-1">Pilih titik awal, akhir, dan waypoint untuk membuat rute spesifik.</p>
        </div>
        
        <div class="flex-1 overflow-y-auto p-5 space-y-4">
            <!-- Start Point Dropdown -->
            <div class="space-y-1.5">
                <label for="route-start" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Titik Awal (Start)</label>
                <select id="route-start" onchange="updateRouteOptions()" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-primary cursor-pointer">
                    <option value="">Pilih titik awal...</option>
                </select>
            </div>
            
            <!-- Destination Point Dropdown -->
            <div class="space-y-1.5">
                <label for="route-end" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Titik Akhir (Destination)</label>
                <select id="route-end" onchange="updateRouteOptions()" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2.5 text-xs text-slate-200 focus:outline-none focus:border-primary cursor-pointer">
                    <option value="">Pilih tujuan...</option>
                </select>
            </div>
            
            <!-- Waypoints Checkbox List -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Pilih Waypoint Antara (Opsional)</label>
                <div id="route-waypoints" class="max-h-36 overflow-y-auto bg-slate-950 border border-slate-800 rounded-xl p-3 space-y-2">
                    <span class="text-xs text-slate-500 italic">Pilih titik awal & akhir terlebih dahulu.</span>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="grid grid-cols-2 gap-2 pt-2">
                <button onclick="generateCustomRoute()" class="w-full py-2.5 px-3 bg-primary hover:bg-primary-hover text-white text-xs font-bold rounded-xl transition shadow-md shadow-primary/20">
                    Buat Rute
                </button>
                <button onclick="clearCustomRoute()" class="w-full py-2.5 px-3 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold rounded-xl transition">
                    Hapus Rute
                </button>
            </div>

            <!-- Route Summary Card -->
            <div id="route-summary" class="hidden bg-slate-950 border border-slate-800/80 rounded-2xl p-4 space-y-2.5">
                <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Ringkasan Rute</h4>
                <div class="space-y-1 text-xs text-slate-400 font-medium">
                    <p class="flex justify-between"><span>Jumlah Pemberhentian:</span> <span id="route-summary-stops" class="text-slate-200 font-bold">0</span></p>
                    <p class="flex justify-between"><span>Estimasi Jarak (Udar):</span> <span id="route-summary-distance" class="text-slate-200 font-bold">0 km</span></p>
                </div>
                <div class="border-t border-slate-800/80 pt-2.5 mt-2">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Urutan Itinerary</p>
                    <div id="route-summary-sequence" class="space-y-2 font-medium">
                        <!-- Populated dynamic stops list -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print Only List (Hidden in screen, visible when printing) -->
<div class="hidden print-only w-full mt-6">
    <h2 class="text-xl font-bold text-slate-900 border-b-2 border-slate-800 pb-2 mb-4">Laporan Daftar Rute & Lokasi</h2>
    <div id="print-location-list" class="space-y-4">
        <!-- Populated via JS for printing -->
    </div>
</div>
