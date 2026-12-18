<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;

class Tag extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasCustomFields;
    protected $table = 'tags';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'excerpt',
        'description',
        'banner_image',
        'featured_image',
        'enable_otp',
        'title',
        'faqs',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
