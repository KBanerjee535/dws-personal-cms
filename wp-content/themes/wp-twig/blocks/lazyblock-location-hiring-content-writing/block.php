<?php 
//Location Hiring company content writing
?>
<div class="location-hiring-company">
  <div class="container">
    <div class="top-section">
      <h2 class="heading"><?php echo esc_html($attributes['heading']); ?></h2>
      <p class="description"><?php echo $attributes['description']; ?></p>
    </div>
    <div class="list-item__blocks row">
      <?php foreach($attributes['list-items'] as $inner): ?>
      <div class="col-12 col-md-6 col-lg-4 col-xl-2">
        <div class="list-item">
          <div class="item-icon">
            <?php if ( isset( $inner['list-icon']['url'] ) ) : ?>
              <?php wp_twig_image($inner['list-icon']['id'], 680, 410, 'lazy'); ?>
            <?php endif; ?>
          </div>
          <div class="item-title"><?php echo $inner['list-title']; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="bottom-section">
      <div class="full-width__desc"><?php echo $attributes['bottom-description']; ?></div>
      <div class="button-row">
        <a href="<?php echo $attributes['button-url']; ?>" class="btn-green"><?php echo esc_html($attributes['button-text']); ?></a>
      </div>
    </div>
  </div>
</div>