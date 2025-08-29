<?php
// Website Why Choose us Service Section
?>
<section class="choose-us clearfix">
    <div class="choose-us__header clearfix">
        <div class="container">
            <div class="choose-us__header--wrapper">
                <h1><?php echo esc_html($attributes['heading']); ?></h1>
                <?php echo $attributes['top-description']; ?>
            </div>
        </div>
    </div>
    <div class="choose-us__column clearfix">
        <div class="choose-us__column--container">
            <div class="choose-us__column--row">
              <?php foreach($attributes['choose-topics'] as $inner): ?>
                <div class="choose-us__column--item">
                    <div class="choose-us__column--item-box">
                        <div>
                          <?php if ( isset( $inner['icon']['url'] ) ) : ?>
                            <?php wp_twig_image($inner['icon']['id'], 'lazy img-fluid') ?>
                          <?php endif; ?>
                            <h3><?php echo $inner['box-title']; ?></h3>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="choose-us__footer clearfix">
        <div class="container">
            <div class="choose-us__footer--box">
                <div>
                  <?php echo $attributes['bottom-description']; ?>
                </div>
                <a href="<?php echo esc_url($attributes['button1-url']); ?>" class="btn-ghost"><?php echo esc_html($attributes['button1-text']); ?></a>
                <a href="<?php echo esc_url($attributes['button2-url']); ?>" class="btn-green"><?php echo esc_html($attributes['button2-text']); ?></a>
            </div>
        </div>
    </div>
</section>