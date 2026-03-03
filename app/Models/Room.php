<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Room extends Model
{
    protected $fillable = [
        'photo',
        'name',
        'description',
        'price',
        'amenities',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'amenities' => 'array',
    ];

    // Получить URL фото
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return asset('img/room-placeholder.jpg');
    }

    // Форматированная цена
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, '.', ' ') . ' ₽';
    }

    // Получить удобства как массив (с защитой от строки)
    public function getAmenitiesArrayAttribute()
    {
        if (is_array($this->amenities)) {
            return $this->amenities;
        }

        if (is_string($this->amenities)) {
            $decoded = json_decode($this->amenities, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    // Удаление фото при удалении записи
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($room) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }
        });
    }
}
