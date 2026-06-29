<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id', 'label', 'cep', 'street', 'number', 'complement', 'neighborhood', 'city', 'state', 'is_default'];
    protected $casts = ['is_default' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }

    public function getFullAddressAttribute(): string
    {
        $addr = "{$this->street}, {$this->number}";
        if ($this->complement) $addr .= " - {$this->complement}";
        $addr .= ", {$this->neighborhood}, {$this->city}/{$this->state}";
        return $addr;
    }
}
