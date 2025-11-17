<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SlaLevel extends Model
{
    use HasFactory;

    protected $table = 'catalogo_servicios_sla_niveles';

    protected $fillable = [
        'name',
        'description',
        'first_response_minutes',
        'resolution_minutes',
        'pause_conditions',
        'active',
    ];

    protected $casts = [
        'first_response_minutes' => 'integer',
        'resolution_minutes' => 'integer',
        'active' => 'boolean',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'sla_id');
    }
}
