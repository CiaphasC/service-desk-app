<?php

namespace App\Models;

use App\Enums\ServicePriority;
use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $table = 'catalogo_servicios_servicios';

    protected $fillable = [
        'code',
        'name',
        'slug',
        'description',
        'category_id',
        'subcategory_id',
        'sla_id',
        'priority',
        'status',
        'keywords',
        'metadata',
        'published_at',
        'created_by_id',
        'updated_by_id',
    ];

    protected $casts = [
        'priority' => ServicePriority::class,
        'status' => ServiceStatus::class,
        'metadata' => 'array',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Service $service): void {
            $service->slug ??= Str::slug($service->name . '-' . Str::random(6));
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function sla(): BelongsTo
    {
        return $this->belongsTo(SlaLevel::class, 'sla_id');
    }

    public function templates(): HasMany
    {
        return $this->hasMany(ServiceTemplate::class, 'service_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'service_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }
}
