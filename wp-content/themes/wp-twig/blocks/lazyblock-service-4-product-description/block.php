<section class="product clearfix">
        <div class="product__slide-image d-none d-xl-inline-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/product-slide-text.svg" width="211" height="1413" class="img-fluid lazy" alt="slide">
        </div>
        <div class="product__dots-image d-none d-xl-inline-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/product-dots-1.svg" width="172" height="473" class="img-fluid lazy" alt="dots">
        </div>
        <div class="product__ball-image d-none d-xl-inline-block">
          <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/12/bounce-ball.svg" width="100" height="100" class="img-fluid lazy" alt="ball">
        </div>
        <div class="product__description">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="product__description--cta">
                            <div class="product__description--cta-banner">
                                <img src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/cta-image.svg" class="img-fluid" alt="cta image">
                            </div>
                            <div class="product__description--cta-content">
                             <?php echo $attributes['left-side-heading']; ?>
                             <?php echo $attributes['left-side-content']; ?>
                                <div class="product__description--cta-content__link">
                                    <a href="https://api.whatsapp.com/send?phone=<?php echo $attributes['whatsapp-no'] ? $attributes['whatsapp-no'] : $attributes['phone-no']; ?>&text=adsad" target="_blank"><img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/call-icon.svg" width="45" height="45" class="img-fluid lazy" alt="call icon"> <?php echo $attributes['phone-no']; ?></a>
                                    <a href="mailto: <?php echo $attributes['email-address']; ?>"><img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/mail-icon.svg" width="45" height="45" class="img-fluid lazy" alt="mail icon"> <?php echo $attributes['email-address']; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="product__description--content">
                            <h2><?php echo $attributes['right-side-heading']; ?></h2>
                            <?php echo $attributes['right-side-content']; ?>
                            <?php if (isset($attributes['right-side-image']['url'])) : ?>
                              <?php wp_twig_image($attributes['right-side-image']['id'], false, 'lazy'); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="product__essential clearfix">
            <div class="product__essential--content">
                <div class="container">
                    <div class="product__essential--content-box">
                      <?php echo $attributes['product-description-heading']; ?>
                      <p><?php echo $attributes['product-description-content']; ?></p>
                    </div>
                </div>
            </div>
            <div class="product__essential--column">
                <div class="container">
                    <div class="row">

                    <?php foreach( $attributes['features'] as $inner ): ?>

                        <div class="col-md-3">
                            <div class="product__essential--column-item">
                                <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
                                <h4><?php echo $inner['title']; ?></h4>
                            </div>
                        </div>

                    <?php endforeach; ?>

                    </div>
                </div>
            </div>
            <div class="product__essential--content-footer">
                <div class="container">
                    <div class="product__essential--content-footer__box">
                      <?php echo $attributes['sub-content']; ?>
                        <div class="product__essential--content-box__button">
                            <a href="<?php echo $attributes['left-button-url']; ?>" class="btn-ghost"><?php echo $attributes['left-button-text']; ?></a>
                            <a href="<?php echo $attributes['right-button-url']; ?>" class="btn-green"><?php echo $attributes['right-button-text']; ?></a>  
                        </div>                    
                    </div>
                </div>
            </div>
        </div>
    </section>