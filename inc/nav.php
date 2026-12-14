<?php
$scmrPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$scmrPath = rtrim((string) $scmrPath, '/');
if ($scmrPath === '') {
    $scmrPath = '/';
}

$scmrNav = [
    '/' => 'Home',
    '/about' => 'About',
    '/valuations' => 'Valuations',
    '/probate' => 'Probate',
    '/what-we-buy' => 'What we buy',
    '/areas-covered' => 'Areas covered',
    '/contact' => 'Contact',
];
?>
<nav class="navbar navbar-expand-lg navbar-dark site-nav" aria-label="Main">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Open menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav">
        <?php foreach ($scmrNav as $scmrHref => $scmrLabel) :
            $scmrExact = $scmrPath === $scmrHref;
            $scmrPrefix = $scmrHref . '/';
            $scmrSection = $scmrHref !== '/' && substr($scmrPath, 0, strlen($scmrPrefix)) === $scmrPrefix;
            $scmrCurrent = $scmrExact || $scmrSection;
            $scmrUrl = $scmrHref === '/' ? '/' : $scmrHref . '/';
            ?>
          <li class="nav-item">
            <a class="nav-link<?php echo $scmrCurrent ? ' active' : ''; ?>" href="<?php echo scmr_h($scmrUrl); ?>"<?php echo $scmrExact ? ' aria-current="page"' : ''; ?>><?php echo scmr_h($scmrLabel); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>
<script>
document.addEventListener("DOMContentLoaded", function () {
  var collapse = document.getElementById("mainNav");
  var banner = document.getElementById("cookie-banner");
  var toggler = document.querySelector(".navbar-toggler");
  if (!collapse) {
    return;
  }

  function fitMenu() {
    if (window.innerWidth >= 992) {
      collapse.style.maxHeight = "";
      collapse.style.overflowY = "";
      return;
    }
    var top = collapse.getBoundingClientRect().top;
    var limit = window.innerHeight;
    if (banner && !banner.hidden) {
      limit = Math.min(limit, banner.getBoundingClientRect().top);
    }
    collapse.style.overflowY = "auto";
    collapse.style.maxHeight = Math.max(160, Math.round(limit - top - 2)) + "px";
  }

  window.addEventListener("resize", fitMenu);
  document.addEventListener("shown.bs.collapse", fitMenu);
  if (toggler) {
    toggler.addEventListener("click", function () {
      window.setTimeout(fitMenu, 0);
      window.setTimeout(fitMenu, 400);
    });
  }
  if (banner && window.MutationObserver) {
    new MutationObserver(fitMenu).observe(banner, { attributes: true, attributeFilter: ["hidden"] });
  }
  fitMenu();
});
</script>
