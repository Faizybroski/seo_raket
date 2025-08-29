<?php

/**
 * Builds the root sitemap (example.com/seo_generator_sitemap_index.xml) which lists sub-sitemaps
 */
function nsg_build_root_map()
{
    $nsg        		= NSG_Seo_Generator::get_instance();
    $entries_per_page 	= $nsg->nsg_get_entries_per_sitemap_page();
    $links            	= [];
    $date				= nsg_get_last_modified_gmt();

    $lookup_tables	= nsg_get_search_terms_and_locations_lookup_tables();
    $max_num_pages	= ceil(count($lookup_tables) / $entries_per_page);

    for ($current_page = 1; $current_page <= $max_num_pages; $current_page++)
    {
        $links[] = array(
            'loc'     => nsg_get_sitemap_url($current_page),
            'lastmod' => $date,
        );
    }

    if (empty($links))
    {
        $bad_sitemap = true;
        $sitemap     = '';

        return;
    }

    $sitemap = nsg_get_sitemap_index($links);

    echo $sitemap;
}

/**
 * Builds the sitemap index.
 *
 * @param array $links Set of sitemaps index links.
 *
 * @return string
 */
function nsg_get_sitemap_index($links)
{
	$xml = '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

	foreach ($links as $link)
	{
		$xml .= nsg_sitemap_index_url($link);	// returns <sitemap><loc>URL</loc><lastmod>DATE</lastmod></sitemap>
	}

	$xml .= '</sitemapindex>';

	return $xml;
}

/**
 * Build the <sitemap> tag for a given URL.
 *
 * @param array $url Array of parts that make up this entry.
 *
 * @return string
 */
function nsg_sitemap_index_url($url)
{
	$date 		= $url['lastmod'];
	$charset 	= 'UTF-8';
	$url['loc'] = htmlspecialchars($url['loc'], ENT_COMPAT, $charset, false);

	$output		= "\t<sitemap>\n";
	$output		.= "\t\t<loc>" . $url['loc'] . "</loc>\n";
	$output		.= "\t\t<lastmod>" . $date . "</lastmod>\n";
	$output		.= "\t</sitemap>\n";

	return $output;
}

/**
 * Build the <url> tags and print to screen
 *
 * @return void
 */
function nsg_output_seo_pages_sitemap_xml()
{
    $nsg = NSG_Seo_Generator::get_instance();
    $chfreq = 'monthly';
    $prio = 1;

    $nsg_sitemap_number = (int)get_query_var('nsg_sitemap_number', false) - 1;
    $entries_per_page = $nsg->nsg_get_entries_per_sitemap_page();

    $offset = $entries_per_page * $nsg_sitemap_number;
    $length = $entries_per_page;

    $lookup_tables = nsg_get_search_terms_and_locations_lookup_tables();
    $urls = array();

    foreach ($lookup_tables as $slug => $data)
    {
        $raw_date = $data[4];
        $seo_page_base = $data[5];

        $timestamp = strtotime($raw_date);
        $date = $timestamp !== false ? gmdate('c', $timestamp) : gmdate('c');

        $urls[] = array(
            'loc' => esc_url(trailingslashit(home_url($seo_page_base . '/' . strtolower(sanitize_title($slug))))),
            'lastmod' => $date
        );
    }

    $urls = array_slice($urls, $offset, $length);

    foreach ($urls as $entry)
    {
        echo "<url>\n";
        echo "<loc>{$entry['loc']}</loc>\n";
        echo "<lastmod>{$entry['lastmod']}</lastmod>\n";
        echo "<changefreq>$chfreq</changefreq>\n";
        echo "<priority>$prio</priority>\n";
        echo "</url>\n";
    }
}


/**
 * Get the GMT modification date for the last modified post in the post type.
 *
 * @return string|false
 */
function nsg_get_last_modified_gmt()
{
    global $wpdb;

    $sql = "
        SELECT post_type, MAX(post_modified_gmt) AS date
        FROM $wpdb->posts
        WHERE post_status = 'publish'
            AND post_type = 'nw_seo_page'
        GROUP BY post_type
        ORDER BY date DESC
    ";

    $result = $wpdb->get_row($sql);
    $date   = false;
    if ($result !== null)
    {
        $date = $result->date;
    }

	$date = nsg_format_timestamp($date);
    
    return $date;
}

