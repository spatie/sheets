<?php

use Illuminate\Support\Collection;
use Spatie\Sheets\Sheet;
use Spatie\Sheets\Sheets;

it('can maintain a default collection', function () {
    $content = $this->app->make(Sheets::class)->all();

    expect($content)->toBeInstanceOf(Collection::class);
    expect($content)->toHaveCount(2);
    $this->assertContainsOnlyInstancesOf(Sheet::class, $content);
});

it('can retrieve a default collection via helper', function () {
    $content = sheets()->all();

    expect($content)->toBeInstanceOf(Collection::class);
    expect($content)->toHaveCount(2);
    $this->assertContainsOnlyInstancesOf(Sheet::class, $content);
});

it('can retrieve an explicit collection via helper', function () {
    $content = sheets('content')->all();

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
        'collections' => ['content'],
    ]);
});
