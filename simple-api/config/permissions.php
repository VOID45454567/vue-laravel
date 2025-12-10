<?php

return [
    'roles' => [
        'admin' => [
            'user:get',
            'user:create',
            'user:add_to_shift',
            'role:create',
            'order:get_for_shift',
            'work_shift:create',
            'work_shift:open',
            'work_shift:close',
        ],
        'waiter' => [
            'order:create',
            'order:get_one',
            'order:all_for_shift',
            'order:change_status',
        ],
        'baker' => [
            'order:current_active_orders_in_shift',
            'order:change_status',
        ],
    ],

    'permission_groups' => [
        'order_management' => [
            'order:create',
            'order:get_one',
            'order:all_for_shift',
            'order:change_status',
        ],
        'user_management' => [
            'user:get',
            'user:create',
            'user:add_to_shift',
        ],
    ],
];