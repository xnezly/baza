<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'name',
        'age',
        'number',
        'count',
        'check_in',
        'check_out',
        'comment',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    // Связи
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // ✅ Связь с услугами
    // app/Models/Application.php

    /**
     * Связь с услугами
     */
    public function services()
    {
        return $this->belongsToMany(Service::class, 'application_services')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Подсчёт общей стоимости услуг
     */
    public function getServicesTotalAttribute()
    {
        if (!$this->services || $this->services->count() === 0) {
            return 0;
        }

        $total = 0;
        foreach ($this->services as $service) {
            $total += $service->price * $service->pivot->quantity;
        }
        return $total;
    }

    /**
     * Статус для отображения
     */
    public function getStatusLabelAttribute()
    {
        return [
            'pending' => 'На рассмотрении',
            'confirmed' => 'Подтверждено',
            'cancelled' => 'Отменено',
        ][$this->status] ?? $this->status;
    }

    /**
     * Цвет статуса
     */
    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger',
        ][$this->status] ?? 'secondary';
    }
}
