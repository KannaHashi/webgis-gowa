<?php

namespace Database\Seeders;

use App\Models\TutupanLahan;
use App\Models\DataBps;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample BPS data
        $this->createBpsData();

        // Create sample GeoJSON files and tutupan lahan data
        $this->createTutupanLahanData();

        $this->command->info('Sample data created successfully!');
    }

    private function createBpsData()
    {
        $bpsData = [
            [
                'tahun' => 2020,
                'jumlah_penduduk' => 765222,
                'luas_wilayah' => 1883.33,
                'laju_pertumbuhan' => 1.85,
            ],
            [
                'tahun' => 2021,
                'jumlah_penduduk' => 779365,
                'luas_wilayah' => 1883.33,
                'laju_pertumbuhan' => 1.85,
            ],
            [
                'tahun' => 2022,
                'jumlah_penduduk' => 793789,
                'luas_wilayah' => 1883.33,
                'laju_pertumbuhan' => 1.85,
            ],
            [
                'tahun' => 2023,
                'jumlah_penduduk' => 808498,
                'luas_wilayah' => 1883.33,
                'laju_pertumbuhan' => 1.85,
            ],
        ];

        foreach ($bpsData as $data) {
            DataBps::updateOrCreate(
                ['tahun' => $data['tahun']],
                $data
            );
        }

        $this->command->info('BPS data created for years 2020-2023');
    }

    private function createTutupanLahanData()
    {
        // Sample GeoJSON data for Gowa (simplified polygons)
        $sampleGeojson2020 = [
            'type' => 'FeatureCollection',
            'features' => [
                [
                    'type' => 'Feature',
                    'properties' => [
                        'class' => 'Vegetasi',
                        'area' => 450.5,
                        'description' => 'Area hutan dan perkebunan'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [119.3500, -5.0500],
                            [119.4500, -5.0500],
                            [119.4500, -5.1500],
                            [119.3500, -5.1500],
                            [119.3500, -5.0500]
                        ]]
                    ]
                ],
                [
                    'type' => 'Feature',
                    'properties' => [
                        'class' => 'Lahan Terbangun',
                        'area' => 125.3,
                        'description' => 'Pemukiman dan infrastruktur'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [119.4000, -5.1000],
                            [119.4300, -5.1000],
                            [119.4300, -5.1300],
                            [119.4000, -5.1300],
                            [119.4000, -5.1000]
                        ]]
                    ]
                ],
                [
                    'type' => 'Feature',
                    'properties' => [
                        'class' => 'Perairan',
                        'area' => 75.8,
                        'description' => 'Sungai dan badan air'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [119.4200, -5.2000],
                            [119.4800, -5.2000],
                            [119.4800, -5.2200],
                            [119.4200, -5.2200],
                            [119.4200, -5.2000]
                        ]]
                    ]
                ]
            ]
        ];

        $sampleGeojson2023 = [
            'type' => 'FeatureCollection',
            'features' => [
                [
                    'type' => 'Feature',
                    'properties' => [
                        'class' => 'Vegetasi',
                        'area' => 420.2,
                        'description' => 'Area hutan dan perkebunan (berkurang)'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [119.3500, -5.0500],
                            [119.4400, -5.0500],
                            [119.4400, -5.1400],
                            [119.3500, -5.1400],
                            [119.3500, -5.0500]
                        ]]
                    ]
                ],
                [
                    'type' => 'Feature',
                    'properties' => [
                        'class' => 'Lahan Terbangun',
                        'area' => 155.9,
                        'description' => 'Pemukiman dan infrastruktur (bertambah)'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [119.3900, -5.0900],
                            [119.4400, -5.0900],
                            [119.4400, -5.1400],
                            [119.3900, -5.1400],
                            [119.3900, -5.0900]
                        ]]
                    ]
                ],
                [
                    'type' => 'Feature',
                    'properties' => [
                        'class' => 'Perairan',
                        'area' => 75.8,
                        'description' => 'Sungai dan badan air'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [[
                            [119.4200, -5.2000],
                            [119.4800, -5.2000],
                            [119.4800, -5.2200],
                            [119.4200, -5.2200],
                            [119.4200, -5.2000]
                        ]]
                    ]
                ]
            ]
        ];

        // Create storage directories if they don't exist
        Storage::disk('public')->makeDirectory('geojson');

        // Save GeoJSON files
        $geojson2020Path = 'geojson/gowa_2020.json';
        $geojson2023Path = 'geojson/gowa_2023.json';

        Storage::disk('public')->put($geojson2020Path, json_encode($sampleGeojson2020, JSON_PRETTY_PRINT));
        Storage::disk('public')->put($geojson2023Path, json_encode($sampleGeojson2023, JSON_PRETTY_PRINT));

        // Create tutupan lahan records
        $tutupanLahanData = [
            [
                'tahun' => 2020,
                'nama_layer' => 'Tutupan Lahan Gowa 2020',
                'deskripsi' => 'Data tutupan lahan Kabupaten Gowa tahun 2020 hasil klasifikasi citra Sentinel-2',
                'file_geojson' => $geojson2020Path,
            ],
            [
                'tahun' => 2021,
                'nama_layer' => 'Tutupan Lahan Gowa 2021',
                'deskripsi' => 'Data tutupan lahan Kabupaten Gowa tahun 2021 hasil klasifikasi citra Sentinel-2',
                'file_geojson' => $geojson2020Path, // Using same data for demo
            ],
            [
                'tahun' => 2022,
                'nama_layer' => 'Tutupan Lahan Gowa 2022',
                'deskripsi' => 'Data tutupan lahan Kabupaten Gowa tahun 2022 hasil klasifikasi citra Sentinel-2',
                'file_geojson' => $geojson2020Path, // Using same data for demo
            ],
            [
                'tahun' => 2023,
                'nama_layer' => 'Tutupan Lahan Gowa 2023',
                'deskripsi' => 'Data tutupan lahan Kabupaten Gowa tahun 2023 hasil klasifikasi citra Sentinel-2 - menunjukkan perubahan signifikan',
                'file_geojson' => $geojson2023Path,
            ],
        ];

        foreach ($tutupanLahanData as $data) {
            TutupanLahan::updateOrCreate(
                [
                    'tahun' => $data['tahun'],
                    'nama_layer' => $data['nama_layer']
                ],
                $data
            );
        }

        $this->command->info('Tutupan Lahan data created for years 2020-2023');
        $this->command->info('Sample GeoJSON files created in storage/app/public/geojson/');
    }
}
