<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TinTuc;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

echo "Starting to download images for TinTuc...\n";

$tinTucs = TinTuc::all();
$count = 0;

foreach ($tinTucs as $tin) {
    echo "Downloading for TinTuc ID {$tin->id}...\n";
    try {
        // We use picsum.photos with a random seed to get nice distinct images
        $imageContent = file_get_contents("https://picsum.photos/seed/" . rand(1, 99999) . "/800/600");
        if ($imageContent) {
            $filename = time() . '_' . Str::slug($tin->tieude ?: 'news') . '_' . rand(100, 999) . '.jpg';
            // Save to public/images/news
            file_put_contents(public_path('images/news/' . $filename), $imageContent);
            
            $tin->hinhanh_path = $filename;
            $tin->save();
            $count++;
            echo " -> Saved as {$filename}\n";
        }
    } catch (\Exception $e) {
        echo " -> Error: " . $e->getMessage() . "\n";
    }
}

echo "Done! Downloaded {$count} images.\n";
