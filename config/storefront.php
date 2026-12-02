<?php

$environment = env('APP_ENV', 'production');

return [
    'cash_on_delivery' => (bool) env('STOREFRONT_COD_ENABLED', true),
    'seed_demo_catalog' => (bool) env(
        'STOREFRONT_SEED_DEMO_CATALOG',
        in_array($environment, ['local', 'testing'], true),
    ),
];
