<section class="rewriting">
        <div class="rewriting__dots d-none d-xl-inline-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/rewriting-dotts.svg" width="214" height="473" class="img-fluid lazy" alt="dots" />
        </div>
        <div class="rewriting__slidetext d-done d-xl-block before-image">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/text-image.svg" width="211" height="503" class="img-fluid lazy" alt="text watermark" />
        </div>
        <div class="rewriting__header">
            <div class="container">
                <div class="rewriting__header--wrapper">
                    <h2 class="title"><?php echo esc_html( $attributes['main-title'] ); ?></h2>
                    <p><?php echo esc_html( $attributes['sub-content'] ); ?></p>
                </div>
            </div>
        </div>
        <div class="rewriting__half--content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 order-lg-7">
                        <div class="rewriting__half--content-box__image">
                            <?php wp_twig_image($attributes['image']['id'],'lazy', false) ?>
                        </div>
                    </div>
                    <div class="col-lg-7 order-lg-5">
                        <div class="rewriting__half--content-box">
                            <h2><?php echo esc_html( $attributes['heading'] ); ?></h2>
                            <?php echo $attributes['content']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rewriting__item">
            <div class="container">
                <div class="row">

                <?php foreach( $attributes['features'] as $inner ): ?>
                    <div class="col-lg-2">
                        <div class="rewriting__item--wrapper clearfix">
                            <div class="rewriting__item--wrapper-image">
                              <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
                            </div>
                            <h4><?php echo $inner['title']; ?></h4>
                        </div>
                    </div>
                <?php endforeach; ?>

                </div>
                <div class="rewriting__item--button">
                    <a href="<?php echo $attributes['left-button-url']; ?>" class="btn-ghost"><?php echo esc_html( $attributes['left-button'] ); ?></a>
                    <a href="<?php echo $attributes['left-button-url']; ?>" class="btn-green"><?php echo esc_html( $attributes['right-button'] ); ?></a>
                </div>
            </div>
        </div>
    </section>