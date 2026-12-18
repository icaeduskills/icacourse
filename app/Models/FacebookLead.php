<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacebookLead extends Model
{
    //
    protected $fillable = ['leadgen_id', 'form_id', 'name', 'email', 'phone', 'raw_data'];
}
