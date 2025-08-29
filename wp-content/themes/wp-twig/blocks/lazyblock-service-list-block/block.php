<?php
//service lists
?>
<div class="main-service-lists">
  <div class="container">
    <div class="block-header row">
      <div class="col-12 col-md-5">
        <?php wp_twig_image($attributes['section-main-image']['id'], false); ?>
      </div>
      <div class="col-12 col-md-7">
        <h3 class="block-sub__title"><?php echo $attributes['section-sub-heading']; ?></h3>
        <h2 class="block-title"><?php echo $attributes['section-main-heading']; ?></h2>
      </div>
    </div>
    </div>
    <div class="block-lists">
      <?php foreach($attributes['content-rows'] as $listRow): ?>
        
        <div class="list-row <?php echo $listRow['row-extra-class']; ?>">
        
          <div class="watermark_text">
            <?php if (isset($listRow['scrolling-text']['url'])) : ?>
              <?php wp_twig_image($listRow['scrolling-text']['id'], false, 'lazy'); ?>
            <?php endif; ?>
          </div>
          <div class="container">
            <div class="row">
              <div class="col-12 col-md-6 box-content">
                <div class="box-icon"><?php wp_twig_image($listRow['content-icon']['id'], false, 'lazy'); ?></div>
                <h3 class="box-title"><?php echo $listRow['content-title']; ?></h3>
                <div class="box-desc"><?php echo $listRow['content-description']; ?></div>
                <a href="<?php echo esc_url($listRow['button-url']);?>" class="btn-ghost"><?php echo esc_html($listRow['button-text']); ?></a>
              </div>
              <div class="col-12 col-md-6 box-img">
                <?php wp_twig_image($listRow['content-image']['id'], false, 'lazy'); ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
</div>