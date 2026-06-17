<?php

namespace Database\Seeders;

use App\Models\CleaningLog;
use App\Models\Location;
use App\Models\LocationType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Users ----
        User::create([
            'name' => 'Supervisor',
            'username' => 'spv',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $cleaners = ['agung', 'iman', 'tete', 'yuyun'];
        $csUsers = [];
        foreach ($cleaners as $name) {
            $csUsers[$name] = User::create([
                'name' => ucfirst($name),
                'username' => $name,
                'role' => 'cs',
                'password' => Hash::make('password'),
            ]);
        }

        // ---- Location types ----
        $typeData = [
            'Area Luar' => 'Area di luar gedung pabrik',
            'Area Dalam' => 'Area di dalam gedung pabrik',
            'Sampah' => 'Pengelolaan sampah dan limbah',
            'Toilet' => 'Toilet dan kamar mandi',
            'Lain-Lain' => 'Pekerjaan lainnya',
        ];
        $types = [];
        foreach ($typeData as $name => $desc) {
            $types[$name] = LocationType::create([
                'type_name' => $name,
                'description' => $desc,
            ]);
        }

        // ---- Locations grouped by type ----
        $locationData = [
            'Area Luar' => [
                'Halaman Depan Pabrik',
                'Halaman Belakang Pabrik',
                'Area Tanah/Rumput IPAL',
                'Koridor Selatan',
            ],
            'Area Dalam' => [
                'Area Deket Kantin dan Mushola',
                'Area Lorong Engineering',
                'Area Lorong Packing Non Steril',
                'Koridor Accounting/Registrasi',
                'Koridor Lt. 2 Area M. 29-30',
                'Koridor Lt. 2 Area M. 36-37',
                'Koridor QA',
                'Jaga Kantin',
            ],
            'Sampah' => [
                'Mengambil Sampah Domestik',
                'Mengambil Sampah B3',
            ],
            'Toilet' => [
                'Toilet Lantai 1',
                'Toilet Lantai 2',
            ],
            'Lain-Lain' => [
                'Cuci Sepatu',
                'Membersihkan Dispenser',
                'Pekerjaan Tambahan',
            ],
        ];

        $locations = [];
        foreach ($locationData as $typeName => $names) {
            foreach ($names as $locName) {
                $locations[] = Location::create([
                    'location_name' => $locName,
                    'location_type_id' => $types[$typeName]->id,
                ]);
            }
        }

        // ---- Sample cleaning logs ----
        $beforeImg = 'samples/before.svg';
        $afterImg = 'samples/after.svg';

        $notesPool = [null, null, null, 'Sudah dibersihkan dengan baik', 'Perlu pengecekan ulang', 'Area cukup kotor'];

        $year = (int) now()->year;

        foreach ($cleaners as $name) {
            $logCount = rand(60, 120);
            for ($i = 0; $i < $logCount; $i++) {
                $month = rand(1, max(1, min(5, (int) now()->month)));
                $day = rand(1, 28);
                $hour = rand(7, 16);
                $minute = rand(0, 59);

                $start = Carbon::create($year, $month, $day, $hour, $minute, 0);
                if ($start->isFuture()) {
                    continue;
                }
                $duration = rand(5, 90);
                $end = (clone $start)->addMinutes($duration);

                $location = $locations[array_rand($locations)];

                CleaningLog::create([
                    'user_id' => $csUsers[$name]->id,
                    'cleaner_name' => $name,
                    'location_id' => $location->id,
                    'location_type_id' => $location->location_type_id,
                    'start_time' => $start,
                    'end_time' => $end,
                    'image_before_path' => $beforeImg,
                    'image_after_path' => $afterImg,
                    'notes' => $notesPool[array_rand($notesPool)],
                ]);
            }
        }
    }
}
