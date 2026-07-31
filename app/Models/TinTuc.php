<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TinTuc extends Model
{
    use SoftDeletes;

    protected $table = 'tin_tucs';

    protected $fillable = [
        'tieude',
        'slug',
        'tomtat',
        'noidung',
        'ngaydang',
        'danhmuc_id',
        'hinhanh',
        'hinhanh_path',
        'trang_thai',
    ];

    protected $casts = [
        'ngaydang' => 'date',
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }

    public function hinhAnhs(): HasMany
    {
        return $this->hasMany(HinhAnhTinTuc::class, 'tin_id');
    }

    public function getThumbUrlAttribute(): string
    {
        // Kiểm tra ảnh trong thư mục public/images/news (nơi script tải ảnh về)
        if ($this->hinhanh_path && file_exists(public_path('images/news/' . $this->hinhanh_path))) {
            return asset('images/news/' . $this->hinhanh_path);
        }
        // Kiểm tra storage (nơi upload từ admin)
        if ($this->hinhanh_path && \Illuminate\Support\Facades\Storage::disk('public')->exists('news/' . $this->hinhanh_path)) {
            return asset('storage/news/' . $this->hinhanh_path);
        }
        if ($this->hinhanh_path) {
            return asset('storage/' . $this->hinhanh_path);
        }
        if ($this->hinhanh) {
            return asset('images/news/' . $this->hinhanh);
        }
        return asset('images/news/no-image.jpg');
    }
}
