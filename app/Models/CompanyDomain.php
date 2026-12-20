<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyDomain extends Model
{
    protected $table = 'tenant_domains';

    protected $fillable = ['tenant_id', 'domain'];

    public function company()
    {
        return $this->belongsTo(Company::class, 'tenant_id');
    }
}
