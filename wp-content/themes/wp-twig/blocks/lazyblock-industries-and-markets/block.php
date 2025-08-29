<section class="industries_and_markets--wrapper">
  <div class="container">
    <div class="row">
      <div class="col-12">


        <div class="world_map--wrapper">
          <div class="map_and_flag--wrapper">
            <h3 class="home_v1--title">
              <?php echo esc_html($attributes['title']); ?>
            </h3>

            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1405.06 713" width="1405.06" height="713">
              <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/map-global.png" x="0" y="0" />

              <a class="flag-icon" href="<?php echo esc_url($attributes['canada-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/canada.png" x="209" y="159" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['usa-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/usa.png" x="228.18" y="237.83" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['brazil-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/brazil.png" x="456" y="475" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['senegal-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/senegal.png" x="588" y="378" />
              </a>


              <a class="flag-icon" href="<?php echo esc_url($attributes['india-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/india.png" x="952" y="300" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['russia-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/russia.png" x="1054" y="128" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['mongolia-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/mongolia.png" x="1075" y="174" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['south-korea-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/south-korea.png" x="1143" y="261" />
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['australia-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/australia.png" x="1161" y="540"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['new-zealand-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/new-zealand.png" x="1322" y="617"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['ethiopia-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/ethiopia.png" x="805" y="398"></image>
              </a>


              <a class="flag-icon" href="<?php echo esc_url($attributes['uae-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/uae.png" x="841" y="337"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['qatar-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/qatar.png" x="855" y="303"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['japan-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/japan.png" x="1194" y="271"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['singapore-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/singapore.png" x="1049" y="424"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['germany-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/germany.png" x="674" y="196"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['egypt-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/egypt.png" x="749" y="313"></image>
              </a>

              <?php if (isset($attributes['azerbaijan-url'])) : ?>
                <a class="flag-icon" href="<?php echo esc_url($attributes['azerbaijan-url']); ?>" target="_blank">
                  <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/azerbaijan.png" x="818" y="228"></image>
                </a>
              <?php endif ?>

              <a class="flag-icon" href="<?php echo esc_url($attributes['ukraine-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/ukraine.png" x="766" y="220"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['uk-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/uk.png" x="629" y="180"></image>
              </a>

              <a class="flag-icon" href="<?php echo esc_url($attributes['france-url']); ?>" target="_blank">
                <image data-href="<?php echo get_template_directory_uri(); ?>/static/images/france.png" x="649" y="220"></image>
              </a>

            </svg>
          </div>
          <div class="map_content--wrapper">
            <?php
            foreach ($attributes['industries-steps'] as $column) :
            ?>
              <?php
                $industries_link = isset($column['industries-url']) && !empty($column['industries-url']) ? $column['industries-url'] : '#';
              ?>
              <a href="<?php echo $industries_link ?>" class="industries_box--wrapper">
                <span class="industries_image">
                  <?php if (isset($column['industries-image']['url'])) : ?>
                    <?php wp_twig_image($column['industries-image']['id']) ?>
                  <?php endif; ?>
                </span>
                <span class="industries_text">
                  <?php echo $column['heading']; ?>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="col-12">
        <div class="portfolio_and_order--wrapper">
          <a href="<?php echo esc_html($attributes['portfolio-link']); ?>" class="btn-ghost">
            <?php echo esc_html($attributes['portfolio-text']); ?>
          </a>
          <a href="<?php echo esc_html($attributes['order-link']); ?>" class="btn-green">
            <?php echo esc_html($attributes['order-text']); ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>