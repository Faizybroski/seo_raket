<?php

/**
 * Holds NSG_Meta_Field fields to store license key and activate it
 */
class NSG_Licensing
{
    private $nonce_name;
    private $nsg_license_page_id = 'nw_seo_page_page_nsg-licensing';
    private $blocks = array();

    public function __construct()
    {
        $meta_box_config = array(
            'id'    => 'nsg-meta-box-licensing',
            'title'    => __('License Activation', 'nsg_seo_generator'),
            'context' => 'normal',
            'priority' => 'core',
            'screen' => 'nw_seo_page_page_licensing'
        );

        $this->nonce_name = $meta_box_config['id'] . '_nonce';

        add_action('admin_menu', array($this, 'nsg_admin_menu'));

        if (nsg_is_licensing_page()) {
            add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
            add_action('admin_enqueue_scripts', array($this, 'nsg_options_page_enqueue_scripts'));
        }
    }

    public function nsg_admin_menu()
    {
        $license_page = add_submenu_page(
            'edit.php?post_type=nw_seo_page',
            __('License Activation', 'nsg_seo_generator'),
            __('License Activation', 'nsg_seo_generator'),
            'manage_options',
            'nsg-licensing',
            array($this, 'nsg_license_page'),
            null
        );

        if ($license_page) {
            $license_block = new NSG_Meta_Block();

            $license_field = new NSG_Meta_HTML_Field(array(
                'attr' => array(
                    'type' => 'html',
                    'id' => 'license_activation',
                ),
                'wrapper_class' => array('nsg-small-12'),
                'is_option' => true
            ));

            $license_block->add_field($license_field);
            $this->add_block("nsg-licensing", __('License Activation', 'nsg_seo_generator'), $license_block);
        }
    }

    public function nsg_options_page_enqueue_scripts($hook_suffix)
    {
        if ($hook_suffix === $this->nsg_license_page_id) {
            wp_enqueue_script('common');
            wp_enqueue_script('wp-lists');
            wp_enqueue_script('postbox');
        }
    }

    public function nsg_license_page()
    {
        $hook_suffix = $this->nsg_license_page_id;

        do_action('add_meta_boxes', $hook_suffix, false);
?>
        <div class="wrap">
            <h2><?php _e('SEOraket License Activation', 'nsg_seo_generator'); ?></h2>

            <?php settings_errors(); ?>

            <div class="nsg-license-meta-box-wrap">
                <form method="post">
                    <?php wp_nonce_field(basename(__FILE__), $this->nonce_name); ?>

                    <div id="poststuff">
                        <div id="post-body" class="metabox-holder columns-2">
                            <div id="postbox-container-1" class="postbox-container">
                                <?php do_meta_boxes($hook_suffix, 'side', null); ?>
                            </div>
                            <div id="postbox-container-2" class="postbox-container">
                                <?php do_meta_boxes($hook_suffix, 'normal', null); ?>
                            </div>
                        </div>
                        <br class="clear">
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['license_key'])) {
                    $license = sanitize_text_field($_POST['license_key']);

                    $consumer_key    = 'ck_40ef34d31f43db03ed4fc9fe68dac94763a00d03';
                    $consumer_secret = 'cs_a1493860963a42e09b1d2d7f88b07bb44508db66';
                    $auth = base64_encode("$consumer_key:$consumer_secret");

                    $license_info_url = "https://seoraket.com/wp-json/lmfwc/v2/licenses/$license";
                    $info_response = wp_remote_get($license_info_url, [
                        'headers' => [
                            'Authorization' => 'Basic ' . $auth,
                            'Accept'        => 'application/json',
                        ],
                        'timeout' => 15,
                    ]);

                    if (is_wp_error($info_response)) {
                        echo '<div class="notice notice-error"><p><strong>Request Error:</strong> ' . esc_html($info_response->get_error_message()) . '</p></div>';
                        return;
                    }

                    $info_code = wp_remote_retrieve_response_code($info_response);
                    $info_body = json_decode(wp_remote_retrieve_body($info_response), true);

                    if ($info_code !== 200 || empty($info_body['data']['status'])) {
                        echo '<div class="notice notice-error"><p><strong>Error:</strong> License details could not be fetched.</p></div>';
                        return;
                    }

                    $license_status = (int)$info_body['data']['status'];

                    if ($license_status !== 3) {
                        $update_url = "https://seoraket.com/wp-json/lmfwc/v2/licenses/$license";
                        $update_response = wp_remote_request($update_url, [
                            'method'  => 'PUT',
                            'headers' => [
                                'Authorization' => 'Basic ' . $auth,
                                'Accept'        => 'application/json',
                                'Content-Type'  => 'application/json',
                            ],
                            'body'    => json_encode(['status' => 3]),
                            'timeout' => 15,
                        ]);

                        if (is_wp_error($update_response)) {
                            echo '<div class="notice notice-error"><p><strong>Status Update Error:</strong> ' . esc_html($update_response->get_error_message()) . '</p></div>';
                            return;
                        }

                        $update_code = wp_remote_retrieve_response_code($update_response);
                        if ($update_code !== 200) {
                            echo '<div class="notice notice-error"><p><strong>Error:</strong> Could not update license status to active (3).</p></div>';
                            return;
                        }
                    }

                    $activate_url = "https://seoraket.com/wp-json/lmfwc/v2/licenses/activate/$license";
                    $activate_response = wp_remote_get($activate_url, [
                        'headers' => [
                            'Authorization' => 'Basic ' . $auth,
                            'Accept'        => 'application/json',
                        ],
                        'timeout' => 15,
                    ]);

                    if (is_wp_error($activate_response)) {
                        echo '<div class="notice notice-error"><p><strong>Request Error:</strong> ' . esc_html($activate_response->get_error_message()) . '</p></div>';
                    } else {
                        $code = wp_remote_retrieve_response_code($activate_response);
                        $body = json_decode(wp_remote_retrieve_body($activate_response), true);

                        if ($code === 200 && !empty($body['success'] && !isset($body['data']['errors']))) {
                            update_option('seo_license_key', $license);
                            echo '<div class="notice notice-success"><p>✅ License Activated Successfully!</p></div>';
                        } else {
                            $error_message = '❌ License activation failed.';
                            if (!empty($body['data']['errors']['lmfwc_rest_data_error'][0])) {
                                $error_message = "This licence code has been used another site";
                                // $error_message = esc_html($body['data']['errors']['lmfwc_rest_data_error'][0]);
                            }
                            echo '<div class="notice notice-error"><p><strong>Activation Error:</strong> ' . $error_message . '</p></div>';
                        }
                    }
                }
                ?>


            </div>
        </div>
    <?php
    }

    public function add_meta_boxes()
    {
        add_meta_box(
            'submitdiv',
            __('Activate License', 'nsg_seo_generator'),
            array($this, 'nsg_submit_meta_box'),
            $this->nsg_license_page_id,
            'side',
            'high'
        );

        add_meta_box(
            'nsg-license-activation',
            __('Enter Your License Key', 'nsg_seo_generator'),
            array($this, 'show'),
            $this->nsg_license_page_id,
            'normal',
            'default'
        );
    }

    public function nsg_submit_meta_box()
    {
    ?>
        <div id="submitpost" class="submitbox">
            <div id="major-publishing-actions">
                <div id="publishing-action">
                    <span class="spinner"></span>
                    <?php submit_button(__('Activate'), 'primary', 'submit', false); ?>
                </div>
                <div class="clear"></div>
            </div>
        </div>
<?php
    }

    public function add_block($tab_id, $tab_title, $block)
    {
        if (apply_filters('nsg-add-block', true, $tab_id, $tab_title, $block)) {
            $this->blocks[] = $block;
        }
    }

    public function show()
    {
        wp_nonce_field(basename(__FILE__), $this->nonce_name);
        echo "<div class='nsg-license-ui'>";
        echo '<p>' . __('Enter your license key below to activate the plugin.', 'nsg_seo_generator') . '</p>';
        echo '<input type="text" placeholder="Enter Licence Key" name="license_key" value="' . esc_attr(get_option('seo_license_key')) . '" style="width:100%;" />';
        echo "</div>";
    }
}

add_action('init', 'init_nsg_licensing');
function init_nsg_licensing()
{
    if (is_admin()) {
        new NSG_Licensing();
    }
}
