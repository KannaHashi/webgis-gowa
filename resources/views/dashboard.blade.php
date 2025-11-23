<x-layouts.app :title="__('Dashboard - WebGIS Gowa')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <!-- Header Section -->
        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Dashboard WebGIS Gowa</h1>
            <p class="text-gray-600 dark:text-gray-300">Sistem Informasi Geografis Perubahan Tutupan Lahan Kabupaten Gowa</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <!-- Total Layers Card -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Layer</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalLayers }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Available Years Card -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tahun Tersedia</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $availableYears->count() }}</p>
                    </div>
                    <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Latest Year Card -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tahun Terbaru</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $latestYear ?? 'N/A' }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Population Card -->
            <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Populasi Terbaru</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                            @if($latestBpsData)
                                {{ $latestBpsData->formatted_population }}
                            @else
                                N/A
                            @endif
                        </p>
                        @if($latestBpsData)
                        <p class="text-xs text-gray-500 dark:text-gray-400">Tahun {{ $latestBpsData->tahun }}</p>
                        @endif
                    </div>
                    <div class="p-3 bg-orange-100 dark:bg-orange-900 rounded-full">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Recent Uploads -->
            <div class="lg:col-span-2 bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Upload Terbaru</h2>
                @if($recentUploads->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentUploads as $upload)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-zinc-700 rounded-lg">
                            <div class="flex items-center space-x-4">
                                <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-900 dark:text-white">{{ $upload->nama_layer }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Tahun {{ $upload->tahun }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $upload->created_at->diffForHumans() }}</p>
                                <div class="flex space-x-2 mt-1">
                                    @if($upload->file_citra)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Citra
                                    </span>
                                    @endif
                                    @if($upload->file_geojson)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        GeoJSON
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('tutupan-lahan.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 text-sm font-medium">
                            Lihat semua data →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada data</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai dengan menambahkan data tutupan lahan.</p>
                        @if(auth()->user()->isAdmin())
                        <div class="mt-6">
                            <a href="{{ route('tutupan-lahan.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                Tambah Data
                            </a>
                        </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Quick Actions & Info -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
                    <div class="space-y-3">
                        <a href="{{ route('map') }}" class="flex items-center p-3 bg-blue-50 dark:bg-blue-900 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-800 transition-colors">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m-6 3l6-3"></path>
                            </svg>
                            <span class="text-blue-600 dark:text-blue-400 font-medium">Lihat Peta</span>
                        </a>

                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('tutupan-lahan.create') }}" class="flex items-center p-3 bg-green-50 dark:bg-green-900 rounded-lg hover:bg-green-100 dark:hover:bg-green-800 transition-colors">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="text-green-600 dark:text-green-400 font-medium">Tambah Data</span>
                        </a>
                        @endif

                        <a href="{{ route('data-bps.index') }}" class="flex items-center p-3 bg-purple-50 dark:bg-purple-900 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-800 transition-colors">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span class="text-purple-600 dark:text-purple-400 font-medium">Data BPS</span>
                        </a>
                    </div>
                </div>

                <!-- System Info -->
                @if($latestBpsData)
                <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl shadow-sm border border-neutral-200 dark:border-neutral-700">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Info Kabupaten Gowa</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Luas Wilayah:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $latestBpsData->formatted_area }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Populasi:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $latestBpsData->formatted_population }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Laju Pertumbuhan:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $latestBpsData->formatted_growth_rate }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Data Tahun:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $latestBpsData->tahun }}</span>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
