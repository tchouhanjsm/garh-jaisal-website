<?php
/**
 * Public site configuration.
 * Secrets are intentionally loaded only from site-config.local.php or the
 * GJ_RECAPTCHA_SECRET environment variable and are not stored in this file.
 */
$defaults = [
    'site_url' => 'https://www.hotelgarhjaisal.com',
    'booking_url' => 'https://asiatech.in/booking_engine/index3?token=NjA2Ng==',
    'hotel_phone' => '+917727047567',
    'hotel_phone_display' => '+91 77270 47567',
    'hotel_phone_alt' => '+912992253836',
    'hotel_phone_alt_display' => '+91 2992 253836',
    'whatsapp_url' => 'https://wa.me/917727047567',
    'hotel_email' => 'info@hotelgarhjaisal.com',
    // Existing secondary public contact address, retained from Contact and Directions.
    'hotel_email_alt' => 'mukeshkila@yahoo.com',
    'hotel_map_url' => 'https://maps.app.goo.gl/nAbRiZhv78FSbju48',
    'hotel_tripadvisor_url' => 'https://www.tripadvisor.com/Hotel_Review-g297667-d633869-Reviews-Hotel_Garh_Jaisal_Haveli_Jaisalmer-Jaisalmer_Jaisalmer_District_Rajasthan.html',
    'hotel_social_profiles' => [
        'Instagram' => 'https://www.instagram.com/garhjaisal/',
        'Facebook' => 'https://www.facebook.com/garhjaisal',
        'YouTube' => 'https://www.youtube.com/@garhjaisal',
    ],
    'recaptcha_site_key' => '6LcPO8wqAAAAAKCGR-vt2pvgN8d0lj3flL7_DDtY',
    'recaptcha_secret' => '',
    // Owner-approved: keep both GA4 IDs; shared page head loads gtag.js once and configures each ID once.
    'analytics_ids' => ['G-0C646S1FQ0', 'G-6S5PCEVXH4'],
    // Configure real recipients in site-config.local.php on the server.
    'inquiry_recipients' => [],
    // Owner-confirmed weekday numbers (0=Sunday ... 6=Saturday) or weekday names.
    'restaurant_closed_days' => [],
    // Zero leaves same-day cut-off disabled until owner supplies a value in minutes.
    'restaurant_same_day_cutoff_minutes' => 0,
    // Owner-only media dashboard credentials; set only in site-config.local.php.
    'media_admin_auth' => ['username' => '', 'password_hash' => ''],
    // Trusted signers and HMAC secret for fixed page-image approvals; never commit real values.
    'media_approvers' => [],
    'media_approval_hmac_key' => '',
];

$local = __DIR__ . '/site-config.local.php';
$overrides = is_file($local) ? require $local : [];
if (!is_array($overrides)) {
    $overrides = [];
}

$config = array_replace($defaults, $overrides);

$environmentSecret = getenv('GJ_RECAPTCHA_SECRET');
if (is_string($environmentSecret) && $environmentSecret !== '') {
    $config['recaptcha_secret'] = $environmentSecret;
}

$mediaApprovalKey = getenv('GJ_MEDIA_APPROVAL_HMAC_KEY');
if (is_string($mediaApprovalKey) && $mediaApprovalKey !== '') {
    $config['media_approval_hmac_key'] = $mediaApprovalKey;
}

// Optional JSON-list override for deployments that inject owner identities as environment config.
$mediaApproversJson = getenv('GJ_MEDIA_APPROVERS_JSON');
if (is_string($mediaApproversJson) && $mediaApproversJson !== '') {
    $decodedMediaApprovers = json_decode($mediaApproversJson);
    $validMediaApprovers = is_array($decodedMediaApprovers);
    $normalizedMediaApprovers = [];
    if ($validMediaApprovers) {
        foreach ($decodedMediaApprovers as $approver) {
            if (!is_string($approver) || trim($approver) === '') {
                $validMediaApprovers = false;
                break;
            }
            $normalizedMediaApprovers[] = trim($approver);
        }
    }
    // Invalid explicit environment configuration fails closed rather than retaining a stale allowlist.
    $config['media_approvers'] = $validMediaApprovers
        ? array_values(array_unique($normalizedMediaApprovers))
        : [];
}

return $config;
