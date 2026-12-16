<?php

use Illuminate\Support\Collection;
use Spatie\Sheets\PathParsers\SlugWithDateParser;
use Spatie\Sheets\Sheets;
use Spatie\Sheets\Tests\Integration\DummySheets\Page;
use Spatie\Sheets\Tests\Integration\DummySheets\Post;

it('can maintain multiple collections', function () {
    $content = $this->app->make(Sheets::class)->collection('content')->all();

    expect($content)->toBeInstanceOf(Collection::class);
    expect($content)->toHaveCount(2);
    $this->assertContainsOnlyInstancesOf(Page::class, $content);

    $posts = $this->app->make(Sheets::class)->collection('posts')->all();

    expect($posts)->toBeInstanceOf(Collection::class);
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
