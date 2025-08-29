<?php 
//Bangalore SEO Content
?>
<div class="bangalore-seo-content">
  <div class="container">
    <div class="seo-section">
      <h2 class="section-title"><?php echo esc_html($attributes['section-heading']); ?></h2>
      <p class="section-desc"><?php echo esc_html($attributes['section-description']); ?></p>
      <div class="seo-lists row">
        <div class="col-12 col-md-3">
        <?php foreach($attributes['first-column'] as $inner): ?>
          <div class="list-box">
            <div class="box-icon">
            <?php wp_twig_image($inner['box-icon']['id'], 'lazy'); ?>
            </div>
            <div class="box-title"><?php echo $inner['box-title']; ?></div>
          </div>
        <?php endforeach; ?>
        </div>
        <div class="col-12 col-md-3">
        <?php foreach($attributes['second-column'] as $inner): ?>
          <div class="list-box">
            <div class="box-icon">
            <?php wp_twig_image($inner['box-icon']['id'], 'lazy'); ?>
            </div>
            <div class="box-title"><?php echo $inner['box-title']; ?></div>
          </div>
        <?php endforeach; ?>
        </div>
        <div class="col-12 col-md-3">
        <?php foreach($attributes['third-column'] as $inner): ?>
          <div class="list-box">
            <div class="box-icon">
            <?php wp_twig_image($inner['box-icon']['id'], 'lazy'); ?>
            </div>
            <div class="box-title"><?php echo $inner['box-title']; ?></div>
          </div>
        <?php endforeach; ?>
        </div>
        <div class="col-12 col-md-3">
        <?php foreach($attributes['fourth-column'] as $inner): ?>
          <div class="list-box">
            <div class="box-icon">
            <?php wp_twig_image($inner['box-icon']['id'], 'lazy'); ?>
            </div>
            <div class="box-title"><?php echo $inner['box-title']; ?></div>
          </div>
        <?php endforeach; ?>
        </div>
      </div>
      <p class="full-width-desc"><?php echo esc_html($attributes['full-width-description']); ?></p>
    </div>
    <div class="call-us__section">
      <div class="row">
        <div class="col-12 col-md-6">
          <h3 class="left-content-title"><?php echo esc_html($attributes['left-side-content-title']); ?></h3>
          <div class="left-content-desc"><?php echo $attributes['left-side-content-description']; ?></div>
        </div>
        <div class="col-12 col-md-6">
          <?php wp_twig_image($attributes['right-side-image']['id'], 'lazy'); ?>
        </div>
      </div>
    </div>
  </div>
</div>