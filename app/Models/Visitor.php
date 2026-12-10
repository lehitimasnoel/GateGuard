<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Visitor extends Model
{
    protected $fillable = [
        'reference_code',
        'full_name',
        'email',
        'phone',
        'organization',
        'purpose',
        'person_to_visit',
        'visit_date',
        'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function passes(): HasMany
    {
        return $this->hasMany(VisitorPass::class);
    }

    public function privacyConsent(): HasOne
    {
        return $this->hasOne(PrivacyConsent::class);
    }
}
