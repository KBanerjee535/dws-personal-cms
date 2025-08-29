<?php
/**
 * Service Statistics Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<section class="service-statistics">
  <div class="container">
    <div class="row">
      <div class="col-12 col-lg-7">
        <div class="row">
          <?php foreach( $attributes['statistics-info'] as $inner ): ?>
          <div class="col-12 col-md-6 box">
            <div class="box-wrapper">
              <div class="box-icon">
                <?php echo $inner['icon-symbol']; ?> 
              </div>
              <div class="box-num">
                <span class="num num-counter" data-max="<?php echo $inner['stat-number']; ?>"></span> <span>+</span>
              </div>
              <div class="box-detail">
                <?php echo $inner['box-title']; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-12 col-lg-5 section-img">
      <?php if ( isset( $attributes['section-image']['url'] ) ) : ?>
        <?php wp_twig_image($attributes['section-image']['id']);?>
      <?php endif; ?>
      </div>
    </div>
  </div>
</section>