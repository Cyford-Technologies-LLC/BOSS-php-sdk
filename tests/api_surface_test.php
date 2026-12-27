<?php
declare(strict_types=1);

/**
 * Bug 543 regression guard: tag v0.3.0 silently dropped
 * Payments::transactions() when a later commit deduplicated two copies of
 * it, removing both instead of one. Nothing caught that until Business
 * Scout broke in production.
 *
 * This asserts every public method baselined below (the full documented
 * surface as of v0.3.1, the release that restored transactions() and
 * added Marketing) still exists. A method is only ever removed from this
 * baseline deliberately, in the same commit that documents the removal in
 * CHANGELOG.md under "### Removed" (see Customers::convertToLead(), which
 * was never added in the first place and is correctly absent here).
 *
 * Standalone (no PHPUnit), same pattern as smoke.php:
 *   php tests/api_surface_test.php
 */

require __DIR__ . '/../src/Resources/AbstractResource.php';
require __DIR__ . '/../src/Resources/CreatesRecords.php';
require __DIR__ . '/../src/Resources/Agents.php';
require __DIR__ . '/../src/Resources/Booking.php';
require __DIR__ . '/../src/Resources/Branding.php';
require __DIR__ . '/../src/Resources/Communications.php';
require __DIR__ . '/../src/Resources/Companies.php';
require __DIR__ . '/../src/Resources/Contacts.php';
require __DIR__ . '/../src/Resources/Customers.php';
require __DIR__ . '/../src/Resources/EmployeeSignIn.php';
require __DIR__ . '/../src/Resources/Employees.php';
require __DIR__ . '/../src/Resources/ErrorsResource.php';
require __DIR__ . '/../src/Resources/Financial.php';
require __DIR__ . '/../src/Resources/Funnels.php';
require __DIR__ . '/../src/Resources/Health.php';
require __DIR__ . '/../src/Resources/Leads.php';
require __DIR__ . '/../src/Resources/Marketing.php';
require __DIR__ . '/../src/Resources/Media.php';
require __DIR__ . '/../src/Resources/Payments.php';
require __DIR__ . '/../src/Resources/Products.php';
require __DIR__ . '/../src/Resources/Routing.php';
require __DIR__ . '/../src/Resources/Sales.php';
require __DIR__ . '/../src/Resources/Social.php';
require __DIR__ . '/../src/Resources/Stripe.php';
require __DIR__ . '/../src/Resources/Vault.php';
require __DIR__ . '/../src/Resources/Visitors.php';
require __DIR__ . '/../src/Resources/Webhooks.php';

use ZeroAI\Boss\Sdk\Resources as R;

$failures = 0;
function check(string $label, bool $cond): void
{
    global $failures;
    echo ($cond ? "PASS" : "FAIL") . " - {$label}\n";
    if (!$cond) {
        $failures++;
    }
}

// Public methods declared directly on each class (not inherited), as of v0.3.1.
$baseline = [
    R\Agents::class => ['chat', 'create', 'get', 'list', 'listTools', 'update'],
    R\Booking::class => ['cancel', 'create', 'get', 'list', 'update'],
    R\Branding::class => ['get', 'save'],
    R\Communications::class => ['registerDevice', 'sendEmail', 'sendPush', 'sendSms'],
    R\Companies::class => ['create', 'get', 'list', 'update'],
    R\Contacts::class => ['create', 'get', 'list', 'update'],
    R\Customers::class => ['create', 'delete', 'get', 'list', 'update'],
    R\EmployeeSignIn::class => ['exchange', 'start', 'verifyTotp'],
    R\Employees::class => ['create', 'deactivate', 'get', 'list', 'update'],
    R\ErrorsResource::class => ['get', 'list', 'report'],
    R\Financial::class => ['convertQuoteToInvoice', 'createInvoice', 'createQuote', 'getInvoice', 'getQuote', 'listInvoices', 'listPayouts', 'listQuotes', 'listSales', 'updateInvoice'],
    R\Funnels::class => ['addStage', 'convert', 'copy', 'create', 'delete', 'enroll', 'entries', 'event', 'get', 'list', 'listStages', 'move', 'remove', 'removeStage', 'stats', 'update', 'updateStage'],
    R\Health::class => ['latest', 'report'],
    R\Leads::class => ['convertToCustomer', 'create', 'delete', 'get', 'list', 'update'],
    R\Marketing::class => ['campaigns', 'createCampaign', 'deleteCampaign', 'getCampaign', 'updateCampaign', 'validatePromo'],
    R\Media::class => ['generateAvatar', 'generateImage', 'getAvatarStatus', 'getFile', 'listFiles', 'listFolders', 'uploadFile'],
    R\Payments::class => ['cancelIntent', 'cancelSubscription', 'captureIntent', 'changeSubscriptionMethod', 'config', 'createIntent', 'createRefund', 'createSetupIntent', 'createTestTransaction', 'dashboard', 'deleteMethod', 'getSubscription', 'listMethods', 'listRefunds', 'listSubscriptions', 'providers', 'saveMethod', 'setDefaultMethod', 'transactions', 'validateDiscount'],
    R\Products::class => ['adjustStock', 'create', 'createCategory', 'get', 'import', 'list', 'listCategories', 'setChannel', 'update'],
    R\Routing::class => ['estimate', 'fare', 'route'],
    R\Sales::class => ['create', 'get', 'import', 'list', 'update'],
    R\Social::class => ['facebookCreatePost', 'facebookListPosts', 'facebookPublishPost', 'instagramCreatePost', 'instagramListPosts', 'instagramPublishPost', 'linkedinCreatePost', 'linkedinPublishPost', 'pinterestCreatePin', 'pinterestPublishPin'],
    R\Stripe::class => ['getConfig', 'saveConfig'],
    R\Vault::class => ['delete', 'get', 'list', 'set'],
    R\Visitors::class => ['bindToLead', 'identify', 'trackEvent', 'trackVisitor'],
    R\Webhooks::class => ['create', 'delete', 'deliveries', 'eventTypes', 'get', 'list', 'retryDelivery', 'rotateSecret', 'update'],
];

foreach ($baseline as $class => $expectedMethods) {
    $short = substr((string)strrchr($class, '\\'), 1);
    foreach ($expectedMethods as $method) {
        check("{$short}::{$method}() still exists", method_exists($class, $method));
    }
}

echo "\n" . ($failures === 0 ? "ALL PASSED\n" : "{$failures} FAILURE(S)\n");
exit($failures === 0 ? 0 : 1);
