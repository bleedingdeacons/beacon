<?php

declare(strict_types=1);

namespace Beacon\Tests\Unit;

use Beacon\Logger\HasLogger;
use Beacon\Transport\WpHttpTransport;
use BleedingDeacons\WpMocks\Doubles\FakeWpHttp;
use BleedingDeacons\WpMocks\WpState;

/*
 * Beacon logs through Scribe, so its lines reach whichever logger is attached.
 */

covers(HasLogger::class, WpHttpTransport::class);

beforeEach(function () {
    FakeWpHttp::reset();

    $this->driver = new class {
        use HasLogger;

        protected static function logChannel(): string
        {
            return 'tamar';
        }
    };
});

it('writes each level to the attached logger on the driver\'s channel', function (string $level) {
    $this->driver::{'log' . ucfirst($level)}('Message', ['id' => 7]);

    expect(WpState::$logs)->toBe([['tamar', $level, 'Message', ['id' => 7]]]);
})->with(['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug']);

/*
 * Tamar's service extends a class that uses this trait, and Tamar and Trusted may each have loaded a
 * different version of it.
 * PHP stops the whole site when a method is declared two
 * ways, so this declaration can never change, even now that nothing here calls
 * it.
 */
it('keeps log() declared as it always was', function () {
    $log = new \ReflectionMethod($this->driver, 'log');

    expect((string) $log->getReturnType())->toBe('?Sentinel_Log_Channel')
        ->and($log->isStatic())->toBeTrue()
        ->and($log->isPublic())->toBeTrue()
        ->and($log->getNumberOfParameters())->toBe(0);
});

it('answers log() with null when there is no Sentinel', function () {
    expect($this->driver::log())->toBeNull();
});

it('logs a request on the channel the transport was given', function (string $given, string $expected) {
    FakeWpHttp::pushResponse(200, '');

    (new WpHttpTransport(logChannel: $given))->request('GET', 'https://upstream.example.com/');

    expect(array_unique(array_column(WpState::$logs, 0)))->toBe([$expected]);
})->with([
    'the driver\'s' => ['tamar', 'tamar'],
    'its own by default' => ['', 'wphttptransport'],
]);
