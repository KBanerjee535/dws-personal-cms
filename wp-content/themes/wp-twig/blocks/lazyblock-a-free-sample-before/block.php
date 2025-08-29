<?php
//A Free Sample Before Australia
?>
<div class="container">
    <div class="content-header text-center">
      <h2 class="section-title"><?php echo $attributes['heading']; ?></h2>
    </div>
    <div class="row">
      <div class="col-12 col-md-6 content-area">
        <?php echo $attributes['left-side-content']; ?>
      </div>
      <div class="col-12 col-md-6">
      <?php if ( isset( $attributes['right-side-image']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['right-side-image']['id'], 'lazy') ?>
      <?php endif; ?>
      </div>
    </div>
    <?php if ( isset($attributes['bottom-text']) && !empty($attributes['bottom-text'])) : ?>
      <div class="row">
          <div class="col-md-12"><?php echo esc_html($attributes['bottom-text']); ?></div>
      </div>
    <?php endif; ?>
    <div class="content-bottom content-button-wrapper text-center">
      <div class="btn-group">
        <a href="<?php echo esc_url($attributes['button1-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['button1-text']); ?></a>
        <a href="<?php echo esc_url($attributes['button2-url']); ?>" class="btn-green"><?php echo esc_html($attributes['button2-text']); ?></a>
      </div>
    </div>
  </div>