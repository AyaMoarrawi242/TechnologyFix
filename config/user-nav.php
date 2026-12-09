<?php

return [
    [
        'title'  => 'website.nav.dashboard',
        'icon'   => 'fa-solid fa-gauge',
        'route'  => 'user.dashboard',
        'active' => 'user.dashboard',
    ],

    [
        'title'  => 'website.nav.workshop',
        'icon'   => 'fa-solid fa-screwdriver-wrench',
        'route'  => 'user.repair-orders.index',
        'active' => ['user.customers.*', 'user.devices.*', 'user.repair-orders.*'],
        'ability' => ['customers.view', 'devices.view', 'repair-orders.view'],
        'children' => [
            [
                'title'   => 'website.nav.customers',
                'route'   => 'user.customers.index',
                'active'  => 'user.customers.*',
                'ability' => 'customers.view',
            ],
            [
                'title'   => 'website.nav.devices',
                'route'   => 'user.devices.index',
                'active'  => 'user.devices.*',
                'ability' => 'devices.view',
            ],
            [
                'title'   => 'website.nav.repair_orders',
                'route'   => 'user.repair-orders.index',
                'active'  => 'user.repair-orders.*',
                'ability' => 'repair-orders.view',
            ],
        ],
    ],

    // Inventory / Finance ops
    [
        'title'  => 'website.nav.inventory',
        'icon'   => 'fa-solid fa-warehouse',
        'active' => ['user.spare-parts.*', 'user.invoices.*'],
        'ability' => ['spare-parts.view', 'invoices.view'],
        'children' => [
            [
                'title'   => 'website.nav.spare_parts',
                'route'   => 'user.spare-parts.index',
                'active'  => 'user.spare-parts.*',
                'ability' => 'spare-parts.view',
            ],
            [
                'title'   => 'website.nav.invoices',
                'route'   => 'user.invoices.index',
                'active'  => 'user.invoices.*',
                'ability' => 'invoices.view',
            ],
        ],
    ],
    // Store
    [
        'title'  => 'website.nav.store',
        'icon'   => 'fa-solid fa-store',
        'active' => ['user.categories.*', 'user.products.*'],
        'ability' => ['categories.view', 'products.view'],
        'children' => [
            [
                'title'   => 'website.nav.categories',
                'route'   => 'user.categories.index',
                'active'  => 'user.categories.*',
                'ability' => 'categories.view',
            ],
            [
                'title'   => 'website.nav.products',
                'route'   => 'user.products.index',
                'active'  => 'user.products.*',
                'ability' => 'products.view',
            ],
        ],
    ],

    //HR
    [
        'title'   => 'website.nav.hr',
        'icon'    => 'fa-solid fa-user-tie',
        'active'  => 'user.hr.*',
        'ability' => [
            'hr.departments.view',
            'hr.employees.view',
            'hr.leave-requests.view',
            'hr.bonuses.view',
            'hr.deducations.view',
            'hr.payrolls.view',
        ],

        'children' => [
            [
                'title'   => 'website.nav.departments',
                'route'   => 'user.hr.departments.index',
                'active'  => 'user.hr.departments.*',
                'ability' => 'hr.departments.view',
            ],
            [
                'title'   => 'website.nav.employees',
                'route'   => 'user.hr.employees.index',
                'active'  => 'user.hr.employees.*',
                'ability' => 'hr.employees.view',
            ],
            [
                'title'   => 'website.nav.leave_requests',
                'route'   => 'user.hr.leave-requests.index',
                'active'  => 'user.hr.leave-requests.*',
                'ability' => 'hr.leave-requests.view',
            ],
            [
                'title'   => 'website.nav.bonuses',
                'route'   => 'user.hr.bonuses.index',
                'active'  => 'user.hr.bonuses.*',
                'ability' => 'hr.bonuses.view',
            ],
            [
                'title'   => 'website.nav.deducations',
                'route'   => 'user.hr.deducations.index',
                'active'  => 'user.hr.deducations.*',
                'ability' => 'hr.deducations.view',
            ],
            [
                'title'   => 'website.nav.payrolls',
                'route'   => 'user.hr.payrolls.index',
                'active'  => 'user.hr.payrolls.*',
                'ability' => 'hr.payrolls.view',
            ],
        ],
    ],
    //profile
    [
        'title'  => 'website.nav.profile',
        'icon'   => 'fa-solid fa-circle-user',
        'route'  => 'user.profile.edit',
        'active' => 'user.profile.*',
    ],
];
