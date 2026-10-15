<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $territory_id
 * @property string $source
 * @property string $kind
 * @property string $source_code
 */
class TerritorySourceCode extends Model
{
    protected $fillable = ['territory_id', 'source', 'kind', 'source_code'];

    /**
     * @return BelongsTo<Territory, $this>
     */
    public function territory(): BelongsTo
    {
        return $this->belongsTo(Territory::class);
    }
}
