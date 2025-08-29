<?php
/**
 * Project Guideline Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<span class="wp-block-wrapper__before">
  <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/reach-us-bg.svg" alt="reach us bg" width="1920" height="1357" class="lazy" />
</span>
<section class="project-guideline">
  <div class="project_guideline_inner--wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="project_guideline--wrapper">
            <div class="project_guideline--title">
              <h3 class="guideline--title"><?php echo esc_html( $attributes['title'] ); ?></h3>
            </div>
            <?php 
            $index = 0;
            foreach( $attributes['steps'] as $column ):
              $index++;
            ?>
              
              <div class="project_guideline--details">
                <div class="guideline_inner--box">
                  <span class="guideline_index">
                    <span class="guideline_number">
                      <?php echo $index; ?>
                    </span>
                  </span>
                  <h4 class="guideline_inner--title"><?php echo $column['heading']; ?></h4>
                  <p><?php echo $column['content']; ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="free_sample--wrapper">
            <a href="<?php echo esc_html( $attributes['button-link'] ); ?>" class="btn-green">
              <?php echo esc_html( $attributes['button'] ); ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php echo $attributes['contact-us-section']; ?>
<span class="wp-block-wrapper__after">
  <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2020/11/reach-us-text.png" alt="reach us text" width="106" height="524" class="lazy" />
</span>
