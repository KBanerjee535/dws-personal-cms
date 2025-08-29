<section class="prominent_companies--wrapper">
  <span class="company-wrapper__before">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/portfolio-watermark.png" alt="portfolio watermark" width="154" height="610" class="lazy" />
  </span>
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <div class="prominent_companies--title">
          <h3 class="home_v1--title">
            <?php echo esc_html( $attributes['title'] ); ?>
          </h3>
          <a href="<?php echo esc_html( $attributes['button-link'] ); ?>" class="btn-home">
            <?php echo esc_html( $attributes['button-text'] ); ?>
          </a>
        </div>
      </div>
      <?php 
        foreach( $attributes['companies-steps'] as $column ):
      ?>
        <div class="col-sm-6 col-lg-4 companies_cols">
          <div class="companies_details--wrapper">
            <?php wp_twig_image($column['image']['id']) ?>
            <p><?php echo $column['description']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <span class="company-wrapper__after">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/logo-water-mark.svg" alt="logo watermark" width="349" height="349" class="lazy" />
  </span>
</section>