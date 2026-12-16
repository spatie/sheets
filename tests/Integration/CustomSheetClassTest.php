<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Spatie\Sheets\PathParsers\SlugWithDateParser;
use Spatie\Sheets\Sheets;
use Spatie\Sheets\Tests\Integration\DummySheets\Post;

it('can maintain a collection with a custom sheet class', function () {
    $posts = $this->app->make(Sheets::class)->all();

    expect($posts)->toBeInstanceOf(Collection::class);
    expect($posts)->toHaveCount(1);
    $this->assertContainsOnlyInstancesOf(Post::class, $posts);
    expect($posts[0]->title)->toEqual('My first post');
    expect($posts[0]->date)->toEqual(Carbon::parse('1992-02-01'));
    expect($posts[0]->formatted_date)->toEqual('February 1st, 1992');
});

beforeEach(function () {
    $app = $this->app;

    $app['config']->set('filesystems.disks.posts', [
        'driver' => 'local',
        'root' => __DIR__.'/../fixtures/posts',
    ]);

    $app['config']->set('sheets', [
        'collections' => [
            'posts' => [
                'path_parser' => SlugWithDateParser::class,
                'sheet_class' => Post::class,
            ],
        ],
    ]);
});
