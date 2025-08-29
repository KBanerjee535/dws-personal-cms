<?php
/**
 * Section 2 - About Us Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="home-section__3">
  <div class="container">
    <div class="row">
      <div class="col-md-3 shadow-text">
        <span class="shd-txt"><?php echo $attributes['section-title']; ?></span>
      </div>
      <div class="col-12 col-md-5">
        <h2 class="section-title"><?php echo esc_html( $attributes['section-title'] ); ?></h2>
        <div class="section-desc">
          <?php echo $attributes['section-description']; ?>
        </div>
        <a href="<?php echo esc_html($attributes['button-url'] ); ?>" class="btn"><?php echo esc_html($attributes['section-button-text'] ); ?></a>
      </div>
      <div class="col-12 col-md-4">
      <?php if ( isset( $attributes['section-image']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['section-image']['id']) ?>
      <?php endif; ?>
      </div>
    </div>
  </div>
</section>