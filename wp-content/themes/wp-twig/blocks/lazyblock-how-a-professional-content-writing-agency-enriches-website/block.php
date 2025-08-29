<section class="home-content clearfix">
<div class="agency clearfix">
            <div class="agency__haeder">
                <div class="container">
                    <div class="agency__haeder--content">
                        <h2><?php echo($attributes['agency-heading']); ?></h2>
                        <?php echo $attributes['agency-description']; ?>
                    </div>
                </div>
            </div>
            <div class="agency__column">
                <div class="container">
                    <div class="row">
                      <?php foreach($attributes['agency-row'] as $inner): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="agency__column--item clearfix">
                                <div class="agency__column--item-icon">
                                <?php if ( isset( $inner['agency-icon']['url'] ) ) : ?>
                                  <?php wp_twig_image($inner['agency-icon']['id'], 84, 85,'lazy img-fluid') ?>
                                <?php endif; ?>

                                </div>
                                <div class="agency__column--item-info">
                                    <h4><?php echo ($inner['agency-item-title']); ?></h4>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="agency__footer">
                <div class="container">
                    <div class="agency__footer--box">
                        <?php echo $attributes['agency-bottom-description']; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>