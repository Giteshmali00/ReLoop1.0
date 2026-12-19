<?php
declare(strict_types=1);
/**
 * Home. Page template used by every public page:
 *   1. bootstrap  2. guard call (none: public)  3. $page / $title / $pageCss  4. head + header  5. <main id="main">  6. footer + scripts
 * The markup below is static; assets/js/pages/home.js fills the elements that carry ids.
 */
require_once __DIR__ . '/includes/bootstrap.php';

$page = 'home';
$title = 'Buy, sell, donate and exchange on campus';
$pageCss = ['pages/home.css'];
$searchLarge = true;

require __DIR__ . '/includes/layout/head.php';
require __DIR__ . '/includes/layout/header.php';
?>
<main id="main">
  <section class="hero" aria-labelledby="hero-title">
    <div class="container hero__inner">
      <p class="hero__eyebrow">Campus reuse marketplace</p>
      <h1 class="hero__title" id="hero-title">Give campus things a second life</h1>
      <p class="hero__sub">Verified students buy, sell, donate and exchange books, lab gear, bikes and more. Meet on campus, hand it over, done. No online payments.</p>
      <?php require __DIR__ . '/includes/partials/search-bar.php'; ?>
      <div class="hero__actions">
        <a class="btn btn--primary" data-student-only href="<?= e(url('add-listing.php')) ?>">List an item</a>
        <a class="btn btn--secondary" href="<?= e(url('browse.php')) ?>">Browse everything</a>
      </div>
    </div>
  </section>

  <section class="section container" aria-labelledby="home-cat-title">
    <div class="section__head"><h2 class="section__title" id="home-cat-title">Browse by category</h2></div>
    <div id="home-categories"></div>
  </section>

  <section class="section container" aria-labelledby="home-latest-title">
    <div class="section__head">
      <h2 class="section__title" id="home-latest-title">Latest listings</h2>
      <a class="btn btn--ghost btn--sm" href="<?= e(url('browse.php')) ?>">View all</a>
    </div>
    <div id="home-listings"></div>
  </section>

  <section class="section container" aria-labelledby="home-clearance-title">
    <div class="clearance-banner">
      <div class="clearance-banner__text">
        <h2 class="clearance-banner__title" id="home-clearance-title">Graduating soon? Clear out in one go.</h2>
        <p>List single items or bundle them together, and pass them on to a junior before you leave campus.</p>
      </div>
      <a class="btn btn--primary" href="<?= e(url('clearance.php')) ?>">Graduation Clearance</a>
    </div>
  </section>

  <section class="section container" aria-labelledby="home-how-title">
    <div class="section__head"><h2 class="section__title" id="home-how-title">How it works</h2></div>
    <ol class="steps">
      <li class="steps__item"><span class="steps__num" aria-hidden="true">1</span><h3 class="steps__title">List</h3><p>Add photos, a price (or free) and a pickup area. An admin approves it.</p></li>
      <li class="steps__item"><span class="steps__num" aria-hidden="true">2</span><h3 class="steps__title">Request</h3><p>A verified student sends a request. The owner picks one person.</p></li>
      <li class="steps__item"><span class="steps__num" aria-hidden="true">3</span><h3 class="steps__title">Meet on campus</h3><p>Agree a public place and time, hand the item over and settle up in person.</p></li>
      <li class="steps__item"><span class="steps__num" aria-hidden="true">4</span><h3 class="steps__title">Review</h3><p>Rate each other so the next student knows who to trust.</p></li>
    </ol>
  </section>

  <section class="container home-stats-wrap" aria-label="ReLoop in numbers">
    <div id="home-stats" class="stat-grid" hidden></div>
  </section>
</main>
<?php
require __DIR__ . '/includes/layout/footer.php';
require __DIR__ . '/includes/layout/scripts.php';
