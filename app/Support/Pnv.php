<?php

namespace App\Support;

class Pnv
{
    /**
     * Are we running inside the NativePHP shell (a real device/emulator)?
     * Firebase PNV's native bridge only works there.
     *
     * Note: don't use function_exists('nativephp_call') — NativePHP ships a PHP
     * stub for it off-device. The canonical signal is the runtime flag set to
     * true only inside the shell (env NATIVEPHP_RUNNING).
     */
    public static function isNativeShell(): bool
    {
        return (bool) config('nativephp-internal.running');
    }

    /**
     * Should the demo SIMULATE verification (browser/dev) instead of calling the
     * native SDK? Honours config('pnv-demo.simulate') when set; otherwise auto:
     * simulate whenever we're not running on-device.
     */
    public static function shouldSimulate(): bool
    {
        $configured = config('pnv-demo.simulate');

        if (! is_null($configured)) {
            return (bool) $configured;
        }

        return ! static::isNativeShell();
    }

    /**
     * The phone number used when simulating (browser/dev mode).
     */
    public static function demoNumber(): string
    {
        return (string) config('pnv-demo.demo_number', '+15555550100');
    }
}
