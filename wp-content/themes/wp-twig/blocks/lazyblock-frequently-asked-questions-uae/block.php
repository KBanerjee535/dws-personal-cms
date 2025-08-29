<div class="agency clearfix">
    <div class="agency__haeder">
        <div class="container">
            <div class="agency__haeder--content">
                <h2><?php echo esc_html($attributes['heading']); ?></h2>
            </div>
        </div>
    </div>
    <div class="agency__column">
        <div class="container">
            <div class="row">
              <?php foreach($attributes['faq-list'] as $inner): ?>
                <div class="col-md-6">
                    <div class="agency__column--item clearfix">
                        <div class="agency__column--item-info">
                            <h4><?php echo esc_html($inner['title']); ?></h4>
                        </div>
                        <div class="agency__column--item-content">
                            <h4><?php echo esc_html($inner['content']); ?></h4>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <p><?php echo $attributes['bottom-content']; ?></p>
</div>