<?php

return [
    'raw_days' => (int) env('ANALYTICS_RAW_DAYS', 30),
    'aggregate_months' => (int) env('ANALYTICS_AGGREGATE_MONTHS', 13),
    'rate_per_minute' => (int) env('ANALYTICS_RATE_PER_MINUTE', 60),
    'session_idle_minutes' => 30,
    'browser_days' => 400,
];
