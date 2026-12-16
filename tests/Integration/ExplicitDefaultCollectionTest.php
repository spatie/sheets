<?php

use Spatie\Sheets\PathParsers\SlugWithDateParser;
use Spatie\Sheets\Sheets;
use Spatie\Sheets\Tests\Integration\DummySheets\Page;
use Spatie\Sheets\Tests\Integration\DummySheets\Post;

it('accepts an explicit default collection', function () {
    $posts = $this->app->make(Sheets::class)->all();

    expect($posts)->toHaveCount(1);
    $this->assertContainsOnlyInstancesOf(Post::class, $posts);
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
        'default_collection' => 'posts',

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
