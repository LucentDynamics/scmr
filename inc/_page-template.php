<?php
/**
 * Starter for a new page.
 *
 * Copy this file to its own folder, for example /about/index.php.
 * Keep the three variables below, then replace the sample heading,
 * breadcrumb label, and paragraphs. Includes always use the site root:
 *
 *   require $_SERVER['DOCUMENT_ROOT'] . '/inc/head.php';
 *
 * Links and images stay root-relative: /css/..., /img/..., /valuations/.
 */

$pageTitle = 'Page title | Southern Counties Model Railways';
$pageDescription = 'One or two plain sentences describing this page for search results.';
$canonicalUrl = 'https://www.southerncountiesmodelrailways.com/page-folder/';

require $_SERVER['DOCUMENT_ROOT'] . '/inc/head.php';
require $_SERVER['DOCUMENT_ROOT'] . '/inc/header.php';
require $_SERVER['DOCUMENT_ROOT'] . '/inc/nav.php';
?>

<nav class="breadcrumb-bar" aria-label="Breadcrumb">
  <div class="container">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Page name</li>
    </ol>
  </div>
</nav>

<main id="main">
  <article class="container page-content">
    <h1>Page heading</h1>
    <!-- Replace the paragraph below. It is only here so the layout can be reviewed. -->
    <p>Placeholder copy. Say what this page is for in short, warm sentences. Keep the language plain for collectors and for families sorting a collection.</p>
  </article>

  <div class="container">
    <aside class="valuation-cta" aria-label="Ask for a valuation">
      <hr class="track-rule">
      <h2>Ask for a valuation</h2>
      <p>Call, use WhatsApp, or send a message. Tell us what you have and we will talk it through with you, with no pressure to sell.</p>
      <div class="cta-actions">
        <a class="btn-call" href="tel:+447901656804">Call 07901 656804</a>
        <a class="btn-whatsapp" href="https://wa.me/447901656804" rel="noopener">WhatsApp Grant</a>
        <a class="btn-outline-brand" href="/valuations/">How valuations work</a>
        <a class="btn-outline-brand" href="/contact/">Contact form</a>
      </div>
    </aside>
  </div>
</main>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/inc/footer.php'; ?>
