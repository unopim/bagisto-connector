<?php

use Webkul\Bagisto\Models\Credential;
use Webkul\User\Tests\Concerns\UserAssertions;

uses(UserAssertions::class);

it('binds connector endpoints to their owning permissions', function (string $permission, array $routes): void {
    foreach ($routes as $route) {
        expect(app('acl')->roles[$route] ?? null)->toBe($permission);
    }
})->with([
    ['bagisto.credentials.edit', ['admin.bagisto.credentials.update']],
    ['bagisto.credentials.attribute_mapping', [
        'admin.bagisto.credentials.attribute_mapping.store',
        'admin.bagisto.credentials.attribute_mapping.add',
        'admin.bagisto.credentials.attribute_mapping.remove',
        'admin.bagisto.attributes.fetch',
    ]],
    ['bagisto.credentials.category_mapping', ['admin.bagisto.credentials.category_mapping.store']],
    ['data_transfer.export', [
        'bagisto.credential.fetch-all',
        'bagisto.channel.fetch-all',
        'bagisto.currency.fetch-all',
        'bagisto.locale.fetch-all',
        'bagisto.category.tree',
        'bagisto.family.fetch-all',
        'bagisto.type.fetch-all',
    ]],
    ['data_transfer.job_tracker', ['admin.bagisto.job_track.skipped_items']],
]);

it('denies connector writes and lookups to a dashboard-only role', function (): void {
    $this->loginWithPermissions(permissions: ['dashboard']);

    $this->putJson(route('admin.bagisto.credentials.update', 1))->assertForbidden();
    $this->postJson(route('admin.bagisto.credentials.attribute_mapping.store', 1))->assertForbidden();
    $this->postJson(route('admin.bagisto.credentials.category_mapping.store', 1))->assertForbidden();
    $this->getJson(route('bagisto.credential.fetch-all'))->assertForbidden();
    $this->getJson(route('admin.bagisto.job_track.skipped_items', 1))->assertForbidden();
});

it('returns only store identifiers and labels for an export credential selection', function (): void {
    $this->loginWithPermissions(permissions: ['data_transfer.export']);

    $credential = Credential::create([
        'shop_url' => 'https://store.example.test',
        'email'    => 'admin@example.test',
        'password' => fake()->password(),
    ]);

    $this->getJson(route('bagisto.credential.fetch-all', [
        'identifiers' => ['columnName' => 'id', 'values' => [$credential->id]],
    ]))->assertOk()->assertExactJson([
        'options' => [[
            'id'             => $credential->id,
            'shop_url'       => $credential->shop_url,
            'shop_url_label' => $credential->shop_url,
        ]],
        'page'     => 1,
        'lastPage' => 1,
    ]);
});
