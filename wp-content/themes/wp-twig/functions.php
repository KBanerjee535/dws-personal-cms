<?php
/**
 * Wp Twig Starter theme
 * @package  WordPress
 * @subpackage  Timber
 * @since   Timber 0.1
 */

 /**
 * Get the bootstrap!
 * (Update path to use cmb2 or CMB2, depending on the name of the folder.
 * Case-sensitive is important on some systems.)
 */



/**
 * If you are installing Timber as a Composer dependency in your theme, you'll need this block
 * to load your dependencies and initialize Timber. If you are using Timber via the WordPress.org
 * plug-in, you can safely delete this block.
 */
$composer_autoload = __DIR__ . '/vendor/autoload.php';

// Minify library added
use MatthiasMullie\Minify;

if ( file_exists( $composer_autoload ) ) {
	require_once $composer_autoload;
	$timber = new Timber\Timber();

	require_once __DIR__ . '/vendor/redux-framework/ReduxCore/framework.php';
	require_once __DIR__ . '/inc/options-init.php';
  require_once __DIR__ . '/inc/metabox-init.php';
  require_once __DIR__ . '/inc/events-metabox-init.php';
  require_once __DIR__ . '/inc/admin-career.php';
	require_once __DIR__ . '/inc/careers-metabox-init.php';
	require_once __DIR__ . '/inc/image-resize.php';


	// require_once __DIR__ . '/inc/post-type/project-post-type.php';
  // require_once __DIR__ . '/inc/post-type/project-post-taxonomy.php';

  require_once __DIR__ . '/inc/post-type/event-post-type.php';
  require_once __DIR__ . '/inc/post-type/event-post-taxonomy.php';
  require_once __DIR__ . '/inc/post-type/career-post-type.php';
  require_once __DIR__ . '/inc/post-type/career-post-taxonomy.php';
	require_once __DIR__ . '/inc/widgets/ze-recent-posts-widget.php';

	require get_template_directory() . '/dwstemplate/dws_functions.php';
	if ( class_exists( 'WooCommerce' ) ) {
		require get_template_directory() . '/checkout-files-upload-woocommerce/checkout-files-upload-woocommerce.php';
		require get_template_directory() . '/woocommerce-service/index.php';
		require get_template_directory() . '/wp-captcha/wp-captcha.php';
	}

	require_once __DIR__ . '/vendor/gtranslate/gtranslate.php';
	require_once __DIR__ . '/vendor/wp-sitemap-page/wp-sitemap-page.php';

	// // Define path and URL to the LZB plugin.
	define( 'WP_TWIG_LZB_PATH', get_stylesheet_directory() . '/vendor/lazy-blocks/' );
	define( 'WP_TWIG_LZB_URL', get_stylesheet_directory_uri() . '/vendor/lazy-blocks/' );

	// // Include the LZB plugin.
	require_once WP_TWIG_LZB_PATH . 'lazy-blocks.php';

	// Customize the url setting to fix incorrect asset URLs.
	add_filter( 'lzb/plugin_url', 'wp_twig_lzb_url' );
	function wp_twig_lzb_url( $url ) {
			return WP_TWIG_LZB_URL;
	}
}





function wp_twig_block_category( $categories, $post ) {
	return array_merge(
		$categories,
		array(
			array(
				'slug' => 'wp_twig_blocks',
				'title' => __( 'DWS block', 'wp_twig_blocks' ),
			),
		)
	);
}



/**
 * This ensures that Timber is loaded and available as a PHP class.
 * If not, it gives an error message to help direct developers on where to activate
 */
if ( ! class_exists( 'Timber' ) ) {

	add_action(
		'admin_notices',
		function() {
			echo '<div class="error"><p>Timber not activated. Make sure you activate the plugin in <a href="' . esc_url( admin_url( 'plugins.php#timber' ) ) . '">' . esc_url( admin_url( 'plugins.php' ) ) . '</a></p></div>';
		}
	);

	add_filter(
		'template_include',
		function( $template ) {
			return get_stylesheet_directory() . '/static/no-timber.html';
		}
	);
	return;
}

/**
 * Sets the directories (inside your theme) to find .twig files
 */
Timber::$dirname = array( 'templates', 'views', 'templates/components' );

/**
 * By default, Timber does NOT autoescape values. Want to enable Twig's autoescape?
 * No prob! Just set this value to true
 */
Timber::$autoescape = false;




function get_theme_opt($keyname) {
	$theme_options = get_option( 'theme_option' );
	if (isset($theme_options[$keyname])) {
		return $theme_options[$keyname];
	}
}


/**
 * We're going to configure our theme inside of a subclass of Timber\Site
 * You can move this to its own file and include here via php's include("MySite.php")
 */
class WpTwigStartSite extends Timber\Site {
	/** Add timber support. */
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'theme_supports' ) );
		add_filter( 'timber/context', array( $this, 'add_to_context' ) );
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_action( 'init', array( $this, 'create_optimize_dir' ) );
		add_action( 'init', array( $this, 'register_taxonomies' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'twig_scripts' ) );
		add_action( 'widgets_init', array( $this, 'wp_twig_widgets_init' ) );
		add_filter( 'block_categories', 'wp_twig_block_category', 10, 2);
		add_action('admin_enqueue_scripts', array( $this, 'admin_style' ));
		add_action( 'init', array( $this, 'register_menus' ) );
		add_action( 'template_redirect', array( $this, 'minify_global_js' )  );
    add_action( 'template_redirect', array( $this, 'minify_global_css' )  );
    add_filter( 'lazyblock/package-column/frontend_allow_wrapper', '__return_false' );
    add_filter( 'lazyblock/about-banner/allow_wrapper', '__return_false' );
    add_filter( 'lazyblock/banner/allow_wrapper', '__return_false' );


		parent::__construct();
  }

  public function twig_scripts() {
    wp_deregister_script( 'jquery' );
    wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.js' ), NULL, NULL, true );
    wp_enqueue_script( 'jquery' );
		// Todo: Error Backend team
    // wp_register_script( 'jquery-min', get_template_directory_uri().'/dwstemplate/js/jquery.min.js', array(), '1.0' );
    // wp_enqueue_script('jquery-min');

    $js_optimized = get_theme_opt('js-optimize');
    $global_js = $this->getGlobalJS();

    if (!$js_optimized) {
      foreach ($global_js as $js) {
        wp_enqueue_script( $js, get_template_directory_uri() . $js,  false, NULL, true);
      }
    }

  }



  public function minify_global_css() {
		$cssPath = '/wp_twig_minify/css/global.css';
		$cssURL = WP_CONTENT_URL . $cssPath;
		$minifiedPath = WP_CONTENT_DIR . $cssPath;

		if (file_exists($minifiedPath)) {
			return;
		}
    $css_optimized = get_theme_opt('css-optimize');
    $stylesheets = $this->getGlobalStyle();

		$minifier = new Minify\CSS();
		if ($stylesheets) {
			foreach ($stylesheets as $sheet) {
				$minifier->add(get_stylesheet_directory() . $sheet);
			}

			$minifier->minify($minifiedPath);
		}
  }

  public function minify_global_js() {
		$jsPath = '/wp_twig_minify/js/global.js';
		$cssURL = WP_CONTENT_URL . $jsPath;
		$minifiedPath = WP_CONTENT_DIR . $jsPath;
		if (file_exists($minifiedPath)) {
			return;
		}
    $js_optimized = get_theme_opt('js-optimize');
    $global_js = $this->getGlobalJS();

   
      if ($global_js) {
          $global_page_minifier = new Minify\JS();
          foreach ($global_js as $js) {
            $global_page_minifier->add(get_stylesheet_directory() . $js);
          }

        
          $global_page_minifier->minify($minifiedPath);
      }
	}

	// Update CSS within in Admin
	public function admin_style() {
		wp_enqueue_style('admin-styles', get_template_directory_uri().'/css/admin.css');
	}


  // Add specific styling file in blog page
  // add_action( 'wp_enqueue_scripts', 'blog_specific_style' );
  // function blog_specific_style(){
  //   //if( is_home() ) {
  //     wp_enqueue_style( 'blog-specific-style', get_stylesheet_directory_uri() . '/css/pages/blog.css' );
  //   //}
  // }


	/** This is where you can register custom post types. */
	public function register_post_types() {}


	public function create_optimize_dir() {

    $base_dir = WP_CONTENT_DIR . '/wp_twig_minify';
    $css_dir = WP_CONTENT_DIR . '/wp_twig_minify/css';
    $js_dir = WP_CONTENT_DIR . '/wp_twig_minify/js';

    if (! is_dir($css_dir)) {
      mkdir( $base_dir, 0700 );
      mkdir( $css_dir, 0700 );
      mkdir( $js_dir, 0700 );
    }

	}

	/** This is where you can register custom taxonomies. */
	public function register_taxonomies() {

	}

	public function register_menus() {
		$locations = array(
      'header_menu' => __( 'Header Menu', 'text_domain' ),
      'footer_menu_service' => __( 'Footer Menu Service', 'text_domain' ),
      'footer_menu_qlink' => __( 'Footer Menu Quick Link', 'text_domain' ),
      'footer_menu_mlink' => __( 'Footer Menu More Link', 'text_domain' ),
      'footer_menu_slink' => __( 'Footer Menu Support Link', 'text_domain' ),
		);
		register_nav_menus( $locations );
	}


	/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
public function wp_twig_widgets_init() {

	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'blog_sidebar' ),
			'id'            => 'blog_sidebar',
			'description'   => __( 'Add widgets here to appear in your footer.', 'wp_twig' ),
			'before_widget' => '<div id="%1$s"  class="widget %2$s card my-4">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<h5 class="widget-title card-header">',
			'after_title'   => '</h5><div class="card-body">',
		));

	register_sidebar(
		array(
			'name'          => __( 'Page Sidebar', 'page_sidebar' ),
			'id'            => 'page_sidebar',
			'description'   => __( 'Add widgets here to appear in your footer.', 'wp_twig' ),
			'before_widget' => '<div id="%1$s"  class="widget %2$s card my-4">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<h5 class="widget-title card-header">',
			'after_title'   => '</h5><div class="card-body">',
		));

		register_sidebar(
			array(
				'name'          => __( 'Shop Sidebar', 'shop_sidebar' ),
				'id'            => 'shop_sidebar',
				'description'   => __( 'Add widgets here to appear in your footer.', 'wp_twig' ),
				'before_widget' => '<div id="%1$s"  class="widget %2$s card my-4">',
				'after_widget'  => '</div></div>',
				'before_title'  => '<h5 class="widget-title card-header">',
				'after_title'   => '</h5><div class="card-body">',
			));

}

  public function getGlobalStyle() {
    return array(
      '/css/vendor/bootstrap.css',
      '/css/vendor/swiper4.3.3.min.css',
      '/css/main.css',
      '/css/components/button.css',
      '/css/components/header.css',
      '/css/components/footer.css',
    );
  }

  public function getGlobalJS() {
    return array(
      '/static/scripts/load-js.js',
      '/static/scripts/vendor/bowser.min.js',
      '/static/scripts/vendor/lazyload.min.js',
      '/static/scripts/vendor/svgxuse.min.js',
      '/static/scripts/vendor/gsap.min.js',
      '/static/scripts/vendor/scrolltrigger.min.js',
      '/static/scripts/vendor/webfont.js',
      '/static/scripts/vendor/swiper4.3.3.min.js',
      '/static/scripts/site.js',
    );
  }

	/** This is where you add some context
	 *
	 * @param string $context context['this'] Being the Twig's {{ this }}.
	 */
	public function add_to_context( $context ) {
    $context['menu']  = new Timber\Menu('header_menu');
    $context['footer_menu_service']  = new Timber\Menu('footer_menu_service');
    $context['footer_menu_qlink']  = new Timber\Menu('footer_menu_qlink');
    $context['footer_menu_mlink']  = new Timber\Menu('footer_menu_mlink');
    $context['footer_menu_slink']  = new Timber\Menu('footer_menu_slink');
    $context['sidebar'] = Timber::get_widgets('blog_sidebar');
		$context['site_wrapper_class'] = ' container p-0 ';
		$context['site_favicon'] = get_theme_opt('site-favicon');
    $context['site_global_stylesheet_list'] = $this->getGlobalStyle();
    $context['global_css'] = WP_CONTENT_URL . '/wp_twig_minify/css/global.css';
    $context['global_js'] = WP_CONTENT_URL . '/wp_twig_minify/js/global.js';
    $context['css_optimize'] = get_theme_opt('css-optimize');
    $context['js_optimize'] = get_theme_opt('js-optimize');

		$context['footer_copyright_text'] = get_theme_opt('footer-copyright-text');
		$context['rocket_loader'] = get_theme_opt('rocket-loader');

		$context['facebook'] = get_theme_opt('facebook');
    $context['twitter'] = get_theme_opt('twitter');
    $context['linkedin'] = get_theme_opt('linkedin');
    $context['skype'] = get_theme_opt('skype');
    $context['pinterest'] = get_theme_opt('pinterest');
    $context['instagram'] = get_theme_opt('instagram');
    $context['youtube'] = get_theme_opt('youtube');
		$context['site_email'] = get_theme_opt('site-email');
		$context['phone_no'] = get_theme_opt('phone_no');
		$context['whatsapp_no'] = get_theme_opt('whatsapp_no');
		$context['user'] = wp_get_current_user();



		$context['site']  = $this;
		return $context;
	}



	public function theme_supports() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);

		/*
		 * Enable support for Post Formats.
		 *
		 * See: https://codex.wordpress.org/Post_Formats
		 */
		add_theme_support(
			'post-formats',
			array(
				'aside',
				'image',
				'video',
				'quote',
				'link',
				'gallery',
				'audio',
			)
		);

		add_theme_support( 'menus' );

		add_theme_support( 'woocommerce' );

	}



}

new WpTwigStartSite();

function timber_set_product( $post ) {
	global $product;

	if ( is_woocommerce() ) {
			$product = wc_get_product( $post->ID );
	}
}

function preview_image_lazyblock_handlebars_helper ( $handlebars ) {
	$handlebars->registerHelper( 'preview_image_helper', function( $val ) {
		return wp_get_attachment_image($val, 'full');
	} );
}
add_action( 'lzb/handlebars/object', 'preview_image_lazyblock_handlebars_helper' );


// SVG upload features added
// Need to be added in wp-config.php
// define( 'ALLOW_UNFILTERED_UPLOADS', true );
function add_file_types_to_uploads($file_types){

	$new_filetypes = array();
	$new_filetypes['svg'] = 'image/svg';
	$file_types = array_merge($file_types, $new_filetypes );

	return $file_types;
}
add_action('upload_mimes', 'add_file_types_to_uploads');

function wp_twig_image ($id, $width = 0, $height = 0, $lazy_class = 'lazy', $lazy = true, $smallImage = false) {
  $image = wp_get_attachment_image_src($id, 'large');
  $image_alt = get_post_meta($id, '_wp_attachment_image_alt', TRUE);

  $width = $image[1] > 1 ? $image[1] : $width;
  $height = $image[1] > 1 ? $image[1] : $height;

  $lazy_attribute = '" data-src="'.esc_url( $image[0]);
  if (!$lazy) {
    $lazy_attribute = '" src="'.esc_url( $image[0]);
  }

	// $lazy_attribute = '';
	$image_small = '';
	if ($smallImage) {
		$image_small = aq_resize($image[0], 10) ? aq_resize($image[0], 10) : $image[0];
	}

	

  echo '<img class="'. $lazy_class . $lazy_attribute . ' "
          width="'.$width.'"
          height="'.$height.'"
					src="' . $image_small . '"
          alt="'.$image_alt.'">';
}

function minifyCSS($stylesheets, $file_name) {
	$cssPath = '/wp_twig_minify/css/' . $file_name . '.css';
	$cssURL = WP_CONTENT_URL . $cssPath;
	$minifiedPath = WP_CONTENT_DIR . $cssPath;

	if (file_exists($minifiedPath)) {
		return $cssURL;
	}

  $minifier = new Minify\CSS();
  if ($stylesheets) {
    foreach ($stylesheets as $sheet) {
      if (file_exists(get_stylesheet_directory() . $sheet)) {
        $minifier->add(get_stylesheet_directory() . $sheet);
      }
    }

    
		if (!file_exists($minifiedPath)) {
			$minifier->minify($minifiedPath);
		}
    
    return $cssURL;
  }
}

function minifyJS($scripts, $file_name) {
	$jsPath = '/wp_twig_minify/js/' . $file_name . '.js';
  $jsURL = WP_CONTENT_URL . $jsPath;
	$minifiedPath = WP_CONTENT_DIR . $jsPath;
	if (file_exists($minifiedPath)) { 
		return $jsURL;
	}
	

  $js_page_minifier = new Minify\JS();
  foreach ($scripts as $js) {
    $js_page_minifier->add(get_stylesheet_directory() . $js);
  }

  
	if (!file_exists($minifiedPath)) { 
  	$js_page_minifier->minify($minifiedPath);
	}
  return $jsURL;
}

add_role( 'examinee', 'Examinee' );

function fb_add_custom_user_profile_fields( $user ) {
	global $user_id;
$user_meta=get_userdata($user_id);

$user_roles=$user_meta->roles;
if($user_roles[0]=="examinee"){
	?>
		<h3><?php _e('Extra Profile Information', 'your_textdomain'); ?></h3>

		<table class="form-table">

				<?php
				// $pp = get_user_meta( $user_id, 'dws_user_avatar' );
				$cv = get_user_meta( $user_id, 'dws_user_cv' );
				$id = get_user_meta( $user_id, 'dws_user_identityproof' );
				// $ad = get_user_meta( $user_id, 'dws_user_address' );
				// $lsp = get_user_meta( $user_id, 'dws_user_salaryslip' );
				?>
<!-- 				<tr> <th> User Avatar:<td> <img src="<?php //echo $pp[0];?>"></td></tr>
 -->
 	<?php
if(!empty($cv) && !empty($id) ){?>

 	<tr> <th> Download CV:<td> <a class="button button-primary" href="<?php echo $cv[0]; ?>" target="_blank"> Download </a><span><?php echo '   '.wp_basename($cv[0]); ?></span></td></tr>
				<tr> <th> Download Identity Proof:<td> <a class="button button-primary" href="<?php echo $id[0]; ?>" target="_blank"> Download </a><span><?php echo '   '.wp_basename($id[0]); ?></span></td></tr>
				<!-- <tr> <th> Download Address Proof:<td> <a class="button button-primary" href="<?php echo $ad[0]; ?>" target="_blank"> Download </a></td></tr>
				<tr> <th> Download Last Salary Slip:<td> <a class="button button-primary" href="<?php echo $lsp[0]; ?>" target="_blank"> Download </a></td></tr> -->


		</table>
	<?php } } }

	add_action( 'show_user_profile', 'fb_add_custom_user_profile_fields' );
	add_action( 'edit_user_profile', 'fb_add_custom_user_profile_fields' );


	function dws_user_visited(){
		if(is_user_logged_in()){
			$visited = get_user_meta( get_current_user_id(), 'dws_user_visited' );
			if(isset($visited[0]) == 'on'){
			return home_url();
			}
		}
	}


	add_action('manage_users_columns','account_verification_status_column');
function account_verification_status_column($column_headers) {
    unset($column_headers['posts']);
    unset($column_headers['role']);
    unset($column_headers['name']);



    $column_headers['phone'] = __('Phone');
    $column_headers['cv'] = __('CV');
    $column_headers['identity_proof'] = __('Identity Proof');
    $column_headers['attempted'] = __('Attempted');

    return $column_headers;
}

add_filter( 'manage_users_sortable_columns', 'make_verification_status_column_sortable' );
function make_verification_status_column_sortable( $vars ) {
    $columns['phone'] = 'phone';

    return $columns;
}

add_filter('manage_users_custom_column',  'add_user_column_value', 10, 3);
function add_user_column_value( $value, $column_name, $user_id ){
    if ( 'phone' == $column_name ){
		$value =  get_user_meta( $user_id, 'dws_user_phno', true );
    }
    return $value;
}
add_filter('manage_users_custom_column',  'add_user_column_value_cv', 10, 3);
function add_user_column_value_cv( $value, $column_name, $user_id ){
    if ( 'cv' == $column_name ){
  if(get_user_meta( $user_id, 'dws_user_cv', true ) != NULL){
		$value .= '<a class="button button-primary" href="'.get_user_meta( $user_id, 'dws_user_cv', true ).'" target="_blank"> Download </a>' ;
  }
    }
    return $value;
}

add_filter('manage_users_custom_column',  'add_user_column_value_id', 10, 3);
function add_user_column_value_id( $value, $column_name, $user_id ){
    if ( 'identity_proof' == $column_name ){
    	  if(get_user_meta( $user_id, 'dws_user_identityproof', true ) != NULL){

		$value = '<a class="button button-primary" href="'.get_user_meta( $user_id, 'dws_user_identityproof', true ).'" target="_blank"> Download </a>' ;
	}
    }

    return $value;
}

add_filter('manage_users_custom_column',  'add_user_column_value_attempt', 10, 3);
function add_user_column_value_attempt( $value, $column_name, $user_id ){
    if ( 'attempted' == $column_name ){
    	$attempted = get_user_meta( $user_id, 'dws_user_visited', true );
    	if($attempted == "on"){
    		 $value = "yes";
    	}else{
    		 $value = "no";

    	}
    }

    return $value;
}

/*
* Creating a function to create our CPT
*/
add_action('init','custom_post_type');

function custom_post_type() {

// Set UI labels for Custom Post Type
    $labels = array(
        'name'                => _x( 'Quiz Pages', 'Post Type General Name', 'twentytwenty' ),
        'singular_name'       => _x( 'Quiz Page', 'Post Type Singular Name', 'twentytwenty' ),
        'menu_name'           => __( 'Quiz Pages', 'twentytwenty' ),
        'parent_item_colon'   => __( 'Parent Quiz Page', 'twentytwenty' ),
        'all_items'           => __( 'All Quiz Pages', 'twentytwenty' ),
        'view_item'           => __( 'View Quiz Page', 'twentytwenty' ),
        'add_new_item'        => __( 'Add New Quiz Page', 'twentytwenty' ),
        'add_new'             => __( 'Add New', 'twentytwenty' ),
        'edit_item'           => __( 'Edit Quiz Page', 'twentytwenty' ),
        'update_item'         => __( 'Update Quiz Page', 'twentytwenty' ),
        'search_items'        => __( 'Search Quiz Page', 'twentytwenty' ),
        'not_found'           => __( 'Not Found', 'twentytwenty' ),
        'not_found_in_trash'  => __( 'Not found in Trash', 'twentytwenty' ),
    );

// Set other options for Custom Post Type

    $args = array(
        'label'               => __( 'quizpage', 'twentytwenty' ),
        'description'         => __( 'Quiz Page news and reviews', 'twentytwenty' ),
        'labels'              => $labels,
        // Features this CPT supports in Post Editor
        'supports'            => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields', ),
        // You can associate this CPT with a taxonomy or custom taxonomy.
        /* A hierarchical CPT is like Pages and can have
        * Parent and child items. A non-hierarchical CPT
        * is like Posts.
        */
        'hierarchical'        => false,
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => true,
        'show_in_admin_bar'   => true,
        'menu_position'       => 4,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
		'show_in_rest' => true,
		'menu_icon'           => 'dashicons-edit-page',


    );

    // Registering your Custom Post Type
	register_post_type( 'quizpage', $args );

	register_taxonomy('quiz_categories',array('quizpage'), array(
		'hierarchical' => true,
		'labels' => "Categories",
		'show_ui' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => array( 'slug' => 'quiz_page_cats' ),
	  ));

}



function exsistinguserip(){
	global $wpdb;
	$post_id = get_the_id();
	return $result = $wpdb->get_results ( " SELECT user_ip FROM  $wpdb->posts WHERE ID = $post_id " );
}

function userIpUpdate($randno){
$newip = $randno;
$post_id = get_the_id();

$ipjson = array("ip"=>$newip);
 $json_ip = json_encode($ipjson);

global $wpdb;
$result = exsistinguserip();
foreach ($result as $value) {
	if($value->user_ip == NULL){
	 	$sql = "UPDATE  $wpdb->posts SET user_ip = '$json_ip' WHERE ID = $post_id";
	}elseif($value->user_ip != NULL){
		$exsistingip =  $value->user_ip;
		$exsistingiparr = json_decode($exsistingip, true);
		foreach ($exsistingiparr as $key => $value) {
			if($value == $newip){
				wp_redirect(get_site_url());
			}else{

				$updatedjson = json_encode(array_merge_recursive($exsistingiparr,$ipjson));

				 $sql = "UPDATE  $wpdb->posts SET user_ip = '$updatedjson' WHERE ID = $post_id"
				;
			}
		}
	}
}
$wpdb->query($sql);
}


function visitedUserRedirection($randno){
 $newip = $randno;
$result = exsistinguserip();
foreach ($result as $value) {

if($value->user_ip != NULL){
	$exsistingip =  $value->user_ip;
	$exsistingiparr = json_decode($exsistingip, true);
	foreach ($exsistingiparr as $key => $ips) {
			foreach ($ips as $ip)  {
		if($newip == $ip){
			echo "okay";
			wp_redirect(get_site_url());
		}
	 }

	}
}
}
}
function hide_personal_options(){
	if(isset($_GET['user_id'])){
		$user_meta=get_userdata($_GET['user_id']);
		$user_roles=$user_meta->roles;
		if($user_roles[0] == "examinee"){

         echo "\n" . '<script type="text/javascript">jQuery(document).ready(function($) { $(\'form#your-profile > h3:first\').hide(); $(\'form#your-profile > table:first\').hide(); $(\'form#your-profile\').show(); $(\'#password\').hide(); $(\'.user-generate-reset-link-wrap\').hide(); $(\'.user-first-name-wrap\').hide(); $(\'.user-last-name-wrap\').hide(); $(\'.user-nickname-wrap\').hide(); $(\'.user-display-name-wrap\').hide(); $(\'.user-url-wrap\').hide(); });</script>' . "\n";
		}
	}
}
add_action('admin_head','hide_personal_options');

//Job Listing function

function dws_joblisting(){ ?>
<table class="wp-list-table widefat fixed striped posts">
		<thead>
		<tr>
	<th>Add to<br> mail list</th>
			<th>Date(Y-m-d)</th>
			<th>Job Title</th>
			<th>Name</th>
			<th>Phone</th>
			<th>Fb Email</th>
			<th>Fb Name</th>
			<th>CV</th>
			<th>Message</th>
			<th>Delete</th>
		</tr>
	</thead>
<?php
global $wpdb;
$table_name = $wpdb->prefix . 'jobapplication';

$limit = 10;
if (isset($_GET["jobpage"])) {
	$pn  = $_GET["jobpage"];
}
else {
	$pn=1;
};
$sql = "SELECT * FROM `$table_name` WHERE";
$start_from = ($pn-1) * $limit;
if($_POST['jobid']== "0"){

}else{
		$jobid = $_POST['jobid'];
	$sql.=" `postid` = '$jobid'";
}
if($_POST['jobid']!= "0" && $_POST['startdate'] != "" && $_POST['enddate'] != "" ){
$sql.=" AND";
}elseif($_POST['jobid'] != "0" && $_POST['enddate'] == "" && $_POST['startdate'] != "" ){
$sql.=" AND";
}
if($_POST['startdate'] !== "" && $_POST['enddate'] !== ""){
	$startdate= $_POST['startdate'].' '.'00:00:00';
	$enddate= $_POST['enddate'].' '.'23:59:00';
	$sql.=" `time` between '$startdate' and '$enddate'";

}

if($_POST['startdate'] !== "" && $_POST['enddate'] == ""){
	$startdate= $_POST['startdate'].' '.'00:00:00';
	$enddate= date("Y-m-d").' '.'23:59:00';
	$sql.=" `time` between '$startdate' and '$enddate'";

}

// $sql.= " ORDER BY `id` DESC LIMIT $start_from, $limit";


$result = $wpdb->get_results($sql);

foreach($result as $k=>$joblist){
?>
  <tr>
    <!-- <td><?php //echo $k+1 ?></td> -->
		<td> <span class="dashicons dashicons-admin-page"></span>  <input type="checkbox" name="application-list-addition" id="<?php echo $joblist->fb_email; ?>"/> </td>

    <td><?php echo $joblist->time; ?></td>
		<td><?php echo get_the_title($joblist->postId); ?></td>
		<td><?php echo $joblist->name; ?></td>
		<td><?php echo $joblist->phone; ?></td>
		<td><?php echo $joblist->fb_email; ?></td>
		<td><?php echo $joblist->fb_name; ?></td>
		<td><a href="<?php echo $joblist->cvPath ?>">View</a></td>
		<td><?php echo $joblist->message; ?></td>
		<td><a href='<?php echo get_admin_url().'admin.php?page=subscription-order-list-page&delete_id='.$joblist->id ?>'>Delete</a></td>
  </tr>
	<?php
	}
	?>
	</table>
	<ul class="pagination">
      <?php
        $total_records = $wpdb->query($sql);
        // $total_records = $row[0];

        // // Number of pages required.
        $total_pages = ceil($total_records / $limit);
        $pagLink = "";
        for ($i=1; $i<=$total_pages; $i++) {
          if ($i==$pn) {
              $pagLink .= '<li class="active"><a href="'.get_admin_url().'admin.php?page=subscription-order-list-page&jobpage='.$i.'">'.$i.'</a>';
          }
          else  {
              $pagLink .= '<li><a href="'.get_admin_url().'admin.php?page=subscription-order-list-page&jobpage='.$i.'">'.$i.'</a>';
          }
        };
        echo $pagLink;
      ?>
      </ul>
<?php
die();
}

add_action('wp_ajax_nopriv_dws_joblisting', 'dws_joblisting' );
add_action("wp_ajax_dws_joblisting","dws_joblisting");

add_action('user_register','mail_to_user');
function mail_to_user($user){
	$userdata = get_userdata( $user );
	$subject = 'Your DWS account has been created!';
	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
	$headers = 'From:'.get_option( 'admin_email', true );
	$message = '<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
	<tbody><tr>
		<td align="center" valign="top">
			<div id="m_3887606182632086107template_header_image">
										</div>
			<table border="0" cellpadding="0" cellspacing="0" width="600" id="m_3887606182632086107template_container" style="background-color:#ffffff;border:1px solid #dedede;border-radius:3px">
				<tbody><tr>
					<td align="center" valign="top">

						<table border="0" cellpadding="0" cellspacing="0" width="100%" id="m_3887606182632086107template_header" style="background-color:#96588a;color:#ffffff;border-bottom:0;font-weight:bold;line-height:100%;vertical-align:middle;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;border-radius:3px 3px 0 0">
							<tbody><tr>
								<td id="m_3887606182632086107header_wrapper" style="padding:36px 48px;display:block">
									<h1 style="font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:30px;font-weight:300;line-height:150%;margin:0;text-align:left;color:#ffffff;background-color:inherit">Welcome to DWS</h1>
								</td>
							</tr>
						</tbody></table>

					</td>
				</tr>
				<tr>
					<td align="center" valign="top">

						<table border="0" cellpadding="0" cellspacing="0" width="600" id="m_3887606182632086107template_body">
							<tbody><tr>
								<td valign="top" id="m_3887606182632086107body_content" style="background-color:#ffffff">

									<table border="0" cellpadding="20" cellspacing="0" width="100%">
										<tbody><tr>
											<td valign="top" style="padding:48px 48px 32px">
												<div id="m_3887606182632086107body_content_inner" style="color:#636363;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:14px;line-height:150%;text-align:left">

<p style="margin:0 0 16px"> Hi '.$userdata->user_login.',</p>
<p style="margin:0 0 16px">Thanks for creating an account on DWS. Your username is <strong>'.$userdata->user_login.'</strong>. You can access your account area to view orders, change your password, and more at:</p>
<p> <a href="'.get_permalink( get_option('woocommerce_myaccount_page_id')).'/lost-password" rel="nofollow" style="width: 115px;
height: 25px;
background: #96588a;
padding: 10px;
text-align: center;
border-radius: 5px;
color: white;
font-weight: bold;text-decoration: none;" target="_blank" data-saferedirecturl="https://www.google.com/url?q="'.get_permalink( get_option('woocommerce_myaccount_page_id')).'"/&amp;source=gmail&amp;ust=1623245802598000&amp;usg=AFQjCNFpDXw1USxLyygEsZvBqjlcSQVOpg">Reset Password</a></p>

<p style="margin:0 0 16px">We look forward to seeing you soon.</p>
												</div>
											</td>
										</tr>
									</tbody></table>

								</td>
							</tr>
						</tbody></table>

					</td>
				</tr>
			</tbody></table>
		</td>
	</tr>

			</tbody></table>

		</td>
	</tr>
</tbody></table>';
	 wp_mail($userdata->user_email, $subject, $message, $headers);
}


function filter_plugin_updates( $value ) {
    unset( $value->response['miniorange-otp-verification/miniorange_validation_settings.php'] );
    unset( $value->response['quiz-maker/quiz-maker.php'] );
    unset( $value->response['woocommerce-multi-currency/woocommerce-multi-currency.php'] );
    return $value;
}
add_filter( 'site_transient_update_plugins', 'filter_plugin_updates' );


 function toolset_fix_custom_posts_per_page( $query_string ){
	if( is_admin() || ! is_array( $query_string ) )
			return $query_string;

	$post_types_to_fix = array(
			array(
					'post_type' => 'events',
					'posts_per_page' => 5
			),
	);

	foreach( $post_types_to_fix as $fix ) {
			if( array_key_exists( 'post_type', $query_string )
					&& $query_string['post_type'] == $fix['post_type']
			) {
					$query_string['posts_per_page'] = $fix['posts_per_page'];
					return $query_string;
			}
	}

	return $query_string;
}

add_filter( 'request', 'toolset_fix_custom_posts_per_page' );
