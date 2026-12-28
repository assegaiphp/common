<?php

use Assegai\Common\Queues\QueueJobTypeResolver;
use Assegai\Common\Util\Enumerations\BackgroundColor;
use Assegai\Common\Util\Enumerations\Color;
use Assegai\Common\Util\Path;

it('returns the terminal label for every foreground and background color', function (): void {
  foreach ([...Color::cases(), ...BackgroundColor::cases()] as $color) {
    $label = $color->name === 'RESET' ? 'none' : strtolower(str_replace('_', ' ', $color->name));
    expect($color->getName())->toBe($label)
      ->and($color->name())->toBe($label);
  }
});

it('checks the filesystem independently of the path suffix', function (): void {
  foreach ([__DIR__, __FILE__, __FILE__ . '/missing'] as $path) {
    expect(Path::isExistingFile(path: $path))->toBe(is_file($path))
      ->and(Path::fileExists(path: $path))->toBe(is_file($path))
      ->and(Path::isExistingDirectory(path: $path))->toBe(is_dir($path))
      ->and(Path::directoryExists(path: $path))->toBe(is_dir($path));
  }
});

it('retains the callback argument and job resolution through both names', function (): void {
  $job = static fn(stdClass $job): object => $job;
  $none = static fn(): null => null;
  expect(QueueJobTypeResolver::resolveFromCallback(callback: $job))->toBe(stdClass::class)
    ->and(QueueJobTypeResolver::fromCallback(callback: $job))->toBe(stdClass::class)
    ->and(QueueJobTypeResolver::resolveFromCallback($none))->toBeNull()
    ->and(QueueJobTypeResolver::fromCallback($none))->toBeNull();
});
