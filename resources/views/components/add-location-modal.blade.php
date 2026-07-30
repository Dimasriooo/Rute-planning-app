<div x-show="isModalOpen" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm no-print"
     x-cloak>
    
    <!-- Modal Dialog Box -->
    <div @click.outside="isModalOpen = false" 
         class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-md shadow-2xl overflow-hidden relative transition-all duration-300">
        
        <!-- Background decorative gradients -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-success/10 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Modal Header -->
        <div class="p-6 border-b border-slate-800/80 flex items-center justify-between relative z-10">
            <div>
                <h3 class="font-heading font-bold text-lg text-white flex items-center gap-2">
                    <span>➕</span> Tambah Lokasi
                </h3>
                <p class="text-xs text-slate-400 mt-1">Isi formulir atau klik peta untuk mengisi koordinat otomatis</p>
            </div>
            <button @click="isModalOpen = false" class="h-8 w-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition-all">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Modal Form Content -->
        <form id="add-location-form" class="p-6 space-y-4 relative z-10">
            <!-- Location Name -->
            <div class="space-y-1.5">
                <label for="loc-name" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Nama Lokasi</label>
                <input type="text" id="loc-name" required placeholder="Contoh: Gedung Rektorat, Lapangan Tennis..."
                       class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-150" />
            </div>

            <!-- Coordinates Row -->
            <div class="grid grid-cols-2 gap-4">
                <!-- Latitude -->
                <div class="space-y-1.5">
                    <label for="loc-lat" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Latitude</label>
                    <input type="number" step="any" id="loc-lat" required min="-90" max="90" placeholder="-6.208800"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-150" />
                </div>
                <!-- Longitude -->
                <div class="space-y-1.5">
                    <label for="loc-lng" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Longitude</label>
                    <input type="number" step="any" id="loc-lng" required min="-180" max="180" placeholder="106.845600"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-150" />
                </div>
            </div>

            <!-- Facility Category Type -->
            <div class="space-y-1.5">
                <label for="loc-type" class="block text-xs font-bold uppercase tracking-wider text-slate-400">Jenis Fasilitas</label>
                <div class="relative">
                    <select id="loc-type" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary appearance-none cursor-pointer transition-all duration-150">
                        <option value="" disabled selected class="text-slate-600">Pilih jenis fasilitas...</option>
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
                    <!-- Chevron icon for dropdown -->
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Auto-fill Info Alert -->
            <div class="p-3.5 bg-primary/5 border border-primary/20 rounded-2xl flex gap-3 text-xs text-primary leading-relaxed">
                <span>💡</span>
                <p>Anda dapat mengklik area mana saja di peta untuk secara otomatis menyalin koordinat latitude dan longitude ke form ini.</p>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-success to-emerald-600 hover:from-success-hover hover:to-emerald-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-success/20 hover:shadow-success/30 transition-all duration-200 flex items-center justify-center gap-1.5">
                    <span>Tambah Marker</span>
                </button>
            </div>
        </form>
    </div>
</div>
