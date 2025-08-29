<section class="registered_at--wrapper">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="registered_title"><?php echo esc_html( $attributes['registered-title'] ); ?></h3>
      </div>
      <div class="col-12 registered_cols">
        <?php 
          foreach( $attributes['registered-steps'] as $column ):
        ?>
          <div class="registered_img--wrapper">
            <?php wp_twig_image($column['registered-img']['id']);?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="col-12">
        <div class="free_sample--wrapper">
          <a href="<?php echo esc_html( $attributes['button-link'] ); ?>" class="btn-green">
            <?php echo esc_html( $attributes['button-text'] ); ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>