<?php
/**
 * Document head for every page.
 * Set $pageTitle, $pageDescription and $canonicalUrl before including this file.
 */
if (!isset($pageTitle) || $pageTitle === '') {
    $pageTitle = 'Southern Counties Model Railways';
}
if (!isset($pageDescription) || $pageDescription === '') {
    $pageDescription = 'We buy model railway collections across the South Coast and the UK, including large and high-value collections, with no upper price limit.';
}
if (!isset($canonicalUrl) || $canonicalUrl === '') {
    $canonicalUrl = 'https://www.southerncountiesmodelrailways.com/';
}

if (!function_exists('scmr_h')) {
    function scmr_h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$scmrSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => 'Southern Counties Model Railways',
    'url' => 'https://www.southerncountiesmodelrailways.com/',
    'image' => 'https://www.southerncountiesmodelrailways.com/img/logo/southern-counties-model-railways-logo.png',
    'telephone' => '+447901656804',
    'email' => 'info@southerncountiesmodelrailways.com',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Cosy Glen, New Inn Lane',
        'addressLocality' => 'Bartley',
        'addressRegion' => 'Hampshire',
        'postalCode' => 'SO42 2LS',
        'addressCountry' => 'GB',
    ],
    'areaServed' => 'Southern England',
    'description' => 'Premier buyer of model railway collections on the South Coast and across the UK, including large and high-value collections.',
    'sameAs' => [
        'https://www.facebook.com/southerncountiesmodelrailways/',
    ],
];
?>
<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo scmr_h($pageTitle); ?></title>
  <meta name="description" content="<?php echo scmr_h($pageDescription); ?>">
  <link rel="canonical" href="<?php echo scmr_h($canonicalUrl); ?>">

  <link rel="icon" href="/img/logo/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" href="/img/logo/favicon-32x32.png" sizes="32x32">
  <link rel="apple-touch-icon" href="/img/logo/apple-touch-icon.png">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_GB">
  <meta property="og:site_name" content="Southern Counties Model Railways">
  <meta property="og:title" content="<?php echo scmr_h($pageTitle); ?>">
  <meta property="og:description" content="<?php echo scmr_h($pageDescription); ?>">
  <meta property="og:url" content="<?php echo scmr_h($canonicalUrl); ?>">
  <meta property="og:image" content="https://www.southerncountiesmodelrailways.com/img/logo/southern-counties-model-railways-logo.png">

  <script type="application/ld+json"><?php echo json_encode($scmrSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link href="/css/scmr-styles.css" rel="stylesheet">

  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('consent', 'default', {
      analytics_storage: 'denied',
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      wait_for_update: 500
    });
  </script>
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-3F0LHDY7DS"></script>
  <script>
    gtag('js', new Date());
    gtag('config', 'G-3F0LHDY7DS');
  </script>
</head>
<body>
