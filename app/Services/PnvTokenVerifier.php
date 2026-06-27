<?php

namespace App\Services;

class PnvTokenVerifier
{
    /**
     * Verify the signed Firebase PNV token and return the trusted phone number.
     *
     * ──────────────────────────────────────────────────────────────────────────
     * PRODUCTION: The token (result->getToken() on the device) is a SIGNED
     * assertion from Firebase. You MUST verify it server-side before trusting the
     * number — check the signature, audience/project, and expiry against Firebase
     * (e.g. via the Firebase Admin SDK / your backend). NEVER trust the raw phone
     * number on its own; the token is the proof.
     * ──────────────────────────────────────────────────────────────────────────
     * DEMO: this implementation trusts the values delivered by the native SDK (or
     * the simulator) so the flow is runnable without backend credentials. Swap the
     * body below for a real verification call before shipping.
     *
     * @return array{verified: bool, phone_number: string}
     */
    public function verify(string $token, string $claimedNumber): array
    {
        // TODO(production): verify $token with Firebase and derive the number from
        // the verified claims instead of trusting $claimedNumber.
        $looksValid = $token !== '' && $claimedNumber !== '';

        return [
            'verified' => $looksValid,
            'phone_number' => $claimedNumber,
        ];
    }
}
