<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'name','member_code', 'phone', 'email', 'address', 'gender'];
    
    public function orders() {
        return $this->hasMany(Order::class);
    }
}

