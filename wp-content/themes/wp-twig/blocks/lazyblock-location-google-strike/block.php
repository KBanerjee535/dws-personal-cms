<?php 
//Location Google Strike Block
?>
<div class="google-strike__location google-strike__location-industry">
  <div class="container">
    <div class="section-top row">
      <div class="col-12 col-md-6">
        <h2 class="section-heading"><?php echo $attributes['section-heading']; ?></h2>
        <div class="section-description"><?php echo $attributes['section-description']; ?></div>
      </div>
      <div class="col-12 col-md-6 right-image">
        <?php if ( isset( $attributes['rightside-image']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['rightside-image']['id'], 680, 410, 'lazy'); ?>
        <?php endif; ?>
      </div>
    </div>
    <?php if($attributes['choose-template'] == 'google-strike-1') { ?>
    <div class="list-blocks row template1">
      <div class="col-12 col-lg-4">
      <?php foreach($attributes['first-column-list'] as $inner): ?>
      <div class="strike-box">
          <h3 class="box-title"><?php echo $inner['list-title']; ?></h3>
          <div class="box-desc"><?php echo $inner['list-description']; ?></div>
        </div>
      <?php endforeach; ?>
      </div>
      <div class="col-12 col-lg-4">
      <?php foreach($attributes['second-column-list'] as $inner): ?>
      <div class="strike-box">
          <h3 class="box-title"><?php echo $inner['list-title']; ?></h3>
          <div class="box-desc"><?php echo $inner['list-description']; ?></div>
        </div>
      <?php endforeach; ?>
      </div>
      <div class="col-12 col-lg-4">
      <?php foreach($attributes['third-column-list'] as $inner): ?>
      <div class="strike-box">
          <h3 class="box-title"><?php echo $inner['list-title']; ?></h3>
          <div class="box-desc"><?php echo $inner['list-description']; ?></div>
        </div>
      <?php endforeach; ?>
      </div>
    </div>
    <div class="fullwidth-description">
      <?php echo $attributes['full-width-description']; ?>
    </div>
    <div class="button-group">
      <a href="<?php echo esc_url($attributes['button1-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['button1-text']); ?></a>
      <a href="<?php echo esc_url($attributes['button2-url']); ?>" class="btn-green"><?php echo esc_html($attributes['button2-text']); ?></a>
    </div>
    <?php } else { ?>
      <div class="list-blocks row template2">
      <div class="col-12 col-md-6">
      <?php foreach($attributes['first-column-list'] as $inner): ?>
      <div class="strike-box">
          <h3 class="box-title"><?php echo $inner['list-title']; ?></h3>
          <div class="box-desc"><?php echo $inner['list-description']; ?></div>
        </div>
      <?php endforeach; ?>
      </div>
      <div class="col-12 col-md-6">
      <?php foreach($attributes['second-column-list'] as $inner): ?>
      <div class="strike-box">
          <h3 class="box-title"><?php echo $inner['list-title']; ?></h3>
          <div class="box-desc"><?php echo $inner['list-description']; ?></div>
        </div>
      <?php endforeach; ?>
      </div>
    </div>
    <?php } ?>
  </div>
</div>