<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Bank-2 stakeholder demo mode
    |--------------------------------------------------------------------------
    |
    | Disabled by default. Demo screens activate only when this flag is true
    | and the resolved tenant matches tenant_id.
    |
    */
    'enabled' => filter_var(env('DEMO_ENABLED', false), FILTER_VALIDATE_BOOLEAN),

    'tenant_id' => 'bank-2',

    'state_version' => 2,

    'presenter' => [
        'name' => 'Bank-2 Demo Presenter',
        'email' => 'presenter@bank-2.test',
        'password' => 'Bank2Demo!2026',
    ],

    'sample_pdf' => 'illustrative-demo-report.pdf',
];
