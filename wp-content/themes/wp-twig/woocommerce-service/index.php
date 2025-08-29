 <?php


        add_action('woocommerce_review_order_before_order_total', 'wsServieceCartTotal');
        add_action('woocommerce_before_cart', 'wsServieceCartTotal');
        add_action('woocommerce_review_order_before_order_total', 'wsServieceCartText', 10, 0);
        add_action('wp_enqueue_scripts', 'ws_enqueue_scripts');
        add_action( 'woocommerce_proceed_to_checkout', 'wsTeamStore',30);
        add_action( 'woocommerce_before_cart', 'wsServieceUnsetsession' );

        add_action('wp_ajax_ws_service_callback', 'ws_service_callback');
        add_action('wp_ajax_nopriv_ws_service_callback', 'ws_service_callback');
        add_action('wp_ajax_ws_service_unset', 'ws_service_unset');
        add_action('wp_ajax_nopriv_ws_service_unset', 'ws_service_unset');
        add_action('woocommerce_before_cart', 'unset_session_cart');

    function wsCartListings()
    {
        echo '<div class="" id="ws-cart-form">';
        echo '<div  style="width:30%; float:left;">';
        echo '<div class="id"> <input type="checkbox" class="sub_price" name="sub_price" data-name="team-store" value="0"> </div>';
        echo '<div class="service-title">'.esc_html__('50% pay and Checkout','ws') . '</div>';
        echo '<div class="service-price">' . get_woocommerce_currency_symbol() . ' ' . $service_data->ws_price . '</div>';
        echo '</div>';

        echo '</div>';
    }//end of function
    function unset_session_cart(){
        if(is_cart()){
            WC()->session->__unset( 'team_store' );
        }
    }

    function wsServieceCartTotal($cart_item)
    {
     if(WC()->session->get('team_store'))
        {
            WC()->cart->total = WC()->cart->total/2;
          WC()->session->set( 'total', WC()->cart->total );
                  //$order->set_total( $total );


        }
    }//end of function
    function wsServieceCartText()
    {
        if(WC()->session->get('team_store'))
        {

            echo '<div class="team-store" style="font-weight:bold">*** 50% payment applied</div>';
        }
    }//end of function
    function ws_enqueue_scripts()
    {
    if(is_woocommerce() || is_cart() || is_checkout() ){
        wp_enqueue_script('ws-custom-script', get_template_directory_uri(). '/woocommerce-service/inc/main.js', array('jquery'));
      }
        wp_localize_script('ws-custom-script', 'wssettings', array('ajaxurl' => admin_url('admin-ajax.php')));
    }//end of fucntion
    function wsTeamStore()
    {
        ?>
        <a href="<?php echo esc_url( wc_get_checkout_url() );?>" class="update-cart checkout button alt wc-forward">
            <?php esc_html_e( '50% pay and Checkout', 'woocommerce' ); ?>
        </a>
        <?php
    }//end of function
    function ws_service_callback()
    {
        if (wp_doing_ajax())
        {
            WC()->session->set('team_store',1);
        }
        die();
    }//end of function
    function ws_service_unset()
    {
        if (wp_doing_ajax())
        {
            WC()->session->__unset( 'team_store' );
        }
        die();
    }//end of function
    function wsServieceUnsetsession()
    {
        if(WC()->session->get('team_store'))
        {
            WC()->session->__unset( 'team_store' );
        }
    }//end of function




//woocommerce

add_action( 'woocommerce_before_add_to_cart_button', 'add_fields_before_add_to_cart' );

function add_fields_before_add_to_cart( ) {
    ?>
    <table>
        <tr>
            <td>

                <?php
                    global $product;
  if( $product->is_type('variable') ){
        $default_attributes = $product->get_default_attributes();
        // Testing raw output
        $output = '';
        $output .= "Words per ";
        if(!empty($default_attributes)){
          $output .= " <span class='name-category'>".array_values($default_attributes)[0].":</span>";
        }else{
          $output .= " <span class='name-category'> </span>";
        }
        _e($output);


    }
     ?>
            </td>
            <td>
                <input type = "number" name = "custom_price" id = "customer_wordcount" >
            </td>
        </tr>
        <tr>
            <td>
            </td>
        </tr>

    </table>
    <?php
}
add_action( 'woocommerce_after_add_to_cart_button', 'add_fields_after_add_to_cart' );

function add_fields_after_add_to_cart(){ ?>
                <button class='check-button'> Calculate Cost </button> <span class="error-message"> </span>

<?php }

/**
 * Add data to cart item
 */
add_filter( 'woocommerce_add_cart_item_data', 'add_cart_item_data', 25, 2 );

function add_cart_item_data( $cart_item_meta, $product_id ) {
    if ( isset( $_POST ['custom_price'] ) ) {
        $custom_data  = array() ;
        $custom_data [ 'custom_price' ]    = isset( $_POST ['custom_price'] ) ?  sanitize_text_field ( $_POST ['custom_price'] ) : "" ;


        $cart_item_meta ['custom_data']     = $custom_data ;
    }

    return $cart_item_meta;
}

/**
 * Display the custom data on cart and checkout page
 */
add_filter( 'woocommerce_get_item_data', 'get_item_data' , 25, 2 );

function get_item_data ( $other_data, $cart_item) {
    global $woocommerce;
    $items = $woocommerce->cart->get_cart();
        if ( isset( $cart_item [ 'custom_data' ] ) ) {
        $custom_data  = $cart_item [ 'custom_data' ];

        if($custom_data['custom_price']!= 0){
            $other_data[] =   array( 'name' => 'Wordcount',
                     'display'  => $custom_data['custom_price'] );

        }
    }

    return $other_data;
}

/**
 * Add order item meta
 */

add_action( 'woocommerce_add_order_item_meta', 'add_order_item_meta' , 10, 2);

function add_order_item_meta ( $item_id, $values ) {

    if ( isset( $values [ 'custom_data' ] ) ) {

        $custom_data  = $values [ 'custom_data' ];
            wc_add_order_item_meta( $item_id, 'Wordcount', $custom_data['custom_price'] );

    }
}





add_action( 'wp_ajax_nopriv_dws_product_pricecalcuating', 'dws_product_pricecalcuating'  );
add_action( 'wp_ajax_dws_product_pricecalcuating', 'dws_product_pricecalcuating'  );

function dws_product_pricecalcuating(){
    $customer_wordcount = $_POST['customer_wordcount'];
    $variationid = $_POST['variation'];
    $productid = $_POST['productid'];
    $totalquantity = $_POST['totalquantity'];

    $product = wc_get_product($productid);

    $variations = $product->get_available_variations();
    $price = $product->get_price();
    foreach ($variations as $variation) {
        if($variation['variation_id'] == $variationid){
          $varprice = $variation['display_price'];
           $totalprice = $varprice * $customer_wordcount * $totalquantity;
           $totalprice = number_format((float)$totalprice, 2, '.', '');
           echo'Total Price: <bdi><span class="woocommerce-Price-currencySymbol">'.get_woocommerce_currency_symbol().'</span>'.$totalprice.'</bdi>';

        }
    }
    die();

}


// add_action( 'woocommerce_before_calculate_totals', 'sv_change_product_price_cart', 10, 1 );
// function sv_change_product_price_cart( $other_data, $cart_item ) {

//     if ( is_admin() && ! defined( 'DOING_AJAX' ) )
//         return;

//  if ( isset( $cart_item [ 'custom_data' ] ) ) {
//      $custom_data  = $cart_item [ 'custom_data' ];

//      $other_data[] =   array( 'name' => 'Name',
//                   'display'  => $custom_data['customer_name'] );
//      $other_data[] =   array( 'name' => 'Message',
//                   'display'  => $custom_data['customer_message'] );

//      $price = $cart_item['quantity'] * $cart_item['data']->price * $custom_data['customer_name'];
//      $cart_item['data']->set_price( $price ); // WC 3.0+


//  }

// }


// add_action( 'woocommerce_add_cart_item_data', 'action_cart_calculate_totals', 10 );


// function action_cart_calculate_totals() {
//  global $woocommerce;

//     if ( is_admin() && ! defined( 'DOING_AJAX' ) )
//         return;

//     if ( !WC()->cart->is_empty() ):
// $newprice = 0;
// foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
//    $product = $cart_item['data'];
//    // $product_id = $cart_item['product_id'];
//    $quantity = $cart_item['quantity'];
//    $prices = WC()->cart->get_product_price( $product );
//    //$subtotal = WC()->cart->get_product_subtotal( $product, $cart_item['quantity'] );
//    // $link = $product->get_permalink( $cart_item );
//    // // Anything related to $product, check $product tutorial
//    //$attributes = $product->get_attributes();
//     //$whatever_attribute = $product->get_attribute( 'custom_data' );
//    // $whatever_attribute_tax = $product->get_attribute( 'pa_whatever' );
//     //$any_attribute = $cart_item['custom_data']['custom_name'];
//   // $meta = wc_get_formatted_cart_item_data( $cart_item );
//    //print_r($cart_item['custom_data']['customer_message']);
//    //$newprice += $cart_item['custom_data']['custom_name'] * $product->price * $quantity;
//    print_r($product);
// }
//         ## Displayed subtotal (+10%)
//          $woocommerce->cart->subtotal = $price;
//      $woocommerce->cart->total = $price;

//         ## Displayed TOTAL CART CONTENT (+10%)
//         $cart_object->cart_contents_total = $newprice;

//     endif;
// }


// Save custom calculated price as custom cart item data
add_filter( 'woocommerce_add_cart_item_data', 'save_custom_fields_data_to_cart', 10, 2 );
function save_custom_fields_data_to_cart( $cart_item_data, $product_id ) {

    if( isset( $_POST['custom_price'] ) && ! empty( $_POST['custom_price'] )  ) {
        // Set the custom data in the cart item
        $cart_item_data['custom_price'] = (float) sanitize_text_field( $_POST['custom_price'] );

        // Make each item as a unique separated cart item
        $cart_item_data['unique_key'] = md5( microtime().rand() );
    }
    return $cart_item_data;
}

// For mini cart
add_action( 'woocommerce_cart_item_price', 'filter_cart_item_price', 10, 2 );
function filter_cart_item_price( $price, $cart_item ) {

    if ( class_exists( 'WOOMULTI_CURRENCY_Data' ) ){
      $currenctdata = new WOOMULTI_CURRENCY_Data();

    $current_currency = $currenctdata->get_current_currency();
    }
    $allpricess = get_post_meta($cart_item['data']->get_id(), '_regular_price_wmcp', true);
    $allprices = json_decode($allpricess);


    // echo"<pre>";
  // print_r(get_post_meta($cart_item['data']->get_id()));
   if( $current_currency == "USD"){
     $variation_prices = get_post_meta($cart_item['data']->get_id(), '_regular_price', true);
   }else{
    foreach($allprices as $key => $allprice){
       if($key == $current_currency){
        $variation_prices = $allprice;

       }
    }
   }


    if ( isset($cart_item['custom_price']) ) {
        $newprices = floatval( $cart_item['custom_price'] ) * $variation_prices;

        $args = array( 'price' => floatval( $newprices ) );

        if ( WC()->cart->display_prices_including_tax() ) {
            $product_price = wc_get_price_including_tax( $cart_item['data'], $args );
        } else {
            $product_price = wc_get_price_excluding_tax( $cart_item['data'], $args );
        }
        return wc_price( $product_price );
    }
    return $price;
}

// Updating cart item price
add_action( 'woocommerce_before_calculate_totals', 'change_cart_item_price', 30, 1 );
function change_cart_item_price( $cart ) {
    if ( ( is_admin() && ! defined( 'DOING_AJAX' ) ) )
        return;

    if ( did_action( 'woocommerce_before_calculate_totals' ) >= 2 )
        return;

    // Loop through cart items
    foreach ( $cart->get_cart() as $cart_item ) {
      if ( class_exists( 'WOOMULTI_CURRENCY_Data' ) ){
        $currenctdata = new WOOMULTI_CURRENCY_Data();

      $current_currency = $currenctdata->get_current_currency();
      }
      $allpricess = get_post_meta($cart_item['data']->get_id(), '_regular_price_wmcp', true);
      $allprices = json_decode($allpricess);
    //   echo"<pre>";
    // print_r(get_post_meta($cart_item['data']->get_id()));
     if( $current_currency == "USD"){
       $variation_prices = get_post_meta($cart_item['data']->get_id(), '_regular_price', true);
     }else{
      foreach($allprices as $key => $allprice){
         if($key == $current_currency){
          $variation_prices = $allprice;

         }
      }
     }
        if( isset($cart_item['custom_price']) ){
             $newprices = floatval( $cart_item['custom_price'] ) * $variation_prices;        // Set the new price
            $cart_item['data']->set_price($newprices);
        }
    }
}

add_action( 'woocommerce_checkout_create_order', 'change_total_on_checking', 20, 1 );
function change_total_on_checking( $order ) {
    // Get order total
     if(WC()->session->get('team_store') && is_checkout())
        {
            $total = $order->get_total();

            ## -- Make your checking and calculations -- ##
            $new_total = $total * 0.5; // <== Fake calculation

            // Set the new calculated total
            $order->set_total( $new_total );
        }
}

add_action( 'woocommerce_thankyou', 'bbloomer_thankyou_change_order_status' );

function bbloomer_thankyou_change_order_status( $order_id ){
   if( ! $order_id ) return;
    if(WC()->session->get('team_store') && is_checkout())
    {
       $order = wc_get_order( $order_id );

       // Status without the "wc-" prefix
            $order->update_status( 'pending' );
            WC()->session->__unset( 'team_store' );


    }
}
add_action( 'woocommerce_thankyou', 'dws_thankyou_change_order_status' );

function dws_thankyou_change_order_status( $order_id ){
   if( ! $order_id ) return;
    if(!WC()->session->get('team_store') )
    {
       $order = wc_get_order( $order_id );

       // Status without the "wc-" prefix
            $order->set_total( $order->get_subtotal() );


    }
}


 //alg_wc_checkout_files_upload();

//  add_filter('woocommerce_cart_item_subtotal','additional_shipping_cost',10,3);
// function additional_shipping_cost($subtotal, $values, $cart_item_key) {
//     $custom_diposit_cost = get_post_meta($values['product_id'], 'deposit', true);
//     $ori_val = $values['line_total'];
//     if ($custom_diposit_cost) {
//         $total_item_cost = $ori_val-$custom_diposit_cost;
//         return woocommerce_price($total_item_cost);
//     } else {
//         return $subtotal;
//     }
// }


// function woo_add_cart_fee() {
//     global $woocommerce;

//     $extra_shipping_cost = 0;
//     //Loop through the cart to find out the extra costs
//     foreach ( $woocommerce->cart->get_cart() as $cart_item_key => $values ) {
//         //Get the product info
//         $_product = $values['data'];

//         //Get the custom field value
//         $custom_diposit = get_post_meta($_product->id, 'deposit', true);
//         $diposit_float = floatval($custom_diposit);
//         $diposit_float *= -1;
//         //Adding together the extra costs
//         $extra_diposit_cost = $extra_diposit_cost + $diposit_float;
//     }

//     //Lets check if we actually have a fee, then add it
//     // var_dump($extra_diposit_cost);
//     if ($extra_diposit_cost) {
//         $woocommerce->cart->add_fee( __('Deposit', 'woocommerce'), $extra_diposit_cost );
//     }
// }
// add_action( 'woocommerce_cart_calculate_fees', 'woo_add_cart_fee');


add_action('woocommerce_checkout_update_order_meta', 'custom_checkout_field_update_order_meta');

function custom_checkout_field_update_order_meta($order_id)
{
        $order = wc_get_order( $order_id );
        update_post_meta($order_id, '_deposit', $order->get_total() );
        if( get_post_meta($order_id, '_deposit', true ) == $order->get_subtotal()) {
                    update_post_meta($order_id, '_due', 0 );
        }else{
                    update_post_meta($order_id, '_due',  $order->get_total());
        }

}

function kia_display_order_data_in_admin( $order ){
    $order_currency  = get_post_meta( $order->get_id(), '_order_currency', true );

    ?>

    <div class="order_data_column">
        <?php
            echo '<p><strong>' . __( 'Deposit' ) . ':</strong> '. get_woocommerce_currency_symbol($order_currency).get_post_meta( $order->get_id(), '_deposit', true ) . '</p>';
            echo '<p><strong>' . __( 'Due' ) . ':</strong> '. get_woocommerce_currency_symbol($order_currency). get_post_meta( $order->get_id(), '_due', true ) . '</p>';
            ?>
    </div>
<?php }
add_action( 'woocommerce_admin_order_data_after_order_details', 'kia_display_order_data_in_admin' );


add_action('save_post','save_post_callback');
function save_post_callback($post_id){
    global $post;

    if ($post !== NULL && $post->post_type == 'shop_order'){
        $duepayment = get_post_meta($post->ID,'_due',true);
        if($duepayment != 0){
            update_post_meta($post->ID, '_order_total',  $duepayment);

        }

    }
    //if you get here then it's your post type so do your thing....
}

add_action( 'woocommerce_thankyou', 'repay_thankyou_change_order_status' );

function repay_thankyou_change_order_status( $order_id ){
   if( ! $order_id ) return;
       $order = wc_get_order( $order_id );
       $order_data = $order->get_data(); // The Order data
       $order_status = $order_data['status'];
       if($order_status == "processing" && !WC()->session->get('team_store')){
                    $totalpayment = $order->get_subtotal();
                    update_post_meta($order_id, '_due', 0 );
                    update_post_meta($order_id, '_deposit', $totalpayment);
                    update_post_meta($order_id, '_order_total', $totalpayment);


        }

}

function sv_add_my_account_order_actions( $actions, $order ) {
    $order_data = $order->get_data(); // The Order data
    $order_status = $order_data['status'];
    if($order_status == "processing"){
    $metadata = get_post_meta($order_data['id'], 'dws_product_delivery', true);
    if($metadata != ''){
    $actions['name'] = array(
        'url'  => $metadata,
        'name' => 'Download',
    );
    return $actions;
    }else{
    return $actions;
    }
}else{
    return $actions;

}
}
add_filter( 'woocommerce_my_account_my_orders_actions', 'sv_add_my_account_order_actions', 10, 2 );
add_action( 'woocommerce_before_add_to_cart_quantity', 'wp_echo_qty_front_add_cart' );

function wp_echo_qty_front_add_cart() {
    global $product;
  if( $product->is_type('variable') ){
        $default_attributes = $product->get_default_attributes();

        $output = '';
        $output .='<div class="quantity-label"><label> Number of ';
        if(!empty($default_attributes)){

          $output .= '<span class="name-category">'.array_values($default_attributes)[0].'s</span>: </label></div>';
        }else{
          $output .= " <span class='name-category'> </span> </label></div>";
        }
        _e($output);


    }
}
add_action( 'woocommerce_after_add_to_cart_quantity', 'my_non_image_content_wrapper_start' );

function my_non_image_content_wrapper_start() {
 echo '<div class="single-total-price"></div>';
}

add_action( 'woocommerce_view_order', 'misha_view_order_and_thankyou_page', 20 );

function misha_view_order_and_thankyou_page( $order_id ){
$order_meta = get_post_meta( $order_id );
if(isset($order_meta[ 'dws_product_uplaods' ][ 0 ])){
$order_products = maybe_unserialize($order_meta[ 'dws_product_uplaods' ][ 0 ]) ;


    ?>
    <h2>Deliverable content</h2>
    <table class="woocommerce-table shop_table gift_info">
        <?php foreach ($order_products as $order_product) { ?>
        <tbody>
            <tr>
               <?php if(isset($order_product[ 'title' ]) && $order_product[ 'dws_product_delivery' ]){ ?>
                <td><?php echo $order_product[ 'title' ]; ?></td>
                <td><a download
 href="<?php echo $order_product[ 'dws_product_delivery' ]?>">Download</td>
                <?php } ?>


            </tr>
        </tbody>
    <?php }

        }
   ?>

    </table>
<?php }


add_action( 'woocommerce_calculate_totals', 'action_cart_calculate_totals', 10, 1 );
function action_cart_calculate_totals( $cart_object ) {

    if ( is_admin() && ! defined( 'DOING_AJAX' ) )
        return;

    if ( is_cart() ):
        $cart_object->total = $cart_object->subtotal;


    endif;
}


add_action( 'wp_enqueue_scripts', 'crunchify_disable_woocommerce_loading_css_js' );

function crunchify_disable_woocommerce_loading_css_js() {

    // Check if WooCommerce plugin is active
    if( function_exists( 'is_woocommerce' ) ){

        wp_enqueue_style('woocommerce-custom', get_template_directory_uri() . '/css/woocommerce-custom.css', array(), 'text/css', false);

        // Check if it's any of WooCommerce page
        if(! is_woocommerce() && ! is_cart() && ! is_checkout() && !is_account_page() ) {

            ## Dequeue WooCommerce styles
            wp_dequeue_style('woocommerce-layout');
            wp_dequeue_style('woocommerce-general');
            wp_dequeue_style('woocommerce-smallscreen');
            wp_dequeue_style('woocommerce-custom');
            wp_dequeue_style('wc-block-style');

            ## Dequeue WooCommerce scripts
            wp_dequeue_script('wc-cart-fragments');
            wp_dequeue_script('woocommerce');
            wp_dequeue_script('wc-add-to-cart');
            wp_deregister_script( 'js-cookie' );
            wp_dequeue_script( 'js-cookie' );

        }

    }
}

add_filter('woocommerce_available_variation', 'variation_price_custom_suffix', 10, 3 );
function variation_price_custom_suffix( $variation_data, $product, $variation ) {
    $variation_data['price_html'] .= ' <span class="price-suffix">' . __("/ Word", "woocommerce") . '</span>';

    return $variation_data;
}

// add_filter('woocommerce_before_single_product', 'currency_custom_suffix', 10, 3 );
// function currency_custom_suffix( ) {
// echo get_currency_dropdown();

// }


add_filter(  'gettext',  'wps_translate_words_array'  );
add_filter(  'ngettext',  'wps_translate_words_array'  );
function wps_translate_words_array( $translated ) {
     $words = array(
                // 'word to translate' = > 'translation'
               'Related Products' => 'Or Choose a Different Package',
     );
     $translated = str_ireplace(  array_keys($words),  $words,  $translated );
     return $translated;
}

function sv_remove_product_page_skus( $enabled ) {
    if (is_product() ) {
        return false;
    }

    return $enabled;
}
add_filter( 'wc_product_sku_enabled', 'sv_remove_product_page_skus' );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
add_filter( 'woocommerce_product_tabs', 'bbloomer_remove_product_tabs', 9999 );

function bbloomer_remove_product_tabs( $tabs ) {
    unset( $tabs );
}
add_filter( 'woocommerce_output_related_products_args', 'bbloomer_change_number_related_products', 9999 );
function bbloomer_change_number_related_products( $args ) {
 $args['posts_per_page'] = 2; // # of related products
 $args['columns'] = 2; // # of columns per row
 $args['order'] = "DESC"; // # order

 return $args;
}

add_action( 'woocommerce_admin_order_data_after_shipping_address', 'show_checkout_image', 10, 3 );
function show_checkout_image($order){
                    $img_id = get_post_meta( $order->get_id(), 'dws_product_uplaods',true);

        if(get_post_meta( $order->get_id(), 'dws_product_uplaods',true)!=null){
            echo '<p><strong>Express checkout image</strong></p>';
          // echo '<p><img src="'.$attachurl.'"></p>';
           echo '<a class="button button-primary" href="'.wp_get_attachment_url( $img_id ).'" download>Download</a>';
        }
}
