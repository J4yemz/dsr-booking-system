<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'cottage_id',
    'blocked_date',
    'reason',
])]
class BlockedDate extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blocked_date' => 'date',
        ];
    }

    /**
     * Get the cottage associated with the blocked date, if any.
     */
    public function cottage(): BelongsTo
    {
        return $this->belongsTo(Cottage::class);
    }
}
