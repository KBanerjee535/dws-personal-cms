<?php
// Article Staicase: Service
?>
<div class="before-img">
  <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/ranking-watermark.svg" alt="ranking watermark" width="155" height="534" class="lazy" />
</div>
<div class="container-fluid">
  <div class="section-header">
    <h2 class="section-heading"><?php echo esc_html($attributes['section-heading']); ?></h2>
    <p class="section-desc"><?php echo esc_html($attributes['section-description']); ?></p>
  </div>
  <div class="stair-blocks row">
    <div class="col-md-2 stair-box"></div>
    <?php foreach( $attributes['stair-blocks'] as $inner) : ?>
    <div class="stair-box col-sm-4 col-md-2">
      <div class="stair-content">
        <div class="stair-icon">
          <?php echo $inner['stair-icon']; ?>
        </div>
        <div class="stair-text">
          <?php echo esc_html( $inner['stair-block-text']); ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="man-pic">
    <p class="overlay-text">The list goes on and on…but, why bang your head when our content writing company is here to sort these out?
    </p>
    <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/graph-man.svg" alt="man with graph" width="483" height="409" class="lazy" />
  </div>
</div>