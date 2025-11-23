<x-layouts.app :title="__('Peta Interaktif - WebGIS Gowa')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 p-4 bg-white dark:bg-zinc-800 rounded-lg shadow">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Peta Interaktif Tutupan Lahan</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-1">Kabupaten Gowa - Visualisasi Perubahan Tutupan Lahan</p>
            </div>

            <!-- Year Info -->
            <div class="flex items-center space-x-4">
                @if($bpsData)
                <div class="text-sm text-gray-600 dark:text-gray-300">
                    <div><strong>Populasi {{ $selectedYear }}:</strong> {{ $bpsData->formatted_population }}</div>
                    <div><strong>Luas Wilayah:</strong> {{ $bpsData->formatted_area }}</div>
                </div>
                @endif

                <div class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                    Tahun: {{ $selectedYear }}
                </div>
            </div>
        </div>

        <!-- Map Container -->
        <div class="flex flex-1 gap-4">
            <!-- Year Selector Sidebar -->
            <div class="w-80 flex-shrink-0">
                <div id="year-selector" class="sticky top-4 text-stone-900"></div>

                <!-- Statistics Card -->
                <div class="mt-4 bg-white dark:bg-zinc-800 p-4 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">Statistik Data</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Total Layer:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $layers->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Tahun Tersedia:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $availableYears->count() }}</span>
                        </div>
                        @if($bpsData)
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Laju Pertumbuhan:</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $bpsData->formatted_growth_rate }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Available Layers -->
                @if($layers->count() > 0)
                <div class="mt-4 bg-white dark:bg-zinc-800 p-4 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">Layer Tersedia</h3>
                    <div class="space-y-2">
                        @foreach($layers as $layer)
                        <div class="p-2 bg-gray-50 dark:bg-zinc-700 rounded text-sm">
                            <div class="font-medium text-gray-900 dark:text-white">{{ $layer->nama_layer }}</div>
                            @if($layer->deskripsi)
                            <div class="text-gray-600 dark:text-gray-300 text-xs mt-1">{{ Str::limit($layer->deskripsi, 60) }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Map Area -->
            <div class="flex-1 relative">
                <div id="webgis-map" class="w-full h-full min-h-[600px] rounded-lg shadow-lg border border-gray-200 dark:border-gray-700"></div>

                <!-- Map Loading Indicator -->
                <div id="map-loading" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center rounded-lg" style="display: none;">
                    <div class="text-center">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mx-auto"></div>
                        <p class="mt-2 text-gray-600">Loading map data...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Controls -->
        <div class="flex justify-between items-center p-4 bg-white dark:bg-zinc-800 rounded-lg shadow">
            <div class="flex space-x-4">
                <button id="reset-view" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">
                    Reset View
                </button>
                <button id="toggle-legend" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors">
                    Toggle Legend
                </button>
            </div>

            <div class="text-sm text-gray-600 dark:text-gray-300">
                <span>Klik pada area peta untuk informasi detail</span>
            </div>
        </div>
    </div>

    <!-- Data attributes for JavaScript -->
    <div id="map-data"
         data-initial-year="{{ $selectedYear }}"
         data-available-years="{{ json_encode($availableYears->toArray()) }}"
         style="display: none;"></div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get data from data attributes
            const mapDataEl = document.getElementById('map-data');
            const initialYear = parseInt(mapDataEl.dataset.initialYear);
            const availableYears = JSON.parse(mapDataEl.dataset.availableYears);

            // Map will be auto-initialized by app.js
            // Additional map controls
            setTimeout(() => {
                if (window.webgisMapInstance) {
                    const map = window.webgisMapInstance.getMap();

                    // Reset view button
                    document.getElementById('reset-view')?.addEventListener('click', function() {
                        map.setView([-5.1477, 119.4327], 10);
                    });

                    // Toggle legend button
                    let legendVisible = true;
                    document.getElementById('toggle-legend')?.addEventListener('click', function() {
                        const legend = document.querySelector('.legend');
                        if (legend) {
                            legend.style.display = legendVisible ? 'none' : 'block';
                            legendVisible = !legendVisible;
                            this.textContent = legendVisible ? 'Hide Legend' : 'Show Legend';
                        }
                    });
                }
            }, 1000);
        });
    </script>
    @endpush

    @push('styles')
    <style>
        /* Custom map styles */
        .leaflet-popup-content h3 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 16px;
            font-weight: bold;
        }

        .leaflet-popup-content p {
            margin: 5px 0;
            font-size: 14px;
        }

        .popup-content {
            min-width: 200px;
        }

        .legend {
            font-family: Arial, sans-serif;
            color: black !important;
        }

        .legend h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }

        .no-data-message,
        .error-message {
            text-align: center;
            padding: 20px;
        }

        .no-data-message h3,
        .error-message h3 {
            color: #666;
            margin: 0 0 10px 0;
        }

        .error-message {
            color: #d32f2f;
        }

        /* Year selector styles */
        .year-selector {
            max-width: 100%;
        }

        .year-selector select,
        .year-selector button {
            width: 100%;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .flex-1 {
                min-height: 400px;
            }

            .w-80 {
                width: 100%;
                margin-bottom: 1rem;
            }
        }
    </style>
    @endpush
</x-layouts.app>
