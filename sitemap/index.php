<?php
$pageTitle = 'Sitemap | Southern Counties Model Railways';
$pageDescription = 'A list of the pages on the Southern Counties Model Railways website, including what we buy and the areas we cover.';
$canonicalUrl = 'https://www.southerncountiesmodelrailways.com/sitemap/';

require $_SERVER['DOCUMENT_ROOT'] . '/inc/head.php';
require $_SERVER['DOCUMENT_ROOT'] . '/inc/header.php';
require $_SERVER['DOCUMENT_ROOT'] . '/inc/nav.php';
?>

<nav class="breadcrumb-bar" aria-label="Breadcrumb">
  <div class="container">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Sitemap</li>
    </ol>
  </div>
</nav>

<main id="main">
  <article class="container page-content">
    <h1>Sitemap</h1>
    <p class="measure">Every public page is listed here. If you would rather talk, call <a href="tel:+447901656804">07901 656804</a>.</p>

    <div class="sitemap-groups">
      <section aria-labelledby="core-heading">
        <h2 id="core-heading">Main pages</h2>
        <ul class="plain-list">
          <li><a href="/">Home</a></li>
          <li><a href="/about/">About</a></li>
          <li><a href="/valuations/">Valuations</a></li>
          <li><a href="/probate/">Probate</a></li>
          <li><a href="/contact/">Contact</a></li>
          <li><a href="/privacy-policy/">Privacy and cookie policy</a></li>
          <li><a href="/disclaimer/">Disclaimer</a></li>
        </ul>
      </section>

      <section aria-labelledby="brands-heading">
        <h2 id="brands-heading">What we buy</h2>
        <ul class="plain-list">
          <li><a href="/what-we-buy/">All scales and gauges</a></li>
          <li><a href="/what-we-buy/hornby/">Hornby</a></li>
          <li><a href="/what-we-buy/bachmann/">Bachmann OO gauge</a></li>
          <li><a href="/what-we-buy/graham-farish/">Graham Farish N gauge</a></li>
          <li><a href="/what-we-buy/wrenn/">Wrenn</a></li>
          <li><a href="/what-we-buy/o-gauge-brass-kits/">O gauge, brass and kits</a></li>
        </ul>
      </section>

      <section aria-labelledby="areas-heading">
        <h2 id="areas-heading">Areas covered</h2>
        <ul class="plain-list">
          <li><a href="/areas-covered/">All areas</a></li>
          <li><a href="/areas-covered/hampshire/">Hampshire</a></li>
          <li><a href="/areas-covered/dorset/">Dorset</a></li>
          <li><a href="/areas-covered/sussex/">Sussex</a></li>
          <li><a href="/areas-covered/wiltshire/">Wiltshire</a></li>
          <li><a href="/areas-covered/surrey/">Surrey</a></li>
        </ul>
      </section>
    </div>
  </article>
</main>

<?php require $_SERVER['DOCUMENT_ROOT'] . '/inc/footer.php'; ?>
