<?php

return [
    'aggregate_cache' => env('SURVEY_AGGREGATE_CACHE', true),
    'aggregate_cache_seconds' => 30,
    'rebuild_chunk' => 100,
];
