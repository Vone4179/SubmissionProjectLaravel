<?php

namespace Database\Seeders;

use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpkSipsnSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        AhpComparison::truncate();
        Alternatif::truncate();
        Kriteria::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $kriterias = [
            ['kode' => 'C1', 'nama' => 'Timbulan Sampah Harian', 'atribut' => 'benefit', 'satuan' => 'ton/hari'],
            ['kode' => 'C2', 'nama' => 'Persentase Sampah Belum Terkelola', 'atribut' => 'benefit', 'satuan' => '%'],
            ['kode' => 'C3', 'nama' => 'Jumlah BSU Aktif', 'atribut' => 'cost', 'satuan' => 'unit'],
            ['kode' => 'C4', 'nama' => 'Jumlah BSI Aktif', 'atribut' => 'cost', 'satuan' => 'unit'],
            ['kode' => 'C5', 'nama' => 'Status Regulasi RIPS', 'atribut' => 'benefit', 'satuan' => 'skor 1-5'],
        ];

        $kriteriaIds = [];
        foreach ($kriterias as $k) {
            $created = Kriteria::create($k);
            $kriteriaIds[] = $created->id;
        }

        // Matriks Perbandingan Berpasangan AHP (Sesuai Laporan & Excel)
        $matrix = [
            [1.0,   2.0,   2.0, 3.0, 2.0],
            [0.5,   1.0,   1.0, 3.0, 2.0],
            [0.5,   1.0,   1.0, 2.0, 1.0],
            [1/3,   1/3,   0.5, 1.0, 0.5],
            [0.5,   0.5,   1.0, 2.0, 1.0],
        ];

        for ($i = 0; $i < 5; $i++) {
            for ($j = 0; $j < 5; $j++) {
                AhpComparison::create([
                    'kriteria_row_id' => $kriteriaIds[$i],
                    'kriteria_col_id' => $kriteriaIds[$j],
                    'nilai'           => $matrix[$i][$j],
                ]);
            }
        }

        // Import 510 Kabupaten/Kota dari CSV SIPSN 2026
        $csvPath = database_path('seeders/data/sipsn_2026_510_kabkota.csv');
        if (file_exists($csvPath)) {
            $handle = fopen($csvPath, 'r');
            fgetcsv($handle); // Skip header
            $batch = [];
            $now = now();

            while (($row = fgetcsv($handle)) !== false) {
                $batch[] = [
                    'kode'               => $row[0],
                    'provinsi'           => $row[1],
                    'kab_kota'           => $row[2],
                    'status_imputasi'    => $row[3],
                    'c1_timbulan'        => (float) $row[4],
                    'c2_belum_terkelola' => (float) $row[5],
                    'c3_bsu'             => (int) $row[6],
                    'c4_bsi'             => (int) $row[7],
                    'c5_rips'            => (int) $row[8],
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ];
            }
            fclose($handle);

            foreach (array_chunk($batch, 100) as $chunk) {
                Alternatif::insert($chunk);
            }
        }
    }
}