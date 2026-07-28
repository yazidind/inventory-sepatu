<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'external_id',
        'minio_object_url',
        'minio_object_key',
        'document_name',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
