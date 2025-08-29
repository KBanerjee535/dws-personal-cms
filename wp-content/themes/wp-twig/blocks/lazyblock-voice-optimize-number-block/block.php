<?php
//Voice optimize number blocks section
?>
<div class="voice-number-blocks">
  <div class="row">
    <?php $index = 0;
    foreach($attributes['column-blocks'] as $inner): 
    $index++;
    ?>
    <div class="col-12 col-md-6 num-block">
      <h3 class="block-title"><?php echo esc_html($inner['block-title']); ?></h3>
      <div class="block-desc"><?php echo $inner['block-description']; ?></div>
      <div class="block-index"><?php echo $index; ?></div>
    </div>
    <?php endforeach; ?>
    <div class="col-12 col-md-6 image-block">
      <?php if ( isset( $attributes['block-image']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['block-image']['id'], 598, 542,'lazy') ?>
      <?php endif; ?>
    </div>
  </div>
</div>