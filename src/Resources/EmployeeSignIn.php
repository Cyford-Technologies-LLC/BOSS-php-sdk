<?php
declare(strict_types=1);

namespace ZeroAI\Boss\Sdk\Resources;

/**
 * "Sign in with BOSS" for the company's employees (authorization code + PKCE). The app never sees a password.
 *
 *   $start = $boss->employeeSignIn()->start('https://app.example.com/signin/callback');
 *   $_SESSION['boss_signin'] = $start;                    // keep state and code_verifier server-side
 *   header('Location: ' . $start['url']);
 *
 *   // on the return address:
 *   if (!hash_equals($_SESSION['boss_signin']['state'], $_GET['state'] ?? '')) { exit('Bad state'); }
 *   $who = $boss->employeeSignIn()->exchange($_GET['code'], $_SESSION['boss_signin']['code_verifier'],
 *       'https://app.example.com/signin/callback');       // employee_id, company_id, name, email, status, second_step
 *
 * Needs a signed client with the scope employees.signin, and the return address saved on that client in BOSS
 * (API Access, Clients). A code works once and ends after 60 seconds.
 */
final class EmployeeSignIn extends AbstractResource
{
    /** @return array{url:string,state:string,code_verifier:string} */
    public function start(string $redirectUri): array
    {
        $state = self::base64Url(random_bytes(24));
        $verifier = self::base64Url(random_bytes(32));
        $query = http_build_query([
            'client_id' => $this->client->clientId(),
            'redirect_uri' => $redirectUri,
            'state' => $state,
            'code_challenge' => self::base64Url(hash('sha256', $verifier, true)),
            'code_challenge_method' => 'S256',
        ], '', '&', PHP_QUERY_RFC3986);

        return ['url' => $this->client->siteRootUrl() . '/web/app_signin.php?' . $query, 'state' => $state, 'code_verifier' => $verifier];
    }

    public function exchange(string $code, string $codeVerifier, string $redirectUri): array
    {
        return $this->client->call('POST', '/crm/employees/signin/token', [], [
            'code' => $code,
            'code_verifier' => $codeVerifier,
            'redirect_uri' => $redirectUri,
        ]);
    }

    /**
     * Complete the sign-in when exchange() returned second_step:true.
     *
     * @param int    $employeeId   From exchange() response
     * @param int    $companyId    From exchange() response
     * @param string $totpCode     6-digit code from the user's authenticator app
     * @return array{verified:bool,employee_id:int,company_id:int}
     */
    public function verifyTotp(int $employeeId, int $companyId, string $totpCode): array
    {
        return $this->client->call('POST', '/crm/app-signin/verify-totp', [], [
            'employee_id' => $employeeId,
            'company_id'  => $companyId,
            'totp_code'   => $totpCode,
        ]);
    }

    private static function base64Url(string $bytes): string
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }
}
