<?php

namespace App\Support\Security;

use App\Models\AdminPasskey;
use App\Models\AdminUser;
use Cose\Algorithms;
use Illuminate\Http\Request;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\AttestationStatement\NoneAttestationStatementSupport;
use Webauthn\AuthenticatorAssertionResponse;
use Webauthn\AuthenticatorAssertionResponseValidator;
use Webauthn\AuthenticatorAttestationResponse;
use Webauthn\AuthenticatorAttestationResponseValidator;
use Webauthn\AuthenticatorSelectionCriteria;
use Webauthn\CeremonyStep\CeremonyStepManagerFactory;
use Webauthn\CredentialRecord;
use Webauthn\Denormalizer\WebauthnSerializerFactory;
use Webauthn\PublicKeyCredential;
use Webauthn\PublicKeyCredentialCreationOptions;
use Webauthn\PublicKeyCredentialParameters;
use Webauthn\PublicKeyCredentialRequestOptions;
use Webauthn\PublicKeyCredentialRpEntity;
use Webauthn\PublicKeyCredentialUserEntity;

/**
 * Passkeys (WebAuthn) for the admin sign-in, on the web-auth/webauthn-lib library: it checks the
 * signatures, challenge, origin and counters. A passkey is kept on the person's device and unlocked
 * with its fingerprint, face or PIN, so signing in with one needs no password and no code.
 *
 * Each call starts with options for the browser (kept in the session) and ends with the browser's
 * answer. The site's own host name is the passkey's "relying party", so a passkey made on one
 * address will not work on another.
 */
class Passkeys
{
    private const SESSION_KEY = 'passkey.options';

    private SerializerInterface $serializer;

    public function __construct()
    {
        $this->serializer = (new WebauthnSerializerFactory(new AttestationStatementSupportManager([new NoneAttestationStatementSupport])))->create();
    }

    /** Options for the browser to create a passkey for this user. Returned as JSON text. */
    public function registrationOptions(Request $request, AdminUser $user): string
    {
        $options = PublicKeyCredentialCreationOptions::create(
            PublicKeyCredentialRpEntity::create(site('brand_name') ?: 'Admin', $request->getHost()),
            PublicKeyCredentialUserEntity::create($user->email, $this->handle($user), $user->name),
            random_bytes(32),
            [PublicKeyCredentialParameters::createPk(Algorithms::COSE_ALGORITHM_ES256), PublicKeyCredentialParameters::createPk(Algorithms::COSE_ALGORITHM_RS256)],
            AuthenticatorSelectionCriteria::create(
                userVerification: AuthenticatorSelectionCriteria::USER_VERIFICATION_REQUIREMENT_REQUIRED,
                residentKey: AuthenticatorSelectionCriteria::RESIDENT_KEY_REQUIREMENT_REQUIRED,
            ),
            PublicKeyCredentialCreationOptions::ATTESTATION_CONVEYANCE_PREFERENCE_NONE,
            $user->passkeys->map(fn (AdminPasskey $key) => $this->record($key)->getPublicKeyCredentialDescriptor())->all(),
            60000,
        );

        $json = $this->toJson($options);
        $request->session()->put(self::SESSION_KEY, $json);

        return $json;
    }

    /** Check the browser's answer and keep the new passkey. */
    public function register(Request $request, AdminUser $user, string $answer, string $name): AdminPasskey
    {
        $stored = $request->session()->pull(self::SESSION_KEY);
        $options = $stored ? $this->serializer->deserialize($stored, PublicKeyCredentialCreationOptions::class, 'json') : null;
        $credential = $this->serializer->deserialize($answer, PublicKeyCredential::class, 'json');

        if (! $options instanceof PublicKeyCredentialCreationOptions || ! $credential->response instanceof AuthenticatorAttestationResponse) {
            throw new \InvalidArgumentException('The passkey could not be read.');
        }

        $record = AuthenticatorAttestationResponseValidator::create($this->ceremonies($request)->creationCeremony())
            ->check($credential->response, $options, $request->getHost());

        return $user->passkeys()->create([
            'name' => $name,
            'credential_id' => $credential->id,
            'credential_source' => $this->serializer->serialize($record, 'json'),
        ]);
    }

    /** Options for signing in with any passkey on the device (no email needed first). */
    public function loginOptions(Request $request): string
    {
        $options = PublicKeyCredentialRequestOptions::create(
            random_bytes(32),
            $request->getHost(),
            [],
            PublicKeyCredentialRequestOptions::USER_VERIFICATION_REQUIREMENT_REQUIRED,
            60000,
        );

        $json = $this->toJson($options);
        $request->session()->put(self::SESSION_KEY, $json);

        return $json;
    }

    /** Check the browser's answer; the user it belongs to, or null when anything is wrong. */
    public function login(Request $request, string $answer): ?AdminUser
    {
        $stored = $request->session()->pull(self::SESSION_KEY);

        try {
            $options = $stored ? $this->serializer->deserialize($stored, PublicKeyCredentialRequestOptions::class, 'json') : null;
            $credential = $this->serializer->deserialize($answer, PublicKeyCredential::class, 'json');
            $passkey = AdminPasskey::with('user')->where('credential_id', $credential->id)->first();

            if (! $options instanceof PublicKeyCredentialRequestOptions || ! $credential->response instanceof AuthenticatorAssertionResponse || ! $passkey) {
                return null;
            }

            $record = AuthenticatorAssertionResponseValidator::create($this->ceremonies($request)->requestCeremony())->check(
                $this->record($passkey),
                $credential->response,
                $options,
                $request->getHost(),
                $credential->response->userHandle,
            );
        } catch (\Throwable) {
            return null;
        }

        // The device's counter moves on, which exposes a cloned passkey.
        $passkey->forceFill(['credential_source' => $this->serializer->serialize($record, 'json'), 'last_used_at' => now()])->save();

        return $passkey->user;
    }

    private function ceremonies(Request $request): CeremonyStepManagerFactory
    {
        $factory = new CeremonyStepManagerFactory;
        $factory->setAllowedOrigins([$request->getSchemeAndHttpHost()]);

        return $factory;
    }

    private function record(AdminPasskey $key): CredentialRecord
    {
        return $this->serializer->deserialize($key->credential_source, CredentialRecord::class, 'json');
    }

    /** The passkey's opaque id for a user: stable, not guessable, and not their email or database id. */
    private function handle(AdminUser $user): string
    {
        return hash_hmac('sha256', 'passkey-user-'.$user->id, (string) config('app.key'), true);
    }

    private function toJson(object $options): string
    {
        return $this->serializer->serialize($options, 'json', [AbstractObjectNormalizer::SKIP_NULL_VALUES => true]);
    }
}
