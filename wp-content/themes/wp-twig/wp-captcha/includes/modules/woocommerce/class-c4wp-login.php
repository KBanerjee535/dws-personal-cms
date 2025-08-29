<?php
/**
 * The functionality that handles the display of the Captcha form on the Woocommerce Login Form.
 * @package  	WP Captcha
 * @subpackage  WP Captcha/modules/woocommerce/class-c4wp-login
 * @author   	Devnath verma <devnathverma@gmail.com>
 */

/**
 * Class responsible for generating the display of the Captcha on Woocommerce Login Form.
 * Gets called only if the "display captcha on Woocommerce Login Form" option is checked in the back-end
 * @package  	WP Captcha
 * @version  	1.0.0
 * @author   	Devnath verma <devnathverma@gmail.com>
 */
 
class C4WP_Woocommerce_Login {
	
	// @type defaults variables
	public $c4wp_plugin_options;

	/**
	 * Initialize the class and set its properties.
	 */
	public function __construct( $c4wp_plugin_options ) {
		
		$this->c4wp_plugin_options 	=  	$c4wp_plugin_options;
		
		// adds the required HTML for the captcha to the Woocommerce Login Form
		add_action( 'woocommerce_login_form', array( $this, 'c4wp_display_captcha' ), 10, 0 );
		
		// validate the captcha answer on Woocommerce Login Form
   		apply_filters( 'woocommerce_process_login_errors', array( $this, 'c4wp_validation_check' ) );
   	}
	
	/**
	 * Generate captcha to Provide a public-facing view for the plugin on Woocommerce Login Form.
	 * @package  WP Captcha
	 * @version  1.0.0
	 * @author   Devnath verma <devnathverma@gmail.com>
	 */
	public function c4wp_display_captcha() {
		
		// This moved to templates for design purpose
		WP_CAPTCHA()->c4wp_object->c4wp_display_captcha();
	}
	
	/**
	 * This function checks validations of the captcha posted with Woocommerce Login Form.
	 * @package  WP Captcha
	 * @version  1.0.0
	 * @author   Devnath verma <devnathverma@gmail.com>
	 */
	public function c4wp_validation_check( $validation_errors ) {
		
		if ( isset( $_POST ) ) {
				
				if ( ! isset( $_POST['g-recaptcha-response'] ) || empty( $_POST['g-recaptcha-response'] ) ) {
					
					return $validation_errors->add( 'c4wp_error_messages',  $this->c4wp_plugin_options['c4wp_options']['other_settings']['captcha_empty_messages'],'wp-captcha' );
				
				} else if ( isset( $_POST['g-recaptcha-response'] ) && WP_CAPTCHA()->c4wp_object->c4wp_validate_captcha( $_POST['g-recaptcha-response'] ) == false ) {
					
					return $validation_errors->add( 'c4wp_error_messages',  $this->c4wp_plugin_options['c4wp_options']['other_settings']['captcha_error_messages'],'wp-captcha' );
				
				} else {
		
					return $validation_errors;
				}
			}
		}
	
}