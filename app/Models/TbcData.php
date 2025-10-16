<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TbcData extends Model
{
    use HasFactory;

    protected $table = 'data_pasientb';
    protected $primaryKey = 'No';

    protected $fillable = [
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
    public $timestamps = false;
}
