<?php

namespace App\Models\TagihanSiswa;

use App\Models\Master\Siswa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagihanSiswa extends Model
{
    use HasFactory;

    protected $table = 'tagihan_siswa';

    protected $guarded = ['id', 'nomor_tagihan', 'flag'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function rincian()
    {
        return $this->hasMany(TagihanSiswaRinci::class);
    }
}
