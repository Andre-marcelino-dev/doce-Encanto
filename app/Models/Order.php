<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'user_id', 'address_id', 'status', 'delivery_type',
        'subtotal', 'delivery_fee', 'discount', 'total',
        'delivery_date', 'delivery_time', 'notes',
        'confirmed_at', 'produced_at', 'delivered_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'delivery_date' => 'date',
        'confirmed_at' => 'datetime',
        'produced_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public static array $statuses = [
        'pending' => ['label' => 'Pendente', 'color' => 'yellow'],
        'confirmed' => ['label' => 'Confirmado', 'color' => 'blue'],
        'in_production' => ['label' => 'Em Produção', 'color' => 'orange'],
        'ready' => ['label' => 'Pronto', 'color' => 'purple'],
        'out_for_delivery' => ['label' => 'Em Entrega', 'color' => 'indigo'],
        'delivered' => ['label' => 'Entregue', 'color' => 'green'],
        'cancelled' => ['label' => 'Cancelado', 'color' => 'red'],
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->code = 'DE' . date('Ymd') . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statuses[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::$statuses[$this->status]['color'] ?? 'gray';
    }
}
