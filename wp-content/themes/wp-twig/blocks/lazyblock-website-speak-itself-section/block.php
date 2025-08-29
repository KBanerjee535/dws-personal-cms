<?php
// Website Speak Itself Service Section
?>
<section class="speak-itself clearfix">
    <div class="container">
        <div class="speak-itself__header">
            <h2><?php echo esc_html($attributes['section-heading']); ?></h2>
            <?php echo $attributes['section-description']; ?>
        </div>
    </div>
    <div class="speak-itself__website-speak">
        <div class="container">
            <div class="row">
              <?php foreach($attributes['speak-blocks'] as $inner): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="speak-itself__website-speak--item">
                        <div class="speak-itself__website-speak--item-icon">
                        <?php if ( isset( $inner['icon']['url'] ) ) : ?>
                          <?php wp_twig_image($inner['icon']['id'], 'lazy img-fluid') ?>
                        <?php endif; ?>
                        </div>
                        <div class="speak-itself__website-speak--item-title">
                            <h3><?php echo esc_html($inner['box-title']); ?></h3>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="speak-bottom-content">
          <?php echo $attributes['bottom-section-description']; ?>  
        </div>
    </div>
</section>