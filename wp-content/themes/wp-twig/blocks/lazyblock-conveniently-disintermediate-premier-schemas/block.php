<?php
//Conveniently disintermediate premier schemas
?>
<section class="project-guideline">
  <div class="project_guideline_inner--wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="project_guideline--wrapper">
            <div class="project_guideline--title">
              <div class="guideline--title">
                  <?php if ( isset( $attributes['center-image']['url'] ) ) : ?>   
                        <?php wp_twig_image($attributes['center-image']['id'], 'lazy', false) ?>
                  <?php endif; ?>
                  </div>
            </div>
            <?php 
            $index = 0;
            foreach( $attributes['grid-content'] as $column ):
              $index++;
            ?>
              
              <div class="project_guideline--details">
                <div class="guideline_inner--box">
                  <span class="guideline_index">
                    <span class="guideline_number">
                      <?php echo $index; ?>
                    </span>
                  </span>
                  <p><?php echo $column['content']; ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
