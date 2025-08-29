<?php
if (!defined('ABSPATH')) {
    die('-1');
}

header('Content-Type: application/xml');

require_once plugin_dir_path(__FILE__) . 'sitemap-functions.php';

global $nsg_seo_generator_url;
$xsl_url = plugins_url('xml-sitemap.xsl', __FILE__);
$xsl = $xsl_url;

echo '<?xml version="1.0" encoding="UTF-8"?>';
if (!empty($xsl)) {
    echo '<?xml-stylesheet type="text/xsl" href="' . esc_url($xsl) . '"?>' . "\n";
}
echo '<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" ';
echo 'xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" ';
echo 'xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 ';
echo 'http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd ';
echo 'http://www.google.com/schemas/sitemap-image/1.1 ';
echo 'http://www.google.com/schemas/sitemap-image/1.1/sitemap-image.xsd" ';
echo 'xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
nsg_output_seo_pages_sitemap_xml();

echo '</urlset>';
