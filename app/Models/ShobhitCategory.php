<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ShobhitCategory extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'shobhit_categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'title',
        'slug',
        'description',
        'excerpt',
        'banner_image',
        'featured_image',
        'enable_otp',
        'meta_name',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status'
    ];
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}