<?php

$permissions = [
    [
        'key'   => 'bagisto',
        'name'  => 'bagisto::app.components.layouts.sidebar.bagisto',
        'route' => 'admin.bagisto.credentials.index',
        'sort'  => 11,
    ], [
        'key'   => 'bagisto.credentials',
        'name'  => 'bagisto::app.components.layouts.sidebar.credentials',
        'route' => 'admin.bagisto.credentials.index',
        'sort'  => 1,
    ], [
        'key'   => 'bagisto.credentials.store',
        'name'  => 'bagisto::app.bagisto.acl.credential.create',
        'route' => 'admin.bagisto.credentials.store',
        'sort'  => 1,
    ], [
        'key'   => 'bagisto.credentials.edit',
        'name'  => 'bagisto::app.bagisto.acl.credential.edit',
        'route' => 'admin.bagisto.credentials.edit',
        'sort'  => 2,
    ], [
        'key'   => 'bagisto.credentials.destroy',
        'name'  => 'bagisto::app.bagisto.acl.credential.delete',
        'route' => 'admin.bagisto.credentials.destroy',
        'sort'  => 3,
    ], [
        'key'   => 'bagisto.credentials.attribute_mapping',
        'name'  => 'bagisto::app.components.layouts.sidebar.attributes-mapping',
        'route' => 'admin.bagisto.credentials.attribute_mapping',
        'sort'  => 4,
    ], [
        'key'   => 'bagisto.credentials.category_mapping',
        'name'  => 'bagisto::app.components.layouts.sidebar.category-fields-mapping',
        'route' => 'admin.bagisto.credentials.category_mapping',
        'sort'  => 5,
    ],
];

$additionalRoutes = [
    'bagisto.credentials.edit'              => ['admin.bagisto.credentials.update'],
    'bagisto.credentials.attribute_mapping' => [
        'admin.bagisto.credentials.attribute_mapping.store',
        'admin.bagisto.credentials.attribute_mapping.add',
        'admin.bagisto.credentials.attribute_mapping.remove',
        'admin.bagisto.attributes.fetch',
    ],
    'bagisto.credentials.category_mapping' => ['admin.bagisto.credentials.category_mapping.store'],
];

$routes = [];

foreach ($permissions as $permission) {
    foreach ($additionalRoutes[$permission['key']] ?? [] as $route) {
        $routes[] = ['route' => $route] + $permission;
    }
}

return [
    ...$routes,
    ...$permissions,
    ...array_map(static fn (string $route): array => [
        'key'   => 'data_transfer.export',
        'name'  => 'admin::app.acl.exports',
        'route' => $route,
        'sort'  => 3,
    ], [
        'bagisto.credential.fetch-all',
        'bagisto.channel.fetch-all',
        'bagisto.currency.fetch-all',
        'bagisto.locale.fetch-all',
        'bagisto.category.tree',
        'bagisto.family.fetch-all',
        'bagisto.type.fetch-all',
    ]),
    [
        'key'   => 'data_transfer.job_tracker',
        'name'  => 'admin::app.acl.tracker',
        'route' => 'admin.bagisto.job_track.skipped_items',
        'sort'  => 1,
    ],
];
