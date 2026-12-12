<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subunit extends Model
{
    use HasFactory;

    public const UPDATED_AT = 'updatefd_at';

    protected $table = 'subunit';

    protected $guarded = ['id', 'flag'];

    public function unitData()
    {
        return $this->belongsTo(Unit::class, 'unit', 'kode');
    }
}
