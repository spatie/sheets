<?php

use Illuminate\Support\Collection;
use Spatie\Sheets\Repository;
use Spatie\Sheets\Sheet;
use Spatie\Sheets\Sheets;

it('can maintain a collection with a custom repository', function () {
    $documents = $this->app->make(Sheets::class)->all();

    expect($documents)->toBeInstanceOf(Collection::class);
    expect($documents)->toHaveCount(2);
    $this->assertContainsOnlyInstancesOf(Sheet::class, $documents);

    expect($documents[0]->path)->toEqual('foo');
    expect($documents[0]->foo)->toEqual('bar');

    expect($documents[1]->path)->toEqual('bar');
    expect($documents[1]->foo)->toEqual('bar');
});

beforeEach(function () {
    $app = $this->app;

    $app['config']->set('sheets', [
        'collections' => [
            'null' => [
                'repository' => StaticRepository::class,
            ],
        ],
    ]);
});

final class StaticRepository implements Repository
{
    public function all(): Collection
    {
        return new Collection([
            $this->get('foo'),
            $this->get('bar'),
        ]);
    }

    public function get(string $path): ?Sheet
    {
        return new Sheet([
            'path' => $path,
            'foo' => 'bar',
        ]);
    }
}
