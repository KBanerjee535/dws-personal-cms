<section class="copywriting">
        <div class="copywriting__text d-none d-xl-block before-image">
            <img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/copywriting-slide-text.svg" width="211" height="870" class="img-fluid lazy" alt="copywriting">
        </div>
        <?php if($attributes['choose-template'] == 'template-1') : ?>
        <div class="copywriting__service">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="copywriting__service--image">
                        <?php wp_twig_image($attributes['image']['id'],'lazy', false) ?>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="copywriting__service--content">
                            <h4><?php echo esc_html( $attributes['title'] ); ?></h4>
                            <h1 class="title"><?php echo esc_html( $attributes['heading'] ); ?></h1>
                            <?php echo $attributes['content']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if($attributes['choose-template'] == 'template-1') { ?>
        <div class="copywriting__matter template1">
        <?php } elseif($attributes['choose-template'] == 'template-2') { ?>
          <div class="copywriting__matter template2"> 
        <?php } ?>
            <div class="container">
                <div class="copywriting__matter--header">
                    <h2><?php echo esc_html( $attributes['heading2'] ); ?></h2>
                    <p><?php echo $attributes['sub-content']; ?></p>
                </div>
                <div class="row">

                <?php foreach( $attributes['features'] as $inner ): ?>
                    <div class="col-lg-4">
                        <div class="copywriting__matter--item">
                            <h3><?php echo $inner['feature-title']; ?></h3>
                            <p><?php echo $inner['feature-content']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                </div>
                <?php if($attributes['choose-template'] == 'template-1') : ?>
                <a href="<?php echo $attributes['button-url']; ?>" class="btn-ghost"><?php echo esc_html( $attributes['button-text'] ); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>