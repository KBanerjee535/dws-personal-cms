<?php
// Importance Of Technical Writing Section
?>
<section class="technical-writing clearfix">
        <div class="technical-writing__text d-none d-xl-inline-block">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/writing-slide-text.svg" width="211" height="503" class="img-fluid lazy" alt="writing-slide-text">
        </div>
        <div class="container">
            <div class="technical-writing__header">
                <h1><?php echo $attributes['heading']; ?></h1>
                <?php echo $attributes['content']; ?>
            </div>
            <div class="technical-writing__half">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="technical-writing__half--image">
                        <?php wp_twig_image($attributes['Image']['id'],'lazy', false) ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="technical-writing__half--content">
                        <?php foreach( $attributes['column'] as $inner ): ?>
                            <div class="technical-writing__half--content-box clearfix">
                                <div class="technical-writing__half--content-box__image-card">
                                <?php echo wp_twig_image($inner['icon-img']['id'],'lazy', false); ?>
                                </div>
                                <div class="technical-writing__half--content-box__content-card">
                                   <?php echo $inner['sub-content']; ?>
                                </div>
                            </div>
                          <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="technical-writing__footer">
            <?php echo $attributes['content-bottom']; ?>
            </div>
        </div>
    </section>