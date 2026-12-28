<?php

namespace Assegai\Common\Util;

use Assegai\Common\Util\Exceptions\PathException;

/**
 * The Path class provides utility methods for working with file and directory paths.
 *
 * @package Assegai\Common\Util
 */
readonly class Path
{
  /**
   * Constructs a new Path object.
   * @param string $path The filename or directory path.
   */
  public function __construct(private string $path)
  {}

  /**
   * @return $this
   * @throws PathException
   */
  public function make(): self
  {
    if (self::isDirectoryPath($this->path) && !is_dir($this->path))
    {
      if (!mkdir($this->path))
      {
        throw new PathException("Failed to create a directory at $this->path");
      }
    }
    else
    {
      if (!touch($this->path))
      {
        throw new PathException("Failed to create a file at $this->path");
      }
    }

    return $this;
  }

  /**
   * @param string $path
   * @return bool
   */
  public static function isFilePath(string $path): bool
  {
    return boolval(preg_match('/^.*(\.\w{1,4})$/i', $path));
  }

  /**
   * @param string $path
   * @return bool
   */
  public static function isDirectoryPath(string $path): bool
  {
    return !self::isFilePath($path);
  }

  /** @deprecated Use isExistingDirectory() instead. Scheduled for removal in Common 0.13.0. */
  public static function directoryExists(string $path): bool
  {
    return self::isExistingDirectory($path);
  }

  public static function isExistingDirectory(string $path): bool
  {
    return is_dir($path);
  }

  /** @deprecated Use isExistingFile() instead. Scheduled for removal in Common 0.13.0. */
  public static function fileExists(string $path): bool
  {
    return self::isExistingFile($path);
  }

  public static function isExistingFile(string $path): bool
  {
    return is_file($path);
  }

  /**
   * @param ...$parts
   * @return string
   */
  public static function join(...$parts): string
  {
    $path = '';

    foreach ($parts as $part)
    {
      if (is_string($part))
      {
        $path .= rtrim($part, " \t\n\r\0\x0B" . PATH_SEPARATOR) . PATH_SEPARATOR;
      }
    }

    return sprintf("/%s", ltrim($path, " \t\n\r\0\x0B\/"));
  }
}