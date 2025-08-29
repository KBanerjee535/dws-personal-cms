<?php
//Content Writing for Mumbai
?>
<div class="content-writing__mumbai">
  <div class="circle__3d">
    <img data-src="<?php echo site_url(); ?>/wp-content/uploads/2020/12/bounce-ball.svg" class="lazy" alt="bounce ball" width="127" height="127" />
  </div>
  <div class="container">
    <h2 class="section-title"><?php echo esc_html($attributes['section-heading']); ?></h2>
    <div class="row">
      <div class="col-12 col-md-7">
        <div class="content-desc"><?php echo $attributes['left-side-content-description']; ?></div>
        <div class="button-row">
          <a href="<?php echo esc_url($attributes['left-button-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['left-button-text']); ?></a>
          <a href="<?php echo esc_url($attributes['right-button-url']); ?>" class="btn-green"><?php echo esc_html($attributes['right-button-text']); ?></a>
        </div>
      </div>
      <div class="col-12 col-md-5">
        <?php if ( isset( $attributes['right-side-image']['url'] ) ) : ?>   
          <?php wp_twig_image($attributes['right-side-image']['id'], 'lazy', false) ?>
        <?php endif; ?> 
      </div>
    </div>
  </div>
</div>