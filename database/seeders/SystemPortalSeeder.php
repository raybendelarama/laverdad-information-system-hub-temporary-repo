<?php

namespace Database\Seeders;

use App\Models\SystemPortal;
use Illuminate\Database\Seeder;
use JsonException;
use UnexpectedValueException;

class SystemPortalSeeder extends Seeder
{
    /**
     * @throws JsonException
     */
    public function run(): void
    {
        if (SystemPortal::query()->exists()) {
            return;
        }

        $systems = json_decode(
            file_get_contents(public_path('data/systems.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (! \is_array($systems)) {
            throw new UnexpectedValueException('The system portals seed data must be a JSON array.');
        }

        foreach ($systems as $system) {
            if (! \is_array($system) || ! isset($system['title'], $system['department'], $system['status'])) {
                throw new UnexpectedValueException('Each system portal seed record requires title, department, and status.');
            }

            SystemPortal::create([
                'title' => $system['title'],
                'department' => $system['department'],
                'description' => $system['description'] ?? null,
                'url' => ($system['link'] ?? null) === '#' ? null : ($system['link'] ?? null),
                'image' => ($system['image'] ?? '') === '' ? null : $system['image'],
                'status' => $system['status'],
            ]);
        }
    }
}
