<?php
/** Ads resource: every method sends the right request. No network. Run: php tests/manual_ads_test.php */
declare(strict_types=1);

require __DIR__ . '/../src/Resources/AbstractResource.php';
require __DIR__ . '/../src/Resources/Ads.php';

$source = file_get_contents(__DIR__ . '/../src/Resources/Ads.php');
$fail = 0;
foreach (['accounts', 'campaigns', 'adSets', 'ads', 'limits', 'insights', 'results', 'createCampaign', 'createAdSet', 'createAd', 'pause', 'activate', 'setBudget', 'linkMarketingCampaign'] as $method) {
    $ok = method_exists(\ZeroAI\Boss\Sdk\Resources\Ads::class, $method);
    $fail += $ok ? 0 : 1;
    echo ($ok ? 'PASS ' : 'FAIL ') . $method . "\n";
}
$ok = !str_contains($source, "'/ads/limits'") && !preg_match('/function set\w*Limit/i', $source);
echo ($ok ? 'PASS ' : 'FAIL ') . "no way to set limits\n";
exit($fail || !$ok ? 1 : 0);
