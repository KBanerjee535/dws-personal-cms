<div class="our-clients-speak">
  <div class="container">
    <h2 class="our-clients-speak--title"> <?php echo $attributes['our-clients-title']; ?></h2>
    <div class="our-clients-slider ">
      <div class="clients-chats gallery-top">
        <div class="swiper-container ">
          <div class="swiper-wrapper">

            <?php foreach ($attributes['clients-speak-list'] as $inner) : ?>
              <div class="swiper-slide">
                <div class="swiper-zoom-container">
                  <div class="clients-says-desktop">
                    <?php if (isset($inner['clients-says-desktop']['url'])) : ?>
                      <?php wp_twig_image($inner['clients-says-desktop']['id'], 1100, 315, '', false); ?>
                    <?php endif; ?>
                  </div>
                  <div class="clients-says-tablet">
                    <?php if (isset($inner['clients-says-tablet']['url'])) : ?>
                      <?php wp_twig_image($inner['clients-says-tablet']['id'], 1100, 315, '', false); ?>
                    <?php endif; ?>
                  </div>
                  <div class="clients-says-mobile">
                    <?php if (isset($inner['clients-says-mobile']['url'])) : ?>
                      <?php wp_twig_image($inner['clients-says-mobile']['id'], 1100, 315, '', false); ?>
                    <?php endif; ?>
                  </div>

                </div>
              </div>
            <?php endforeach; ?>

          </div>
        </div>
      </div>
      <div class="clients-pic gallery-thumbs">
        <div class="swiper-container ">
          <div class="swiper-wrapper">
            <?php foreach ($attributes['clients-speak-list'] as $inner) : ?>
              <div class="swiper-slide">
                <div class="swiper-zoom-container">
                  <?php if (isset($inner['clients-pics']['url'])) : ?>
                    <?php wp_twig_image($inner['clients-pics']['id'], 718, 96); ?>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>