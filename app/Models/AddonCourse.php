<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AddonCourse extends Model
{
    //
    use HasFactory, SoftDeletes;
    protected $table = 'addon_courses';
    protected $primaryKey = 'id';

    protected $fillable = [
        'course_id',
        'addon_course',
        'offer_price',
        'selling_price',
        'status',
    ];

}
