<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Abilities catalog (code => label)
    |--------------------------------------------------------------------------
    */
    'abilities' => [
        'roles.view' => 'View Roles',
        'roles.create' => 'Create Roles',
        'roles.update' => 'Update Roles',
        'roles.delete' => 'Delete Roles',

        // Customers
        'customers.view' => 'View Customers',
        'customers.create' => 'Create Customers',
        'customers.update' => 'Update Customers',
        'customers.delete' => 'Delete Customers',

        // Devices
        'devices.view' => 'View Devices',
        'devices.create' => 'Create Devices',
        'devices.update' => 'Update Devices',
        'devices.delete' => 'Delete Devices',

        // Repair orders
        'repair-orders.view' => 'View Repair Orders',
        'repair-orders.create' => 'Create Repair Orders',
        'repair-orders.update' => 'Update Repair Orders',
        'repair-orders.delete' => 'Delete Repair Orders',

        // Spare parts
        'spare-parts.view' => 'View Spare Parts',
        'spare-parts.create' => 'Create Spare Parts',
        'spare-parts.update' => 'Update Spare Parts',
        'spare-parts.delete' => 'Delete Spare Parts',

        // Invoices
        'invoices.view' => 'View Invoices',
        'invoices.create' => 'Create Invoices',
        'invoices.update' => 'Update Invoices',
        'invoices.delete' => 'Delete Invoices',

        // Categories
        'categories.view' => 'View Categories',
        'categories.create' => 'Create Categories',
        'categories.update' => 'Update Categories',
        'categories.delete' => 'Delete Categories',

        // Products
        'products.view' => 'View Products',
        'products.create' => 'Create Products',
        'products.update' => 'Update Products',
        'products.delete' => 'Delete Products',

        // HR
        'hr.departments.view' => 'View Departments',
        'hr.departments.create' => 'Create Departments',
        'hr.departments.update' => 'Update Departments',
        'hr.departments.delete' => 'Delete Departments',

        'hr.employees.view' => 'View Employees',
        'hr.employees.create' => 'Create Employees',
        'hr.employees.update' => 'Update Employees',
        'hr.employees.delete' => 'Delete Employees',

        'hr.leave-requests.view' => 'View Leave Requests',
        'hr.leave-requests.create' => 'Create Leave Requests',
        'hr.leave-requests.update' => 'Update Leave Requests',
        'hr.leave-requests.delete' => 'Delete Leave Requests',

        'hr.bonuses.view' => 'View Bonuses',
        'hr.bonuses.create' => 'Create Bonuses',
        'hr.bonuses.update' => 'Update Bonuses',
        'hr.bonuses.delete' => 'Delete Bonuses',

        'hr.deducations.view' => 'View Deducations',
        'hr.deducations.create' => 'Create Deducations',
        'hr.deducations.update' => 'Update Deducations',
        'hr.deducations.delete' => 'Delete Deducations',

        'hr.payrolls.view' => 'View Payrolls',
        'hr.payrolls.create' => 'Create Payrolls',
        'hr.payrolls.update' => 'Update Payrolls',
        'hr.payrolls.delete' => 'Delete Payrolls',
    ],

    /*
    |--------------------------------------------------------------------------
    | Super-admin column on the user model (null = disabled)
    |--------------------------------------------------------------------------
    */
    'super_admin_column' => 'super_admin',

    'models' => [
        'role' => Melbedran\RolePermession\Models\Role::class,
        'role_ability' => Melbedran\RolePermession\Models\RoleAbility::class,
    ],

    'tables' => [
        'roles' => 'roles',
        'role_abilities' => 'role_abilities',
        'role_user' => 'role_user',
    ],

    'morph' => 'authorizable',

    'register_gates' => true,

    /*
    |--------------------------------------------------------------------------
    | Load package migrations automatically
    |--------------------------------------------------------------------------
    */
    'load_migrations' => true,

    'blade' => [
        'enabled' => true,
        'can' => 'canAbility',
        'cannot' => 'cannotAbility',
        'canAny' => 'canAnyAbility',
        'canAll' => 'canAllAbility',
    ],

    /*
    |--------------------------------------------------------------------------
    | Built-in admin UI (Blade)
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'enabled' => true,
        'prefix' => 'admin/roles',
        // Admin panel manages roles; staff login uses web + HasRoles abilities.
        'middleware' => ['web', 'auth:admin'],
        'route_name_prefix' => 'role-permession.',
    ],

];
