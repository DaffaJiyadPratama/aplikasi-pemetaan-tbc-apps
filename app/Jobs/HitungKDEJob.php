<?php

namespace App\Jobs;

use App\Models\TbcData;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\File;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HitungKDEJob
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $koordPath = public_path('js/DataKoordinat.json');
        $koord = json_decode(File::get($koordPath), true);
        $dataSemua = TbcData::whereYear('Tgl_Diagnosis', 2024)->get();

        $points = [];

        foreach ($dataSemua as $index => $data) {
            $kec = trim($data->Kecamatan);
            $kel = trim($data->Kelurahan);

            if (!isset($koord[$kec][$kel])) {
                continue; // Skip jika tidak ditemukan
            }

            // Ambil koordinat dari file json
            $lat = (float)$koord[$kec][$kel]['Latitude'];
            $lng = (float)$koord[$kec][$kel]['Longitude'];

            // Buat ID unik untuk jitter
            $id = $data->ID_Unik ?? "{$kec}-{$kel}-{$data->Tgl_Diagnosis}-{$index}";

            // Hitung jitter hanya jika belum ada
            $jLat = $data->Jittered_Latitude ?: $lat + $this->consistentJitterFromString($id, 0);
            $jLng = $data->Jittered_Longitude ?: $lng + $this->consistentJitterFromString($id, 1000);

            // Simpan lat/lng/jitter ke DB
            $data->Latitude = $lat;
            $data->Longitude = $lng;
            $data->Jittered_Latitude = $jLat;
            $data->Jittered_Longitude = $jLng;
            $data->save();

            $points[] = [$jLat, $jLng];
        }

        // Lanjut hitung KDE jika ada titik
        $bandwidth = 0.01;
        $n = count($points);
        if ($n === 0) return;

        $kdeValues = [];

        foreach ($points as $i => [$xi, $yi]) {
            $sum = 0;
            foreach ($points as [$xj, $yj]) {
                $dist2 = pow($xi - $xj, 2) + pow($yi - $yj, 2);
                $sum += exp(-$dist2 / (2 * pow($bandwidth, 2)));
            }
            $kdeValues[$i] = $sum / ($n * 2 * pi() * pow($bandwidth, 2));
        }

        foreach ($dataSemua as $i => $data) {
            $data->KDE = $kdeValues[$i] ?? 0;
            $data->save();
        }
    }

    private function consistentJitterFromString(string $str, int $offset = 0): float
    {
        $hash = 0;
        for ($i = 0; $i < strlen($str); $i++) {
            $hash = ord($str[$i]) + (($hash << 5) - $hash);
        }
        $x = sin($hash + $offset) * 10000;
        return ($x - floor($x)) / 500 - 0.001;
    }
}
