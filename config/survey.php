<?php

return [
    'dataset_mode' => env('SURVEY_DATASET_MODE', 'operasional'),
    'aggregate_cache' => env('SURVEY_AGGREGATE_CACHE', true),
    'aggregate_cache_seconds' => 30,
    'board_cache_seconds' => 300,
    'board_lease_seconds' => 210,
    'rebuild_chunk' => 100,
];
