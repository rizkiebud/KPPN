<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
    protected $table = 'company_info';

    protected $fillable = [
        'company_name',
        'about',
        'vision',
        'mission',
        'history',
        'email',
        'phone',
        'fax',
        'address',
        'logo',
        'favicon',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'youtube',
        'map_embed',
        'whatsapp',
        'footer_text'
    ];
}
