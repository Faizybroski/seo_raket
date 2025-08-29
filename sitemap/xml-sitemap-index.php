<?php
if (!defined('ABSPATH')) {
    exit;
}
header('Content-Type: application/xml');
require_once plugin_dir_path(__FILE__) . 'sitemap-functions.php';
$xsl_url = plugins_url('xml-sitemap.xsl', __FILE__);
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<?xml-stylesheet type="text/xsl" href="' . esc_url($xsl_url) . '"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
nsg_output_seo_pages_sitemap_xml();
echo '</urlset>';
