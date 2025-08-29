<section class="pvt">
        <div class="container">
            <div class="pvt__top">
                <h2 class="title"><?php echo esc_html( $attributes['heading'] ); ?></h2>
                <p><?php echo esc_html( $attributes['content'] ); ?></p>
            </div>
            <div class="row">
            <?php foreach( $attributes['features'] as $inner ): ?>
                <div class="col-lg-3">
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