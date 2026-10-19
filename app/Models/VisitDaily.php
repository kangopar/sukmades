<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $wib_date
 * @property string $route_key
 * @property int $territory_id
 * @property int $pageviews
 */
class VisitDaily extends Model
{
    protected $table = 'visit_daily';

    protected $fillable = [
        'wib_date',
        'route_key',
        'territory_id',
        'pageviews',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wib_date' => 'date',
            'territory_id' => 'integer',
            'pageviews' => 'integer',
        ];
    }
}
