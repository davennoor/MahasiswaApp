<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Laporan extends Model
{
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }
}
