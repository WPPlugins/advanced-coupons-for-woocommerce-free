<?php
namespace ACFWF\Models;

use ACFWF\Abstracts\Abstract_Main_Plugin_Class;

use ACFWF\Interfaces\Model_Interface;
use ACFWF\Interfaces\Initializable_Interface;

use ACFWF\Models\Objects\Advanced_Coupon;

use ACFWF\Helpers\Plugin_Constants;
use ACFWF\Helpers\Helper_Functions;

if ( !defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Model that houses the Upsell module logic.
 * Public Model.
 *
 * @since 1.0
 */
class Upsell implements Model_Interface , Initializable_Interface {

    /*
    |--------------------------------------------------------------------------
    | Class Properties
    |--------------------------------------------------------------------------
    */

    /**
     * Property that holds the single main instance of URL_Coupon.
     *
     * @since 1.0
     * @access private
     * @var Cart_Conditions
     */
    private static $_instance;

    /**
     * Model that houses all the plugin constants.
     *
     * @since 1.0
     * @access private
     * @var Plugin_Constants
     */
    private $_constants;

    /**
     * Property that houses all the helper functions of the plugin.
     *
     * @since 1.0
     * @access private
     * @var Helper_Functions
     */
    private $_helper_functions;

    /**
     * Coupon endpoint set.
     *
     * @since 1.0
     * @access private
     * @var string
     */
    private $_coupon_endpoint;




    /*
    |--------------------------------------------------------------------------
    | Class Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Class constructor.
     *
     * @since 1.0
     * @access public
     *
     * @param Abstract_Main_Plugin_Class $main_plugin      Main plugin object.
     * @param Plugin_Constants           $constants        Plugin constants object.
     * @param Helper_Functions           $helper_functions Helper functions object.
     */
    public function __construct( Abstract_Main_Plugin_Class $main_plugin , Plugin_Constants $constants , Helper_Functions $helper_functions ) {

        $this->_constants        = $constants;
        $this->_helper_functions = $helper_functions;
        $this->_coupon_endpoint  = $this->_helper_functions->get_coupon_url_endpoint();

        $main_plugin->add_to_all_plugin_models( $this );
        $main_plugin->add_to_public_models( $this );

    }

    /**
     * Ensure that only one instance of this class is loaded or can be loaded ( Singleton Pattern ).
     *
     * @since 1.0
     * @access public
     *
     * @param Abstract_Main_Plugin_Class $main_plugin      Main plugin object.
     * @param Plugin_Constants           $constants        Plugin constants object.
     * @param Helper_Functions           $helper_functions Helper functions object.
     * @return Cart_Conditions
     */
    public static function get_instance( Abstract_Main_Plugin_Class $main_plugin , Plugin_Constants $constants , Helper_Functions $helper_functions ) {

        if ( !self::$_instance instanceof self )
            self::$_instance = new self( $main_plugin , $constants , $helper_functions );

        return self::$_instance;

    }




    /*
    |--------------------------------------------------------------------------
    | Side metabox.
    |--------------------------------------------------------------------------
    */

    /**
     * Register upsell metabox.
     * 
     * @since 1.0
     * @access public
     * 
     * @param string  $post_type Post type.
     * @param WP_Post $post      Post object.
     */
    public function register_upsell_metabox( $post_type , $post ) {
        
        if ( $post_type !== 'shop_coupon' ) return;

        add_meta_box(
            'acfw-premium-upsell', 
            __( 'Upgrade to premium' , 'advanced-coupons-for-woocommerce-free' ), 
            array( $this , 'display_upsell_metabox' ), 
            'shop_coupon',
            'side',
            'low'
        );
    }

    /**
     * Display upsell metabox content.
     *
     * @since 1.0
     * @access public
     *
     * @param int $coupon_id WC_Coupon ID.
     */
    public function display_upsell_metabox( $post ) {
        
        echo '<a href="https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=sidebar" target="_blank">
        <img style="margin-left: -12px;" src="' . $this->_constants->IMAGES_ROOT_URL() . '/premium-add-on-sidebar.png" alt="Advanced Coupons Premium" />
        </a>';
        
    }




    /*
    |--------------------------------------------------------------------------
    | WooCommerce coupons metabox panels.
    |--------------------------------------------------------------------------
    */

    /**
     * Register upsell panels in WooCommerce coupons metabox.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $coupon_data_tabs Array of coupon admin data tabs.
     * @return array Modified array of coupon admin data tabs.
     */
    public function register_upsell_panels( $panels ) {

        $upsell_panels = array(

            'acfw_add_products' => array(
                'label'  => __( 'Add Products (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
                'target' => 'acfw_add_products',
                'class'  => ''
            ),

            'acfw_scheduler' => array(
                'label'  => __( 'Scheduler (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
                'target' => 'acfw_scheduler',
                'class'  => ''
            ),

            'acfw_apply_notification' => array(
                'label'  => __( 'One Click Apply Notification (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
                'target' => 'acfw_apply_notification',
                'class'  => ''
            ),

            'acfw_shipping_overrides' => array(
                'label'  => __( 'Shipping Overrides (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
                'target' => 'acfw_shipping_overrides',
                'class'  => ''
            ),
        );

        return array_merge( $panels , $upsell_panels );
    }

    /**
     * Display upsell panel views.
     *
     * @since 1.0
     * @access public
     *
     * @param int $coupon_id WC_Coupon ID.
     */
    public function display_upsell_panel_views( $coupon_id ) {
        
        include $this->_constants->VIEWS_ROOT_PATH() . 'premium' . DIRECTORY_SEPARATOR . 'view-add-products-panel.php';
        include $this->_constants->VIEWS_ROOT_PATH() . 'premium' . DIRECTORY_SEPARATOR . 'view-scheduler-panel.php';
        include $this->_constants->VIEWS_ROOT_PATH() . 'premium' . DIRECTORY_SEPARATOR . 'view-apply-notifications-panel.php';
        include $this->_constants->VIEWS_ROOT_PATH() . 'premium' . DIRECTORY_SEPARATOR . 'view-shipping-overrides-panel.php';
    }

    /**
     * Cart condition premium field options upsell.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $options Field options list.
     * @return array Filtered field options list.
     */
    public function cart_condition_premium_field_options( $options ) {

        $premium = array(
            'product-quantity'           => __( 'Product Quantity In The Cart (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'custom-taxonomy'            => __( 'Custom Taxonomy Exist In The Cart (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'customer-registration-date' => __( 'Within Hours After Customer Registered (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'customer-last-ordered'      => __( 'Within Hours After Customer Last Order (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'custom-user-meta'           => __( 'Custom User Meta (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'custom-cart-item-meta'      => __( 'Custom Cart Item Meta (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'custom-cart-item-meta'      => __( 'Custom Cart Item Meta (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'total-customer-spend'       => __( 'Total Customer Spend (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'has-ordered-before'         => __( 'Has Ordered Before (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'shipping-zone-region'       => __( 'Restrict by shipping zone and region (Premium)' , 'advanced-coupons-for-woocommerce-free' )
        );

        return array_merge( $options , $premium );
    }

    /**
     * BOGO Deals premium trigger and apply type descriptions.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $descs Descriptions
     * @return array Filtered descriptions.
     */
    public function bogo_premium_trigger_apply_type_descs( $descs ) {

        $premium = array(
            'combination-products' => __( 'Combination of Products (Premium) – good when dealing with variable products or multiple products' , 'advanced-coupons-for-woocommerce-free' ),
            'product-categories'   => __( 'Product Categories (Premium) – good when you want to trigger or apply a range of products from a particular category or set of categories' , 'advanced-coupons-for-woocommerce-free' )
        );

        return array_merge( $descs , $premium );
    }

    /**
     * BOGO Deals premium trigger and apply type options.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $options Field options list.
     * @return array Filtered field options list.
     */
    public function bogo_premium_trigger_apply_type_options( $options ) {

        $premium = array(
            'combination-products' => __( 'Any Combination of Products (Premium)' , 'advanced-coupons-for-woocommerce-free' ),
            'product-categories'   => __( 'Product Categories (Premium)' , 'advanced-coupons-for-woocommerce-free' )
        );

        return array_merge( $options, $premium );
    }


    

    /*
    |--------------------------------------------------------------------------
    | Settings.
    |--------------------------------------------------------------------------
    */

    /**
     * Register upsell settings section.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $sections ACFW settings sections.
     * @return array Filtered ACFW settings sections.
     */
    public function register_upsell_settings_section( $sections ) {

        $sections[ 'acfw_premium' ] = __( 'Upgrade' , 'advanced-coupons-for-woocommerce-free' );

        return $sections;
    }

    /**
     * Get upsell settings section fields.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array  $settings        List of settings fields.
     * @param string $current_section Current section id.
     */
    public function get_upsell_settings_section_fields( $settings , $current_section ) {

        if ( $current_section !== 'acfw_premium' ) return $settings;

        // hide save changes button.
        $GLOBALS[ 'hide_save_button' ] = true;

        return array(

            array(
                'title' => '',
                'type'  => 'title',
                'desc'  => '',
                'id'    => 'acfw_premium_main_title',
            ),

            array(
                'type' => 'acfw_premium',
                'id'   => 'acfw_premium_content'
            ),

            array(
                'type' => 'sectionend',
                'id'   => 'acfw_premium_sectionend'
            )

        );
    }

    /**
     * Add upgrade section to help settings page.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $settings Setting fields.
     * @return array Filtered setting fields.
     */
    public function help_settings_upgrade_section( $settings ) {

        $section_start = array( $settings[0] );

        unset( $settings[0] );

        $upgrade_section = array(

            array(
                'title' => __( 'Upgrade' , 'advanced-coupons-for-woocommerce-free' ),
                'type'  => 'acfw_divider_row',
                'id'    => 'acfw_upgrade_divider_row'
            ),

            array(
                'title'     => __( 'Premium Add-on' , 'advanced-coupons-for-woocommerce-free' ),
                'type'      => 'acfw_upgrade_setting_field',
                'desc'      => __( 'Advanced Coupons Premium adds even more advanced features to your coupons so you can market your store better.' , 'advanced-coupons-for-woocommerce-free' ),
                'link_text' => __( 'Click here to read more and upgrade →' , 'advanced-coupons-for-woocommerce-free' ),
                'link_url'  => 'https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=helppage'
            ),

        );

        return array_merge( $section_start , $upgrade_section , $settings );
    }

    /**
     * Render ACFW premium settings content.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $value Array of options data. May vary depending on option type.
     */
    public function render_acfw_premium_settings_content( $value ) {

        $img_logo = $this->_constants->IMAGES_ROOT_URL() . '/acfw-logo-alt.png'; ?>
        <tr valign="top" class="<?php echo esc_attr( $value[ 'id' ] ) . '-row'; ?>">
            <td colspan="2">

                <?php include $this->_constants->VIEWS_ROOT_PATH() . 'premium' . DIRECTORY_SEPARATOR . 'view-upgrade-settings-page.php'; ?>

            </td>
        </tr>
        <?php
    }

    /**
     * Enqueue upgrade settings tab styles and scripts.
     * 
     * @since 1.0
     * @access public
     * 
     * @param WP_Screen $screen    Current screen object.
     * @param string    $post_type Screen post type.
     */
    public function enqueue_upgrade_settings_scripts( $screen , $post_type ) {

        $section = isset( $_GET[ 'section' ] ) ? $_GET[ 'section' ] : '';
        if ( $screen->id !== 'woocommerce_page_wc-settings' || $section !== 'acfw_premium' ) return;

        wp_enqueue_style( 'acfwf_upgrade_settings' , $this->_constants->CSS_ROOT_URL() . 'acfw-upgrade-settings.css' , array() , Plugin_Constants::VERSION , 'all' );
    }

    /**
     * Render help resources controls.
     *
     * @since 1.0
     * @access public
     *
     * @param $value Array of options data. May vary depending on option type.
     */
    public function render_acfw_upgrade_setting_field( $value ) {
        ?>

        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for=""><?php echo sanitize_text_field( $value[ 'title' ] ); ?></label>
            </th>
            <td class="forminp forminp-<?php echo sanitize_title( $value[ 'type' ] ); ?>">
                <p><?php echo esc_html( $value[ 'desc' ] ); ?></p>
                <p><a class="button button-primary" id="<?php echo esc_attr( $value[ 'id' ] ); ?>" href="<?php echo esc_url( $value[ 'link_url' ] ); ?>" target="_blank">
                    <?php echo sanitize_text_field( $value[ 'link_text' ] ); ?>
                </a></p>
            </td>
        </tr>

        <?php
    }




    /*
    |--------------------------------------------------------------------------
    | Edit advanced coupon JS upsell.
    |--------------------------------------------------------------------------
    */

    /**
     * Add upsell localized data on edit advanced coupon JS.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $data Localized data.
     * @return array Filtered localized data.
     */
    public function add_upsell_localized_script_data_on_edit_advanced_coupon_js( $data ) {

        $data[ 'premium_cart_condition_fields' ] = array(
            'product-quantity',
            'custom-taxonomy',
            'customer-registration-date',
            'customer-last-ordered',
            'custom-user-meta',
            'custom-cart-item-meta',
            'total-customer-spend',
            'has-ordered-before',
            'shipping-zone-region'
        );

        $data[ 'upsell' ] = array(
            'cart_condition_field' => sprintf( 
                __( '<img src="%s" alt="Advanced Coupons Premium" style="height: 50px;" />
                <h2>Premium Cart Condition</h2>
                <p>This premium cart condition and more are available in the Premium add-on for Advanced Coupons</p>
                <p><a href="%s" target="_blank">See all features & pricing &rarr;</a>' , 'advanced-coupons-for-woocommerce-free' ),
                $this->_constants->IMAGES_ROOT_URL() . '/acfw-logo.png',
                'https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=cartcondition'
            ),
            'bogo_deals_type' => sprintf(
                __( 'You can do advanced BOGO deals in the <a href="%s" target="_blank">Premium add-on for Advanced Coupons</a>.' , 'advanced-coupons-for-woocommerce-free' ),
                'https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=bogo'
            )
        );

        return $data;
    }




    /*
    |--------------------------------------------------------------------------
    | Plugin action link.
    |--------------------------------------------------------------------------
    */

    /**
     * Add settings link to plugin actions links.
     *
     * @since 1.0
     * @access public
     *
     * @param $links Plugin action links
     * @return array Filtered plugin action links
     */
    public function plugin_upgrade_action_link( $links ) {

        $upgrade_links = array( sprintf( 
            __( '<a href="%s" target="_blank"><b>Upgrade to Premium</b></a>' , 'advanced-coupons-for-woocommerce-free' ),
            'https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=pluginpage'
        ) );

        return array_merge( $upgrade_links , $links );
    }




    /*
    |--------------------------------------------------------------------------
    | After two weeks upgrade notice.
    |--------------------------------------------------------------------------
    */

    /**
     * Schedule upgrade notice to be displayed two weeks after plugin is activated.
     * 
     * @since 1.0
     * @access public
     */
    public function schedule_upgrade_notice_for_later() {

        if ( wp_next_scheduled( Plugin_Constants::UPRADE_NOTICE_CRON ) || get_option( Plugin_Constants::SHOW_UPGRADE_NOTICE ) ) return;

        wp_schedule_single_event( time() + (WEEK_IN_SECONDS * 2), Plugin_Constants::UPRADE_NOTICE_CRON );
    }

    /**
     * Trigger to show upgrade notice.
     * 
     * @since 1.0
     * @access public
     */
    public function trigger_show_upgrade_notice_for_later() {

        if ( get_option( Plugin_Constants::SHOW_UPGRADE_NOTICE ) === 'dismissed' ) return;

        update_option( Plugin_Constants::SHOW_UPGRADE_NOTICE , 'yes' );
    }

    /**
     * Check if screen is eligible to display notice.
     * 
     * @since 1.0
     * @access private
     * 
     * @param WP_Screen $screen      Current screen object.
     * @param string    $post_type   Screen post type.
     */
    private function _is_screen_eligible_for_notice( $screen , $post_type ) {

        $tab     = isset( $_GET[ 'tab' ] ) ? $_GET[ 'tab' ] : '';
        $section = isset( $_GET[ 'section' ] ) ? $_GET[ 'section' ] : '';
        
        return $screen->id === 'plugins' || $post_type === 'shop_coupon' || ( $screen->id === 'woocommerce_page_wc-settings' && $tab === 'acfw_settings' && $section !== 'acfw_premium' );
    }

    /**
     * Display upgrade notice on admin notices.
     * 
     * @since 1.0
     * @access public
     */
    public function display_upgrade_notice_on_admin_notices() {

        if ( get_option( Plugin_Constants::SHOW_UPGRADE_NOTICE ) !== 'yes' ) return;

        $screen    = get_current_screen();
        $post_type = get_post_type();
        
        if ( !$post_type && isset( $_GET[ 'post_type' ] ) )
            $post_type = $_GET[ 'post_type' ];

        // display on all eligible places except for the admin notice.
        if ( ! $this->_is_screen_eligible_for_notice( $screen , $post_type ) ) return;

        $this->display_upgrade_notice_for_later();
    }

    /**
     * Display upgrade notice.
     * 
     * @since 1.0
     * @access public
     */
    public function display_upgrade_notice_for_later( $on_settings = false ) {
        
        $notice_class = $on_settings ? 'acfw-notice' : 'notice';

        ?>
        <div class="<?php echo $notice_class; ?> acfwf-upgrade-premium notice-success is-dismissable">
            <p><img src="<?php echo $this->_constants->IMAGES_ROOT_URL() . '/acfw-logo.png'; ?>"></p>
            <p><?php _e( 'We hope you’ve been enjoying the free version of Advanced Coupons. Did you know there is a Premium add-on?' , 'advanced-coupons-for-woocommerce-free' ); ?></p>
            <p><?php _e( 'It adds even more advanced features to your coupon so you can market your store better.' , 'advanced-coupons-for-woocommerce-free' ); ?>
            <p>
                <a class="acfw-upgrade-button" href="https://advancedcouponsplugin.com/pricing/?utm_source=acfwf&utm_medium=upsell&utm_campaign=adminnotice" target="_blank">
                    <?php _e( 'Click here to see pricing & features  &rarr;' , 'advanced-coupons-for-woocommerce-free' ); ?>
                </a>
            </p>
            <button type="button" class="notice-dismiss"><span class="screen-reader-text"><?php _e( 'Dismiss this notice.' , 'advanced-coupons-for-woocommerce-free' ); ?></span></button>
        </div>
        <?php
    }

    /**
     * Display upgrade notice in settings.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array  $settings        List of settings fields.
     * @param string $current_section Current section id.
     */
    public function display_upgrade_notice_in_settings( $settings , $current_section ) {

        if ( $current_section === 'acfw_premium' || get_option( Plugin_Constants::SHOW_UPGRADE_NOTICE ) !== 'yes' ) return $settings;

        $test = array_merge( array(

            array(
                'type'  => 'acfw_upgrade_notice_display',
                'id'    => 'acfw_upgrade_notice_display',
            ),

        ) , $settings );

        return $test;
    }

    /**
     * Render display upgrade notice settings field.
     * 
     * @since 1.0
     * @access public
     * 
     * @param array $value Array of options data. May vary depending on option type.
     */
    public function render_acfw_display_upgrade_notice_field( $value ) {
        ?>
        <tr valign="top" class="<?php echo esc_attr( $value[ 'id' ] ) . '-row'; ?>">
            <td colspan="2">

                <?php $this->display_upgrade_notice_for_later( true ); ?>

            </td>
        </tr>
        <?php
    }

    /**
     * Enqueue upgrade notice styles and scripts.
     * 
     * @since 1.0
     * @access public
     * 
     * @param WP_Screen $screen    Current screen object.
     * @param string    $post_type Screen post type.
     */
    public function enqueue_upgrade_notice_scripts( $screen , $post_type ) {

        if ( get_option( Plugin_Constants::SHOW_UPGRADE_NOTICE ) !== 'yes' || ! $this->_is_screen_eligible_for_notice( $screen , $post_type ) ) return;

        wp_enqueue_style( 'acfwf_upgrade_notice' , $this->_constants->CSS_ROOT_URL() . 'acfw-upgrade-notice.css' , array() , Plugin_Constants::VERSION , 'all' );
        wp_enqueue_script( 'acfwf_upgrade_notice' , $this->_constants->JS_ROOT_URL() . 'acfw-upgrade-notice.js' , array( 'jquery' ) , Plugin_Constants::VERSION , true );
    }

    /**
     * AJAX dismiss upgrade notice.
     * 
     * @since 1.0
     * @access public
     */
    public function ajax_dismiss_upgrade_notice() {

        if ( defined( 'DOING_AJAX' ) && DOING_AJAX && current_user_can( 'manage_woocommerce' ) ) {

            update_option( Plugin_Constants::SHOW_UPGRADE_NOTICE , 'dismissed' );
        }

        wp_die();
    }




    /*
    |--------------------------------------------------------------------------
    | Fulfill implemented interface contracts
    |--------------------------------------------------------------------------
    */

    /**
     * Execute codes that needs to run plugin activation.
     *
     * @since 1.0
     * @access public
     * @implements ACFWF\Interfaces\Initializable_Interface
     */
    public function initialize() {

        if ( $this->_helper_functions->is_plugin_active( Plugin_Constants::PREMIUM_PLUGIN ) ) return;

        add_action( 'wp_ajax_acfwf_dismiss_upgrade_notice' , array( $this , 'ajax_dismiss_upgrade_notice' ) );
        
    }

    /**
     * Execute Upsell class.
     *
     * @since 1.0
     * @access public
     * @inherit ACFWF\Interfaces\Model_Interface
     */
    public function run() {

        if ( $this->_helper_functions->is_plugin_active( Plugin_Constants::PREMIUM_PLUGIN ) ) return;

        add_action( 'add_meta_boxes' , array( $this , 'register_upsell_metabox' ) , 10 , 2 );
        add_filter( 'woocommerce_coupon_data_tabs' ,   array( $this , 'register_upsell_panels' ) , 99 , 1 );
        add_filter( 'acfw_cart_condition_field_options' , array( $this , 'cart_condition_premium_field_options' ) );
        add_filter( 'acfw_bogo_trigger_apply_type_descs' , array( $this , 'bogo_premium_trigger_apply_type_descs' ) );
        add_filter( 'acfw_bogo_trigger_apply_type_options' , array( $this , 'bogo_premium_trigger_apply_type_options' ) );
        add_filter( 'woocommerce_get_sections_acfw_settings' , array( $this , 'register_upsell_settings_section' ) );
        add_filter( 'woocommerce_get_settings_acfw_settings' , array( $this , 'get_upsell_settings_section_fields' ) , 10 , 2 );
        add_action( 'acfw_settings_help_section_options' , array( $this , 'help_settings_upgrade_section' ) );
        add_action( 'woocommerce_admin_field_acfw_premium' , array( $this , 'render_acfw_premium_settings_content' ) );
        add_action( 'woocommerce_admin_field_acfw_upgrade_setting_field' , array( $this , 'render_acfw_upgrade_setting_field' ) );
        add_action( 'acfw_after_load_backend_scripts' , array( $this , 'enqueue_upgrade_settings_scripts' ) , 10 , 2 );
        add_action( 'woocommerce_coupon_data_panels' , array( $this , 'display_upsell_panel_views' ) );
        add_filter( 'acfw_edit_advanced_coupon_localize' , array( $this , 'add_upsell_localized_script_data_on_edit_advanced_coupon_js' ) );
        add_filter( 'plugin_action_links_' . $this->_constants->PLUGIN_BASENAME() , array( $this , 'plugin_upgrade_action_link' ) , 20 );

        add_action( 'admin_init' , array( $this , 'schedule_upgrade_notice_for_later' ) );
        add_action( Plugin_Constants::UPRADE_NOTICE_CRON , array( $this , 'trigger_show_upgrade_notice_for_later' ) );
        add_action( 'admin_notices' , array( $this , 'display_upgrade_notice_on_admin_notices' ) );
        add_action( 'acfw_after_load_backend_scripts' , array( $this , 'enqueue_upgrade_notice_scripts' ) , 10 , 2 );
        add_filter( 'woocommerce_get_settings_acfw_settings' , array( $this , 'display_upgrade_notice_in_settings' ) , 10 , 2 );
        add_action( 'woocommerce_admin_field_acfw_upgrade_notice_display' , array( $this , 'display_upgrade_notice_for_later' ) );
    }

}
