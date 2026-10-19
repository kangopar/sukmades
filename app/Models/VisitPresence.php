<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $wib_date
 * @property string $kind
 * @property string $marker_hash
 * @property int $territory_id
 * @property string $route_key
 */
class VisitPresence extends Model
{
    protected $table = 'visit_presence';

    protected $fillable = [
        'wib_date',
        'kind',
        'marker_hash',
        'territory_id',
        'route_key',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wib_date' => 'date',
            'territory_id' => 'integer',
        ];
    }
}
