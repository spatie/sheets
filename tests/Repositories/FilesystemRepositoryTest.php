<?php

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Spatie\Sheets\Repositories\FilesystemRepository;
use Spatie\Sheets\Sheet;
use Spatie\Sheets\Tests\Concerns\UsesFactory;
use Spatie\Sheets\Tests\Concerns\UsesFilesystem;

pest()->use(UsesFactory::class, UsesFilesystem::class);

it('can get a sheet', function () {
    $filesystemRepository = new FilesystemRepository(
        $this->createFactory(),
        $this->createFilesystem()
    );

    $sheet = $filesystemRepository->get('hello-world');

    expect($sheet)->toBeInstanceOf(Sheet::class);
    expect($sheet->slug)->toEqual('hello-world');
    expect($sheet->title)->toEqual('Hello, world!');
    expect($sheet->contents)->toEqual("<h1>Hello, world!</h1>\n");
});

it('can get all sheets', function () {
    $filesystemRepository = new FilesystemRepository(
        $this->createFactory(),
        $this->createFilesystem()
    );

    $sheets = $filesystemRepository->all();

    expect($sheets)->toBeInstanceOf(Collection::class);
    expect($sheets)->toHaveCount(2);

    expect($sheets[0])->toBeInstanceOf(Sheet::class);
    expect($sheets[0]->slug)->toEqual('foo-bar');
    expect($sheets[0]->title)->toEqual('Foo bar');
    expect($sheets[0]->contents)->toEqual("<h1>Foo bar</h1>\n");

    expect($sheets[1])->toBeInstanceOf(Sheet::class);
    expect($sheets[1]->slug)->toEqual('hello-world');
    expect($sheets[1]->title)->toEqual('Hello, world!');
    expect($sheets[1]->contents)->toEqual("<h1>Hello, world!</h1>\n");
});

it('can get all sheets as lazy collection', function () {
    $filesystemRepository = new FilesystemRepository(
        $this->createFactory(),
        $this->createFilesystem()
    );

    $sheets = $filesystemRepository->allLazy();

    expect($sheets)->toBeInstanceOf(LazyCollection::class);
    expect($sheets)->toHaveCount(2);

    expect($sheets->get(0))->toBeInstanceOf(Sheet::class);
    expect($sheets->get(0)->slug)->toEqual('foo-bar');
    expect($sheets->get(0)->title)->toEqual('Foo bar');
    expect($sheets->get(0)->contents)->toEqual("<h1>Foo bar</h1>\n");

    expect($sheets->get(1))->toBeInstanceOf(Sheet::class);
    expect($sheets->get(1)->slug)->toEqual('hello-world');
    expect($sheets->get(1)->title)->toEqual('Hello, world!');
    expect($sheets->get(1)->contents)->toEqual("<h1>Hello, world!</h1>\n");
});

it('can get null on non existed path', function () {
    $filesystemRepository = new FilesystemRepository(
        $this->createFactory(),
        $this->createFilesystem()
    );

    expect($filesystemRepository->get('invalid_path'))->toBeNull();
});

it('gets the same sheet instance', function () {
    $filesystemRepository = new FilesystemRepository(
        $this->createFactory(),
        $this->createFilesystem()
    );

    $sheet1 = $filesystemRepository->get('hello-world');
    expect($sheet1)->toBeInstanceOf(Sheet::class);

    $sheet2 = $filesystemRepository->get('hello-world.md');
    expect($sheet2)->toBeInstanceOf(Sheet::class);

    expect($sheet2)->toBe($sheet1);
});

it('can forget a cached sheet', function () {
    $filesystemRepository = new FilesystemRepository(
        $this->createFactory(),
        $this->createFilesystem()
    );

    $sheet1 = $filesystemRepository->get('hello-world');
    expect($sheet1)->toBeInstanceOf(Sheet::class);

    $filesystemRepository->forget('hello-world');

    $sheet2 = $filesystemRepository->get('hello-world');
    expect($sheet2)->toBeInstanceOf(Sheet::class);

    $this->assertNotSame($sheet1, $sheet2);
});
