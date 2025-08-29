<?php 
//content writing for bangalore
?>
<div class="content-writing-bangalore">
  <div class="top-section container">
    <div class="row">
      <div class="col-12 col-xl-6">
        <h2 class="section-title"><?php echo $attributes['section-heading']; ?></h2>
      </div>
      <div class="col-12 col-xl-6">
        <div class="section-desc"><?php echo $attributes['section-description']; ?></div>
      </div>
    </div>
  </div>
  <div class="middle-section container">
    <div class="row">
      <div class="col-12 col-xl-6 left-image">
        <?php if ( isset( $attributes['left-side-image']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['left-side-image']['id'], 'lazy', false); ?>
        <?php endif; ?>
      </div>
      <div class="col-12 col-xl-6">
        <h3 class="content-title"><?php echo $attributes['right-side-title']; ?></h3>
        <div class="content-desc"><?php echo $attributes['right-side-content']; ?></div>
      </div>
    </div>
  </div>
  <div class="button-section container">
    <a href="<?php echo esc_url($attributes['left-button-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['left-button-text']); ?></a>
    <a href="<?php echo esc_url($attributes['right-button-url']); ?>" class="btn-green"><?php echo esc_html($attributes['right-button-text']); ?></a>
  </div>
</div>