<!-- start the technical service -->
<section class="technical-service clearfix">
  <div class="technical-service__slide-text d-none d-xl-inline-block">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/technical-service-slide-text.svg" width="211" height="663" class="img-fluid lazy" alt="technical service slide">
  </div>
  <div class="technical-service__dotted d-none d-xl-inline-block">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/technical-service-dotted-image.svg" width="188" height="188" class="img-fluid lazy" alt="dotted">
  </div>
  <div class="technical-service__header">
    <div class="container">
      <div class="technical-service__header--box">
        <h4>Services</h4>
        <h1><?php echo esc_html($attributes['heading']); ?></h1>
      </div>
    </div>
  </div>
  <div class="technical-service__banner" style="background-image: url(<?php echo get_site_url() ?>/wp-content/uploads/2020/12/pic-banner.svg);">
    <div class="container">
      <div class="technical-service__banner--image">
        <?php wp_twig_image($attributes['image']['id'], 'lazy', false) ?>
      </div>
    </div>
  </div>
  <div class="technical-service__content">
    <div class="container">
      <div class="row">
        <?php foreach ($attributes['column'] as $inner) : ?>
          <div class="col-lg-6">
            <div class="technical-service__content--info">
              <?php echo $inner['content-area']; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="technical-service__content--button">
        <a href="<?php echo $attributes['button-url']; ?>" class="btn btn-green"><?php echo esc_html($attributes['button-text']); ?></a>
      </div>
    </div>
  </div>
</section>