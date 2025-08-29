<section class="website-blog">
        <div class="website-blog__slide-text d-none d-xl-block before-image">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/website-blog-slide-text-image.svg" width="211" height="1000" class="img-fluid lazy" alt="website text">
        </div>
        <div class="website-blog__dotted--image d-none d-xl-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/website-blog-dotted-image.svg" width="180" height="509" class="img-fluid lazy" alt="dots">
        </div>
        <div class="website-blog__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="website-blog__top--content">
                            <h2 class="title"><?php echo esc_html( $attributes['heading'] ); ?></h2>
                            <?php echo $attributes['left-side-content']; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="website-blog__top--image">
                            <?php wp_twig_image($attributes['right-side-image']['id'], 0, 0, 'lazy', true) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="website-blog__stock">
            <div class="container">
                <div class="row">
                    <div class="col-md-5">
                        <div class="website-blog__stock-box">
                            <h2><?php echo $attributes['left-side-title']; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="website-blog__stock-box">
                            <p><?php echo esc_html( $attributes['right-side-content'] ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="website-blog__bottom">
            <div class="container">
                <div class="row">

                <?php foreach( $attributes['features'] as $inner ): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="website-blog__bottom--item clearfix">
                            <div class="website-blog__bottom-item-icon">
                                <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
                            </div>
                            <div class="website-blog__bottom-item-info">
                                <h5><?php echo $inner['title']; ?></h5>
                            </div>
                        </div>
                    </div>
              <?php endforeach; ?>

                </div>
                <div class="website-blog__bottom--content-wrapper">
                    <p><?php echo esc_html( $attributes['sub-content'] ); ?></p>
                    <div class="website-blog__bottom--content-wrapper__button">
                        <a href="<?php echo $attributes['left-side-button-url']; ?>" class="btn-ghost"><?php echo esc_html( $attributes['left-side-button-text'] ); ?></a>
                        <a href="<?php echo $attributes['right-side-button-url']; ?>" class="btn-green"><?php echo esc_html( $attributes['right-side-button-text'] ); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>