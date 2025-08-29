<section class="product clearfix">
  <div class="product__description">
      <div class="container">
          <div class="row">
              <div class="col-lg-6">
                  <div class="product__description--cta">
                      <div class="product__description--cta-banner">
                          <img src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/cta-image.svg" class="img-fluid" alt="cta-image">
                      </div>
                      <div class="product__description--cta-content">
                      <h2><?php echo $attributes['heading']; ?></h2>
                        <?php echo $attributes['sub-content']; ?>
                        <h4><?php echo $attributes['title']; ?></h4>
                          <div class="product__description--cta-content__link">
                              <a href="tel: <?php echo $attributes['phone-no']; ?><"><img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/call-icon.svg" width="45" height="45" class="img-fluid lazy" alt="call icon"> <?php echo $attributes['phone-no']; ?></a>
                              <a href="mailto: <?php echo $attributes['email-address']; ?>"><img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/mail-icon.svg" width="45" height="45" class="img-fluid lazy" alt="mail icon"> <?php echo $attributes['email-address']; ?></a>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-lg-6">
                  <div class="product__description--content">
                      <?php if (isset($attributes['image']['url'])) : ?>
                        <?php wp_twig_image($attributes['image']['id'], false, 'lazy'); ?>
                      <?php endif; ?>
                  </div>
              </div>
          </div>
      </div>
  </div>
  </section>