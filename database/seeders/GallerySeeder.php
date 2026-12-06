<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('vehicles');

        foreach (Vehicle::all() as $vehicle) {
            $slug = strtolower(str_replace([' ', '/', '\\'], '-', $vehicle->plate_number));
            $path = "vehicles/{$slug}.svg";

            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, $this->placeholderSvg($vehicle->name, $vehicle->plate_number));
            }

            Gallery::updateOrCreate(
                ['vehicle_id' => $vehicle->id, 'image_path' => $path],
                [
                    'caption' => "Foto {$vehicle->name}",
                    'is_primary' => true,
                ],
            );
        }
    }

    private function placeholderSvg(string $name, string $plate): string
    {
        $safeName = htmlspecialchars($name, ENT_QUOTES);
        $safePlate = htmlspecialchars($plate, ENT_QUOTES);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="100%" stop-color="#1d4ed8"/>
    </linearGradient>
  </defs>
  <rect width="800" height="500" fill="url(#bg)"/>
  <circle cx="650" cy="90" r="140" fill="#ffffff" opacity="0.08"/>
  <text x="60" y="250" fill="#ffffff" font-family="Segoe UI, Arial, sans-serif" font-size="46" font-weight="700">{$safeName}</text>
  <text x="60" y="310" fill="#bfdbfe" font-family="Segoe UI, Arial, sans-serif" font-size="30">{$safePlate}</text>
  <text x="60" y="420" fill="#93c5fd" font-family="Segoe UI, Arial, sans-serif" font-size="22">Rafi Motor - Axima ERP</text>
</svg>
SVG;
    }
}
