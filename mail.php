<?php
$siteConfig = require __DIR__ . '/include/site-config.php';
require_once __DIR__ . '/include/session.php';
require_once __DIR__ . '/include/lead-storage.php';
require_once __DIR__ . '/include/enquiry-context.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: contact.php');
    exit;
}

$isQuickEnquiry = ($_POST['form_variant'] ?? '') === 'quick';
$invalidUrl = $isQuickEnquiry ? 'contact.php?view=quick&error=invalid' : 'contact.php?error=invalid';

// Reject malformed form values before casting, validating or calling CAPTCHA.
foreach (['csrf_token', 'enquiry_context_token', 'website', 'name', 'email', 'phone', 'message', 'stay_check_in', 'stay_check_out', 'stay_room_count', 'consent', 'g-recaptcha-response', 'form_variant', 'quick_topic'] as $field) {
    if (array_key_exists($field, $_POST) && !is_string($_POST[$field])) {
        header('Location: ' . $invalidUrl, true, 303);
        exit;
    }
}
$csrfToken = (string) ($_POST['csrf_token'] ?? '');
$sessionToken = (string) ($_SESSION['contact_csrf'] ?? '');
if ($csrfToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $csrfToken)) {
    header('Location: ' . $invalidUrl);
    exit;
}

$contactContextToken = $_POST['enquiry_context_token'] ?? '';
$contactContextTokens = $_SESSION['contact_context_tokens'] ?? [];
$storedContext = null;
$contactContextTokenValid = false;
$contextNow = time();
if (
    is_string($contactContextToken)
    && preg_match('/^[a-f0-9]{32}$/D', $contactContextToken)
    && is_array($contactContextTokens)
    && isset($contactContextTokens[$contactContextToken])
    && is_array($contactContextTokens[$contactContextToken])
) {
    $candidateContext = $contactContextTokens[$contactContextToken];
    $issuedAt = isset($candidateContext['issued_at']) && is_numeric($candidateContext['issued_at'])
        ? (int) $candidateContext['issued_at']
        : 0;
    if ($issuedAt > 0 && $issuedAt <= $contextNow + 60 && $issuedAt >= $contextNow - 7200) {
        $storedContext = $candidateContext;
        $contactContextTokenValid = true;
    }
}
$enquiryContext = gj_resolve_enquiry_context(
    $storedContext['type'] ?? 'general',
    $storedContext['slug'] ?? ''
);

$quickTopic = $_POST['quick_topic'] ?? '';
$quickTopics = $isQuickEnquiry ? require __DIR__ . '/include/quick-enquiry-topics.php' : [];
if ($isQuickEnquiry) {
    unset($_SESSION['quick_enquiry_draft']);
    $enquiryContext = gj_resolve_enquiry_context('topic', isset($quickTopics[$quickTopic]) ? $quickTopic : '');
}
$returnUrl = static function (string $error, bool $keepDraft = true) use (
    $enquiryContext, $isQuickEnquiry, $quickTopic, $contactContextTokenValid, $contactContextToken
): string {
    if (!$isQuickEnquiry) {
        $location = gj_contact_context_return_url($enquiryContext, $error);
        if (!$keepDraft || !$contactContextTokenValid) {
            return $location;
        }
        $_SESSION['contact_context_tokens'][$contactContextToken]['retry'] = [
            'expires_at' => time() + 600,
            'error' => $error,
            'name' => substr($_POST['name'] ?? '', 0, 320),
            'email' => substr($_POST['email'] ?? '', 0, 120),
            'phone' => substr($_POST['phone'] ?? '', 0, 20),
            'stay_check_in' => substr($_POST['stay_check_in'] ?? '', 0, 10),
            'stay_check_out' => substr($_POST['stay_check_out'] ?? '', 0, 10),
            'stay_room_count' => substr($_POST['stay_room_count'] ?? '', 0, 3),
            'message' => substr($_POST['message'] ?? '', 0, 8000),
            'consent' => ($_POST['consent'] ?? '') === '1',
        ];
        return $location . '&retry=' . $contactContextToken . '#contact-error';
    }
    if (!$keepDraft) {
        return 'contact.php?view=quick&error=' . $error;
    }
    $retryToken = bin2hex(random_bytes(16));
    $_SESSION['quick_enquiry_draft'] = [
        'token' => $retryToken,
        'expires_at' => time() + 600,
        'error' => $error,
        'name' => substr($_POST['name'] ?? '', 0, 320),
        'email' => substr($_POST['email'] ?? '', 0, 120),
        'message' => substr($_POST['message'] ?? '', 0, 8000),
        'topic' => substr($quickTopic, 0, 70),
    ];
    return 'contact.php?view=quick&error=' . $error . '&retry=' . $retryToken;
};

$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    header('Location: ' . $returnUrl('send', false));
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$consent = trim((string) ($_POST['consent'] ?? ''));
$captcha = trim((string) ($_POST['g-recaptcha-response'] ?? ''));
if ($captcha === '') {
    header('Location: ' . $returnUrl('captcha'));
    exit;
}

$nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
$messageLength = function_exists('mb_strlen') ? mb_strlen($message, 'UTF-8') : strlen($message);

$valid = $name !== ''
    && $nameLength <= 80
    && $email !== ''
    && strlen($email) <= 120
    && !preg_match('/[\r\n]/', $email)
    && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    && strlen($phone) <= 20
    && ($isQuickEnquiry ? $phone === '' : preg_match('/^\+?[0-9 ().\-]+$/D', $phone) && strlen(preg_replace('/\D/', '', $phone)) >= 7)
    && $message !== ''
    && $messageLength <= 2000
    && $consent === '1'
    && (!$isQuickEnquiry || isset($quickTopics[$quickTopic]));

if (!$valid) {
    header('Location: ' . $returnUrl('invalid'));
    exit;
}

$stayDetails = [];
if (!$isQuickEnquiry) {
    $checkIn = trim($_POST['stay_check_in'] ?? '');
    $checkOut = trim($_POST['stay_check_out'] ?? '');
    $roomCount = trim($_POST['stay_room_count'] ?? '');
    $requiresStay = gj_contact_requires_stay_details($enquiryContext['type'], $enquiryContext['slug']);
    if ($requiresStay || $checkIn !== '' || $checkOut !== '' || $roomCount !== '') {
        $timezone = new DateTimeZone('Asia/Kolkata');
        $isDate = static function (string $value) use ($timezone): bool {
            if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)) {
                return false;
            }
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);
            return $date !== false && $date->format('Y-m-d') === $value;
        };
        $today = (new DateTimeImmutable('now', $timezone))->format('Y-m-d');
        $maxRoomCount = count(require __DIR__ . '/include/rooms-data.php');
        if (!$isDate($checkIn) || !$isDate($checkOut) || $checkIn < $today || $checkOut <= $checkIn
            || !preg_match('/^[1-9][0-9]?$/D', $roomCount) || (int) $roomCount > $maxRoomCount) {
            header('Location: ' . $returnUrl('stay-details'));
            exit;
        }
        $stayDetails = ['check_in' => $checkIn, 'check_out' => $checkOut, 'room_count' => (int) $roomCount];
    }
}

$now = time();
$lastSubmission = (int) ($_SESSION['contact_last_submission'] ?? 0);
if ($lastSubmission > 0 && ($now - $lastSubmission) < 30) {
    header('Location: ' . $returnUrl('retry-later'));
    exit;
}
// Apply the session throttle before making a remote CAPTCHA verification request.
$_SESSION['contact_last_submission'] = $now;

$secretKey = trim((string) ($siteConfig['recaptcha_secret'] ?? ''));
if ($secretKey === '' || preg_match('/(?:PASTE_|REPLACE_WITH_|CHANGE_ME|YOUR[_ -]?)/i', $secretKey)) {
    header('Location: ' . $returnUrl('config'));
    exit;
}

$verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
$verifyPayload = http_build_query([
    'secret' => $secretKey,
    'response' => $captcha,
]);
$verifyContext = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n"
            . 'Content-Length: ' . strlen($verifyPayload) . "\r\n",
        'content' => $verifyPayload,
        'timeout' => 8,
        'ignore_errors' => true,
    ],
]);
$response = @file_get_contents($verifyUrl, false, $verifyContext);
if (!is_string($response) && function_exists('curl_init')) {
    $handle = curl_init($verifyUrl);
    if ($handle !== false) {
        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $verifyPayload,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 8,
        ]);
        $curlResponse = curl_exec($handle);
        $curlErrno = curl_errno($handle);
        curl_close($handle);
        $response = ($curlErrno === 0 && is_string($curlResponse)) ? $curlResponse : false;
    }
}
$captchaData = is_string($response) ? json_decode($response) : null;
$siteHost = strtolower((string) parse_url((string) ($siteConfig['site_url'] ?? ''), PHP_URL_HOST));
$captchaHost = is_object($captchaData) ? strtolower((string) ($captchaData->hostname ?? '')) : '';
$allowedCaptchaHosts = array_values(array_unique([
    $siteHost,
    preg_replace('/^www\\./', '', $siteHost),
]));

if (
    !is_object($captchaData)
    || empty($captchaData->success)
    || $captchaHost === ''
    || !in_array($captchaHost, $allowedCaptchaHosts, true)
) {
    header('Location: ' . $returnUrl('captcha'));
    exit;
}

$leadResult = gj_store_lead(
    'contact',
    [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'message' => $message,
        'consent' => true,
        'enquiry_context' => [
            'type' => $enquiryContext['type'],
            'slug' => $enquiryContext['slug'],
            'label' => $enquiryContext['label'],
        ],
    ] + ($stayDetails === [] ? [] : ['stay' => $stayDetails]),
    (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
    $phone,
    ['max_per_ip' => 10, 'max_per_phone' => 5, 'duplicate_window_seconds' => 300]
);
if (empty($leadResult['ok'])) {
    header('Location: ' . $returnUrl(($leadResult['error'] ?? '') === 'rate_limited' ? 'send' : 'storage'));
    exit;
}
$leadReference = $leadResult['reference'];
if (
    $contactContextTokenValid
    && is_array($_SESSION['contact_context_tokens'] ?? null)
    && isset($_SESSION['contact_context_tokens'][$contactContextToken])
) {
    unset($_SESSION['contact_context_tokens'][$contactContextToken]);
}

// A validated exact retry reuses the stored receipt, without a second email
// or conversion event. An unconfirmed notification stays recoverable.
if (!empty($leadResult['duplicate'])) {
    session_regenerate_id(true);
    unset($_SESSION['contact_csrf']);
    $_SESSION['enquiry_received'] = true;
    $_SESSION['enquiry_reference'] = $leadReference;
    $_SESSION['enquiry_notification_sent'] = !empty($leadResult['email_notified']);
    $_SESSION['enquiry_duplicate'] = true;
    header('Location: thank-you.php' . ($isQuickEnquiry ? '?view=quick' : ''), true, 303);
    exit;
}
unset($_SESSION['enquiry_duplicate']);

$recipients = array_values(array_filter((array) ($siteConfig['inquiry_recipients'] ?? []), static function ($value) {
    return is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL);
}));
if ($recipients === []) {
    $fallbackRecipient = trim((string) ($siteConfig['hotel_email'] ?? ''));
    if ($fallbackRecipient !== '' && !preg_match('/[\r\n]/', $fallbackRecipient)
        && filter_var($fallbackRecipient, FILTER_VALIDATE_EMAIL) !== false) {
        $recipients = [$fallbackRecipient];
    }
}

$emailTo = implode(', ', $recipients);
$subjectContext = trim(str_replace(["\r", "\n"], ' ', (string) ($enquiryContext['label'] ?? 'General enquiry')));
if ($subjectContext === '') {
    $subjectContext = 'General enquiry';
}
if (function_exists('mb_substr')) {
    $subjectContext = mb_substr($subjectContext, 0, 80, 'UTF-8');
} else {
    $subjectContext = substr($subjectContext, 0, 80);
}
$subject = 'Enquiry [' . $leadReference . '] - '
    . $enquiryContext['type_label'] . ': ' . $subjectContext . ' - Hotel Garh Jaisal';
$replyTo = str_replace(["\r", "\n"], '', $email);

$body = '<p>Enquiry reference: ' . htmlspecialchars($leadReference, ENT_QUOTES, 'UTF-8') . '</p>';
$body .= "<table border='2px' style='border-collapse:collapse; width:100%;'>";
$body .= '<tr><td style="padding:5px;">Enquiry type</td><td style="padding:5px;">'
    . htmlspecialchars($enquiryContext['type_label'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
$body .= '<tr><td style="padding:5px;">Requested item</td><td style="padding:5px;">'
    . htmlspecialchars($enquiryContext['label'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
$body .= '<tr><td style="padding:5px;">Name</td><td style="padding:5px;">'
    . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</td></tr>';
$body .= '<tr><td style="padding:5px;">Email</td><td style="padding:5px;">'
    . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</td></tr>';
$body .= '<tr><td style="padding:5px;">Phone</td><td style="padding:5px;">'
    . htmlspecialchars($phone !== '' ? $phone : 'Not provided', ENT_QUOTES, 'UTF-8') . '</td></tr>';
if ($stayDetails !== []) {
    $body .= '<tr><td style="padding:5px;">Stay dates and rooms</td><td style="padding:5px;">'
        . htmlspecialchars($stayDetails['check_in'] . ' to ' . $stayDetails['check_out'], ENT_QUOTES, 'UTF-8')
        . ' · ' . $stayDetails['room_count'] . ' room(s)</td></tr>';
}
$body .= '<tr><td style="padding:5px;">Message</td><td style="padding:5px;">'
    . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . '</td></tr>';
$body .= '</table>';

$fromAddress = trim((string) ($siteConfig['hotel_email'] ?? 'info@hotelgarhjaisal.com'));
if (preg_match('/[\r\n]/', $fromAddress) || filter_var($fromAddress, FILTER_VALIDATE_EMAIL) === false) {
    $fromAddress = 'info@hotelgarhjaisal.com';
}
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= 'From: ' . str_replace(["\r", "\n"], '', $fromAddress) . "\r\n";
$headers .= 'Reply-To: ' . $replyTo . "\r\n";

$sent = false;
if ($recipients !== []) {
    try {
        $sent = mail($emailTo, $subject, $body, $headers) === true;
    } catch (Throwable $exception) {
        error_log('Contact enquiry mail delivery failed.');
        $sent = false;
    }
}
gj_record_lead_event($leadReference, $sent ? 'owner_notification_sent' : 'owner_notification_failed');

// The enquiry has already been stored. Do not make the guest resubmit it because mail failed.
session_regenerate_id(true);
unset($_SESSION['contact_csrf']);
$_SESSION['enquiry_received'] = true;
$_SESSION['enquiry_reference'] = $leadReference;
$_SESSION['enquiry_notification_sent'] = $sent;
header('Location: thank-you.php' . ($isQuickEnquiry ? '?view=quick' : ''), true, 303);
exit;
