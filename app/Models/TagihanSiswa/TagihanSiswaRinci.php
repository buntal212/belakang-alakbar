<?php

namespace App\Models\TagihanSiswa;

use App\Models\Master\JenisPendapatan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagihanSiswaRinci extends Model
{
    use HasFactory;

    protected $table = 'tagihan_siswa_rinci';

    protected $guarded = ['id'];

    public function jenisPendapatan()
    {
        return $this->belongsTo(JenisPendapatan::class, 'jenispendapatan', 'id');
    }
}
