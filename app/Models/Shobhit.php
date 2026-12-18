<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Shobhit extends Model
{
    //
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'shobhits';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'category',
        'name',
        'slug',
        'excerpt',
        'description',
        'banner_image',
        'featured_image',
        'views',
        'title',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'canonical',
        'status',
        'created_at',
    ];
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}