<section class="authoritative">
        <div class="authoritative__slide--text d-none d-xl-block before-image">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/authoritative-slide-text-image.svg" width="158" height="1021" class="lazy" alt="authoritative watermark">
        </div>
        <div class="authoritative__dotted d-none d-xl-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/authoritative-dotted-image.svg" width="216" height="544" class="lazy img-fluid" alt="dots">
        </div>
        <div class="authoritative__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="authoritative__top--left">
                            <h2 class="title"><?php echo esc_html( $attributes['right-side-heading'] ); ?></h2>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="authoritative__top--right">
                        <?php echo $attributes['left-side-content']; ?>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="authoritative__top--right">
                            <p><?php echo esc_html( $attributes['right-side-content'] ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="authoritative__bottom">
            <div class="container">
                <div class="row">

                <?php foreach( $attributes['features'] as $k=>$inner ):?>

                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 item-col">
                        <div class="authoritative__bottom--item clearfix">
                            <div class="authoritative__bottom--item-icon">
                                <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
                            </div>
                            <div class="authoritative__bottom--item-info">
                                <h5><?php echo $inner['title']; ?></h5>
                            </div>
                        </div>
                    </div>

                    <?php if($k === 1): ?>
                      <div class="col-xl-6 col-lg-12">
                          <div class="authoritative__bottom--item-graphics">
                              <?php echo wp_twig_image($attributes['right-side-image']['id'],'lazy', false); ?>
                          </div>
                      </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                </div>
                <div class="authoritative__bottom--button">
                    <a href="<?php echo $attributes['left-button-url']; ?>" class="btn-ghost"><?php echo esc_html( $attributes['left-button-text'] ); ?></a>
                    <a href="<?php echo $attributes['right-side-url']; ?>" class="btn-green"><?php echo esc_html( $attributes['right-side-text'] ); ?></a>
                </div>
            </div>
        </div>
    </section>