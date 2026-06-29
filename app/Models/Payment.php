<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'gateway', 'gateway_id',
        'amount', 'status', 'gateway_response', 'paid_at'
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'gateway_response' => 'array',
        'paid_at' => 'datetime',
    ];

    public static array $methods = [
        'pix' => 'PIX',
        'credit_card' => 'Cartão de Crédito',
        'debit_card' => 'Cartão de Débito',
        'boleto' => 'Boleto Bancário',
    ];

    public function order() { return $this->belongsTo(Order::class); }
}
