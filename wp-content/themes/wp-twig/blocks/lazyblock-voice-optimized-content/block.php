<?php
// Voice Optimized Content Service Section
?>
<div class="voice-optimized-content">
  <div class="before-image">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/optimize-content-watermark.svg" alt="optimize content" class="lazy" width="232" height="1157" />
  </div>
  <div class="container">
    <div class="content-header">
      <h2 class="title"><?php echo $attributes['heading']; ?></h2>
      <p class="description"><?php echo esc_html($attributes['full-width-description']); ?></p>
    </div>
    <div class="row">
      <div class="col-12 col-md-6 left-image">
        <?php if ( isset( $attributes['left-side-image']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['left-side-image']['id'], 594, 464,'lazy') ?>
        <?php endif; ?>
      </div>
      <div class="col-12 col-md-6 right-content">
        <?php echo $attributes['right-side-content']; ?>
      </div>
    </div>
    <div class="content-bottom">
      <div class="description"><?php echo $attributes['bottom-full-width-content']; ?></div>
      <div class="btn-group">
        <a href="<?php echo esc_url($attributes['button1-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['button1-text']); ?></a>
        <a href="<?php echo esc_url($attributes['button2-url']); ?>" class="btn-green"><?php echo esc_html($attributes['button2-text']); ?></a>
      </div>
    </div>
  </div>
</div>