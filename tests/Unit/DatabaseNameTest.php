<?php

declare(strict_types=1);

use Assegai\Common\Database\DatabaseName;

it('uses the stable connection key when no database is configured', function (): void {
  expect(DatabaseName::resolve('app'))->toBe('app');
});

it('accepts the name alias when database is absent', function (): void {
  expect(DatabaseName::resolve('app', ['name' => 'staging_app']))->toBe('staging_app');
});

it('uses database before name or the logical key', function (): void {
  expect(DatabaseName::resolve('app', ['database' => 'production_app']))->toBe('production_app');
  expect(DatabaseName::resolve('app', ['database' => 'production_app', 'name' => 'legacy_app']))->toBe('production_app');
});

it('rejects malformed SQL connection names instead of falling back', function (mixed $name): void {
  expect(fn (): string => DatabaseName::resolve('app', ['name' => $name]))->toThrow(InvalidArgumentException::class);
  expect(fn (): string => DatabaseName::resolve('app', ['database' => $name, 'name' => 'legacy_app']))->toThrow(InvalidArgumentException::class);
})->with(['', ' ', "first;second", "with\nnewline", 82]);
