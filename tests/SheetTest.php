<?php

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Spatie\Sheets\Sheet;

it('can create a sheet with attributes', function () {
    $attributes = [
        'foo' => 'bar',
        'hello' => 'world',
    ];
    $sheet = new Sheet($attributes);

    $reflection = (new ReflectionClass($sheet))->getProperty('attributes');
    $reflection->setAccessible(true);

    expect($reflection->getValue($sheet))->toEqual($attributes);
});

it('can get a specific attribute', function () {
    $sheet = new Sheet(['foo' => 'bar']);

    expect($sheet->foo)->toEqual('bar');
});

it('can get null for a non existing attribute', function () {
    $sheet = new Sheet();

    expect($sheet->unknown)->toBeNull();
});

it('can set a specific attribute', function () {
    $sheet = new Sheet();

    $sheet->foo = 'bar';

    $reflection = (new ReflectionClass($sheet))->getProperty('attributes');
    $reflection->setAccessible(true);

    expect($reflection->getValue($sheet))->toEqual(['foo' => 'bar']);
});

it('can be extended with accessor', function () {
    $child = new class extends Sheet {
        public function getFooAttribute($original)
        {
            return 'baz';
        }
    };

    $sheet = new $child(['foo' => 'bar']);

    $this->assertNotEquals('bar', $sheet->foo);
    expect($sheet->foo)->toEqual('baz');
});

it('can be transformed to array with accessor', function () {
    $child = new class extends Sheet {
        public function getFooAttribute($original)
        {
            return 'baz';
        }
    };

    $sheet = new $child([
        'foo' => 'bar',
        'lorem' => 'ipsum',
    ]);

    expect($sheet->toArray())->toEqual([
        'foo' => 'baz',
        'lorem' => 'ipsum',
    ]);
});

it('implements array access', function () {
    $sheet = new Sheet(['foo' => 'bar']);

    expect($sheet)->toBeInstanceOf(ArrayAccess::class);
    expect($sheet['foo'])->toEqual('bar');
    expect($sheet['unknown'])->toBeNull();

    unset($sheet['foo']);
    expect($sheet['foo'])->toBeNull();

    $sheet['foo'] = 'baz';
    expect($sheet['foo'])->toEqual('baz');
});

it('can be transformed to an array', function () {
    $sheet = new Sheet(['foo' => 'bar']);

    expect($sheet)->toBeInstanceOf(Arrayable::class);
    expect($sheet->toArray())->toEqual(['foo' => 'bar']);
});

it('can be transformed to json', function () {
    $sheet = new Sheet(['foo' => 'bar']);

    expect($sheet)->toBeInstanceOf(Jsonable::class);
    expect($sheet->toJson())->toEqual('{"foo":"bar"}');
});

it('is json serializable', function () {
    $sheet = new Sheet(['foo' => 'bar']);

    expect($sheet)->toBeInstanceOf(JsonSerializable::class);
    expect(json_encode($sheet))->toEqual('{"foo":"bar"}');
});

it('serialized to json when casted to a string', function () {
    $sheet = new Sheet(['foo' => 'bar']);

    expect($sheet)->toBeInstanceOf(Jsonable::class);
    expect((string) $sheet)->toEqual('{"foo":"bar"}');
});
