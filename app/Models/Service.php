<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';
    protected $primaryKey = 'service_id';

    protected $fillable = [
        'service_name',
        'description',
        'base_fee',
        'layout_price',
        'requires_layout',
        'layout_description',
    ];

    protected $casts = [
        'base_fee' => 'decimal:2',
        'layout_price' => 'decimal:2',
        'requires_layout' => 'boolean',
    ];



}


