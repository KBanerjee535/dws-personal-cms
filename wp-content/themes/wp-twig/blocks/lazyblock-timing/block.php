<!-- start timing section -->
<section class="timing">
  <div class="container">
    <div class="timing-wrapper">
      <div class="row align-items-center">
        <div class="col-md-5">
          <div class="timing-content">
            <h2><?php echo $attributes['timing-title']; ?></h2>
            <?php echo $attributes['timing-content']; ?>
          </div>
        </div>
        <div class="col-md-7">
          <div class="timing-content-image">
          <?php if ( isset( $attributes['timing-content-image']['url'] ) ) : ?>
              <img data-src="<?php echo esc_url( $attributes['timing-content-image']['url'] ); ?>" width="890" height="494" class="lazy" alt="timing-content">
          <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end timing section -->