<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class OrderItem extends Model
{
    //
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'order_items';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'order_id',
        'course_id',
        'fee_id',
        'amount',
        'discount',
        'coupon_discount',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
