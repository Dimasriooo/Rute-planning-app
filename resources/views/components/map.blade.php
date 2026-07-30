<div class="relative w-full h-full">
    <!-- The leaflet map -->
    <div id="map" class="w-full h-full z-0"></div>

    <!-- Floating Top Bar (Search + Filter + Route controls) -->
    <div class="absolute top-4 left-4 right-4 z-[1000] flex flex-col md:flex-row gap-3 pointer-events-none no-print">
        <!-- Floating Search Box Card -->
        <div class="flex items-center gap-2 bg-slate-900/90 backdrop-blur-md border border-slate-800 p-2.5 rounded-2xl shadow-2xl pointer-events-auto w-full md:w-[460px]">
            <!-- Search icon -->
            <div class="text-slate-500 pl-2">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            
            <input type="text" id="search-input" placeholder="Cari alamat atau tempat..." 
                   class="bg-transparent border-none text-slate-100 text-sm font-medium focus:ring-0 focus:outline-none flex-1 placeholder-slate-500 px-2 py-1.5" />
            
            <!-- Category Filter Dropdown -->
            <div class="border-l border-slate-800 pl-2">
                <select id="loc-type-filter" onchange="filterLocationsByType()" class="bg-slate-800 text-slate-300 border border-slate-700 rounded-xl text-xs font-semibold px-2 py-1.5 focus:outline-none focus:ring-1 focus:ring-primary cursor-pointer">
                    <option value="ALL">Semua Jenis</option>
                    <option value="Masjid">Masjid</option>
                    <option value="Kantin">Kantin</option>
                    <option value="Sekolah">Sekolah</option>
                    <option value="Lapangan">Lapangan</option>
                    <option value="Perpustakaan">Perpustakaan</option>
                    <option value="Laboratorium">Laboratorium</option>
                    <option value="Toilet">Toilet</option>
                    <option value="Parkir">Parkir</option>
                    <option value="Aula">Aula</option>
                    <option value="Kantor">Kantor</option>
                    <option value="Taman">Taman</option>
                    <option value="Rumah Sakit">Rumah Sakit</option>
                    <option value="Restoran">Restoran</option>
                </select>
            </div>

            <!-- Search Button -->
            <button onclick="searchLocation()" class="bg-primary hover:bg-primary-hover text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-150 flex items-center gap-1 shadow-md shadow-primary/20">
                <span>Cari</span>
            </button>
        </div>

        <!-- Route Calculation Action buttons (Starts / Resets) -->
        <div class="flex items-center gap-2 pointer-events-auto">
            <button onclick="calculateRoute()" class="bg-slate-900/90 backdrop-blur-md hover:bg-primary border border-slate-800 hover:border-primary text-slate-200 hover:text-white font-semibold text-sm px-4 py-3 rounded-2xl shadow-xl transition-all duration-200 flex items-center gap-2 group">
                <svg class="h-4 w-4 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Start Route</span>
            </button>

            <button onclick="resetMap()" class="bg-slate-900/90 backdrop-blur-md hover:bg-slate-800 border border-slate-800 text-slate-300 font-semibold text-sm px-4 py-3 rounded-2xl shadow-xl transition-all duration-200 flex items-center gap-2">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3m-3 3l3 3" />
                </svg>
                <span>Reset Map</span>
            </button>
        </div>
    </div>

    <!-- Floating Top-Right Export Report Button -->
    <div class="absolute top-4 right-4 z-[1000] pointer-events-none no-print">
        <button onclick="window.print()" class="pointer-events-auto bg-gradient-to-r from-primary to-blue-600 hover:from-primary-hover hover:to-blue-700 text-white font-semibold text-sm px-4 py-3 rounded-2xl shadow-xl shadow-primary/20 hover:shadow-primary/30 transition-all duration-200 flex items-center gap-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Export Report</span>
        </button>
    </div>
</div>
