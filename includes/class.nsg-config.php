<?php

/**
 * Adds a fake metabox on CPT nw_seo_page edit pages
 * 
 * Adds fields to define URL structure of dynamically generated SEO Pages
 * 
 * Only loadded on Post Edit screen of CPT = nw_seo_page
 */
class NSG_Config
{
	/**
	 * Holds NSG_Meta_Field fields to show and save each field
	 * 
	 * @var NSG_Meta_Block
	 */
	private $block;

	/**
	 * Fake meta box configuration
	 * 
	 * @var array
	 */
	private $meta_box_config;

	/**
	 * Nonce value that was used for verification, usually via a form field.
	 * 
	 * @var string
	 */
	private $nonce_name;

	/**
	 * 
	 */
	public function __construct()
	{
		// Fake meta box configuration
		$this->meta_box_config = array(
			'id'		=> 'nsg-seo-page-config',
			'title'		=> __('SEO Page settings', 'nsg_seo_generator'),
		);

		$nsg							= NSG_Seo_Generator::get_instance();
		$search_term_placeholder		= $nsg->get_search_term_single_placeholder();
		$search_term_plural_placeholder	= $nsg->get_search_term_plural_placeholder();

		$location_placeholder 			= $nsg->get_location_single_placeholder();
		// $location_plural_placeholder 	= $nsg->get_location_plural_placeholder();

		$this->nonce_name 				= $this->meta_box_config['id'] . '_nonce';

		// Create NSG_Meta_field fields
		$seo_page_base_field = new NSG_Meta_Input_Field(
			array(
                'attr'          => array(
                    'type'          => 'text',
                    'id' 			=> 'seo-page-base',
                    'placeholder'	=> __("SEO Page base", 'nsg_seo_generator'),
                    'autocomplete'	=> 'off'
                ),
				'label' 		=> __('SEO Page base', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-3', 'nsg-seo-page-base'),
				'desc'			=> __("The SEO Page base will be used in all generated SEO Page URLs. This would make your URLs look like the URL Structure below.", 'nsg_seo_generator'),
			)
		);

		$slug_placeholder_field = new NSG_Meta_Input_Field(
			array(
                'attr'          => array(
                    'type'          => 'text',
                    'id' 			=> 'slug-placeholder',
                    'placeholder'	=> "{$search_term_placeholder}-in-{$location_placeholder}",
					'autocomplete'	=> 'off',
                ),
				'label' 		=> __('Slug', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-3', 'nsg-slug-placeholder'),
				'default'		=> "{$search_term_placeholder}-in-{$location_placeholder}",
				'desc'			=> sprintf(
									__("Enter the slug with %s and %s to generate unique URLs for each combination of a search term and a location.", 'nsg_seo_generator'),
									$search_term_placeholder,
									$location_placeholder
								)
			)
		);

		$archive_page_title_field = new NSG_Meta_Input_Field(
			array(
                'attr'          => array(
                    'type'          => 'text',
                    'id' 			=> 'archive-page-title',
                    'placeholder'	=> __('Archive', 'nsg_seo_generator'),
					'autocomplete'	=> 'off',
                ),
				'label' 		=> __('Archive page title', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-3', 'nsg-slug-placeholder'),
				'default'		=> __('Archive', 'nsg_seo_generator'),
				'desc'			=> __("Enter the page title to show on the archive page.", 'nsg_seo_generator'),
			)
		);

        $overview_label_field = new NSG_Meta_Input_Field(
			array(
                'attr'          => array(
                    'type'          => 'text',
                    'id' 			=> 'overview-label',
                    'placeholder'	=> __('Overview', 'nsg_seo_generator'),
					'autocomplete'	=> 'off',
                ),
				'label' 		=> __('Overview label', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-3', 'nsg-slug-placeholder'),
				'default'		=> '',
				'desc'			=> __("Enter the label to use for the link to archive page.", 'nsg_seo_generator'),
			)
		);
		
		$url_example_field = new NSG_Meta_HTML_Field(
			array(
                'attr'          => array(
                    'id'    => 'url-structure',
                    'type'  => 'html'
                ),
				'label'         => __('URL Structure', 'nsg_seo_generator'),
				'wrapper_class' => array('nsg-small-12')
			)
		);

		$nsg_get_search_terms_field = new NSG_Meta_Textarea_Field(
			array(
                'attr'          => array(
                    'id' 			=> 'search-terms',
                    'placeholder'	=> __('One search term per line. Separate single and plural values with the pipe | character', 'nsg_seo_generator'),
                    'type'          => 'textarea',
                    'rows'          => 5
                ),
				'label' 		=> __('Search terms', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-6', 'nsg-search-terms', 'nsg-textarea-max-length'),
				'desc'			=> sprintf(
									__("Enter a list of unique search terms. For every SEO Page each %s and %s placeholder will be replaced by a search term from this list. Separate two search terms on a single line by the pipe | character for single and plural values", 'nsg_seo_generator'),
									$search_term_placeholder,
									$search_term_plural_placeholder
								)
			)
		);

		$nsg_locations_field = new NSG_Meta_Textarea_Field(
			array(
                'attr'          => array(
                    'id' 			=> 'locations',
                    'placeholder'	=> __('One location per line.  Separate single and plural values with the pipe | character', 'nsg_seo_generator'),
                    'type'          => 'textarea',
                    'rows'          => 5
                ),
				'label' 		=> __('Locations', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-6', 'nsg-locations', 'nsg-textarea-max-length'),
				'desc'			=> sprintf(
									__("Enter a list of unique locations. For every SEO Page each %s placeholder will be replaced by a location from this list.", 'nsg_seo_generator'),
									$location_placeholder
								)
			)
		);

		$html_field = new NSG_Meta_HTML_Field(
			array(
                'attr'          => array(
                    'id'    => 'explanation',
                    'type'  => 'html'
                ),				
				'label'         => __('Overview generated URLs', 'nsg_seo_generator'),
				'wrapper_class' => array('nsg-small-12')
			)
		);

        $title_tag_field = new NSG_Meta_Input_Field(
			array(
                'attr'          => array(
                    'type'          => 'text',
                    'id' 			=> 'title-tag',
                    'placeholder'	=> __('SEO title', 'nsg_seo_generator'),
					'autocomplete'	=> 'off',
                ),
				'label' 		=> __('SEO title', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-6', 'nsg-title-tag'),
				'default'		=> '',
				'desc'			=> __("Enter the title tag for the head. Leave empty to use the default Wordpress title-tag or of your SEO plugin, if it supports SEOraket.", 'nsg_seo_generator'),
			)
		);

        $meta_description_field = new NSG_Meta_Textarea_Field(
			array(
                'attr'          => array(
                    'id' 			=> 'meta-description',
                    'placeholder'	=> __('Meta description', 'nsg_meta_description'),
                    'type'          => 'textarea',
                    'rows'          => 3
                ),
				'label' 		=> __('Meta description', 'nsg_seo_generator'),
				'wrapper_class'	=> array('nsg-small-12', 'nsg-medium-6', 'nsg_meta_description'),
				'desc'			=> sprintf(
									__("Enter the meta description with %s and %s to generate a unique meta description for each page. Leave empty to use the Meta description of your SEO plugin, if it supports SEOraket.", 'nsg_seo_generator'),
									$search_term_placeholder,
									$location_placeholder
								)
			)
		);

		// Create NSG_Meta_Block and add fields
		$block = new NSG_Meta_Block();
		$block->add_field($seo_page_base_field);
		$block->add_field($slug_placeholder_field);
		$block->add_field($archive_page_title_field);
        $block->add_field($overview_label_field);
        $block->add_field($url_example_field);
		$block->add_field($nsg_get_search_terms_field);
		$block->add_field($nsg_locations_field);
		$block->add_field($html_field);
		
        $block->add_field($title_tag_field);
		$block->add_field($meta_description_field);

		// Store the NSG_Meta_Block
		$this->set_block($block);

		// Actions
        add_action('edit_form_after_title', array($this, 'edit_form_after_title'));
		add_action('save_post', array($this, 'save'), 10, 3);
		add_filter('get_sample_permalink_html', '__return_empty_string');	// Hides the Permalink just below the Post title field

		// Remove the permalink from the Screen Options as it is replaced by nsg-seo-page-base field
		remove_meta_box('slugdiv', 'nw_seo_page', 'normal');
	}
    
	/**
	 * Show fake meta box above the_content() editor and make sure it's not sortable, foldable, etc
	 */
    public function edit_form_after_title()
    {
        $this->show();
    }

	/**
	 * Save fields in fake meta box
	 * 
	 * Fires once a post has been saved.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @param bool    $update  Whether this is an existing post being updated.
	 */
	public function save($post_id, $post, $update)
	{
		if(
			(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) ||	// prevent the data from being auto-saved
			(!current_user_can('edit_post', $post_id)) || 		// check user permissions
			((!isset($_POST[$this->nonce_name]))) || 			// verify nonce (same with below)
			(!wp_verify_nonce($_POST[$this->nonce_name], basename(__FILE__)))
		)
		{
			return;
		}

		$this->block->save();

		$nsg = NSG_Seo_Generator::get_instance();
		$nsg->nsg_store_search_word_and_location_for_slugs($post_id);

		// Workaround to flush the rewrite rules:
		update_option( 'nsg-flush-rewrite-rules', 1 );
	}

	/**
	 * Sets NSG_Meta_Block
	 * 
	 * @param NSG_Meta_Block $block	NSG_Meta_Block object
	 */
	public function set_block($block)
	{
		$this->block = $block;
	}

	/**
	 * Shows fake meta box with custom NSG_Meta_Field fields
	 */
	public function show()
	{
		// By faking the metabox design with class=postbox, we avoid all problems related to the metabox being sortable, foldable, etc
		printf ("\r\n<div id='%s' class='postbox'>\r\n",
				$this->meta_box_config['id']
			);
		
		printf ("<div class='postbox-header'><h2>%s</h2></div>\r\n",
				$this->meta_box_config['title']
			);

		echo "<div class='inside'>\r\n";
		
		wp_nonce_field(basename(__FILE__), $this->nonce_name);

		echo "\r\n<div class='nsg-meta-box'>\r\n";
		echo "<div class='nsg-row'>\r\n";

		$this->block->show();

		echo "</div>\r\n";
		echo "</div>\r\n";
		echo "</div>\r\n";
		echo "</div>\r\n";
	}
}
