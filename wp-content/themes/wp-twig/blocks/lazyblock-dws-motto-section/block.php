<?php

/**
 * DWS Motto section 
 *
 * @var  array  $attributes Block attributes.
 * @var  array  $block Block data.
 * @var  string $context Preview context [editor,frontend].
 */
?>
<?php if ($attributes['choose-template'] == 'template-1-with-image') { ?>
  <section class="dws-motto template1">
  <?php } elseif ($attributes['choose-template'] == 'template-2-without-image') { ?>
    <section class="dws-motto template2">
    <?php } ?>
    <div class="container">
      <div class="row section-header">
        <?php if ($attributes['choose-template'] == 'template-1-with-image') { ?>
          <div class="col-12 col-md-6">
            <?php if (isset($attributes['image']['url'])) : ?>
              <?php wp_twig_image($attributes['image']['id']) ?>
            <?php endif; ?>
          </div>
          <div class="col-12 col-md-6 header-text">
            <h3 class="slogan text-xl-left"><?php echo $attributes['section-highlight']; ?></h3>
            <p class="description"><?php echo $attributes['section-description']; ?></p>
          </div>
        <?php } elseif ($attributes['choose-template'] == 'template-2-without-image') { ?>
          <div class="col-12 col-xl-10 header-text">
            <h3 class="slogan text-xl-left"><?php echo $attributes['section-highlight']; ?></h3>
            <p class="description"><?php echo $attributes['section-description']; ?></p>
          </div>
          <div class="col-xl-2 d-none d-xl-block text-right">
            <img src="<?php echo get_template_directory_uri(); ?>/static/images/cirlce-blue.svg" width="75" height="75" alt="blue circle" />
          </div>
        <?php } ?>
      </div>
      <div class="row section-body">
        <?php foreach ($attributes['mottos'] as $motto) : ?>
          <div class="col-12 col-md-6 col-xl-4 motto-col">
            <div class="motto-box">
              <div class="motto-icon">
                <?php wp_twig_image($motto['icon']['id'], 124, 123, 'lazy', true) ?>
              </div>
              <div class="motto-desc">
                <?php if ($attributes['choose-template'] == 'template-2-without-image') { ?>
                  <h3><?php echo $motto['motto-title']; ?></h3>
                <?php } ?>
                <p><?php echo $motto['motto-description']; ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    </section>