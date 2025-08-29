<!-- start rules section -->
<section class="rules">
  <div class="container">
    <div class="rules-wrapper">
      <div class="row align-items-center">
        <div class="col-md-5">
          <div class="rules-graphics-image">
            <?php if ( isset( $attributes['exam-rules-image']['url'] ) ) : ?>
              <img data-src="<?php echo esc_url( $attributes['exam-rules-image']['url'] ); ?>" width="591" height="349" class="lazy" alt="">
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-7">
        <div class="timing-content rules-content">
            <h2><?php echo $attributes['exam-rules-content-heading']; ?></h2>
            <?php echo $attributes['exam-rules-content']; ?>

          </div>
        </div>
      </div>
    </div>
  </div>
  
</section>
<!-- end rules section -->