<?php

use Illuminate\Support\Collection;
use Spatie\Sheets\ContentParsers\MarkdownParser;
use Spatie\Sheets\Sheet;
use Spatie\Sheets\Sheets;

it('can maintain a collection with a custom content parser', function () {
    $documents = $this->app->make(Sheets::class)->all();

    expect($documents)->toBeInstanceOf(Collection::class);
    expect($documents)->toHaveCount(1);
    $this->assertContainsOnlyInstancesOf(Sheet::class, $documents);
    expect($documents[0]->contents)->toEqual("<h1>Hello, world!</h1>\n");
});

beforeEach(function () {
    $app = $this->app;

    $app['config']->set('filesystems.disks.plain-markdown', [
        'driver' => 'local',
        'root' => __DIR__.'/../fixtures/plain-markdown',
    ]);

    $app['config']->set('sheets', [
        'collections' => [
            'plain-markdown' => [
                'content_parser' => MarkdownParser::class,
            ],
        ],
    ]);
});
