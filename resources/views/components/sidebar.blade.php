<aside class="fixed inset-y-0 left-0 z-[2500] w-72 bg-slate-900 border-r border-slate-800 flex flex-col h-full shrink-0 no-print transition-all duration-300 transform md:static md:w-64 lg:w-72 md:translate-x-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
    <!-- Header/Logo Area -->
    <div class="p-6 border-b border-slate-800 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl bg-primary flex items-center justify-center shadow-lg shadow-primary/30">
                <!-- SVG map-pin icon -->
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <h1 class="font-heading font-bold text-lg text-white leading-tight tracking-tight">Route Planner</h1>
                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500">Smart Logistics SaaS</span>
            </div>
        </div>
        <!-- Close button on mobile -->
        <button @click="sidebarOpen = false" class="md:hidden h-8 w-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition-all">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
        <!-- Dashboard -->
        <a href="#" @click.prevent="activeTab = 'locations'; resetMap()"
           class="flex items-center gap-3 px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-150 shadow-sm"
           :class="activeTab === 'locations' ? 'bg-gradient-to-r from-primary/20 to-primary/5 text-primary border-l-2 border-primary shadow-primary/5' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Locations -->
        <a href="#" @click.prevent="activeTab = 'locations'"
           class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 group"
           :class="activeTab === 'locations' ? 'text-white bg-slate-800/50' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'">
            <svg class="h-5 w-5 text-slate-500 group-hover:text-slate-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Locations</span>
            <span class="ml-auto px-2 py-0.5 text-[10px] font-bold bg-slate-900 text-slate-300 rounded-full border border-slate-800" id="sidebar-location-count">0</span>
        </a>

        <!-- Routes -->
        <a href="#" @click.prevent="activeTab = 'routes'"
           class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl transition-all duration-150 group"
           :class="activeTab === 'routes' ? 'text-white bg-slate-800/50' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'">
            <svg class="h-5 w-5 text-slate-500 group-hover:text-slate-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
            </svg>
            <span>Routes</span>
        </a>

        <!-- Export PDF (Menu item) -->
        <button onclick="window.print()" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-slate-400 hover:text-white rounded-xl hover:bg-slate-800/50 transition-all duration-150 group text-left">
            <svg class="h-5 w-5 text-slate-500 group-hover:text-slate-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Export PDF</span>
        </button>
    </nav>

    <!-- Sidebar Footer with Premium Button -->
    <div class="p-4 border-t border-slate-800 bg-slate-950/40">
        <button onclick="window.print()" class="w-full py-3 px-4 flex items-center justify-center gap-2 bg-gradient-to-r from-primary to-blue-600 hover:from-primary-hover hover:to-blue-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-primary/20 hover:shadow-primary/30 transition-all duration-200">
            <!-- Printer icon -->
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Export Report</span>
        </button>
    </div>
</aside>
