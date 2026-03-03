<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    protected $fillable = [
        'photo',
        'name',
        'description',
        'price',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    //_scope для активных услуг
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    // Получить URL фото
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return asset('img/service-placeholder.jpg');
    }

    // Форматированная цена
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, '.', ' ') . ' ₽';
    }

    // Удаление фото при удалении записи
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($service) {
            if ($service->photo) {
                Storage::disk('public')->delete($service->photo);
            }
        });
    }
    public function applications()
    {
        return $this->belongsToMany(Application::class, 'application_services')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
