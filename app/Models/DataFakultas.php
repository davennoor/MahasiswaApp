<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class DataFakultas extends Model
{
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }

    public function ddtaprogramstudi()
    {
        return $this->belongsTo(DataProgramStudi::class);
    }
}
