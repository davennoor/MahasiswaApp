<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class DataProgramStudi extends Model
{
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class);
    }

    public function datafakultas()
    {
        return $this->hasMany(DataFakultas::class);
    }
}
