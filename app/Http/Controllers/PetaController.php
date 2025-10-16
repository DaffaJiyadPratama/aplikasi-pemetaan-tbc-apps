<?php

namespace App\Http\Controllers;

use App\Models\TbcData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KDEExcelExport;
use Illuminate\Support\Facades\Log;

class PetaController extends Controller
{
    public function index()
    {
        $datatb = TbcData::whereYear('Tgl_Diagnosis', 2024)->get()->map(function ($item) {
            return [
                'ID_Unik'        => $item->ID_Unik,
                'kecamatan'      => trim($item->Kecamatan),
                'kelurahan'      => trim($item->Kelurahan),
                'umur'           => (int) $item->Umur,
                'Jenis_Kelamin'  => $item->Jenis_Kelamin,
                'Tgl_Diagnosis'  => $item->Tgl_Diagnosis,
                'Latitude'           => (float) $item->Latitude,
                'Longitude'          => (float) $item->Longitude,
                'Jittered_Latitude'  => (float) $item->Jittered_Latitude,
                'Jittered_Longitude' => (float) $item->Jittered_Longitude,
                'KDE'                => (float) $item->KDE,
            ];
        });

        return view('peta', compact('datatb'));
    }

    public function exportKDEExcel(Request $request)
    {
        $data = $request->input('data');

        if (!is_array($data) || empty($data)) {
            return response()->json(['error' => 'Data kosong atau format salah.'], 400);
        }

        // Buat array asosiatif yang pasti bisa di-render oleh blade
        $converted = array_map(function ($item) {
            return [
                'No' => $item['No'] ?? '',
                'ID_Unik' => $item['ID_Unik'] ?? '',
                'Umur' => $item['Umur'] ?? '',
                'Jenis_Kelamin' => $item['Jenis_Kelamin'] ?? '',
                'Kecamatan' => $item['Kecamatan'] ?? '',
                'Kelurahan' => $item['Kelurahan'] ?? '',
                'Tgl_Diagnosis' => $item['Tgl_Diagnosis'] ?? '',
                'Latitude' => $item['Latitude'] ?? '',
                'Longitude' => $item['Longitude'] ?? '',
                'Jittered_Latitude' => $item['Jittered_Latitude'] ?? '',
                'Jittered_Longitude' => $item['Jittered_Longitude'] ?? '',
                'KDE' => $item['KDE'] ?? ''
            ];
        }, $data);

        return Excel::download(new KDEExcelExport($converted), 'KDE_Filtered_Data.xlsx');
    }



    public function datatb(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'No');
        $order = $request->input('order', 'asc');
        $limit = $request->input('limit', 5);

        $validSorts = [
            'No',
            'ID_Unik',
            'Umur',
            'Jenis_Kelamin',
            'Kecamatan',
            'Kelurahan',
            'Tgl_Diagnosis',
            'Latitude',
            'Longitude',
            'Jittered_Latitude',
            'Jittered_Longitude',
            'KDE'
        ];
        if (!in_array($sort, $validSorts)) {
            $sort = 'No';
        }

        $query = TbcData::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ID_Unik', 'like', "%{$search}%")
                    ->orWhere('Umur', 'like', "%{$search}%")
                    ->orWhere('Jenis_Kelamin', 'like', "%{$search}%")
                    ->orWhere('Kecamatan', 'like', "%{$search}%")
                    ->orWhere('Kelurahan', 'like', "%{$search}%")
                    ->orWhere('Tgl_Diagnosis', 'like', "%{$search}%")
                    ->orWhere('Latitude', 'like', "%{$search}%")
                    ->orWhere('Longitude', 'like', "%{$search}%")
                    ->orWhere('Jittered_Latitude', 'like', "%{$search}%")
                    ->orWhere('Jittered_Longitude', 'like', "%{$search}%")
                    ->orWhere('KDE', 'like', "%{$search}%");
            });
        }

        $datatb = $query->orderBy($sort, $order)->paginate($limit);

        return view('datatb', compact('datatb'));
    }

    public function storetb(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ID_Unik' => 'required|unique:data_pasientb,ID_Unik',
            'Umur' => 'required',
            'Jenis_Kelamin' => 'required',
            'Kecamatan' => 'required',
            'Kelurahan' => 'required',
            'Tgl_Diagnosis' => 'required',
        ], [
            'ID_Unik.required' => 'ID Unik wajib diisi',
            'ID_Unik.unique' => 'ID Unik sudah digunakan. Gunakan nilai yang berbeda.',
            'Umur.required' => 'Umur wajib diisi',
            'Jenis_Kelamin.required' => 'Jenis Kelamin wajib diisi',
            'Kecamatan.required' => 'Kecamatan wajib diisi',
            'Kelurahan.required' => 'Kelurahan wajib diisi',
            'Tgl_Diagnosis.required' => 'TGL Diagnosis wajib diisi',
        ]);

        if ($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $datatb = new TbcData();
        $datatb->fill($request->only(['ID_Unik', 'Umur', 'Jenis_Kelamin', 'Kecamatan', 'Kelurahan', 'Tgl_Diagnosis']));

        $koord = json_decode(File::get(public_path('js/DataKoordinat.json')), true);
        $kec = trim($datatb->Kecamatan);
        $kel = trim($datatb->Kelurahan);

        if (isset($koord[$kec][$kel])) {
            $lat = (float)$koord[$kec][$kel]['Latitude'];
            $lng = (float)$koord[$kec][$kel]['Longitude'];
            $datatb->Latitude = $lat;
            $datatb->Longitude = $lng;
            $datatb->Jittered_Latitude = $lat + $this->consistentJitterFromString($datatb->ID_Unik, 0);
            $datatb->Jittered_Longitude = $lng + $this->consistentJitterFromString($datatb->ID_Unik, 1000);
        }

        $datatb->save();

        $this->hitungDanSimpanKDE();

        return redirect()->route('admin.datatb')->with('success', 'Data berhasil ditambahkan.');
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

    public function hitungDanSimpanKDE()
    {
        $koord = json_decode(File::get(public_path('js/DataKoordinat.json')), true);
        $dataSemua = TbcData::whereYear('Tgl_Diagnosis', 2024)->get();
        $points = [];

        foreach ($dataSemua as $index => $data) {
            $kec = trim($data->Kecamatan);
            $kel = trim($data->Kelurahan);

            if (isset($koord[$kec][$kel])) {
                $lat = (float)$koord[$kec][$kel]['Latitude'];
                $lng = (float)$koord[$kec][$kel]['Longitude'];
                $id = $data->ID_Unik ?? "{$kec}-{$kel}-{$data->Tgl_Diagnosis}-{$index}";
                $jLat = $lat + $this->consistentJitterFromString($id, 0);
                $jLng = $lng + $this->consistentJitterFromString($id, 1000);

                $data->Latitude = $lat;
                $data->Longitude = $lng;
                $data->Jittered_Latitude = $jLat;
                $data->Jittered_Longitude = $jLng;

                $points[] = [$jLat, $jLng];
            }
        }

        if (count($points) === 0) {
            Log::info("⚠️ Tidak ada titik yang diproses untuk KDE.");
            return;
        }

        $bandwidth = 0.01;
        $kdeValues = $this->computeKDE($points, $bandwidth);

        foreach ($dataSemua as $i => $data) {
            $data->KDE = $kdeValues[$i] ?? 0;
            $data->save();
        }

        Log::info("✅ KDE berhasil disimpan untuk " . count($dataSemua) . " data.");
    }


    private function computeKDE(array $points, float $bandwidth): array
    {
        $n = count($points);
        $results = [];

        foreach ($points as $i => [$xi, $yi]) {
            $sum = 0;
            foreach ($points as [$xj, $yj]) {
                $dist2 = pow($xi - $xj, 2) + pow($yi - $yj, 2);
                $sum += exp(-$dist2 / (2 * pow($bandwidth, 2)));
            }
            $results[$i] = $sum / ($n * 2 * pi() * pow($bandwidth, 2));
        }

        return $results;
    }

    public function createtb()
    {
        return view("createtb");
    }

    public function edittb(Request $request, $No)
    {
        $datatb = TbcData::find($No);
        return view("edittb", compact("datatb"));
    }

    public function updatetb(Request $request, $No)
    {
        $validator = Validator::make($request->all(), [
            'ID_Unik' => 'required|unique:data_pasientb,ID_Unik',
            'Umur' => 'required',
            'Jenis_Kelamin' => 'required',
            'Kecamatan' => 'required',
            'Kelurahan' => 'required',
            'Tgl_Diagnosis' => 'required',
        ], [
            'ID_Unik.required' => 'ID Unik wajib diisi',
            'ID_Unik.unique' => 'ID Unik sudah digunakan. Gunakan nilai yang berbeda.',
            'Umur.required' => 'Umur wajib diisi',
            'Jenis_Kelamin.required' => 'Jenis Kelamin wajib diisi',
            'Kecamatan.required' => 'Kecamatan wajib diisi',
            'Kelurahan.required' => 'Kelurahan wajib diisi',
            'Tgl_Diagnosis.required' => 'TGL Diagnosis wajib diisi',
        ]);
        if ($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $datatb['ID_Unik'] = $request->ID_Unik;
        $datatb['Umur'] = $request->Umur;
        $datatb['Jenis_Kelamin'] = $request->Jenis_Kelamin;
        $datatb['Kecamatan'] = $request->Kecamatan;
        $datatb['Kelurahan'] = $request->Kelurahan;
        $datatb['Tgl_Diagnosis'] = $request->Tgl_Diagnosis;


        TbcData::where('No', $No)->update($datatb);

        $datatb = TbcData::findOrFail($No);
        $datatb->fill($request->only(['ID_Unik', 'Umur', 'Jenis_Kelamin', 'Kecamatan', 'Kelurahan', 'Tgl_Diagnosis']));

        $koord = json_decode(File::get(public_path('js/DataKoordinat.json')), true);
        $kec = trim($datatb->Kecamatan);
        $kel = trim($datatb->Kelurahan);

        if (isset($koord[$kec][$kel])) {
            $lat = (float)$koord[$kec][$kel]['Latitude'];
            $lng = (float)$koord[$kec][$kel]['Longitude'];
            $datatb->Latitude = $lat;
            $datatb->Longitude = $lng;
            $datatb->Jittered_Latitude = $lat + $this->consistentJitterFromString($datatb->ID_Unik, 0);
            $datatb->Jittered_Longitude = $lng + $this->consistentJitterFromString($datatb->ID_Unik, 1000);
        }

        $datatb->save();
        $this->hitungDanSimpanKDE();

        return redirect()->route('admin.datatb')->with('success', 'Data berhasil diperbarui.');
    }

    public function deletetb(Request $request, $No)
    {
        $data = TbcData::findOrFail($No);
        $data->delete();
        $this->hitungDanSimpanKDE();

        return redirect()->route('admin.datatb')->with('success', 'Data berhasil dihapus.');
    }
}
