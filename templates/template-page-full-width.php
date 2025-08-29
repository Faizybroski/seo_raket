<?php
/**
 * The template for displaying an archive of SEOraket pages for this SEO Page
 *
 * This template can be overridden by copying it to yourtheme/template-page-full-width.php
 */

get_header();
?>

<div id="nsg-page-wrapper" class="nsg-full-width">
	<div class="nsg-row">
		<div class="nsg-small-12 nsg-col">
			<?php
				if (have_posts())
				{
					while (have_posts())
					{
						the_post();

						if (has_post_thumbnail())
						{
							$size = apply_filters('nsg-post-thumbnail-size', 'post-thumbnail');
							the_post_thumbnail($size);
						}

						the_title('<h1>', '</h1>');

						the_content();
					}
				}
			?>
		</div>
	</div>
</div>

<?php

get_footer();
