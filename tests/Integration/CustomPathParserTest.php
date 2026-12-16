<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Spatie\Sheets\PathParsers\SlugWithDateParser;
use Spatie\Sheets\Sheet;
use Spatie\Sheets\Sheets;

it('can maintain a collection with a custom path parser', function () {
    $posts = $this->app->make(Sheets::class)->all();

    expect($posts)->toBeInstanceOf(Collection::class);
    expect($posts)->toHaveCount(1);
    $this->assertContainsOnlyInstancesOf(Sheet::class, $posts);
    expect($posts[0]->title)->toEqual('My first post');
    expect($posts[0]->date)->toEqual(Carbon::parse('1992-02-01'));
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
            ],
        ],
    ]);
});
