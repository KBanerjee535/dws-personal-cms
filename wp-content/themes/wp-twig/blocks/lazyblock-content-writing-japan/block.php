<?php
// Content Writing Japan Section
?>
<div class="voice-optimize-assistance">
  <div class="content-header">
    <div class="container">
      <h2 class="title"><?php echo $attributes['section-heading']; ?></h2>
    </div>
  </div>
  <div class="content-columns">
    <div class="container">
      <div class="row">
        <?php foreach($attributes['columns'] as $inner): ?>
          <div class="col-12 col-md-6">
            <?php echo $inner['column-description-box']; ?>
          </div>
        <?php endforeach; ?>
      </div>
    

  </div>
  </div>
  <div class="full-width-image">
    <div class="wave">
      <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/japan-content-graphic.svg" alt="violet wave" class="lazy" width="1920" height="807" />
    </div>
    <div class="container">
    <?php if ( isset( $attributes['full-width-image']['url'] ) ) : ?>
      <?php wp_twig_image($attributes['full-width-image']['id'], 880, 439,'lazy') ?>
    <?php endif; ?>
    <div class="button-row">
        <p class="description"><?php echo $attributes['full-width-description']; ?></p>
    </div>
    </div>
  </div>
</div>