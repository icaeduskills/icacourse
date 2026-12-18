<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Order extends Model
{
    //
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'orders';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'order_id',
        'profile_id',
        'coupon',
        'amount',
        'discount',
        'coupon_discount',
        'student_code',
        'money_receipt',
        'payment_gateway',
        'payment_id',
        'payment_mode',
        'status',
        'erp_status',
        'erp_response',
        'gateway_response',
        'mail_status',
        'source',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
