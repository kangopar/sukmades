<?php

return [
    'dataset_mode' => env('SURVEY_DATASET_MODE', 'operasional'),
    'aggregate_cache' => env('SURVEY_AGGREGATE_CACHE', true),
    'aggregate_cache_seconds' => 30,
    'board_cache_seconds' => 300,
    'board_lease_seconds' => 210,
    // Di atas batas ini papan masuk antrean reports. Di bawahnya angka disusun pada permintaan yang sama.
    'board_inline_limit' => 500000,
    'rebuild_chunk' => 100,
];
