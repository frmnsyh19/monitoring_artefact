<?php

namespace Database\Seeders;

use App\Models\History;
use App\Models\Schedule;
use App\Models\User;
use Exception;
use Faker\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        function getNextAc($currentKode, $totalAc)
        {
            // Pisahkan kode AC (contoh: ACU-011-001)
            $parts = explode("-", $currentKode);
            $prefix = $parts[0] . "-" . $parts[1]; // ACU-011
            $index  = (int)$parts[2]; // ambil index terakhir (001 -> 1)

            // Hitung index selanjutnya
            $nextIndex = $index + 1;
            if ($nextIndex > $totalAc) {
                $nextIndex = 1; // balik ke awal
            }

            // Format index ke 3 digit
            $nextIndexFormatted = str_pad($nextIndex, 3, "0", STR_PAD_LEFT);

            // Gabungkan kembali
            return $prefix . "-" . $nextIndexFormatted;
        }

        // --- CONTOH PENGGUNAAN ---
        $lastAcOn = Schedule::latest()->first();

        $current = "ACU-011-001";
        $totalAc = 4;



        $next = getNextAc($lastAcOn->kode_equipment, $totalAc);

        $intervalHari = 7;

        $interval = strval($intervalHari) . 'hari';

        DB::beginTransaction();

        try {
            $schedule = Schedule::create([
                'schedule_id' => \Illuminate\Support\Str::uuid(),
                'nama' => 'frmnsyh',
                'kode_ac' => '3728',
                'kode_equipment' => $next,
                'ruangan' => 'IT Server',
                'start_date' => date('Y-m-d'),
                'end_date' => date('Y-m-d', strtotime("+$intervalHari days")),
                'interval' => $interval
            ]);

            $lastScheduleId = $schedule->id; // atau $schedule->schedule_id

            History::create([
                'schedule_id' => $lastScheduleId,
                'start_ac' => $lastAcOn->kode_equipment,
                'switch_ac' => $next,
                'image' => 'dsahjdshjdhsj'

            ]);

            // Commit kalau semua berhasil
            DB::commit();

            Log::info('✅ Seeder UserSeeder berhasil dijalankan.');
        } catch (Exception $e) {
            // Rollback kalau error
            DB::rollBack();

            Log::error('❌ Seeder UserSeeder gagal: ' . $e->getMessage());
        }

        // Schedule::create([
        //     'schedule_id' => \Illuminate\Support\Str::uuid(),
        //     'nama' => 'frmnsyh',
        //     'kode_ac' => '3728',
        //     'kode_equipment' => 'ACU-011-001',
        //     'ruangan' => 'IT Server',
        //     'start_date' => date('Y-m-d'),
        //     'end_date' => date('Y-m-d', strtotime("+$intervalHari days")),
        //     'interval' => $interval
        // ]);
    }
}
