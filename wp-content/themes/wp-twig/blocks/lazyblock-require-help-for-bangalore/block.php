<?php 
//require help for bangalore
?>
<div class="require-help-bangalore">
  <div class="container">
    <h2 class="section-title"><?php echo esc_html($attributes['section-heading']); ?></h2>
    <p class="section-desc"><?php echo esc_html($attributes['section-description']); ?></p>
    <div class="content-rows">
      <?php foreach($attributes['content-rows'] as $inner): ?>
        <div class="row">
          <div class="col-12 col-md-3">
          <?php if ( isset( $inner['content-image']['url'] ) ) : ?>   
            <?php wp_twig_image($inner['content-image']['id'], 'lazy') ?>
          <?php endif; ?> 
          </div>
          <div class="col-12 col-md-9">
            <h3 class="content-title"><?php echo esc_html($inner['content-title']); ?></h3>
            <div class="content-desc"><?php echo $inner['content-description']; ?></div>
          </div>
        </div>
      <?php endforeach; ?>  
    </div>
    <div class="button-row">
      <a href="<?php echo esc_url($attributes['button-url']); ?>" class="btn-blue"><?php echo esc_html($attributes['button-text']); ?></a>
    </div>
  </div>
</div>