<?php

use Illuminate\Support\Collection;
use Spatie\Sheets\Sheet;
use Spatie\Sheets\Sheets;

it('can maintain a collection on a specific disk', function () {
    $content = $this->app->make(Sheets::class)->all();

    expect($content)->toBeInstanceOf(Collection::class);
    expect($content)->toHaveCount(2);
    $this->assertContainsOnlyInstancesOf(Sheet::class, $content);
});

beforeEach(function () {
    $app = $this->app;

    $app['config']->set('filesystems.disks.content', [
        'driver' => 'local',
        'root' => __DIR__.'/../fixtures/content',
    ]);

    $app['config']->set('sheets', [
        'collections' => [
            'posts' => [
                'disk' => 'content',
            ],
        ],
    ]);
});
