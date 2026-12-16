<?php

declare(strict_types=1);

namespace Beacon\Logger;

use Scribe\LoggerRegistry;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Beacon's logging, for its own classes and for those a driver extends from them.
 *
 * Lines go through Scribe, to whichever logger is attached. This is not
 * Scribe's own HasLogger because log() has to stay declared as it was: a
 * driver that overrides or redeclares it was built against an earlier Beacon,
 * and a method declared two ways is a fatal error PHP cannot recover from.
 */
trait HasLogger
{
    protected static function logChannel(): string
    {
        $parts = explode('\\', static::class);
        return sanitize_key(end($parts));
    }

    /**
     * Sentinel's own channel, or null without Sentinel.
     *
     * @deprecated Use the level methods below, which work with any logger.
     *             Kept, and never to be redeclared, for drivers built against
     *             earlier versions.
     */
    public static function log(): ?\Sentinel_Log_Channel
    {
        return function_exists('wp_log') ? wp_log(static::logChannel()) : null;
    }

    /** @param array<string, mixed> $context */
    public static function logEmergency(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->emergency($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logAlert(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->alert($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logCritical(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->critical($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logError(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->error($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logWarning(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->warning($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logNotice(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->notice($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logInfo(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->info($message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logDebug(string $message, array $context = []): void
    {
        LoggerRegistry::channel(static::logChannel())->debug($message, $context);
    }
}
