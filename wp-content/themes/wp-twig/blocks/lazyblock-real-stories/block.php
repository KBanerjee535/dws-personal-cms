<div class="real-story">
  <div class="container real-story__wraper">
    <div class="col-xl-5">
      <div class="real-story__left">
        <h3 class="real-story--title">
          <?php echo esc_html($attributes['story-title']); ?>
        </h3>
        <span class="real-story--line">
          <?php echo esc_html($attributes['story-line']); ?>
        </span>
      </div>
    </div>

    <div class="col-xl-7">
      <div class="row testimonial-row">
        <div class="testimonial-left">
          <!-- testimonial 1 -->
          <div class="testimonial">
            <?php foreach ($attributes['t-box1'] as $inner) : ?>
              <div class="testimonial-item">
                <div class="client-dp">
                  <?php if (isset($inner['client-picture']['url'])) : ?>
                    <?php wp_twig_image($inner['client-picture']['id']); ?>
                  <?php endif; ?>
                </div>
                <div class="client-details">
                  <blockquote class="client-says">
                    <?php echo $inner['client-says']; ?>
                  </blockquote>
                  <strong class="client-name">
                    <?php echo $inner['client-name']; ?>
                  </strong>
                  <span class="client-desig">
                    <?php echo $inner['client-desig']; ?>
                  </span>
                </div>
              </div>

            <?php endforeach; ?>
          </div>
        </div>
        <div class="testimonial-right">
          <!-- testimonial 2 -->
          <div class="testimonial">
            <?php foreach ($attributes['t-box2'] as $inner) : ?>
              <div class="testimonial-item swiper-slide">
                <div class="client-dp">
                  <?php if (isset($inner['client-picture']['url'])) : ?>
                    <?php wp_twig_image($inner['client-picture']['id']); ?>
                  <?php endif; ?>
                </div>
                <div class="client-details">
                  <blockquote class="client-says">
                    <?php echo $inner['client-says']; ?>
                  </blockquote>
                  <strong class="client-name">
                    <?php echo $inner['client-name']; ?>
                  </strong>
                  <span class="client-desig">
                    <?php echo $inner['client-desig']; ?>
                  </span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- testimonial 3 -->
          <div class="testimonial">
            <?php foreach ($attributes['t-box3'] as $inner) : ?>
              <div class="testimonial-item swiper-slide">
                <div class="client-dp">
                  <?php if (isset($inner['client-picture']['url'])) : ?>
                    <?php wp_twig_image($inner['client-picture']['id']); ?>
                  <?php endif; ?>
                </div>

                <div class="client-details">
                  <blockquote class="client-says">
                    <?php echo $inner['client-says']; ?>
                  </blockquote>
                  <strong class="client-name">
                    <?php echo $inner['client-name']; ?>
                  </strong>
                  <span class="client-desig">
                    <?php echo $inner['client-desig']; ?>
                  </span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="avter-popup">
      <div class="avter-1">

        <?php foreach ($attributes['avter-popup-1'] as $inner) : ?>
          <div class="popup-item">
            <div class="avter-pic">
              <?php if (isset($inner['avter-pic']['url'])) : ?>
                <?php wp_twig_image($inner['avter-pic']['id']); ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>

      </div>

      <div class="avter-2">

        <?php foreach ($attributes['avter-popup-2'] as $inner) : ?>
          <div class="popup-item">
            <div class="avter-pic">
              <?php if (isset($inner['avter-pic']['url'])) : ?>
                <?php wp_twig_image($inner['avter-pic']['id']); ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>

      </div>

      <div class="avter-3">

        <?php foreach ($attributes['avter-popup-3'] as $inner) : ?>
          <div class="popup-item">
            <div class="avter-pic">
              <?php if (isset($inner['avter-pic']['url'])) : ?>
                <?php wp_twig_image($inner['avter-pic']['id']); ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>

      </div>

      <div class="avter-4">

        <?php foreach ($attributes['avter-popup-4'] as $inner) : ?>
          <div class="popup-item">
            <div class="avter-pic">
              <?php if (isset($inner['avter-pic']['url'])) : ?>
                <?php wp_twig_image($inner['avter-pic']['id']); ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>

    <!-- bounce ball -->
    <span class="bounce-ball">
      <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/12/bounce-ball.svg" alt="contact text" width="127" height="127" class="lazy" />
    </span>

  </div>


  <!-- backgroung fix text -->
  <span class="bg-text-image">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/12/testimony-watermark-1.svg" alt="contact text" width="211" height="815" class="lazy" />
  </span>
</div>