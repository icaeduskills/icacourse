<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webinar extends Model
{
    //
    use HasFactory;
    protected $table = 'webinars';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','full_name','mobile_number','email_address','state_id','city','pincode','lead_type','utm_source','utm_campaign','utm_device','utm_adgroup','utm_content','utm_adset','ref_code','source_url','amount','order_id','payment_id','payment_mode','gateway_response','status','created_at',
    ];
}
