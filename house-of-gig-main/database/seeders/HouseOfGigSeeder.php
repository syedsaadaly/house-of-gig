<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VendorCategory;
use App\Models\Service;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HouseOfGigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonFile = storage_path('app/import/houseofgig.json');
        // Define the base path where images actually sit
        $basePath = storage_path('app/import/');

        if (!File::exists($jsonFile)) {
            $this->command->error('❌ houseofgig.json not found');
            return;
        }

        $data = json_decode(File::get($jsonFile), true);

        foreach ($data as $categoryData) {

            /* ---------------- CATEGORY ---------------- */
            $category = VendorCategory::updateOrCreate(
                ['name' => $categoryData['category']],
                [
                    'description' => $categoryData['categoryDescription'] ?? null,
                    'status' => 1
                ]
            );

            // CATEGORY IMAGE
            if (!empty($categoryData['categoryImage'])) {
                // Combine /storage/app/import/ + arts___craft_entertainment/category_featured.png
                $catImage = $basePath . $categoryData['categoryImage'];

                if (File::exists($catImage)) {
                    $category
                        ->addMedia($catImage)
                        ->preservingOriginal()
                        ->toMediaCollection('category_image');
                }
            }

            /* ---------------- SERVICES ---------------- */
            foreach ($categoryData['services'] as $serviceData) {

                $service = Service::create([
                    'vendor_id' => 0,
                    'name' => $serviceData['title'],
                    'description' => $serviceData['fullDescription'] ?? null,
//                    'price' => 0,
                    'location' => $serviceData['contact']['address'] ?? null,
                    'category_id' => $category->id,
                    'content' => [
                        'url' => $serviceData['url'],
                        'contact' => $serviceData['contact'] ?? [],
                    ],
                ]);

                /* ---------- SERVICE LOGO ---------- */
                if (!empty($serviceData['logo'])) {
                    $logoPath = $basePath . $serviceData['logo'];

                    if (File::exists($logoPath)) {
                        $service
                            ->addMedia($logoPath)
                            ->preservingOriginal()
                            ->toMediaCollection('logo');
                    }
                }

                /* ---------- SERVICE GALLERY ---------- */
                if (!empty($serviceData['gallery']) && is_array($serviceData['gallery'])) {
                    foreach ($serviceData['gallery'] as $index => $galleryImage) {
                        $galleryPath = $basePath . $galleryImage;

                        if (File::exists($galleryPath)) {

                            // 1. Always add to the 'gallery' collection
                            $service->addMedia($galleryPath)
                                ->preservingOriginal()
                                ->toMediaCollection('gallery');

                            // 2. If it's the first image, ALSO add it to 'service_image'
                            if ($index === 0) {
                                $service->addMedia($galleryPath)
                                    ->preservingOriginal() // Keep it again in case of other operations
                                    ->toMediaCollection('service_image');
                            }
                        }
                    }
                }
            }
        }

        $this->command->info('✅ HouseOfGig data imported successfully');
    }

}
