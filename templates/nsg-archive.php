<?php
/**
 * The template for displaying an archive of SEOraket pages for this SEO Page
 *
 * This template can be overridden by copying it to yourtheme/nsg-archive.php
 */

get_header();

?>

<div id="nsg-page-wrapper" class="nsg-full-width">
	<?php
		if (function_exists('yoast_breadcrumb'))
		{
			$breadcrumbs_enabled = current_theme_supports('yoast-seo-breadcrumbs');
			if (!$breadcrumbs_enabled)
			{
				$breadcrumbs_enabled = WPSEO_Options::get('breadcrumbs-enable', false);
			}

			if ($breadcrumbs_enabled)
			{
	?>
		<div class="nsg-row nsg-breadcrumbs">
			<div class="nsg-small-12 nsg-col">
				<?php
					yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
				?>
			</div>
		</div>
	<?php
			}
	    }
	?>
	<div class="nsg-row">
		<div class="nsg-small-12 nsg-col">
			<?php
                if (have_posts())
                {
                    while (have_posts())
                    {
                        the_post();

                        // Post data
                        $post_id		= get_the_ID();
                        $post_title		= $post->post_title;	// fetch unfiltered title
                        $seo_page_base	= $post->post_name;

                        // Lookup table
                        $lookup_table 	= nsg_get_search_terms_and_locations_lookup_table($post_id);
                        $keys			= array_keys($lookup_table);

                        // Setup pagination
                        $current_page   = !empty(get_query_var('paged')) ? (int)get_query_var('paged') : 1;
                        $num_seo_pages  = count($lookup_table);
                        $num_per_page   = apply_filters('nsg_archive_num_per_page', 10);
                        $max_pages      = (int)ceil($num_seo_pages / $num_per_page);

                        // The current 10
                        $offset         = $num_per_page * ($current_page - 1);
                        $nw_seo_pages	= array_slice($lookup_table, $offset, $num_per_page);

                        $index			= $offset;
			?>
			<h1><?php echo nsg_get_field('nsg-archive-page-title', $post_id, __('Archive', 'nsg_seo_generator')); ?></h1>
			<?php
                        foreach ($nw_seo_pages as $nw_seo_page)
                        {
                            $search_term	= $nw_seo_page[0];
                            $location		= $nw_seo_page[1];
                            $search_terms	= $nw_seo_page[2];
                            $locations		= $nw_seo_page[3];

                            $the_slug		= $keys[$index];
                            $the_title 		= nsg_get_seo_pages_replace_search_terms_and_locations($post_title, $post_id, $search_term, $location, $search_terms, $locations, $the_slug, $index);
                            
                            $the_url		= esc_url( trailingslashit(home_url($seo_page_base . '/' . strtolower(sanitize_title($the_slug)))));

                            // For the Excerpt we need to first do our own search and replace AND spintax rotation
                            // This is needed because if text A and B for instance are really long in { A | B | C },
                            // Than the entire spintax tag is cut on in the excerpt causing the spintax to fail. { A | B is not a valid and closed spintax
                            if (get_option('nsg-enable_spintax', false))
                            {
                                // Get the post and content
                                $post               = get_post($post_id);
                                $post_content       = $post->post_content;

                                // Replace search terms and locations. And do spintax rotation if enabled
                                $post_excerpt       = nsg_get_seo_pages_replace_search_terms_and_locations($post_content, $post_id, $search_term, $location, $search_terms, $locations, $the_slug, $index);

                                // Fake it:
                                $post->post_excerpt = '';
                                $post->post_content = $post_excerpt;

                                // Now finally call the default wordpress excerpt to make sure filters like excerpt_length are also working
                                $post_excerpt       = get_the_excerpt($post);
                            }
                            else
                            {
                                $post_excerpt       = get_the_excerpt();
                            }

                            echo "<div class='nsg-seo-page'>";

                            echo sprintf("<h2><a class='nsg-seo-page' href='%s'>%s</a></h2>",
                                $the_url,
                                $the_title);

                            echo "<p>";
                            echo nsg_get_seo_pages_replace_search_terms_and_locations($post_excerpt, $post_id, $search_term, $location, $search_terms, $locations, $the_slug, $index);
                            echo "</p>";

                            echo "</div>";

                            $index++;
                        }
                }
			?>
                <nav class="nsg-pagination">
                    <?php
                        $args = array(
                            'total'		=> $max_pages,
                            'current'	=> $current_page,
                            'add_args'  => false,
                            'type'      => 'list',
                            'end_size'  => 3,
                            'mid_size'  => 3,
                            'show_all'	=> false,
                            'prev_next'	=> false
                        );

                        echo paginate_links($args);
                    ?>
                </nav>
			<?php
				}
			?>
		</div>
	</div>
</div>

<?php

get_footer();
