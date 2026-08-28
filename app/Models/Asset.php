<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    protected $fillable = ['category_id', 'department_id', 'location_id', 'employee_id', 'asset_tag', 'name', 'serial_number', 'tracking_type', 'quantity', 'available_quantity', 'unit_cost', 'status', 'description', 'received_at'];
    protected function casts(): array { return ['received_at' => 'date', 'unit_cost' => 'decimal:2']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function location(): BelongsTo { return $this->belongsTo(Location::class); }
    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
    public function movements(): HasMany { return $this->hasMany(AssetMovement::class); }
}
