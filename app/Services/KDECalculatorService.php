<?php

namespace App\Services;

use App\Models\TbcData;
use Illuminate\Support\Facades\File;

class KDECalculatorService
{
    public function hitung()
    {
        $koord = json_decode(File::get(public_path('js/DataKoordinat.json')), true);
        $dataSemua = TbcData::whereYear('Tgl_Diagnosis', 2024)->get();

        $points = [];
        foreach ($dataSemua as $data) {
            $kec = trim($data->Kecamatan);
            $kel = trim($data->Kelurahan);
            if (isset($koord[$kec][$kel])) {
                $points[] = [
                    (float)$data->Jittered_Latitude,
                    (float)$data->Jittered_Longitude
                ];
            }
        }

        $bandwidth = 0.01;
        $n = count($points);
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
}
