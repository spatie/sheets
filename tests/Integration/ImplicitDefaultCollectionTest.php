<?php

use RuntimeException;
use Spatie\Sheets\PathParsers\SlugWithDateParser;
use Spatie\Sheets\Sheets;
use Spatie\Sheets\Tests\Integration\DummySheets\Page;
use Spatie\Sheets\Tests\Integration\DummySheets\Post;

it('defaults to the first collection if no default is provided', function () {
    $content = $this->app->make(Sheets::class)->all();

    expect($content)->toHaveCount(2);
    $this->assertContainsOnlyInstancesOf(Page::class, $content);
});

it('throws exception on non existed collections', function () {
    $this->expectException(RuntimeException::class);
    $this->expectExceptionMessage("Collection `invalid_collection` doesn't exist");

    $content = $this->app->make(Sheets::class)->collection('invalid_collection');
});

it('can get null on the default collection', function () {
    expect($this->app->make(Sheets::class)->get('non_existed_collections'))->toBeNull();
});

it('throws exception on set default collection', function () {
    $this->expectException(RuntimeException::class);
    $this->expectExceptionMessage("Can't set default collection `no_registered_collections` because it isn't registered.");

    $this->app->make(Sheets::class)->setDefaultCollection('no_registered_collections');
});

beforeEach(function () {
    $app = $this->app;

    $app['config']->set('filesystems.disks.content', [
        'driver' => 'local',
        'root' => __DIR__.'/../fixtures/content',
    ]);

    $app['config']->set('filesystems.disks.posts', [
        'driver' => 'local',
        'root' => __DIR__.'/../fixtures/posts',
    ]);

    $app['config']->set('sheets', [
        'collections' => [
            'content' => [
                'sheet_class' => Page::class,
            ],
            'posts' => [
                'path_parser' => SlugWithDateParser::class,
                'sheet_class' => Post::class,
            ],
        ],
    ]);
});
