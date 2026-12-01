<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpComparison extends Model
{
    protected $fillable = ['kriteria_row_id', 'kriteria_col_id', 'nilai'];
}