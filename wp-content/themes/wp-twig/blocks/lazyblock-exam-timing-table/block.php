<!-- start timing table section -->
<section class="timing-table">
  <div class="container">
    <div class="timing-table-wrapper">
      <div class="row">
        <div class="col-md-3">
          <div class="timing-table-box">
            <div>
              <?php if ( isset( $attributes['first-exam-timing-table-image']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $attributes['first-exam-timing-table-image']['url'] ); ?>" alt="">
              <?php endif; ?>
              <?php echo $attributes['first-exam-timing-table-content']; ?>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="timing-table-box">
            <div>
            <?php if ( isset( $attributes['second-exam-timing-table-image']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $attributes['second-exam-timing-table-image']['url'] ); ?>" alt="">
              <?php endif; ?>
              <?php echo $attributes['second-exam-timing-table-content']; ?>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="timing-table-box">
            <div>
            <?php if ( isset( $attributes['third-exam-timing-table-image']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $attributes['third-exam-timing-table-image']['url'] ); ?>" alt="">
              <?php endif; ?>
              <?php echo $attributes['third-exam-timing-table-content']; ?>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="timing-table-box">
            <div>
            <?php if ( isset( $attributes['fourth-exam-timing-table-image']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $attributes['fourth-exam-timing-table-image']['url'] ); ?>" alt="">
              <?php endif; ?>
              <?php echo $attributes['fourth-exam-timing-table-content']; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end timing table section -->