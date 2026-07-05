<?php

namespace App\Models;

use App\Enums\CompanyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;

    protected $table = 'companies';

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'website',
        'logo',
        'ice',
        'if',
        'rc',
        'patente',
        'cnie',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'type' => CompanyType::class,
        ];
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'company_id');
    }

    public function deponses(): HasMany
    {
        return $this->hasMany(Deponse::class, 'company_id');
    }
}
