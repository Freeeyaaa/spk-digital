<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wo extends Model
{
    protected $fillable = ['nama_surat', 'detail', 'status', 'divisi', 'nama_cashier', 'nama_operator', 'mesin', 'nama_finishing'];
}
