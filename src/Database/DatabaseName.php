<?php

declare(strict_types=1);

namespace Assegai\Common\Database;

use InvalidArgumentException;

/** Resolves a physical SQL database without changing its logical connection key. */
final class DatabaseName
{
  /** @param array<string, mixed> $config */
  public static function resolve(string $key, array $config = []): string
  {
    $name = $config['database'] ?? $config['name'] ?? $key;
    if (!is_string($name) || trim($name) === '' || preg_match('/[;\x00-\x1f\x7f]/', $name) === 1) {
      throw new InvalidArgumentException('The configured database name must be a nonempty SQL connection name.');
    }
    return $name;
  }
}
