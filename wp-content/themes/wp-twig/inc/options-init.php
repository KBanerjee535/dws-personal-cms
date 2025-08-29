<?php
    /**
     * ReduxFramework Sample Config File
     * For full documentation, please visit: http://docs.reduxframework.com/
     */

    // if ( ! class_exists( 'Redux' ) ) {
    //     return;
    // }


    // This is your option name where all the Redux data is stored.
    $opt_name = "theme_option";

    // This line is only for altering the demo. Can be easily removed.
    $opt_name = apply_filters( 'theme_option/opt_name', $opt_name );

    /*
     *
     * --> Used within different fields. Simply examples. Search for ACTUAL DECLARATION for field examples
     *
     */

    $sampleHTML = '';
    if ( file_exists( dirname( __FILE__ ) . '/info-html.html' ) ) {
        Redux_Functions::initWpFilesystem();

        global $wp_filesystem;

        $sampleHTML = $wp_filesystem->get_contents( dirname( __FILE__ ) . '/info-html.html' );
    }

    // Background Patterns Reader
    $sample_patterns_path = ReduxFramework::$_dir . '../sample/patterns/';
    $sample_patterns_url  = ReduxFramework::$_url . '../sample/patterns/';
    $sample_patterns      = array();

    if ( is_dir( $sample_patterns_path ) ) {

        if ( $sample_patterns_dir = opendir( $sample_patterns_path ) ) {
            $sample_patterns = array();

            while ( ( $sample_patterns_file = readdir( $sample_patterns_dir ) ) !== false ) {

                if ( stristr( $sample_patterns_file, '.png' ) !== false || stristr( $sample_patterns_file, '.jpg' ) !== false ) {
                    $name              = explode( '.', $sample_patterns_file );
                    $name              = str_replace( '.' . end( $name ), '', $sample_patterns_file );
                    $sample_patterns[] = array(
                        'alt' => $name,
                        'img' => $sample_patterns_url . $sample_patterns_file
                    );
                }
            }
        }
    }

    /**
     * ---> SET ARGUMENTS
     * All the possible arguments for Redux.
     * For full documentation on arguments, please refer to: https://github.com/ReduxFramework/ReduxFramework/wiki/Arguments
     * */

    $theme = wp_get_theme(); // For use with some settings. Not necessary.

    $args = array(
        // TYPICAL -> Change these values as you need/desire
        'opt_name'             => $opt_name,
        // This is where your data is stored in the database and also becomes your global variable name.
        'display_name'         => $theme->get( 'Name' ),
        // Name that appears at the top of your panel
        'display_version'      => $theme->get( 'Version' ),
        // Version that appears at the top of your panel
        'menu_type'            => 'submenu',
        //Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only)
        'allow_sub_menu'       => true,
        // Show the sections below the admin menu item or not
        'menu_title'           => __( 'Theme Config', 'redux-framework-demo' ),
        'page_title'           => __( 'Theme Config', 'redux-framework-demo' ),
        // You will need to generate a Google API key to use this feature.
        // Please visit: https://developers.google.com/fonts/docs/developer_api#Auth
        'google_api_key'       => '',
        // Set it you want google fonts to update weekly. A google_api_key value is required.
        'google_update_weekly' => false,
        // Must be defined to add google fonts to the typography module
        'async_typography'     => false,
        // Use a asynchronous font on the front end or font string
        //'disable_google_fonts_link' => true,                    // Disable this in case you want to create your own google fonts loader
        'admin_bar'            => true,
        // Show the panel pages on the admin bar
        'admin_bar_icon'       => 'dashicons-portfolio',
        // Choose an icon for the admin bar menu
        'admin_bar_priority'   => 50,
        // Choose an priority for the admin bar menu
        'global_variable'      => 'theme_option',
        // Set a different name for your global variable other than the opt_name
        'dev_mode'             => false,
        // Show the time the page took to load, etc
        'update_notice'        => false,
        // If dev_mode is enabled, will notify developer of updated versions available in the GitHub Repo
        'customizer'           => true,

        // OPTIONAL -> Give you extra features
        'page_priority'        => null,
        // Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
        'page_parent'          => 'themes.php',
        // For a full list of options, visit: http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters
        'page_permissions'     => 'manage_options',
        // Permissions needed to access the options panel.
        'menu_icon'            => '',
        // Specify a custom URL to an icon
        'last_tab'             => '',
        // Force your panel to always open to a specific tab (by id)
        'page_icon'            => 'icon-themes',
        // Icon displayed in the admin panel next to your menu_title
        'page_slug'            => 'theme_option',
        // Page slug used to denote the panel, will be based off page title then menu title then opt_name if not provided
        'save_defaults'        => true,
        // On load save the defaults to DB before user clicks save or not
        'default_show'         => false,
        // If true, shows the default value next to each field that is not the default value.
        'default_mark'         => '',
        // What to print by the field's title if the value shown is default. Suggested: *
        'show_import_export'   => true,
        // Shows the Import/Export panel when not used as a field.

        // CAREFUL -> These options are for advanced use only
        'transient_time'       => 60 * MINUTE_IN_SECONDS,
        'output'               => true,
        // Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output
        'output_tag'           => true,
        'footer_credit'     => '',

        // FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
        'database'             => '',
        // possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!
        'use_cdn'              => true,
        // If you prefer not to use the CDN for Select2, Ace Editor, and others, you may download the Redux Vendor Support plugin yourself and run locally or embed it in your code.

    );



    // Panel Intro text -> before the form
    if ( ! isset( $args['global_variable'] ) || $args['global_variable'] !== false ) {
        if ( ! empty( $args['global_variable'] ) ) {
            $v = $args['global_variable'];
        } else {
            $v = str_replace( '-', '_', $args['opt_name'] );
        }
    }

    Redux::setArgs( $opt_name, $args );

    /*
     * ---> END ARGUMENTS
     */


    Redux::setSection( $opt_name, array(
        'title'  => esc_html__( 'Header', 'redux-framework-demo' ),
        'id'     => 'header-section',
        'icon'   => 'el el-adjust-alt',
        'fields' => array(
            array(
                'id'       => 'site-favicon',
                'type'     => 'text',
                'title'    => esc_html__( 'Site Favicon', 'redux-framework-demo' ),
                'default' => esc_html__( '' . get_stylesheet_directory_uri() . '/static/images/favicon.png', 'redux-framework-demo' ),
            ),
        )
    ) );



     Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Footer', 'redux-framework-demo' ),
            'id'     => 'footer-section',
            'icon'   => 'el el-adjust-alt',
            'fields' => array(
                array(
                    'id'       => 'footer-copyright-text',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Footer copyright text', 'redux-framework-demo' ),
                    'default' => esc_html__( '© '. date("Y") . ' Itobuz Technologies All Rights Reserved', 'redux-framework-demo' ),
                )
            )
        ) );

        Redux::setSection( $opt_name, array(
          'title'  => esc_html__( 'Event', 'redux-framework-demo' ),
          'id'     => 'event-section',
          'icon'   => 'el el-adjust-alt',
          'fields' => array(
              array(
                  'id'       => 'event-title',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Event Title', 'redux-framework-demo' ),
                  'default' => esc_html__( '' ),
              ),
              array(
                'id'       => 'event-content',
                'type'     => 'textarea',
                'title'    => esc_html__( 'Event Content', 'redux-framework-demo' ),
                'default' => esc_html__( '' ),
              ),
              array(
                'id'       => 'event-button-text',
                'type'     => 'text',
                'title'    => esc_html__( 'Event Button Text', 'redux-framework-demo' ),
                'default' => esc_html__( '' ),
                ),
                array(
                  'id'       => 'event-button-url',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Event Button URL', 'redux-framework-demo' ),
                  'default' => esc_html__( '' ),
                ),
              array(
                'id'    => 'event-banner-image',
                'type'  => 'media',
                'url'      => true,
                'indent'    => false,
                'title' => esc_html__('Event banner image', 'redux-framework-demo'),
              ),

              array(
                'id'       => 'event-pagination',
                'type'     => 'text',
                'title'    => esc_html__( 'Event posts per page', 'redux-framework-demo' ),
                'default' => '6',
            ),

            array(
              'id'    => 'event-left-image',
              'type'  => 'media',
              'url'      => true,
              'indent'    => false,
              'title' => esc_html__('Event banner left image', 'redux-framework-demo'),
            ),

            array(
              'id'       => 'event-left-text',
              'type'     => 'text',
              'title'    => esc_html__( 'Event banner left text', 'redux-framework-demo' ),
              'default' => 'Hello',
          ),

          )
      ) );

          Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Blog Banner', 'redux-framework-demo' ),
            'id'     => 'blog-banner-section',
            'icon'   => 'el el-adjust-alt',
            'fields' => array(
                array(
                    'id'       => 'blog-banner-title',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Blog Banner Title', 'redux-framework-demo' ),
                    'default' => esc_html__( '' ),
                ),
                array(
                  'id'       => 'blog-banner-content',
                  'type'     => 'textarea',
                  'title'    => esc_html__( 'Blog Banner Content', 'redux-framework-demo' ),
                  'default' => esc_html__( '' ),
                ),
                array(
                  'id'       => 'blog-banner-button-text',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Blog Banner Button Text', 'redux-framework-demo' ),
                  'default' => esc_html__( '' ),
                  ),
                array(
                  'id'       => 'blog-banner-button-url',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Blog Banner Button URL', 'redux-framework-demo' ),
                  'default' => esc_html__( '' ),
                ),
                array(
                  'id'    => 'blog-banner-image',
                  'type'  => 'media',
                  'url'      => true,
                  'indent'    => false,
                  'title' => esc_html__('Blog banner image', 'redux-framework-demo'),
                ),
            )
        ) );

        Redux::setSection( $opt_name, array(
          'title'  => esc_html__( 'Admin Options', 'redux-framework-demo' ),
          'id'     => 'job-admin-options',
          'icon'   => 'el el-adjust-alt',
          'fields' => array(
            array(
              'id'       => 'site-email',
              'type'     => 'text',
              'title'    => esc_html__( 'Site Email ID', 'redux-framework-demo' ),
              'desc' => 'admin@daswritingservices.com use this email id in production',
              'default' => 'admin@daswritingservices.com',
            ),
              array(
                  'id'       => 'job-admin-email',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Admin Email for recive job related notification', 'redux-framework-demo' ),
                  'desc' => 'admin@daswritingservices.com use this email id in production',
                  'default' => null,
              ),
              array(
                'id'       => 'phone_no',
                'type'     => 'text',
                'title'    => esc_html__( 'Phone No', 'redux-framework-demo' ),
                'default' => '+(91) 9433822497',
              ),
              array(
                'id'       => 'whatsapp_no',
                'type'     => 'text',
                'title'    => esc_html__( 'WhatsApp No', 'redux-framework-demo' ),
                'default' => '+(91) 9073934321',
              ),
              array(
                'id'       => 'google_recaptcha_site_key',
                'type'     => 'text',
                'title'    => esc_html__( 'Google recaptcha site key', 'redux-framework-demo' ),
                'default' => '',
              ),
              array(
                'id'       => 'google_recaptcha_secret_key',
                'type'     => 'text',
                'title'    => esc_html__( 'Google recaptcha secret key', 'redux-framework-demo' ),
                'default' => '',
              ),

              array(
                'id'       => 'fb_login_app_id',
                'type'     => 'text',
                'title'    => esc_html__( 'Fb login app id', 'redux-framework-demo' ),
                'default' => '',
              ),
              array(
                'id'       => 'fb_login_secret_key',
                'type'     => 'text',
                'title'    => esc_html__( 'Fb login app secret', 'redux-framework-demo' ),
                'default' => '',
              ),

              array(
                'id'       => 'application_success_url',
                'type'     => 'text',
                'title'    => esc_html__( 'Application Success url', 'redux-framework-demo' ),
                'default' => '',
              ),
              array(
                'id'       => 'application_failed_url',
                'type'     => 'text',
                'title'    => esc_html__( 'Application Failed url', 'redux-framework-demo' ),
                'default' => '',
              )
          )
      ) );



        Redux::setSection( $opt_name, array(
            'title'  => esc_html__( 'Social Links', 'redux-framework-demo' ),
            'id'     => 'social-section',
            'icon'   => 'el el-adjust-alt',
            'fields' => array(
                array(
                  'id'       => 'header-social',
                  'type'     => 'checkbox',
                  'title'    => esc_html__( 'Header Social', 'redux-framework-demo' ),
                  'default' => '0'
                ),
                array(
                  'id'       => 'footer-social',
                  'type'     => 'checkbox',
                  'title'    => esc_html__( 'Footer Social', 'redux-framework-demo' ),
                  'default' => '0'
                ),
                array(
                    'id'       => 'facebook',
                    'type'     => 'text',
                    'title'    => esc_html__( 'Facebook link', 'redux-framework-demo' ),
                    'validate' => array( 'numeric' )
                ),
                array(
                  'id'       => 'twitter',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Twitter link', 'redux-framework-demo' ),
                  'validate' => array( 'numeric' )
                ),
                array(
                  'id'       => 'linkedin',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Linkedin link', 'redux-framework-demo' ),
                  'validate' => array( 'numeric' )
                ),
                array(
                  'id'       => 'skype',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Skype id', 'redux-framework-demo' ),
                  'validate' => array( 'numeric' )
                ),
                array(
                  'id'       => 'instagram',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Instagram link', 'redux-framework-demo' ),
                  'validate' => array( 'numeric' )
                ),
                array(
                  'id'       => 'pinterest',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Pinterest link', 'redux-framework-demo' ),
                  'validate' => array( 'numeric' )
                ),
                array(
                  'id'       => 'youtube',
                  'type'     => 'text',
                  'title'    => esc_html__( 'Youtube link', 'redux-framework-demo' ),
                  'validate' => array( 'numeric' )
              )
            )
        ) );

        // Redux::setSection( $opt_name, array(
        //     'title'  => esc_html__( 'Optimization', 'redux-framework-demo' ),
        //     'id'     => 'optimization-section',
        //     'icon'   => 'el el-adjust-alt',
        //     'fields' => array(
        //         array(
        //             'id'       => 'css-optimize',
        //             'type'     => 'checkbox',
        //             'title'    => esc_html__( 'CSS Optimization', 'redux-framework-demo' ),
        //             'default' => false,
        //         ),
        //         array(
        //             'id'       => 'js-optimize',
        //             'type'     => 'checkbox',
        //             'title'    => esc_html__( 'JS Optimization', 'redux-framework-demo' ),
        //             'default' => false,
        //         ),
        //         array(
        //             'id'       => 'rocket-loader',
        //             'type'     => 'checkbox',
        //             'title'    => esc_html__( 'Rocket loader', 'redux-framework-demo' ),
        //             'default' => false,
        //         ),
        //     )
        // ) );


    if ( file_exists( dirname( __FILE__ ) . '/../README.md' ) ) {
        $section = array(
            'icon'   => 'el el-list-alt',
            'title'  => __( 'Documentation', 'redux-framework-demo' ),
            'fields' => array(
                array(
                    'id'       => '17',
                    'type'     => 'raw',
                    'markdown' => true,
                    'content_path' => dirname( __FILE__ ) . '/../README.md', // FULL PATH, not relative please
                    //'content' => 'Raw content here',
                ),
            ),
        );
        Redux::setSection( $opt_name, $section );
    }
    /*
     * <--- END SECTIONS
     */




    /**
     * Custom function for the callback validation referenced above
     * */
    if ( ! function_exists( 'redux_validate_callback_function' ) ) {
        function redux_validate_callback_function( $field, $value, $existing_value ) {
            $error   = false;
            $warning = false;

            //do your validation
            if ( $value == 1 ) {
                $error = true;
                $value = $existing_value;
            } elseif ( $value == 2 ) {
                $warning = true;
                $value   = $existing_value;
            }

            $return['value'] = $value;

            if ( $error == true ) {
                $field['msg']    = 'your custom error message';
                $return['error'] = $field;
            }

            if ( $warning == true ) {
                $field['msg']      = 'your custom warning message';
                $return['warning'] = $field;
            }

            return $return;
        }
    }

    /**
     * Custom function for the callback referenced above
     */
    if ( ! function_exists( 'redux_my_custom_field' ) ) {
        function redux_my_custom_field( $field, $value ) {
            print_r( $field );
            echo '<br/>';
            print_r( $value );
        }
    }

