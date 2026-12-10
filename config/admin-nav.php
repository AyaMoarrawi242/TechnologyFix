<?php

return [
    [
        'title'  => 'website.nav.dashboard',
        'icon'   => 'fa-solid fa-gauge',
        'route'  => 'admin.dashboard',
        'active' => 'admin.dashboard',
    ],
    // Workshop
    [
        'title'  => 'website.nav.workshop',
        'icon'   => 'fa-solid fa-screwdriver-wrench',
        'active' => ['admin.customers.*', 'admin.devices.*', 'admin.repair-orders.*'],
        'ability' => ['customers.view', 'devices.view', 'repair-orders.view'],
        'children' => [
            [
                'title'   => 'website.nav.customers',
                'route'   => 'admin.customers.index',
                'active'  => 'admin.customers.*',
                'ability' => 'customers.view',
            ],
            [
                'title'   => 'website.nav.devices',
                'route'   => 'admin.devices.index',
                'active'  => 'admin.devices.*',
                'ability' => 'devices.view',
            ],
            [
                'title'   => 'website.nav.repair_orders',
                'route'   => 'admin.repair-orders.index',
                'active'  => 'admin.repair-orders.*',
                'ability' => 'repair-orders.view',
            ],
        ],
    ],
    // Inventory / Finance ops
    [
        'title' => 'website.nav.inventory',
        'icon'  => 'fa-solid fa-warehouse',
        'active' => ['admin.spare-parts.*', 'admin.invoices.*'],
        'ability' => ['spare-parts.view', 'invoices.view'],
        'children' => [
            [
                'title'   => 'website.nav.spare_parts',
                'route'   => 'admin.spare-parts.index',
                'active'  => 'admin.spare-parts.*',
                'ability' => 'spare-parts.view',
            ],
            [
                'title'   => 'website.nav.invoices',
                'route'   => 'admin.invoices.index',
                'active'  => 'admin.invoices.*',
                'ability' => 'invoices.view',
            ]
        ],
    ],
    // Store
    [
        'title'  => 'website.nav.store',
        'icon'   => 'fa-solid fa-store',
        'active' => ['admin.categories.*', 'admin.products.*'],
        'ability' => ['categories.view', 'products.view'],
        'children' => [
            [
                'title'   => 'website.nav.categories',
                'route'   => 'admin.categories.index',
                'active'  => 'admin.categories.*',
                'ability' => 'categories.view',
            ],
            [
                'title'   => 'website.nav.products',
                'route'   => 'admin.products.index',
                'active'  => 'admin.products.*',
                'ability' => 'products.view',
            ],
        ],
    ],
    //HR
    [
        'title'   => 'website.nav.hr',
        'icon'    => 'fa-solid fa-user-tie',
        'active'  => 'admin.hr.*',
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
                'route'   => 'admin.hr.departments.index',
                'active'  => 'admin.hr.departments.*',
                'ability' => 'hr.departments.view',
            ],
            [
                'title'   => 'website.nav.employees',
                'route'   => 'admin.hr.employees.index',
                'active'  => 'admin.hr.employees.*',
                'ability' => 'hr.employees.view',
            ],
            [
                'title'   => 'website.nav.leave_requests',
                'route'   => 'admin.hr.leave-requests.index',
                'active'  => 'admin.hr.leave-requests.*',
                'ability' => 'hr.leave-requests.view',
            ],
            [
                'title'   => 'website.nav.bonuses',
                'route'   => 'admin.hr.bonuses.index',
                'active'  => 'admin.hr.bonuses.*',
                'ability' => 'hr.bonuses.view',
            ],
            [
                'title'   => 'website.nav.deducations',
                'route'   => 'admin.hr.deducations.index',
                'active'  => 'admin.hr.deducations.*',
                'ability' => 'hr.deducations.view',
            ],
            [
                'title'   => 'website.nav.payrolls',
                'route'   => 'admin.hr.payrolls.index',
                'active'  => 'admin.hr.payrolls.*',
                'ability' => 'hr.payrolls.view',
            ],
        ],
    ],
    //roles
    [
        'title'   => 'website.nav.roles',
        'icon'    => 'fa-solid fa-user-shield',
        'route'   => 'role-permession.roles.index',
        'active'  => 'role-permession.*',
        'ability' => 'roles.view',
    ],
    //profile
    [
        'title'  => 'website.nav.profile',
        'icon'   => 'fa-solid fa-circle-user',
        'route'  => 'admin.profile.edit',
        'active' => 'admin.profile.*',
    ],
];
