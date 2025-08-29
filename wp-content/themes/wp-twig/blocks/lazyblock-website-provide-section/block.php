<?php
// Website Provide Service Section
?>
<section class="provide clearfix">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="provide__image">
                  <?php if ( isset( $attributes['left-side-image']['url'] ) ) : ?>
                    <?php wp_twig_image($attributes['left-side-image']['id'], 'lazy img-fluid') ?>
                  <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="provide__content">
                    <h2><?php echo esc_html($attributes['heading']); ?></h2>
                    <?php echo $attributes['description']; ?>
                    <ul class="provide__content--provides-column clearfix">
                      <?php foreach($attributes['provide-lists'] as $inner): ?>
                        <li class="provide__content--provides-column__provide-item clearfix">
                            <?php if ( isset( $inner['icon']['url'] ) ) : ?>
                              <?php wp_twig_image($inner['icon']['id'], 'lazy img-fluid') ?>
                            <?php endif; ?>
                            <h3><?php echo $inner['box-title']; ?></h3>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                    <div><?php echo $attributes['bottom-description']; ?></div>
                </div>
            </div>
        </div>
    </div>
</section>