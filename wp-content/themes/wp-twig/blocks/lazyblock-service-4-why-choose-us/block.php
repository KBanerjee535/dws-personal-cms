<section class="choose clearfix">
        <div class="choose__dots-image d-none d-xl-inline-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/choose-dots.svg" width="206" height="473" class="img-fluid lazy" alt="choose dots">
        </div>
        <div class="choose__half">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="choose__half--image">
                          <?php wp_twig_image($attributes['left-side-image']['id'],'lazy', false) ?>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="choose__half--content">
                            <h1><?php echo esc_html($attributes['heading']); ?></h1>
                            <?php echo $attributes['content']; ?>
                            <ul>
                              <?php foreach( $attributes['listing'] as $inner ): ?>
                                <li><?php echo esc_html($inner['text']); ?></li>
                              <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="choose__column">
            <div class="container">
                <div class="choose__column--content">
                    <?php echo $attributes['bottom-text']; ?>
                </div>
                <div class="choose__column--item clearfix">
                    <div class="row">

                    <?php foreach( $attributes['features'] as $inner ): ?>

                        <div class="choose__column--item-box">
                            <div class="choose__column--item-box-wrapper">
                                <div>
                                    <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
                                    <h5><?php echo esc_html($inner['text']); ?></h5>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>

                    </div>
                </div>
                <div class="choose__column--content">
                  <?php echo $attributes['sub-content']; ?>
                </div>
            </div>
        </div>
    </section>