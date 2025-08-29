<section class="some-prominent-clients">
  <div class="container">
    <div class="row">

      <div class="spc-image">
        <div class="row">
          <?php if (isset($attributes['spc-image']['url'])) : ?>
            <?php wp_twig_image($attributes['spc-image']['id'], 100, 100) ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="spc-content-wraper">
        <h3 class="spc--title">
          <?php echo esc_html($attributes['spc-title']); ?>
        </h3>

        <div class="author-box">
          <div class="swiper-container">
            <div class="swiper-wrapper">
              <?php foreach($attributes['client-says-slider'] as $inner):?>
                <div class="swiper-slide">
                  <div class="author-says">
                  <?php if($inner['author-says']) {?>
                    <?php echo $inner['author-says']; ?>
                  <?php } ?>
                  </div>
                  <div class="author-footer">
                    <div class="author-info">
                      <span class="author--pic">
                        <?php if (isset($inner['author-pic']['url'])) : ?>
                          <?php wp_twig_image($inner['author-pic']['id']) ?>
                        <?php endif; ?>
                      </span>
                      <div class="author--name-desig">
                        <strong class="author-name">
                          <?php if($inner['author-name']) {?>
                            <?php echo $inner['author-name']; ?>
                          <?php } ?>
                        </strong>
                        <span class="author-desig">
                          <?php if($inner['author-desig']) {?>
                            <?php echo $inner['author-desig']; ?>
                          <?php } ?>
                        </span>
                      </div>
                    </div>

                  </div>
                </div>
              <?php endforeach; ?>
            </div>

              <!-- navigation buttons -->
            <div class="navigation-wraper">
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>