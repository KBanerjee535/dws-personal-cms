<?php
/*

*/
class ze_recent_post_widget extends WP_Widget {
	public function __construct() {
		$widget_ops = array('classname' => 'ibt_widget_recent_entries', 'description' => esc_html__( "Your site&#8217;s most recent Posts.",'ze_widgets') );
		parent::__construct('ibt-recent-posts', esc_html__('ZE Recent Posts Widget','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'ibt_widget_recent_entries';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Related Posts','ze_widgets' );
		$imgsize = ( ! empty( $instance['imgsize'] ) ) ? $instance['imgsize'] : esc_html__( 'post-thumb-widget','ze_widgets' );
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$image_size = empty($instance['image_size']) ? '' : $instance['image_size'];
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
		$number = 5;
		$excerptlength = ( ! empty( $instance['excerptlength'] ) ) ? absint( $instance['excerptlength'] ) : 10;
		if ( ! $excerptlength )
		$excerptlength = 10;

		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? $instance['show_excerpt'] : false;
		$show_thumbnail = isset( $instance['show_thumbnail'] ) ? $instance['show_thumbnail'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? $instance['show_categoriess'] : false;
		$show_title = isset( $instance['show_title'] ) ? $instance['show_title'] : false;

		$r = new WP_Query( apply_filters( 'widget_posts_args', array(
			'posts_per_page'      => $number,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true
		) ) );

		if ($r->have_posts()) :		
			$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
			echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
				if(trim($title)!='' )
				{ ?>
				 <h5 class="widget-title"><?php echo esc_html__($title,'ze_widgets');?></h5> 			 
			 		<?php 
			 	} ?>

			<ul>
				<?php while ( $r->have_posts() ) : $r->the_post(); ?>
					<li>
						<?php if ( $show_thumbnail ) : ?>
							<?php if (has_post_thumbnail()) : ?>
								<div class="post-thumbnail">
									
									<?php 
									$image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
									$image_small = aq_resize($image[0], 150);
									$image_alt = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', TRUE);
									$image_alt = $image_alt ? $image_alt : get_the_title();
									$img =  '<img class="" width="180" height="80" src="' .  esc_url($image_small). '"  alt="' . $image_alt . '">';
									echo $img; 
								 ?>
								</div>	
							<?php endif; ?>	
						<?php endif; ?>	
            <div class="post-content">
            <!--Title-->
						<?php if ( $show_title ) : ?>
						  <a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
            <?php endif; ?>	
						<!--Title-->

						<!--excerpt-->
						<?php if ( $show_excerpt ) : ?>
							<div class="widget_post-excerpt"> 
								<?php echo ze_excerpt($excerptlength); ?>
							</div>
						<?php endif; ?>
						<!--excerpt-->

						<!--Date-->
						<?php if ( $show_date ) : ?>
							<span class="post-date"><?php echo get_the_date('F j,Y');?></span>
						<?php endif; ?>
						<!--Date-->
						
						<!--category-->
						<?php $category = get_the_category(get_the_ID());?>
						<?php if ( $show_categoriess ) : ?>
						 <span class="post-category"><?php echo esc_html__($category[0]->cat_name,'ze_widgets'); ?> </span>
						<?php endif; ?>
						<!--category-->
            </div>
					</li>
					<?php endwhile; ?>
			</ul>
			<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); ?>
			<?php
			// Reset the global $the_post as this query will have stomped on it
			wp_reset_postdata();
		endif;
	}
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['image_size'] = $new_instance['image_size'];
		$instance['number'] = (int) $new_instance['number'];
		$instance['excerptlength'] = (int) $new_instance['excerptlength'];
		$instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
		$instance['show_excerpt'] = isset( $new_instance['show_excerpt'] ) ? (bool) $new_instance['show_excerpt'] : false;
		$instance['show_thumbnail'] = isset( $new_instance['show_thumbnail'] ) ? (bool) $new_instance['show_thumbnail'] : false;
		$instance['show_categoriess'] = isset( $new_instance['show_categoriess'] ) ? (bool) $new_instance['show_categoriess'] : false;
		$instance['show_title'] = isset( $new_instance['show_title'] ) ? (bool) $new_instance['show_title'] : false;

		return $instance;
	}
	public function form( $instance ) {
		$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$image_size = isset( $instance['image_size'] ) ? esc_attr( $instance['image_size'] ) : 'thumbnail'; 
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$excerptlength    = isset( $instance['excerptlength'] ) ? absint( $instance['excerptlength'] ) : 10;
		$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? (bool) $instance['show_excerpt'] : false;
		$show_thumbnail = isset( $instance['show_thumbnail'] ) ? (bool) $instance['show_thumbnail'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? (bool) $instance['show_categoriess'] : false;
		$show_title = isset( $instance['show_title'] ) ? (bool) $instance['show_title'] : false;
?>
		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" /></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_title ); ?> id="<?php echo $this->get_field_id( 'show_title' ); ?>" name="<?php echo $this->get_field_name( 'show_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_title' ); ?>"><?php esc_html_e( 'Display Title','ze_widgets' ); ?></label></p>

		<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Select Image Size :','ze_widgets' ); ?></label>
		<?php 
			$image_sizes = get_intermediate_image_sizes();
			
		?>
		<select class='widefat' id="<?php echo $this->get_field_id( 'image_size' ); ?>" name="<?php echo $this->get_field_name('image_size'); ?>" type="text">
		<?php 
		
		foreach ($image_sizes as $size_name): 
		?>
		 <option <?php selected($size_name,  $image_size); ?> value="<?php printf(__( '%s', 'ze_widgets' ),$size_name); ?>" ><?php printf(__( '%s', 'ze_widgets' ),$size_name); ?></option>
		<?php endforeach; ?>
		</select>
		</p>

		<p><label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php esc_html_e( 'Number of posts to show:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number); ?>" size="3" /></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_date ); ?> id="<?php echo $this->get_field_id( 'show_date' ); ?>" name="<?php echo $this->get_field_name( 'show_date' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_date' ); ?>"><?php esc_html_e( 'Display post date?','ze_widgets' ); ?></label></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_excerpt ); ?> id="<?php echo $this->get_field_id( 'show_excerpt' ); ?>" name="<?php echo $this->get_field_name( 'show_excerpt' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_excerpt' ); ?>"><?php esc_html_e( 'Display Excerpt','ze_widgets' ); ?></label></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_thumbnail ); ?> id="<?php echo $this->get_field_id( 'show_thumbnail' ); ?>" name="<?php echo $this->get_field_name( 'show_thumbnail' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_thumbnail' ); ?>"><?php esc_html_e( 'Display Thumbanil','ze_widgets' ); ?></label></p>

		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_categoriess ); ?> id="<?php echo $this->get_field_id( 'show_categoriess' ); ?>" name="<?php echo $this->get_field_name( 'show_categoriess' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_categoriess' ); ?>"><?php esc_html_e( 'Display Post Category','ze_widgets' ); ?></label>
		</p>
		<p><label for="<?php echo $this->get_field_id( 'excerptlength' ); ?>"><?php esc_html_e( 'Excerpt Lenght:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'excerptlength' ); ?>" name="<?php echo $this->get_field_name( 'excerptlength' ); ?>" type="excerptlength" step="1" min="1" value="<?php echo esc_html($excerptlength); ?>" size="3" /></p>

<?php
	}
}
register_widget('ze_recent_post_widget');