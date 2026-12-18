<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;
use App\Trait\LogsActivity;


class Course extends Model
{
    use HasFactory, SoftDeletes, HasUuids, HasCustomFields, LogsActivity;
    protected $table = 'courses';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'type_id',
        'tags',
        'subjects',
        'slug',
        'banner_image',
        'featured_image',
        'course_video_title',
        'course_video_link',
        'course_video_image',
        'description',
        'excerpt',
        'duration',
        'no_of_module',
        'criteria',
        'feature',
        'highlights',
        'certification',
        'eligibility',
        'number_of_enrolled',
        'number_of_rating',
        'rating_ratio',
        'erp_course_id',
        'optional_course',
        'display_price',
        'price',
        'faqs',
        'blog',
        'enable_otp',
        'title',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at',
    ];

    public function category()
    {
        return $this->belongsTo(CourseType::class, 'type_id');
    }

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
