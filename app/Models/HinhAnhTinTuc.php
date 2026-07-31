<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HinhAnhTinTuc extends Model
{
    protected $table = 'hinh_anh_tin_tuc';

    protected $fillable = ['tin_id', 'duongdan', 'ghi_chu'];

    public function tinTuc(): BelongsTo
    {
        return $this->belongsTo(TinTuc::class, 'tin_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->duongdan);
    }
}
