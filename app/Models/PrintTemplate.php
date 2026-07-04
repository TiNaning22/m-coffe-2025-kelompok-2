<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PrintTemplate extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'company_name',
        'outlet_id',
        'company_slogan',
        'footer_message',
        'logo'
    ];

    protected $appends = ['logo_url']; 

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('uploads/' . $this->logo) : null;
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
}
