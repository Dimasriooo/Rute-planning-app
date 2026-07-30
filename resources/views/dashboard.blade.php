@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row h-full w-full overflow-hidden" 
     x-data="{ 
        isModalOpen: false, 
        toasts: [],
        activeTab: 'locations',
        sidebarOpen: false,
        showToast(message, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, message, type });
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 3500);
        }
     }"
     @toast.window="showToast($event.detail.message, $event.detail.type)">
     
     <!-- Sidebar (Left 20%) -->
     @include('components.sidebar')

     <!-- Mobile Sidebar Backdrop Overlay -->
     <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-[2000] md:hidden" x-cloak x-transition></div>

     <!-- Main Content Area (Right 80% - Map-centric) -->
     <main class="flex-1 h-full relative overflow-hidden flex flex-col">
         <!-- Mobile Navigation Header -->
         <header class="no-print md:hidden bg-slate-900 border-b border-slate-800 px-4 py-3 flex items-center justify-between z-50 shrink-0">
             <div class="flex items-center gap-3">
                 <!-- Hamburger menu button -->
                 <button @click="sidebarOpen = true" class="h-9 w-9 text-slate-400 hover:text-white flex items-center justify-center rounded-xl bg-slate-800/40 border border-slate-850">
                     <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                     </svg>
                 </button>

                 <div class="flex items-center gap-2">
                     <div class="h-8 w-8 rounded-lg bg-primary flex items-center justify-center">
                         <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                             <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                         </svg>
                     </div>
                     <h1 class="font-heading font-bold text-slate-100 text-sm">Route Planner</h1>
                 </div>
             </div>
             <div class="flex items-center gap-2">
                 <button @click="isModalOpen = true" class="h-8 px-3 bg-gradient-to-r from-success to-emerald-600 text-white text-xs font-bold rounded-lg shadow-sm">
                     <span>+ Lokasi</span>
                 </button>
             </div>
         </header>

         <!-- Map and Overlays Panel Container -->
         <div class="flex-1 h-full relative">
             <!-- The Leaflet Map Component -->
             @include('components.map')

             <!-- Location Sidebar Panel Overlay -->
             @include('components.location-panel')
         </div>
     </main>

     <!-- Add Location Modal Dialog -->
     @include('components.add-location-modal')

     <!-- Floating Toast Notifications Overlay -->
     <div class="fixed bottom-4 left-4 z-[9999] flex flex-col gap-2 max-w-sm w-full no-print">
         <template x-for="toast in toasts" :key="toast.id">
             <div x-transition:enter="transition ease-out duration-300"
                  x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                  x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                  x-transition:leave="transition ease-in duration-200"
                  x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                  x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                  class="flex items-start gap-3 p-4 rounded-2xl border shadow-xl backdrop-blur-md"
                  :class="{
                      'bg-emerald-950/95 border-emerald-800 text-emerald-100': toast.type === 'success',
                      'bg-red-950/95 border-red-800 text-red-100': toast.type === 'error',
                      'bg-slate-900/95 border-slate-800 text-slate-100': toast.type === 'info'
                  }">
                  
                  <span class="text-lg shrink-0 mt-0.5" x-text="toast.type === 'success' ? '✅' : (toast.type === 'error' ? '❌' : 'ℹ️')"></span>
                  <div class="flex-1">
                      <p class="text-sm font-semibold" x-text="toast.type === 'success' ? 'Berhasil' : (toast.type === 'error' ? 'Kesalahan' : 'Informasi')"></p>
                      <p class="text-xs text-slate-300 mt-0.5" x-text="toast.message"></p>
                  </div>
                  
                  <button @click="toasts = toasts.filter(t => t.id !== toast.id)" class="text-slate-400 hover:text-white transition-colors shrink-0 mt-0.5">
                      <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                      </svg>
                  </button>
             </div>
         </template>
     </div>
</div>
@endsection

@push('scripts')
<script>
    // Global map variables
    let map = null;
    let markers = {};
    let tempMarker = null;
    let routeLine = null;
    let selectedFilter = 'ALL';
    let activeCustomRoute = null;

    // Helper to get saved locations from localStorage
    function getSavedLocations() {
        return JSON.parse(localStorage.getItem('savedLocations')) || [];
    }

    // Helper to save locations to localStorage
    function saveSavedLocations(locations) {
        localStorage.setItem('savedLocations', JSON.stringify(locations));
        updateUI();
    }

    // Helper to dispatch toast notifications to Alpine.js
    function showToast(message, type = 'success') {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message, type }
        }));
    }

    // Initialize Map and Load Content on DOM Load
    document.addEventListener('DOMContentLoaded', () => {
        // Default view: Jakarta
        map = L.map('map', {
            zoomControl: false // Position zoom control manually if needed
        }).setView([-6.2088, 106.8456], 13);

        // Add OSM Tile layer with dark styling inside app.blade.php custom styles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Standard zoom control positioned bottom-left
        L.control.zoom({
            position: 'bottomleft'
        }).addTo(map);

        // Add map click listener
        map.on('click', (event) => {
            const { lat, lng } = event.latlng;

            // Fill coordinates inputs
            document.getElementById('loc-lat').value = lat.toFixed(6);
            document.getElementById('loc-lng').value = lng.toFixed(6);

            // Remove previous temporary marker preview
            if (tempMarker) {
                map.removeLayer(tempMarker);
            }

            // Draw temporary marker
            tempMarker = L.marker([lat, lng]).addTo(map);
            tempMarker.bindTooltip(`Koordinat terpilih<br>Lat: ${lat.toFixed(6)}<br>Lng: ${lng.toFixed(6)}`).openTooltip();

            // Trigger Alpine.js modal open on dashboard root
            const rootEl = document.querySelector('[x-data]');
            if (rootEl && rootEl.__x) {
                rootEl.__x.$data.isModalOpen = true;
            } else {
                // Alternative way to open via Alpine dispatch or state manipulation
                const alpineObj = Alpine.$data(rootEl);
                if (alpineObj) {
                    alpineObj.isModalOpen = true;
                }
            }
        });

        // Initialize elements
        loadLocations();
        
        // Success feedback if loaded
        showToast('Peta interaktif berhasil dimuat.', 'info');
    });

    // Load locations and display markers
    function loadLocations() {
        const locations = getSavedLocations();
        redrawMarkers();
        updateUI();
    }

    // Function to calculate color code marker based on position (Start, Waypoint, Destination)
    function getMarkerColors(index, total) {
        if (total === 1) {
            return { color: '#10B981', label: 'Titik Awal' }; // Single location is green
        }
        if (index === 0) {
            return { color: '#10B981', label: 'Titik Awal (Green)' }; // Start
        }
        if (index === total - 1) {
            return { color: '#EF4444', label: 'Tujuan Akhir (Red)' }; // Destination
        }
        return { color: '#F59E0B', label: 'Waypoint (Yellow)' }; // Waypoint
    }

    // Redraw all markers based on the current location array and filtering
    function redrawMarkers() {
        // Clear current markers from map
        for (let id in markers) {
            map.removeLayer(markers[id]);
        }
        markers = {};

        const locations = getSavedLocations();
        const filteredLocations = selectedFilter === 'ALL' 
            ? locations 
            : locations.filter(loc => loc.type === selectedFilter);

        filteredLocations.forEach((loc, index) => {
            // Determine index in unfiltered list to maintain start/waypoint/end semantic coloring
            const rawIndex = locations.findIndex(l => l.id === loc.id);
            const { color, label } = getMarkerColors(rawIndex, locations.length);

            // Circle marker configuration (premium flat style)
            const marker = L.circleMarker([loc.lat, loc.lng], {
                color: '#ffffff',
                fillColor: color,
                fillOpacity: 0.9,
                weight: 2.5,
                radius: 10,
                shadowColor: 'rgba(0,0,0,0.5)',
                shadowBlur: 10
            }).addTo(map);

            // Bind permanent tooltip (label) to show name directly on map
            marker.bindTooltip(`
                <div class="flex items-center gap-1.5 font-sans font-bold">
                    <span class="h-1.5 w-1.5 rounded-full inline-block" style="background-color: ${color}; box-shadow: 0 0 6px ${color}"></span>
                    <span>${rawIndex + 1}. ${loc.name}</span>
                </div>
            `, {
                permanent: true,
                direction: 'top',
                offset: [0, -10],
                className: 'custom-leaflet-tooltip'
            });

            // Leaflet Popup contents with premium look
            const popupContent = `
                <div class="p-1 space-y-2">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-800 pb-1.5">
                        <span class="font-heading font-extrabold text-sm text-slate-100">${loc.name}</span>
                        <span class="px-2 py-0.5 text-[9px] font-black rounded bg-slate-800 text-slate-300 border border-slate-700">${loc.type}</span>
                    </div>
                    <div class="text-[11px] text-slate-400 space-y-0.5">
                        <p class="font-mono">Lat: ${loc.lat.toFixed(6)}</p>
                        <p class="font-mono">Lng: ${loc.lng.toFixed(6)}</p>
                        <p class="text-[10px] text-slate-500 font-bold mt-1">Status: ${label.split(' ')[0]}</p>
                    </div>
                    <div class="flex items-center gap-1.5 pt-1.5 border-t border-slate-800/50">
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${loc.lat},${loc.lng}" target="_blank" 
                           class="flex-1 py-1.5 px-2 bg-primary/20 hover:bg-primary border border-primary/20 text-blue-400 hover:text-white rounded-lg text-center text-[10px] font-bold transition-all duration-150">
                            🧭 Buka Rute
                        </a>
                        <button onclick="deleteLocation(${loc.id})" 
                                class="py-1.5 px-2 bg-danger/25 hover:bg-danger border border-danger/20 text-red-400 hover:text-white rounded-lg text-[10px] font-bold transition-all duration-150">
                            🗑️ Hapus
                        </button>
                    </div>
                </div>
            `;
            marker.bindPopup(popupContent);

            // Save marker reference
            markers[loc.id] = marker;
        });

        // Redraw route if exists
        if (activeCustomRoute) {
            drawCustomRouteSilently();
        } else if (routeLine) {
            drawRouteLineSilently();
        }
    }

    // Function to calculate and display route line on map
    async function calculateRoute() {
        const locations = getSavedLocations();
        if (locations.length < 2) {
            showToast('Tambahkan minimal 2 lokasi untuk membuat rute!', 'error');
            return;
        }

        // Draw route line
        await drawRouteLineSilently();
        
        // Zoom and center map to bounds
        if (routeLine) {
            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
            showToast('Rute terpendek jalan raya berhasil digambar.', 'success');
        }
    }

    // Drawing polyline route connecting locations in array sequence
    async function drawRouteLineSilently() {
        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        const locations = getSavedLocations();
        if (locations.length < 2) return;

        const latlngs = locations.map(loc => [loc.lat, loc.lng]);

        // Try to draw road route using OSRM API
        const osrmData = await fetchOSRMRoute(latlngs);
        if (osrmData && osrmData.geometry) {
            routeLine = L.geoJSON(osrmData.geometry, {
                style: {
                    color: '#2563EB', // Tailwind primary blue
                    weight: 6,
                    opacity: 0.9,
                    lineCap: 'round',
                    lineJoin: 'round'
                }
            }).addTo(map);
        } else {
            // Fallback to straight line polyline
            routeLine = L.polyline(latlngs, {
                color: '#2563EB',
                weight: 4.5,
                opacity: 0.85,
                dashArray: '8, 12',
                lineCap: 'round',
                lineJoin: 'round'
            }).addTo(map);
        }
    }

    // Reset Map state
    function resetMap() {
        // Clear route line
        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        // Center map to initial view
        map.setView([-6.2088, 106.8456], 13);
        
        // Remove active highlights
        document.querySelectorAll('.location-card').forEach(c => {
            c.classList.remove('border-primary/50', 'bg-slate-800/30');
        });

        // Reset custom route planner inputs
        activeCustomRoute = null;
        const startSelect = document.getElementById('route-start');
        const endSelect = document.getElementById('route-end');
        if (startSelect) startSelect.value = '';
        if (endSelect) endSelect.value = '';
        updateRouteOptions();
        
        const summaryCard = document.getElementById('route-summary');
        if (summaryCard) summaryCard.classList.add('hidden');

        // Restore standard markers styling
        redrawMarkers();

        showToast('Tampilan peta berhasil direset.', 'info');
    }

    // Search Location via Nominatim API
    async function searchLocation() {
        const query = document.getElementById('search-input').value;
        if (!query) {
            showToast('Masukkan kata kunci alamat pencarian!', 'error');
            return;
        }

        const searchButton = document.querySelector('button[onclick="searchLocation()"]');
        const origContent = searchButton.innerHTML;
        searchButton.innerHTML = `<span class="h-3 w-3 border-2 border-white border-t-transparent rounded-full animate-spin"></span>`;
        searchButton.disabled = true;

        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (data && data.length > 0) {
                const result = data[0];
                const lat = parseFloat(result.lat);
                const lon = parseFloat(result.lon);

                map.flyTo([lat, lon], 16);

                // Add search preview marker
                if (tempMarker) {
                    map.removeLayer(tempMarker);
                }

                tempMarker = L.marker([lat, lon]).addTo(map)
                    .bindPopup(`<div class="p-1"><b class="text-xs text-slate-100">${result.display_name}</b><p class="text-[10px] text-slate-400 mt-1">Gunakan klik peta jika ingin menyimpan lokasi ini.</p></div>`)
                    .openPopup();

                showToast('Lokasi ditemukan di peta.', 'success');
            } else {
                showToast('Alamat tidak ditemukan.', 'error');
            }
        } catch (error) {
            console.error(error);
            showToast('Gagal mencari alamat.', 'error');
        } finally {
            searchButton.innerHTML = origContent;
            searchButton.disabled = false;
        }
    }

    // Filter location handler
    function filterLocationsByType() {
        selectedFilter = document.getElementById('loc-type-filter').value;
        redrawMarkers();
        updateUI();
        showToast(`Menampilkan kategori: ${selectedFilter === 'ALL' ? 'Semua Jenis' : selectedFilter}`, 'info');
    }

    // Add Location Form Handler
    document.getElementById('add-location-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const name = document.getElementById('loc-name').value;
        const lat = parseFloat(document.getElementById('loc-lat').value);
        const lng = parseFloat(document.getElementById('loc-lng').value);
        const type = document.getElementById('loc-type').value;

        if (isNaN(lat) || isNaN(lng)) {
            showToast('Latitude dan Longitude harus berupa angka.', 'error');
            return;
        }

        const newLoc = {
            id: Date.now(),
            name: name,
            lat: lat,
            lng: lng,
            type: type
        };

        const locations = getSavedLocations();
        locations.push(newLoc);
        saveSavedLocations(locations);

        // Center map to the added location
        map.flyTo([lat, lng], 16);
        setTimeout(() => {
            if (markers[newLoc.id]) {
                markers[newLoc.id].openPopup();
            }
        }, 600);

        // Reset form inputs
        document.getElementById('add-location-form').reset();

        // Clear temp marker preview
        if (tempMarker) {
            map.removeLayer(tempMarker);
            tempMarker = null;
        }

        // Close modal in Alpine
        const rootEl = document.querySelector('[x-data]');
        if (rootEl && rootEl.__x) {
            rootEl.__x.$data.isModalOpen = false;
        } else {
            const alpineObj = Alpine.$data(rootEl);
            if (alpineObj) {
                alpineObj.isModalOpen = false;
            }
        }

        showToast(`Lokasi "${name}" berhasil ditambahkan!`, 'success');
    });

    // Delete Location by ID
    function deleteLocation(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus lokasi ini?')) return;

        let locations = getSavedLocations();
        const deletedLoc = locations.find(l => l.id === id);
        
        // Remove from list
        locations = locations.filter(loc => loc.id !== id);
        
        // Remove map marker if exists
        if (markers[id]) {
            map.removeLayer(markers[id]);
            delete markers[id];
        }

        saveSavedLocations(locations);

        // Re-draw route if active
        if (routeLine) {
            drawRouteLineSilently();
        }

        showToast(`Lokasi "${deletedLoc ? deletedLoc.name : ''}" berhasil dihapus.`, 'success');
    }

    // Centering Map onto selected Location card
    function focusLocation(id) {
        const locations = getSavedLocations();
        const loc = locations.find(l => l.id === id);

        if (loc && markers[id]) {
            map.flyTo([loc.lat, loc.lng], 16);
            markers[id].openPopup();

            // Highlight selected card visual border
            document.querySelectorAll('.location-card').forEach(c => {
                c.classList.remove('border-primary/50', 'bg-slate-800/30');
            });
            const activeCard = document.querySelector(`.location-card[data-id="${id}"]`);
            if (activeCard) {
                activeCard.classList.add('border-primary/50', 'bg-slate-800/30');
            }
        }
    }

    // Highlight Leaflet circle marker size on Card Hover
    function highlightMarker(id, isHighlight) {
        const marker = markers[id];
        if (marker) {
            if (isHighlight) {
                marker.setRadius(14);
                marker.setStyle({ weight: 4.0, fillOpacity: 1.0 });
            } else {
                marker.setRadius(10);
                marker.setStyle({ weight: 2.5, fillOpacity: 0.9 });
            }
        }
    }

    // Helper map categories to badge color css classes
    function getCategoryBadgeClasses(type) {
        const maps = {
            'Masjid': 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
            'Kantin': 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
            'Sekolah': 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
            'Lapangan': 'bg-red-500/10 text-red-400 border border-red-500/20',
            'Perpustakaan': 'bg-violet-500/10 text-violet-400 border border-violet-500/20',
            'Laboratorium': 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20',
            'Toilet': 'bg-pink-500/10 text-pink-400 border border-pink-500/20',
            'Parkir': 'bg-slate-500/10 text-slate-400 border border-slate-500/20',
            'Aula': 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20',
            'Kantor': 'bg-sky-500/10 text-sky-400 border border-sky-500/20',
            'Taman': 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/20',
            'Rumah Sakit': 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
            'Restoran': 'bg-orange-500/10 text-orange-400 border border-orange-500/20'
        };
        return maps[type] || 'bg-slate-500/10 text-slate-300 border border-slate-500/20';
    }

    // Update dynamic cards, list counters, print view contents
    function updateUI() {
        const locations = getSavedLocations();
        
        // Refresh custom route choices
        populateRouteDropdowns();
        
        // Filter card lists
        const filteredLocations = selectedFilter === 'ALL' 
            ? locations 
            : locations.filter(loc => loc.type === selectedFilter);

        // Sidebar count
        document.getElementById('sidebar-location-count').textContent = locations.length;
        // Panel badge count
        document.getElementById('panel-location-count').textContent = `${filteredLocations.length} Lokasi`;

        // Populate Location Panel cards list
        const cardListContainer = document.getElementById('locations-card-list');
        cardListContainer.innerHTML = '';

        if (filteredLocations.length === 0) {
            cardListContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center py-12 text-slate-500 text-center">
                    <svg class="h-8 w-8 text-slate-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2M7 7h10" />
                    </svg>
                    <p class="text-xs font-semibold">Tidak ada lokasi Kategori ini.</p>
                </div>
            `;
        } else {
            filteredLocations.forEach((loc, index) => {
                const badgeStyle = getCategoryBadgeClasses(loc.type);
                
                // Color indicator dot corresponding to marker semantic role (start, waypoint, end)
                const rawIndex = locations.findIndex(l => l.id === loc.id);
                const { color } = getMarkerColors(rawIndex, locations.length);

                const card = document.createElement('div');
                card.className = 'location-card p-4 bg-slate-950/40 hover:bg-slate-900 border border-slate-800/80 hover:border-slate-700 rounded-2xl cursor-pointer transition-all duration-200 shadow-sm relative group';
                card.setAttribute('data-id', loc.id);
                
                // Centering event on click card body
                card.addEventListener('click', (e) => {
                    if (!e.target.closest('button') && !e.target.closest('a')) {
                        focusLocation(loc.id);
                    }
                });

                // Marker size highlight on card hover
                card.addEventListener('mouseenter', () => highlightMarker(loc.id, true));
                card.addEventListener('mouseleave', () => highlightMarker(loc.id, false));

                card.innerHTML = `
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-start gap-2.5">
                            <!-- Index dot indicator -->
                            <span class="h-2 w-2 rounded-full mt-1.5 shrink-0" style="background-color: ${color}; box-shadow: 0 0 8px ${color}"></span>
                            
                            <div>
                                <h4 class="font-semibold text-sm text-slate-200 group-hover:text-white transition-colors line-clamp-1">${loc.name}</h4>
                                <div class="flex items-center gap-1.5 mt-1.5">
                                    <span class="px-2 py-0.5 text-[9px] font-black rounded-lg ${badgeStyle}">${loc.type}</span>
                                    <span class="text-[10px] font-mono text-slate-500 font-medium">Lat: ${loc.lat.toFixed(5)}, Lng: ${loc.lng.toFixed(5)}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action buttons -->
                        <div class="flex items-center gap-1.5 shrink-0 opacity-80 group-hover:opacity-100 transition-opacity">
                            <!-- Route direction link -->
                            <a href="https://www.google.com/maps/dir/?api=1&destination=${loc.lat},${loc.lng}" target="_blank" 
                               class="h-8 w-8 bg-slate-900 group-hover:bg-slate-950 border border-slate-800 hover:border-primary/50 text-slate-400 hover:text-primary rounded-xl flex items-center justify-center transition-all duration-150" 
                               title="Buka rute di Google Maps">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4" />
                                </svg>
                            </a>
                            <!-- Delete button -->
                            <button onclick="deleteLocation(${loc.id})" 
                                    class="h-8 w-8 bg-slate-900 group-hover:bg-slate-950 border border-slate-800 hover:border-danger/50 text-slate-400 hover:text-danger rounded-xl flex items-center justify-center transition-all duration-150"
                                    title="Hapus lokasi">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
                cardListContainer.appendChild(card);
            });
        }

        // Populate Print list
        const printListContainer = document.getElementById('print-location-list');
        printListContainer.innerHTML = '';

        if (locations.length === 0) {
            printListContainer.innerHTML = `<p class="text-sm text-slate-500">Tidak ada data lokasi.</p>`;
        } else {
            const table = document.createElement('table');
            table.className = 'w-full text-left text-sm text-slate-900 border-collapse mt-2';
            table.innerHTML = `
                <thead>
                    <tr class="border-b-2 border-slate-300 bg-slate-50">
                        <th class="py-2.5 px-3 font-bold border border-slate-200">No.</th>
                        <th class="py-2.5 px-3 font-bold border border-slate-200">Nama Lokasi</th>
                        <th class="py-2.5 px-3 font-bold border border-slate-200">Fasilitas</th>
                        <th class="py-2.5 px-3 font-bold border border-slate-200">Latitude</th>
                        <th class="py-2.5 px-3 font-bold border border-slate-200">Longitude</th>
                        <th class="py-2.5 px-3 font-bold border border-slate-200">Peran Rute</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            `;
            
            const tbody = table.querySelector('tbody');
            locations.forEach((loc, index) => {
                const { label } = getMarkerColors(index, locations.length);
                const tr = document.createElement('tr');
                tr.className = 'border-b border-slate-200';
                tr.innerHTML = `
                    <td class="py-2 px-3 border border-slate-200 font-mono">${index + 1}</td>
                    <td class="py-2 px-3 border border-slate-200 font-bold">${loc.name}</td>
                    <td class="py-2 px-3 border border-slate-200">${loc.type}</td>
                    <td class="py-2 px-3 border border-slate-200 font-mono">${loc.lat.toFixed(6)}</td>
                    <td class="py-2 px-3 border border-slate-200 font-mono">${loc.lng.toFixed(6)}</td>
                    <td class="py-2 px-3 border border-slate-200 font-semibold">${label.split(' ')[0]}</td>
                `;
                tbody.appendChild(tr);
            });
            printListContainer.appendChild(table);
        }
    }

    // ----------------------------------------------------
    // CUSTOM ROUTE PLANNER FUNCTIONALITY
    // -------------------------------------    // Fetch OSRM road route geometry, distance, and duration
    async function fetchOSRMRoute(latlngs) {
        if (latlngs.length < 2) return null;
        
        // OSRM coordinates format: Lng,Lat;Lng,Lat...
        const coordString = latlngs.map(pair => `${pair[1]},${pair[0]}`).join(';');
        const url = `https://router.project-osrm.org/route/v1/driving/${coordString}?overview=full&geometries=geojson`;
        
        try {
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                const route = data.routes[0];
                return {
                    geometry: route.geometry, // GeoJSON LineString
                    distance: route.distance / 1000, // meters to km
                    duration: route.duration / 60 // seconds to minutes
                };
            }
        } catch (error) {
            console.error('Error fetching OSRM route:', error);
        }
        return null;
    }

    // Haversine Distance Calculation (in km) - Fallback
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Earth radius in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    // Populate drop down fields with saved locations
    function populateRouteDropdowns() {
        const startSelect = document.getElementById('route-start');
        const endSelect = document.getElementById('route-end');
        if (!startSelect || !endSelect) return;

        const savedStart = startSelect.value;
        const savedEnd = endSelect.value;

        startSelect.innerHTML = '<option value="">Pilih titik awal...</option>';
        endSelect.innerHTML = '<option value="">Pilih tujuan...</option>';

        const locations = getSavedLocations();
        locations.forEach(loc => {
            const opt1 = document.createElement('option');
            opt1.value = loc.id;
            opt1.textContent = loc.name;
            if (String(loc.id) === savedStart) opt1.selected = true;
            startSelect.appendChild(opt1);

            const opt2 = document.createElement('option');
            opt2.value = loc.id;
            opt2.textContent = loc.name;
            if (String(loc.id) === savedEnd) opt2.selected = true;
            endSelect.appendChild(opt2);
        });

        updateRouteOptions();
    }

    // Refresh waypoint options list dynamically based on start and destination selections
    function updateRouteOptions() {
        const startVal = document.getElementById('route-start').value;
        const endVal = document.getElementById('route-end').value;
        const waypointsDiv = document.getElementById('route-waypoints');
        if (!waypointsDiv) return;

        if (!startVal || !endVal) {
            waypointsDiv.innerHTML = '<span class="text-xs text-slate-500 italic">Pilih titik awal & akhir terlebih dahulu.</span>';
            return;
        }

        const locations = getSavedLocations();
        // Exclude start and destination locations from waypoint pool
        const availableWaypoints = locations.filter(loc => String(loc.id) !== startVal && String(loc.id) !== endVal);

        if (availableWaypoints.length === 0) {
            waypointsDiv.innerHTML = '<span class="text-xs text-slate-500 italic">Tidak ada lokasi tersisa untuk dijadikan waypoint.</span>';
            return;
        }

        const checkedWaypoints = activeCustomRoute ? activeCustomRoute.waypointIds : [];

        waypointsDiv.innerHTML = '';
        availableWaypoints.forEach(loc => {
            const label = document.createElement('label');
            label.className = 'flex items-center gap-2 text-xs text-slate-300 cursor-pointer hover:text-white select-none py-0.5';
            
            const isChecked = checkedWaypoints.includes(String(loc.id)) ? 'checked' : '';
            label.innerHTML = `
                <input type="checkbox" name="waypoints" value="${loc.id}" ${isChecked} onchange="syncSelectedWaypoints()"
                       class="rounded bg-slate-900 border-slate-800 text-primary focus:ring-primary focus:ring-offset-slate-900 focus:outline-none" />
                <span>${loc.name}</span>
            `;
            waypointsDiv.appendChild(label);
        });
    }

    // Track checkbox waypoints status
    async function syncSelectedWaypoints() {
        if (!activeCustomRoute) return;
        const waypointCheckboxes = document.querySelectorAll('input[name="waypoints"]:checked');
        activeCustomRoute.waypointIds = Array.from(waypointCheckboxes).map(cb => cb.value);
        await drawCustomRouteSilently();
    }

    // Trigger custom route generation
    async function generateCustomRoute() {
        const startVal = document.getElementById('route-start').value;
        const endVal = document.getElementById('route-end').value;
        if (!startVal || !endVal) {
            showToast('Pilih titik awal dan titik tujuan terlebih dahulu!', 'error');
            return;
        }
        if (startVal === endVal) {
            showToast('Titik awal dan tujuan tidak boleh sama!', 'error');
            return;
        }

        const waypointCheckboxes = document.querySelectorAll('input[name="waypoints"]:checked');
        const waypointIds = Array.from(waypointCheckboxes).map(cb => cb.value);

        activeCustomRoute = {
            startId: startVal,
            endId: endVal,
            waypointIds: waypointIds
        };

        await drawCustomRouteSilently();
        
        if (routeLine) {
            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
            showToast('Custom route terhubung berhasil dibuat!', 'success');
        }
    }

    // Clear active custom route
    function clearCustomRoute() {
        activeCustomRoute = null;
        if (routeLine) {
            map.removeLayer(routeLine);
            routeLine = null;
        }

        const startSelect = document.getElementById('route-start');
        const endSelect = document.getElementById('route-end');
        if (startSelect) startSelect.value = '';
        if (endSelect) endSelect.value = '';
        updateRouteOptions();

        const summaryCard = document.getElementById('route-summary');
        if (summaryCard) summaryCard.classList.add('hidden');

        // Restore standard markers coloring
        redrawMarkers();
        showToast('Rute kustom dibersihkan.', 'info');
    }

    // Draw route path and compute stats without forcing bounds refresh
    async function drawCustomRouteSilently() {
        if (!activeCustomRoute) return;

        const locations = getSavedLocations();
        const startLoc = locations.find(l => String(l.id) === activeCustomRoute.startId);
        const endLoc = locations.find(l => String(l.id) === activeCustomRoute.endId);

        if (!startLoc || !endLoc) return;

        // Build connection sequence
        const pathLocs = [startLoc];
        activeCustomRoute.waypointIds.forEach(wId => {
            const wLoc = locations.find(l => String(l.id) === wId);
            if (wLoc) pathLocs.push(wLoc);
        });
        pathLocs.push(endLoc);

        // Draw polyline
        if (routeLine) {
            map.removeLayer(routeLine);
        }

        const latlngs = pathLocs.map(loc => [loc.lat, loc.lng]);

        // Try to draw road route using OSRM API
        const osrmData = await fetchOSRMRoute(latlngs);
        let totalDist = 0;
        let totalTime = 0;
        let usedOSRM = false;

        if (osrmData && osrmData.geometry) {
            routeLine = L.geoJSON(osrmData.geometry, {
                style: {
                    color: '#2563EB', // Tailwind primary blue
                    weight: 6,
                    opacity: 0.9,
                    lineCap: 'round',
                    lineJoin: 'round'
                }
            }).addTo(map);
            totalDist = osrmData.distance;
            totalTime = osrmData.duration;
            usedOSRM = true;
        } else {
            // Fallback to straight line polyline
            routeLine = L.polyline(latlngs, {
                color: '#2563EB',
                weight: 5,
                opacity: 0.9,
                dashArray: '8, 12',
                lineCap: 'round',
                lineJoin: 'round'
            }).addTo(map);
            
            // Sum straight distances
            for (let i = 0; i < pathLocs.length - 1; i++) {
                totalDist += calculateDistance(
                    pathLocs[i].lat, pathLocs[i].lng,
                    pathLocs[i+1].lat, pathLocs[i+1].lng
                );
            }
        }

        // Show summary dashboard
        const summaryCard = document.getElementById('route-summary');
        if (summaryCard) {
            summaryCard.classList.remove('hidden');
            document.getElementById('route-summary-stops').textContent = pathLocs.length;
            
            // Display distance and duration if OSRM is used
            const distanceText = `${totalDist.toFixed(2)} km`;
            const durationText = usedOSRM ? ` (${Math.round(totalTime)} mnt)` : '';
            document.getElementById('route-summary-distance').textContent = distanceText + durationText;

            // Render stops sequence layout
            const sequenceDiv = document.getElementById('route-summary-sequence');
            sequenceDiv.innerHTML = '';
            pathLocs.forEach((loc, index) => {
                let borderClass = 'border-slate-800 bg-slate-900/50';
                let textClass = 'text-slate-300';
                let typeLabel = 'Waypoint';
                let colorClass = 'bg-amber-500';

                if (index === 0) {
                    borderClass = 'border-emerald-500/20 bg-emerald-950/20';
                    textClass = 'text-emerald-400 font-bold';
                    typeLabel = 'Start';
                    colorClass = 'bg-emerald-500';
                } else if (index === pathLocs.length - 1) {
                    borderClass = 'border-red-500/20 bg-red-950/20';
                    textClass = 'text-red-400 font-bold';
                    typeLabel = 'Destination';
                    colorClass = 'bg-red-500';
                }

                const item = document.createElement('div');
                item.className = `flex items-center gap-2.5 p-2 rounded-xl border ${borderClass}`;
                item.innerHTML = `
                    <span class="h-5 w-5 rounded-full flex items-center justify-center text-[10px] font-black text-slate-950 ${colorClass}">
                        ${index + 1}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs ${textClass} truncate">${loc.name}</p>
                        <p class="text-[9px] text-slate-500 uppercase tracking-wider font-bold">${typeLabel} • ${loc.type}</p>
                    </div>
                `;
                sequenceDiv.appendChild(item);

                // Add connection arrow
                if (index < pathLocs.length - 1) {
                    const arrow = document.createElement('div');
                    arrow.className = 'flex justify-center my-0.5 text-slate-600 text-xs';
                    arrow.innerHTML = '⬇️';
                    sequenceDiv.appendChild(arrow);
                }
            });
        }

        // Highlight marker roles on custom route map
        updateCustomRouteMarkers(pathLocs);
    }

    // Refresh marker colors and styles matching custom route roles
    function updateCustomRouteMarkers(pathLocs) {
        const locations = getSavedLocations();
        locations.forEach(loc => {
            const marker = markers[loc.id];
            if (!marker) return;

            const idxInPath = pathLocs.findIndex(l => l.id === loc.id);
            if (idxInPath !== -1) {
                // Active route node: re-color dynamically
                const { color } = getMarkerColors(idxInPath, pathLocs.length);
                marker.setStyle({
                    fillColor: color,
                    fillOpacity: 0.95,
                    opacity: 1.0,
                    radius: 11
                });
                
                // Recolor indicator on popup or tooltips dynamically if needed
                marker.setTooltipContent(`
                    <div class="flex items-center gap-1.5 font-sans font-bold">
                        <span class="h-1.5 w-1.5 rounded-full inline-block" style="background-color: ${color}; box-shadow: 0 0 6px ${color}"></span>
                        <span>${idxInPath + 1}. ${loc.name}</span>
                    </div>
                `);
            } else {
                // Inactive location: dim and grey out
                marker.setStyle({
                    fillColor: '#64748b',
                    fillOpacity: 0.25,
                    opacity: 0.4,
                    radius: 8
                });
                
                // Dim label
                marker.setTooltipContent(`
                    <div class="flex items-center gap-1.5 font-sans text-slate-500 font-medium">
                        <span class="h-1.5 w-1.5 rounded-full inline-block bg-slate-500"></span>
                        <span>${loc.name}</span>
                    </div>
                `);
            }
        });
    }
</script>
@endpush
