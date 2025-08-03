<?php

namespace Modules\SubscriptionModule\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'status', 'start_date', 'end_date'];

    protected static function newFactory()
    {
        return \Modules\SubscriptionModule\Database\factories\SubscriptionFactory::new();
    }
}
