<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class BbaLoanApplication extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'bba_loan_applications';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'uuid',
        'profile_id',
        'full_name',
        'email',
        'mobile',
        'date_of_birth',
        'adhar_number',
        'pan_number',
        'address',
        'guardian_name',
        'guardian_mobile',
        'guardian_adhar_number',
        'guardian_pan_number',
        'bank_passbook',
        'loan_scheme',
        'amount',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
