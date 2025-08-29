<?php 
// Voice optimize assistancs section
?>
<div class="voice-optimize-assistance">
  <div class="content-header">
    <div class="container">
      <h2 class="title"><?php echo $attributes['heading']; ?></h2>
      <p class="description"><?php echo $attributes['full-width-description']; ?></p>
    </div>
  </div>
  <div class="full-width-image">
    <div class="wave">
      <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/violet-wave.svg" alt="violet wave" class="lazy" width="1920" height="807" />
    </div>
    <div class="container">
    <?php if ( isset( $attributes['full-width-image']['url'] ) ) : ?>
      <?php wp_twig_image($attributes['full-width-image']['id'], 880, 439,'lazy') ?>
    <?php endif; ?>
    </div>
  </div>
  <div class="content-columns voice-search-content">
    <div class="container">
      <div class="row">
        <?php foreach($attributes['columns'] as $inner): ?>
          <div class="col-12 col-md-6">
            <?php echo $inner['column-description-box']; ?>
          </div>
        <?php endforeach; ?>
      </div>
    
    <div class="button-row">
      <a href="<?php echo esc_url($attributes['button-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['button-text']); ?></a>
    </div>
  </div>
  </div>
  <div class="after-image">
    <img data-src="<?php echo get_template_directory_uri() ?>/static/images/why-dws.svg" alt="why dws text" class="lazy" width="155" height="666" />
  </div>
</div>