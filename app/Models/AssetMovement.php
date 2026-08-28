<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMovement extends Model
{
    protected $fillable = ['asset_id', 'user_id', 'from_employee_id', 'to_employee_id', 'from_department_id', 'to_department_id', 'type', 'quantity', 'notes', 'moved_at'];
    protected function casts(): array { return ['moved_at' => 'datetime']; }
    public function asset(): BelongsTo { return $this->belongsTo(Asset::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function fromEmployee(): BelongsTo { return $this->belongsTo(Employee::class, 'from_employee_id'); }
    public function toEmployee(): BelongsTo { return $this->belongsTo(Employee::class, 'to_employee_id'); }
}
