<section class="service-professional">
    	<div class="service-professional__slide--text d-none d-xl-block before-image">
    		<img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/service-wattermark.svg" width="211" height="529" class="lazy" alt="service watermark">
    	</div>
    	<div class="service-professional__dottd d-none d-xl-block">
    		<img data-src="<?php echo get_site_url() ?>/wp-content/uploads/2021/01/service-dotts-wattermark.svg" width="84" height="473" class="img-fluid lazy" alt="dots">
    	</div>
    	<div class="container">
    		<div class="row">
    			<div class="col-12 col-lg-5">
    				<div class="service-professional__image">
            <?php wp_twig_image($attributes['left-side-image']['id'],'lazy', false) ?>
    				</div>
    			</div>
    			<div class="col-12 col-lg-7">
    				<div class="service-professional__content">
    					<h2><?php echo $attributes['right-side-heading']; ?></h2>
    					<h5><?php echo esc_html( $attributes['right-side-title'] ); ?></h5>
    					<?php echo $attributes['right-side-content']; ?>
    					<a href="<?php echo $attributes['button-url']; ?>" class="btn-green"><?php echo esc_html( $attributes['button-text'] ); ?></a>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>