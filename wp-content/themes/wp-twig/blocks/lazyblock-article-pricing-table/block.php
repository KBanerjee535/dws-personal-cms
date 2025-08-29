<?php
// Article Pricing Table : Service
?>
<div class="container">
  <div class="row">
    <div class="col-md-3 col-xl-2 col-xxl-3">
      <h2 class="section-title"><?php echo $attributes['section-heading']; ?></h2>
    </div>
    <div class="col-md-9 col-xl-10 col-xxl-9">
      <div class="row">
      <?php foreach( $attributes['pricing-table'] as $inner): ?>
      <div class="col-md-6 col-xl-4 pricing-col">
        <div class="pricing-box">
          <h3 class="price-text">
          <?php echo $inner['column-heading'];?>
          </h3>
          <h4 class="box-title"><?php echo esc_html($inner['table-title']);?></h4>
          <p class="desc">
            <?php echo esc_html($inner['table_description']);?>
          </p>
          <a href="<?php echo esc_url( $inner['order-url']); ?>" class="btn">Order Now</a>
          <p class="box-caption">
            <svg width="19" height="14" viewBox="0 0 19 14" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16.5455 2L6.54545 12L2 7.45455" stroke="#FF3A99" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <span>
              <?php echo esc_html($inner['price']); ?>
            </span>

          </p>
        </div>
      </div>
      <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<div class="after-img">
  <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/pricing.svg" class="lazy" alt="pricing text" width="211" heigh="505" />
</div>