<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/json; charset=utf-8');
function respond(int $status, array $data): never
{
  http_response_code($status);
  echo json_encode($data);
  exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, ['ok' => false, 'message' => 'Method not allowed.']);
if (!empty($_POST['website'])) respond(400, ['ok' => false, 'message' => 'Unable to process this request.']);
$token = (string)($_POST['csrf_token'] ?? '');
if (!$token || !hash_equals(csrf_token(), $token)) respond(403, ['ok' => false, 'message' => 'Your session expired. Refresh the page and try again.']);
$now = time();
$_SESSION['enquiry_times'] = array_values(array_filter($_SESSION['enquiry_times'] ?? [], fn($t) => $t > $now - 3600));
if (count($_SESSION['enquiry_times']) >= MAX_ENQUIRIES_PER_HOUR) respond(429, ['ok' => false, 'message' => 'Too many enquiries from this session. Please try again later.']);
function field(string $key, int $max = 200): string
{
  return trim(mb_substr(strip_tags((string)($_POST[$key] ?? '')), 0, $max));
}
$name = field('full_name', 100);
$email = field('email', 190);
$mobile = field('mobile', 20);
$type = field('application_type', 80);
$allowed = ['Card Protection Plan', 'Credit Card Service Enquiry', 'Rewards & Cashback Enquiry', 'Card Limit Upgrade Enquiry', 'Card Application Assistance', 'Transaction Enquiry', 'Other'];
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+\s()\-]{8,20}$/', $mobile) || !in_array($type, $allowed, true) || empty($_POST['consent'])) respond(422, ['ok' => false, 'message' => 'Please check the required fields and try again.']);
$dob = field('dob', 10);
if ($dob !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) || strtotime($dob) === false || strtotime($dob) > time())) respond(422, ['ok' => false, 'message' => 'Please enter a valid date of birth.']);
$pincode = field('pincode', 6);
if ($pincode !== '' && !preg_match('/^\d{6}$/', $pincode)) respond(422, ['ok' => false, 'message' => 'Please enter a valid 6-digit PIN code.']);
$plan = field('plan', 50);
$city = field('city', 80);
$state = field('state', 80);
$message = field('message', 2000);
$reference = field('reference', 60);
$existing = field('existing_customer', 3);
$method = field('contact_method', 20);
$ref = 'AB-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$submitted = date('d M Y, h:i A');
if (!file_exists(__DIR__ . '/vendor/autoload.php')) respond(503, ['ok' => false, 'message' => 'The enquiry email service is not configured yet. Please contact the website administrator.']);
require __DIR__ . '/vendor/autoload.php';
if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) respond(503, ['ok' => false, 'message' => 'The email library is unavailable. Please contact the website administrator.']);
if (!SMTP_HOST || !SMTP_USERNAME || !SMTP_PASSWORD || !filter_var(PRIMARY_EMAIL, FILTER_VALIDATE_EMAIL) || !filter_var(SECONDARY_EMAIL, FILTER_VALIDATE_EMAIL)) respond(503, ['ok' => false, 'message' => 'The enquiry email service is not configured yet. Please contact the website administrator.']);
$body = "Enquiry Reference: $ref\nApplicant: $name\nEmail: $email\nMobile: $mobile\nEnquiry Type: $type\nProtection Plan: " . ($plan ?: 'Not selected') . "\nCity: $city\nState: $state\nPIN Code: $pincode\nDate of Birth: $dob\nExisting Customer: $existing\nPreferred Contact: $method\nApplication Reference: $reference\nAdditional Information: $message\nSubmitted: $submitted\n\nNo payment-card credentials were requested or included.";
try {
  $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
  $mail->isSMTP();
  $mail->Host = SMTP_HOST;
  $mail->SMTPAuth = true;
  $mail->Username = SMTP_USERNAME;
  $mail->Password = SMTP_PASSWORD;
  $mail->SMTPSecure = SMTP_ENCRYPTION;
  $mail->Port = SMTP_PORT;
  $mail->CharSet = 'UTF-8';
  $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
  $mail->addAddress(PRIMARY_EMAIL);
  $mail->addAddress(SECONDARY_EMAIL);
  $mail->addReplyTo($email, $name);
  $mail->Subject = 'New Axis Bank Enquiry - ' . $ref;
  $mail->Body = $body;
  $mail->send();
  $_SESSION['enquiry_times'][] = $now;
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  respond(200, ['ok' => true, 'reference' => $ref, 'type' => $type, 'csrf' => csrf_token(), 'message' => 'Your enquiry has been received. Our team can follow up using your selected contact method.']);
} catch (Throwable $e) {
  error_log('Axis Bank mail error: ' . $e->getMessage());
  respond(500, ['ok' => false, 'message' => 'We could not send your enquiry right now. Please try again later or use the configured contact details.']);
}
