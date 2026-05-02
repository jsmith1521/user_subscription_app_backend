<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Addresses extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'useraddresses';

    Protected $fillable = [
        'id',
        'userId',
        'streetAddress',
        'streetAddress2',
        'city',
        'state',
        'zipcode',
        'updated_at',
        'created_at'
    ];
}
