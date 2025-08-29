<section class="blog-service">
    	<div class="blog-service__slide--text d-none d-xl-block before-image">
    		<img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/blog-slide-text-image.svg" width="148" height="695" class="lazy" alt="affiliate blogs">
    	</div>
    	<div class="blog-service__dotted d-none d-xl-block">
    		<img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/blog-dotted-image.svg" width="133" height="150" class="img-fluid lazy" alt="dotted">
    	</div>
    	<div class="blog-service__writing">
    		<div class="container">
    			<div class="row">
    				<div class="col-lg-5">
    					<div class="blog-service__writing--image">
                <?php wp_twig_image($attributes['left-side-image']['id'],'lazy', false) ?>
    					</div>
    				</div>
    				<div class="col-lg-7">
    					<div class="blog-service__writing--content">
    						<div class="blog-service__writing--content-header">
	    						<h4 class="sub-heading"><?php echo esc_html( $attributes['right-side-title'] ); ?></h4>
	    						<h1 class="heading"><?php echo esc_html( $attributes['right-side-heading'] ); ?></h1>
							</div>
							<?php echo $attributes['right-side-content']; ?>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    	<div class="blog-service__important">
    		<div class="container">
    			<div class="row">
    				<div class="col-lg-5">
    					<div class="blog-service__important--content">
    						<h2><?php echo esc_html( $attributes['left-side-heading'] ); ?></h2>
    						<?php echo $attributes['left-side-content']; ?>
    					</div>
    				</div>
    				<div class="col-lg-7">
    					<div class="blog-service__important--box" style="background-image: url(<?php echo get_site_url() ?>/wp-content/uploads/2021/01/important-shape.svg);">
    						
              <?php foreach( $attributes['features'] as $inner ): ?>

    						<div class="blog-service__important--box-item">
    							<div class="blog-service__important--box-item-icon">
                    <?php echo wp_twig_image($inner['icon-image']['id'],'lazy', false); ?>
    							</div>
    							<div class="blog-service__important--box-item-content">
    								<h4><?php echo $inner['title']; ?></h4>
    							</div>
    						</div>

              <?php endforeach; ?>

    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>