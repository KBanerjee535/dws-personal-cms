<?php
/**
 * Industry Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="home-industry__slider">
  <div class="container">
    <h2 class="section-title"><?php echo esc_html($attributes['section-title']); ?></h2>
    <div class="image-gallery swiper-container">
      <div class="swiper-wrapper">
        <?php foreach( $attributes['image-gallery'] as $inner ): ?>
          <div class="swiper-slide">
            <?php if ( isset( $inner['image']['url'] ) ) : ?>
              <?php wp_twig_image($inner['image']['id'], 0, 0, 'swiper-lazy', false) ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
