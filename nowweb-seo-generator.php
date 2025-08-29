<?php

/**
 * Plugin Name:       SEOraket
 * Plugin URI:        https://seoraket.com/
 * Description:       Generate SEO landing pages based on different search terms and locations.
 * Version:           2.6.0
 * Author:            seoraket.com
 * Author URI:        https://seoraket.com/
 * Text Domain:       racket_seo_generator
 * Domain Path:       /languages
 * License:           GPL v3.0
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.html
 */

defined('ABSPATH') or die();

define('NSG_PLUGIN_VERSION', '2.6.0');

function nsg_get_plugin_dir()
{
    return plugin_dir_path(__FILE__);
}

function nsg_get_plugin_url()
{
    return plugins_url('', __FILE__);
}

function nsg_get_plugin_basename()
{
    return plugin_basename(__FILE__);
}

$nsg_seo_generator_dir = nsg_get_plugin_dir();

add_action('init', function () {
    load_plugin_textdomain('nsg_seo_generator', false, dirname(plugin_basename(__FILE__)) . '/languages');
}, -999999);

function nsg_is_license_valid()
{
    $license = get_option('seo_license_key');
    $expected_domain = parse_url(home_url(), PHP_URL_HOST);

    if (empty($license)) return false;

    $consumer_key    = 'ck_40ef34d31f43db03ed4fc9fe68dac94763a00d03';
    $consumer_secret = 'cs_a1493860963a42e09b1d2d7f88b07bb44508db66';
    $auth            = base64_encode("{$consumer_key}:{$consumer_secret}");
    $license_url     = "https://seoraket.com/wp-json/lmfwc/v2/licenses/validate/{$license}";

    $response = wp_remote_get($license_url, [
        'headers' => [
            'Authorization' => 'Basic ' . $auth,
            'Accept'        => 'application/json',
        ],
        'timeout' => 15,
    ]);

    if (!is_wp_error($response)) {
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!empty($data['data']['activationData'])) {
            $activated_domains = array_column($data['data']['activationData'], 'user_agent');
            foreach ($activated_domains as $ua) {
                if (strpos($ua, $expected_domain) !== false) {
                    return true;
                }
            }
        }
    }

    return false;
}

$license_status_ok = nsg_is_license_valid();

if ($license_status_ok) {
    require_once "{$nsg_seo_generator_dir}includes/field-filters.php";
    require_once "{$nsg_seo_generator_dir}includes/admin.php";
    require_once "{$nsg_seo_generator_dir}includes/content-filters.php";
    require_once "{$nsg_seo_generator_dir}includes/yoast-filters.php";
    require_once "{$nsg_seo_generator_dir}includes/rankmath-filters.php";
    require_once "{$nsg_seo_generator_dir}includes/custom-post-type.php";
    require_once "{$nsg_seo_generator_dir}includes/functions.php";
    require_once "{$nsg_seo_generator_dir}includes/url-rewrites.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-config.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-meta-block.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-meta-block-fields.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-spintax.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-settings.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-documentation.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-kennisbank.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg.php";
    require_once "{$nsg_seo_generator_dir}includes/nsg-meta-boxes.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-licensing.php";
    require_once "{$nsg_seo_generator_dir}includes/class.nsg-rapport.php";
    add_action('init', 'nsg_register_cpt_nw_seo_page', -99999);
} else {
    // add_action('admin_notices', function () {
    //     echo '<div class="notice notice-error"><p><strong>SEO Raket:</strong> License validation failed or not found. Please activate the plugin using your license key.</p></div>';
    // });

    add_action('admin_menu', function () {
        add_menu_page(
            'SEO Raket Activation',
            'SEOraket',
            'manage_options',
            'seo-raket-license',
            'nsg_license_activation_page',
            'dashicons-lock',
            25
        );
    });

    function nsg_license_activation_page()
    {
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

            if (!is_wp_error($info_response)) {
                $info_code = wp_remote_retrieve_response_code($info_response);
                $info_body = json_decode(wp_remote_retrieve_body($info_response), true);

                if ($info_code === 200 && !empty($info_body['data']['status'])) {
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

                        if (is_wp_error($update_response) || wp_remote_retrieve_response_code($update_response) !== 200) {
                            echo '<div class="notice notice-error"><p><strong>Error:</strong> Could not update license status to active.</p></div>';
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

                    if (!is_wp_error($activate_response)) {
                        $code = wp_remote_retrieve_response_code($activate_response);
                        $body = json_decode(wp_remote_retrieve_body($activate_response), true);

                        if ($code === 200 && !empty($body['success']) && !isset($body['data']['errors'])) {
                            update_option('seo_license_key', $license);
                            $link = admin_url('edit.php?post_type=nw_seo_page');
                            echo '<div class="notice notice-success is-dismissible"><p>✅ License Activated Successfully! <a href="' . esc_url($link) . '" style="margin-left: 10px; font-weight: bold;">Click here to go to the plugin</a></p></div>';
                        } else {
                            $error_message = '❌ License activation failed.';
                            if (!empty($body['data']['errors']['lmfwc_rest_data_error'][0])) {
                                $error_message = "This licence code has been used another site";
                                // $error_message = esc_html($body['data']['errors']['lmfwc_rest_data_error'][0]);
                            }
                            echo '<div class="notice notice-error"><p><strong>Activation Error:</strong> ' . $error_message . '</p></div>';
                        }
                    }
                } else {
                    echo '<div class="notice notice-error"><p><strong>Error:</strong> License details could not be fetched.</p></div>';
                }
            } else {
                echo '<div class="notice notice-error"><p><strong>Request Error:</strong> ' . esc_html($info_response->get_error_message()) . '</p></div>';
            }
        }

?>
        <div class="wrap" style="max-width: 100%; margin-top: 40px;">
            <div style="background: #fff; border: 1px solid #ccd0d4; border-radius: 8px; padding: 30px 40px; max-width: 100%; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <h1 style="margin-top: 0; font-size: 24px; color: #23282d;">🔐 Activate Your SEO Raket Plugin</h1>
                <p style="color: #666; font-size: 14px; margin-bottom: 25px;">
                    Please enter your license key below to activate the plugin. Activation is required to unlock all features of SEO Raket.
                </p>
                <form method="POST" action="">
                    <div style="margin-bottom: 20px;">
                        <label for="license_key" style="font-weight: 600; display: block; margin-bottom: 8px;">License Key</label>
                        <input type="text" name="license_key" placeholder="Enter Your Licence Key" id="license_key" class="regular-text" style="width: 100%;" value="">
                    </div>
                    <p class="submit">
                        <button type="submit" class="button button-primary">
                            <span style="margin-right: 6px;">🔒</span> Activate
                        </button>
                    </p>
                </form>
            </div>
        </div>
<?php
    }
}

register_activation_hook(__FILE__, function () {
    if (nsg_is_license_valid()) {
        require_once "{$nsg_seo_generator_dir}includes/custom-post-type.php";
        nsg_register_cpt_nw_seo_page();
        flush_rewrite_rules();
    }
});

register_deactivation_hook(__FILE__, function () {
    unregister_post_type('nw_seo_page');
    flush_rewrite_rules();
});

// Hook into init to add rewrite rules
add_action('init', 'nsg_add_sitemap_rewrite_rule');

function nsg_add_sitemap_rewrite_rule() {
    add_rewrite_rule('^sitemap\.xml$', 'index.php?nsg_sitemap=1', 'top');
    add_rewrite_rule('^seo-sitemap-([0-9]+)\.xml$', 'index.php?nsg_sitemap_page=$matches[1]', 'top');
}

// Register query vars
add_filter('query_vars', function($vars) {
    $vars[] = 'nsg_sitemap';
    $vars[] = 'nsg_sitemap_page';
    return $vars;
});
register_activation_hook(__FILE__, 'nsg_flush_rewrite_rules');

function nsg_flush_rewrite_rules() {
    nsg_add_sitemap_rewrite_rule();
    flush_rewrite_rules();
}
add_action('template_redirect', 'nsg_template_loader');

function nsg_template_loader() {
    if (get_query_var('nsg_sitemap')) {
        include plugin_dir_path(__FILE__) . 'sitemap/xml-sitemap-index.php';
        exit;
    }

    if (get_query_var('nsg_sitemap_page')) {
        include plugin_dir_path(__FILE__) . 'sitemap/xml-sitemap.php';
        exit;
    }
}

register_activation_hook(__FILE__, 'nsg_activate_plugin');
function nsg_activate_plugin() {
    nsg_add_sitemap_rewrite_rule();
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'nsg_deactivate_plugin');
function nsg_deactivate_plugin() {
    flush_rewrite_rules();
}

