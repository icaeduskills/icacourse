<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Coupon extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'coupons';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'code',
        'discount',
        'discount_type',
        'message',
        'number_of_use',
        'expire_date',
        'course_id',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
