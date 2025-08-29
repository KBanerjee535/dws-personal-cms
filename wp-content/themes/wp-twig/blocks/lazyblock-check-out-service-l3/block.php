<?php
//Check out service Location : Chennai
?>
<div class="check-out-service-l3 check-service">
  <div class="before-image">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/logo_background_water mark1.svg" alt="logo watermark" class="lazy" width="625" height="498" />
  </div>
  <div class="container">
    <h2 class="section-title"><?php echo esc_html($attributes['section-heading']); ?></h2>
    <div class="check-lists row">
      <?php foreach($attributes['service-box'] as $inner): ?>
        <div class="col-12 col-md-6 col-lg-4 list-items">

          <?php if ($attributes['template'] == 'image-content'): ?>

            <a class="list-item-box image-content" href="<?php echo esc_url($inner['box-link']); ?>">
                <?php wp_twig_image($inner['image-content']['id'], 'lazy', false); ?>
            </a>
          <?php endif; ?>

          <?php if ($attributes['template'] == 'text-content'): ?>
            <div class="list-item-box" data-url="<?php echo esc_url($inner['box-link']); ?>">
              <?php if (isset($inner['box-title'])): ?>
                <h3 class="box-title"><?php echo $inner['box-title']; ?></h3>
              <?php endif; ?>
              <?php if ( isset( $inner['box-icon']['url'] ) ) : ?>
                <?php wp_twig_image($inner['box-icon']['id'], 'lazy', false); ?>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="button-row">
      <a href="<?php echo esc_url($attributes['button-url']); ?>" class="btn-blue"><?php echo esc_html($attributes['button-text']); ?></a>
    </div>
  </div>
  <div class="after-image">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/service.svg" alt="service watermark" class="lazy" width="167" height="645" />
  </div>
</div>