<?php
/**
 * Project Guideline Section Homepage
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>

<section class="contact-guideline">
  <div class="contact_guideline_inner--wrapper">
    <div class="container">
      <div class="text-center">
        <h2 class="section-title"><?php echo $attributes['section-title']; ?></h2>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="contact_guideline--wrapper">
            <div class="contact_guideline--image">
              <?php if( isset($attributes['section-main-image']['url'])) : ?>
                <?php wp_twig_image($attributes['section-main-image']['id'], 320, 420); ?>
              <?php endif; ?>
            </div>
            <?php 
            $index = 0;
            foreach( $attributes['guideline-steps'] as $column ):
              $index++;
            ?>
              
              <div class="contact_guideline--details">
                <div class="guideline_inner--box">
                  <span class="guideline_index">
                    <span class="guideline_number">
                      <?php echo $index; ?>
                    </span>
                  </span>
                  <div class="guide-desc">
                    <?php echo $column['description']; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
