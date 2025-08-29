<section class="container">
  <div class="row p-4 seo-article-writing">
    <?php foreach ($attributes['link-item'] as $inner) : ?>
      <?php
         $link = isset($inner['link']) ? $inner['link'] : '#';
       ?>
      <div class="col-sm-6 col-md-4 col-xl-3 d-flex align-items-center pt-3 service-link-box">

        <div class="pr-2">
          <?php wp_twig_image($inner['image']['id'], 100, 100); ?>
        </div>

        <h4 class="link-title">
          <?php if (isset($inner['link'])) :?>
            <a href="<?php echo esc_url($inner['link']); ?>">
              <?php echo $inner['text']; ?>
            </a>
          <?php endif ?>
          <?php if (!isset($inner['link'])) :?>
              <?php echo $inner['text']; ?>
             <?php endif ?>
        </h4>

      </div>
    <?php endforeach; ?>
  </div>
</section>