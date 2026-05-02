<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriptions extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'usersubscriptions';

    Protected $fillable = [
        'id',
        'userId',
        'streamAppId',
        'activeAccount',
        'activeAccountActiveDate',
        'activeSubscription',
        'activeSubscriptionActiveDate',
        'updated_at',
        'created_at'
    ];
}
