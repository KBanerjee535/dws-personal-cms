  <?php

/**
 * Banner Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<div class="home-page-banner">

<section class="home-banner">
  <div class="swiper-container">
    <div class="swiper-wrapper">
      <?php
      $index = 0;
      foreach ($attributes['banner-content-repeater'] as $inner) : ?>
        <div class="swiper-slide">
          <div class="container">
            <div class="row">
              <div class="col-12 col-md-6 banner-scene">
                <?php if (isset($inner['banner-image']['url'])) : ?>
                  <?php wp_twig_image($inner['banner-image']['id'], 567, 470, 'swiper-lazy', true, true) ?>
                <?php endif; ?>
              </div>
              <div class="col-12 col-md-6 banner-content">
                <h1 class="banner-title opacity-0"><?php echo $inner['banner-title']; ?></h1>
                <?php if (isset($inner['banner-description'])) : ?>
                  <p class="banner-desc"><?php echo esc_html($inner['banner-description']); ?></p>
                <?php endif ?>
                <a href="<?php echo esc_html($inner['btn-url']); ?>" class="banner-btn"><?php echo esc_html($inner['btn-text']); ?></a>
              </div>
            </div>
          </div>
        </div>
      <?php
        $index = $index + 1;
      endforeach;
      ?>
    </div>
    <!-- Add Pagination -->
    <div class="swiper-pagination"></div>
  </div>
</section>
</div>