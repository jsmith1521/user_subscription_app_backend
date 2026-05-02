<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StreamApps extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'streamapps';

    Protected $fillable = [
        'id',
        'name',
        'url',
        'isActive',
        'updated_at',
        'created_at'
    ];
}
