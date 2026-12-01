<?php

namespace App\Models;

use App\Enums\WarehouseType;
use Database\Factories\WarehouseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    /** @use HasFactory<WarehouseFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'branch_id',
        'name',
        'code',
        'type',
        'is_sellable',
        'is_online',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => WarehouseType::class,
            'is_sellable' => 'boolean',
            'is_online' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @param  Builder<Warehouse>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<Warehouse>  $query
     */
    public function scopeSellable(Builder $query): void
    {
        $query->where('is_sellable', true);
    }

    /**
     * @param  Builder<Warehouse>  $query
     */
    public function scopeOnline(Builder $query): void
    {
        $query->where('is_online', true);
    }

    /**
     * @param  Builder<Warehouse>  $query
     */
    public function scopeCentral(Builder $query): void
    {
        $query->whereNull('branch_id');
    }

    /**
     * @param  Builder<Warehouse>  $query
     */
    public function scopeDamaged(Builder $query): void
    {
        $query->where('type', WarehouseType::Damaged);
    }

    public function isCentral(): bool
    {
        return $this->branch_id === null;
    }
}
