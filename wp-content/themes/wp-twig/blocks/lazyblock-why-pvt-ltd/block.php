<section class="pvt">
        <div class="pvt__why--image d-none d-xl-block after-image">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/03/why-choose-watermark.svg" width="244" height="533" class="img-fluid lazy" alt="why dws">
        </div>
        <div class="pvt__whydotted--image d-none d-xl-inline-block circle_3d">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/dotted-circle.svg" width="152" height="172" class="img-fluid lazy" alt="circle ball">
        </div>
        <div class="before-image d-none d-xl-block">
          <img data-src="<?php echo get_template_directory_uri(); ?>/static/images/dws-text.svg" width="973" height="301" alt="DWS text" class="lazy" />
        </div>
        <div class="container">
            <div class="pvt__top">
                <h2 class="title"><?php echo esc_html( $attributes['heading'] ); ?></h2>
                <p><?php echo ( $attributes['content'] ); ?></p>
            </div>
            <div class="row">
            <?php foreach( $attributes['features'] as $inner ): ?>
                <div class="col-lg-4">
                    <div class="pvt__item">
                        <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
                        <h3><?php echo $inner['title']; ?></h3>
                        <p><?php echo $inner['sub-content']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <div class="pvt__bottom">
                <p><?php echo esc_html( $attributes['bottom-content'] ); ?></p>
            </div>
        </div>
    </section>