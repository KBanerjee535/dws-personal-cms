<section class="professional-service clearfix">
        <div class="professional-service__dots-image d-none d-xl-inline-block">
            <img src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/professional-dots.svg" class="img-fluid" alt="professional-dots">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="professional-service__content">
                        <h2><?php echo esc_html($attributes['heading']); ?></h2>
                        <p><?php echo esc_html($attributes['sub-content']); ?></p>
                        <ul>
                          <?php foreach( $attributes['listing'] as $inner ): ?>
                            <li><?php echo $inner['texts']; ?></li>
                          <?php endforeach; ?>
                          </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="professional-service__image">
                        <?php wp_twig_image($attributes['right-side-image']['id'],'lazy', false) ?>
                    </div>
                </div>
            </div>
            <div class="professional-service__footer">
            <p><?php echo esc_html($attributes['bottom-text']); ?></p>
                <a href="<?php echo $attributes['button-url']; ?>" class="btn-blue"><?php echo esc_html($attributes['button-text']); ?></a>
            </div>
        </div>
    </section>