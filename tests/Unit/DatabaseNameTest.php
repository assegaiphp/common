<?php

declare(strict_types=1);

use Assegai\Common\Database\DatabaseName;

it('uses the stable connection key when name is absent', function (): void {
  expect(DatabaseName::resolve('app'))->toBe('app');
  expect(DatabaseName::resolve('app', ['database' => 'old_target']))->toBe('app');
});

it('resolves distinct environment targets without changing the key', function (): void {
  expect(DatabaseName::resolve('app', ['name' => 'staging_app']))->toBe('staging_app');
  expect(DatabaseName::resolve('app', ['name' => 'production_app', 'database' => 'old_target']))->toBe('production_app');
});

it('rejects malformed SQL connection names instead of falling back', function (mixed $name): void {
  expect(fn (): string => DatabaseName::resolve('app', ['name' => $name]))->toThrow(InvalidArgumentException::class);
})->with(['', ' ', "first;second", "with\nnewline", 82]);
