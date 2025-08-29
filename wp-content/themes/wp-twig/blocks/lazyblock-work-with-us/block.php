
<div class="work-with-us">

  <div class="work-with-us__header">
    <div class="container">
      <div class="work-with-us__header-wraper">
        <div class="work-with-us__header-content">
          <h2 class="work-with-us--title"><?php echo $attributes['work-with-us-title']; ?></h2>
          <span class="work-with-us--subtitle"><?php echo $attributes['work-with-us-subtitle']; ?></span>
        </div>
        <div class="work-with-us__header-logo">
          <?php
            foreach( $attributes['header-logo-multiple'] as $image ) {
              if ( isset( $image['id'] ) ) {
                echo wp_get_attachment_image( $image['id'], 'large');
              }
            }
          ?>
        </div>
      </div>
    </div>
  </div>
     
  <div class="clients__list">
    <div class="clients__list-wraper container">
      <?php foreach ( $attributes['clients-list'] as $inner ): ?>
        <div class="clients__list-item">
          <div class="clients__list-item-wraper">
              <div class="clients__logo">
                <?php if ( isset( $inner['client-logo-url']) && !empty( $inner['client-logo-url']) ) : ?>
                  <a href="<?php echo esc_url( $inner['client-logo-url'] ); ?>" target="_blank">
                    <?php if ( isset( $inner['clients-logo']['url'] ) ) : ?>
                      <?php wp_twig_image($inner['clients-logo']['id']); ?>
                    <?php endif; ?>
                  </a>
                  <?php else: ?>
                    <?php if ( isset( $inner['clients-logo']['url'] ) ) : ?>
                      <?php wp_twig_image($inner['clients-logo']['id']); ?>
                    <?php endif; ?>
                <?php endif; ?>
              </div>
              <div class="clients__says">
                <p><?php echo $inner['client-says']; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- page watermark -->
      <div class="work-with-us--watermark">
        <?php if ( isset( $attributes['watermark']['url'] ) ) : ?>
          <?php wp_twig_image($attributes['watermark']['id']); ?>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

