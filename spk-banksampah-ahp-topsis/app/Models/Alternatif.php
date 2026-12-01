<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $fillable = [
        'kode', 'provinsi', 'kab_kota', 'status_imputasi',
        'c1_timbulan', 'c2_belum_terkelola', 'c3_bsu', 'c4_bsi', 'c5_rips'
    ];
}