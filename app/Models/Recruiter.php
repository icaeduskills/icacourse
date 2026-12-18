<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Recruiter extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'recruiters';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'featured_image',
        'name',
        'status',
        'created_at'
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
