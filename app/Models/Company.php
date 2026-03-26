<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'legal_name',
        'identification_code',
        'brand_name',
        'legal_address',
        'phone',
        'api_token',
        'api_endpoint',
        'status',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'balance' => 'decimal:2',
        ];
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
