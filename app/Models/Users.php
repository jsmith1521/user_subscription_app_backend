<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    use HasFactory;

    Protected $fillable = [
        'firstName',
        'middleName',
        'lastName',
        'dob',
        'gender',
        'email',
        'email_verified_at',
        'password',
        'updated_at',
        'created_at',
    ];
}
