<?php
/**
 * Contact page and enquiry form.
 * The form is handled here, before any HTML is sent, so a successful
 * submission can redirect and avoid a second send on refresh.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    $scmrHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $scmrHttps,
    ]);
    session_start();
}

require $_SERVER['DOCUMENT_ROOT'] . '/inc/enquiry-mail.php';

if (empty($_SESSION['scmr_csrf'])) {
    $_SESSION['scmr_csrf'] = bin2hex(random_bytes(32));
}

$scmrFields = ['name', 'email', 'phone', 'area', 'items', 'message'];
$values = array_fill_keys($scmrFields, '');
$errors = [];
$sent = isset($_GET['sent']) && $_GET['sent'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sent = false;

    if (trim((string) ($_POST['company_website'] ?? '')) !== '') {
        header('Location: /contact/?sent=1', true, 303);
        exit;
    }

    $token = (string) ($_POST['csrf'] ?? '');
    if ($token === '' || !hash_equals($_SESSION['scmr_csrf'], $token)) {
        $errors['form'] = 'That form has expired. Please send it again.';
    }

    foreach ($scmrFields as $field) {
        $raw = str_replace(["\r", "\n"], ' ', trim(strip_tags((string) ($_POST[$field] ?? ''))));
        if ($field === 'items' || $field === 'message') {
            $raw = trim(strip_tags((string) ($_POST[$field] ?? '')));
            $raw = str_replace("\r\n", "\n", $raw);
            $raw = str_replace("\r", "\n", $raw);
        }
        $values[$field] = $raw;
    }

    $limits = ['name' => 100, 'email' => 254, 'phone' => 40, 'area' => 80, 'items' => 5000, 'message' => 5000];
    foreach ($limits as $field => $limit) {
        $values[$field] = scmr_limit_text($values[$field], $limit);
    }

    if ($values['name'] === '') {
        $errors['name'] = 'Please tell us your name.';
    }
    if ($values['email'] === '' || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please give an email address we can reply to.';
    }
    if ($values['phone'] !== '' && !preg_match('/^[0-9+\s().-]{6,40}$/', $values['phone'])) {
        $errors['phone'] = 'Please check the phone number, or leave it blank.';
    }
    if ($values['area'] === '') {
        $errors['area'] = 'Please give your town or postcode.';
    }
    if ($values['items'] === '') {
        $errors['items'] = 'Please tell us what you would like to sell, even if it is only a rough note.';
    }

    if ($errors === []) {
        $delivered = scmr_send_enquiry($values);
        if ($delivered) {
            $_SESSION['scmr_csrf'] = bin2hex(random_bytes(32));
            header('Location: /contact/?sent=1', true, 303);
            exit;
        }
        $errors['form'] = 'We could not send that message just now. Please call 07901 656804 or email info@southerncountiesmodelrailways.com.';
    }
}

$pageTitle = 'Contact Grant | Southern Counties Model Railways';
$pageDescription = 'Call, WhatsApp or write to Grant at Southern Counties Model Railways in Bartley, Hampshire. Phone 07901 656804. Free, no-obligation valuation enquiries.';
$canonicalUrl = 'https://www.southerncountiesmodelrailways.com/contact/';

require $_SERVER['DOCUMENT_ROOT'] . '/inc/head.php';
require $_SERVER['DOCUMENT_ROOT'] . '/inc/header.php';
require $_SERVER['DOCUMENT_ROOT'] . '/inc/nav.php';

function scmr_limit_text(string $value, int $limit): string
{
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($value) > $limit) {
            return mb_substr($value, 0, $limit);
        }

        return $value;
    }

    if (strlen($value) > $limit) {
        return substr($value, 0, $limit);
    }

    return $value;
}

function scmr_field_invalid(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . $field . '-error"' : '';
}
?>

<nav class="breadcrumb-bar" aria-label="Breadcrumb">
  <div class="container">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Contact</li>
    </ol>
  </div>
</nav>

<main id="main">
  <article class="container page-content">
    <h1>Contact Grant</h1>
    <p class="measure">You will reach Grant, not a call centre. A phone call or a WhatsApp message is often the easiest start. The form is here if you would rather write, or if you want to send a list of what you have.</p>

    <ul class="contact-list">
      <li>Phone: <a href="tel:+447901656804">07901 656804</a></li>
      <li>WhatsApp: <a href="https://wa.me/447901656804" rel="noopener">Message Grant</a></li>
      <li>Email: <a href="mailto:info@southerncountiesmodelrailways.com">info@southerncountiesmodelrailways.com</a></li>
    </ul>
    <address class="studio-address">
      Cosy Glen<br>
      New Inn Lane<br>
      Bartley<br>
      Hampshire<br>
      SO42 2LS
    </address>

    <section class="page-section" aria-labelledby="form-heading">
      <h2 id="form-heading">Send a valuation enquiry</h2>
      <?php if ($sent) : ?>
        <p class="form-success" role="status">Thank you. Your message has been sent. If you do not hear back within a couple of days, please call 07901 656804.</p>
      <?php endif; ?>
      <?php if (isset($errors['form'])) : ?>
        <p class="form-error" role="alert"><?php echo scmr_h($errors['form']); ?></p>
      <?php endif; ?>
      <p class="form-note">Fields marked “required” need an answer. The others can be left blank.</p>

      <form method="post" action="/contact/" novalidate>
        <input type="hidden" name="csrf" value="<?php echo scmr_h($_SESSION['scmr_csrf']); ?>">
        <div class="hp-field" aria-hidden="true">
          <label for="company-website">Leave this field empty</label>
          <input id="company-website" name="company_website" type="text" tabindex="-1" autocomplete="off" value="">
        </div>

        <div class="form-field">
          <label for="name">Your name (required)</label>
          <input id="name" name="name" type="text" required maxlength="100" autocomplete="name" value="<?php echo scmr_h($values['name']); ?>"<?php echo scmr_field_invalid($errors, 'name'); ?>>
          <?php if (isset($errors['name'])) : ?><p class="form-error" id="name-error"><?php echo scmr_h($errors['name']); ?></p><?php endif; ?>
        </div>

        <div class="form-field">
          <label for="email">Email (required)</label>
          <input id="email" name="email" type="email" required maxlength="254" autocomplete="email" inputmode="email" value="<?php echo scmr_h($values['email']); ?>"<?php echo scmr_field_invalid($errors, 'email'); ?>>
          <?php if (isset($errors['email'])) : ?><p class="form-error" id="email-error"><?php echo scmr_h($errors['email']); ?></p><?php endif; ?>
        </div>

        <div class="form-field">
          <label for="phone">Phone</label>
          <input id="phone" name="phone" type="tel" maxlength="40" autocomplete="tel" inputmode="tel" value="<?php echo scmr_h($values['phone']); ?>"<?php echo scmr_field_invalid($errors, 'phone'); ?>>
          <?php if (isset($errors['phone'])) : ?><p class="form-error" id="phone-error"><?php echo scmr_h($errors['phone']); ?></p><?php endif; ?>
        </div>

        <div class="form-field">
          <label for="area">Town or postcode (required)</label>
          <input id="area" name="area" type="text" required maxlength="80" autocomplete="postal-code" value="<?php echo scmr_h($values['area']); ?>"<?php echo scmr_field_invalid($errors, 'area'); ?>>
          <?php if (isset($errors['area'])) : ?><p class="form-error" id="area-error"><?php echo scmr_h($errors['area']); ?></p><?php endif; ?>
        </div>

        <div class="form-field">
          <label for="items">Items to sell (required)</label>
          <textarea id="items" name="items" required maxlength="5000"<?php echo scmr_field_invalid($errors, 'items'); ?>><?php echo scmr_h($values['items']); ?></textarea>
          <?php if (isset($errors['items'])) : ?><p class="form-error" id="items-error"><?php echo scmr_h($errors['items']); ?></p><?php endif; ?>
        </div>

        <div class="form-field">
          <label for="message">Message</label>
          <textarea id="message" name="message" maxlength="5000"><?php echo scmr_h($values['message']); ?></textarea>
        </div>

        <button class="btn-call" type="submit">Send message</button>
      </form>
    </section>
  </article>
</main>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/inc/footer.php'; ?>
