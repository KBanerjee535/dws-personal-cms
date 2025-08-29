<section class="about-testimonial">
  <div class="container">
    <div class="row">
      <div class="about-testimonial__title-header">
        <h2 class="about-testimonial--title"><?php echo $attributes['header-title']; ?></h2>
      </div>
      <div class="swiper-container">
        <div class="swiper-wrapper">
          <?php foreach ($attributes['testimonial-slider'] as $inner) : ?>
            <div class="swiper-slide">
              <div class="about-testimonial__contentbox">
                <div class="author-pic">
                  <?php
                    $author_pic_width = isset($inner['author-pic-width']) ? $inner['author-pic-width'] : '100';
                    $author_pic_height = isset($inner['author-pic-height']) ? $inner['author-pic-height'] : '100';
                  ?>
                  <?php if (isset($inner['author-pic']['url'])) : ?>
                    <?php wp_twig_image($inner['author-pic']['id'], $author_pic_width, $author_pic_height) ?>
                  <?php endif; ?>
                </div>
                <div class="content">
                  <p class="content-desc">
                    <?php if (isset($inner['description'])) : ?>
                      <?php echo $inner['description']; ?>
                    <?php endif; ?>
                  </p>
                  <div class="author-details">
                    <span class="author-name">
                      <?php if (isset($inner['author-name'])) : ?>
                        <?php echo $inner['author-name']; ?>
                      <?php endif; ?>
                    </span>
                    <span class="author-designation">
                      <?php if (isset($inner['author-designation'])) : ?>
                        <?php echo $inner['author-designation']; ?>
                      <?php endif; ?>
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
</section>