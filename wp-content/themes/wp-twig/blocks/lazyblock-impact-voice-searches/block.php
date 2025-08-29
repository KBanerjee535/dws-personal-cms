<?php 
//Impact Voice Searches Section
?>
<div class="impact-voice-search">
  <div class="sections">
<div class="before-image">
  <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/voice-searches-watermark.svg" alt="voice search watermark text" class="lazy" width="122" height="1077" />
</div>
<div class="block-dots-before">
  <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/dots-image.svg" alt="dots-img" width="213" height="473" class="lazy"  />
</div>
  <div class="container">
    <div class="content-header">
      <h2 class="section-title"><?php echo $attributes['heading']; ?></h2>
      <p class="section-desc"><?php echo esc_html($attributes['description']); ?></p>
    </div>
    <div class="content-with-image">
      <?php foreach($attributes['content-rows'] as $inner): ?>
        <div class="row">
          <div class="col-12 col-xl-6 content-image">
            <?php if ( isset( $inner['images']['url'] ) ) : ?>
              <?php wp_twig_image($inner['images']['id'], 'lazy'); ?>
            <?php endif; ?>
          </div>
          <div class="col-12 col-xl-6 content-desc">
            <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/cirlce-blue.svg" alt="circle blue" width="35" height="35" class="lazy" />
            <?php if(isset($inner['content-title'])): ?>
            <h3 class="content-title"><?php echo $inner['content-title']; ?></h3>
            <?php endif; ?>
            <?php echo $inner['content-description']; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="content-footer">
      <div class="full-width-desc"><?php echo $attributes['full-width-description']; ?></div>
      <div class="link-group"><?php echo $attributes['link-group-section']; ?></div>
      <div class="button-group">
        <a href="<?php echo esc_url($attributes['button1-url']) ?>" class="btn-ghost"><?php echo esc_html($attributes['button1-text']); ?></a>
        <a href="<?php echo esc_url($attributes['button2-url']) ?>" class="btn-green"><?php echo esc_html($attributes['button2-text']); ?></a>
      </div>
      <div class="full-width-desc2"><?php echo $attributes['full-width-description-2']; ?></div>
    </div>
  </div>
  <div class="block-dots-after">
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/dots-image.svg" alt="dots-img" width="213" height="473" class="lazy"  />
  </div>
  </div>
</div>