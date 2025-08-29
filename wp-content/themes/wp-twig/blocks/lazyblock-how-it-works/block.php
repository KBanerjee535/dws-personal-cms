<section class="how_it_works--wrapper">
  <span class="wrapper-before">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/dot-img5.svg" alt="dot image5" width="472" height="214" class="lazy" />
  </span>
  <div class="container">
    <div class="row row_top">
      <span class="row_top--before">
        <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/03/works_watermark.svg" alt="text watermark" width="241" height="418" class="lazy" />
      </span>
      <div class="col-12 col-md-6 offset-lg-2">
        <div class="works_info--wrapper">
          <h3 class="works_title">
            <?php echo esc_html($attributes['title']); ?>
          </h3>
          <p>
            <?php echo $attributes['description']; ?>
          </p>
          <a href="<?php echo esc_html($attributes['button-link']); ?>" class="btn-home-v1">
            <?php echo esc_html($attributes['button-text']); ?>
          </a>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <?php if (isset($attributes['right-image']['url'])) : ?>
          <?php wp_twig_image($attributes['right-image']['id']); ?>
        <?php endif; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <ul class="work_steps_inner--wrapper">
          <?php
          $index = 0;
          foreach ($attributes['work-steps'] as $column) :
            $index++;
          ?>
            <li class="how_it_works--card">
              <span class="works_number">
                <?php echo $index; ?>
              </span>
              <span class="works_icons">
                <?php wp_twig_image($column['image']['id']); ?>
              </span>
              <h4 class="works_heading">
                <?php echo $column['heading']; ?>
              </h4>
              <p><?php echo $column['details']; ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="col-12">
        <div class="works_action--wrapper">
          <a href="<?php echo esc_html($attributes['read-link']); ?>" class="btn-home-v1 read_link">
            <?php echo esc_html($attributes['read-text']); ?>
          </a>
          <a href="<?php echo esc_html($attributes['contact-link']); ?>" class="btn-home-v1">
            <?php echo esc_html($attributes['contact-text']); ?>
          </a>
        </div>
      </div>
    </div>
  </div>
  <span class="wrapper-after">
    <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/dot-img4.svg" alt="dot image4" width="59" height="214" class="lazy" />
  </span>
</section>