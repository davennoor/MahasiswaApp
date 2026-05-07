<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Pembayaran extends Model
{
    public function datafakultas()
    {
        return $this->belongsTo(DataFakultas::class);
    }

    public function dataprogramstudi()
    {
        return $this->belongsTo(DataProgramStudi::class);
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
