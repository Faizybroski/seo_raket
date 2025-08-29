<?php

/**
 * Holds NSG_Meta_Field fields to store some settings used by the plugin
 */
class NSG_Settings
{
	/**
	 * List of tabs labels
	 * 
	 * @var array 
	 */
	private $tabs	= array();

	/**
	 * List of tab panels with NSG_Meta_Field fields
	 * 
	 * @var array 
	 */
	private $blocks = array();

	/**
	 * Nonce value that was used for verification, usually via a form field.
	 * 
	 * @var string
	 */
	private $nonce_name;

	/**
	 * Metabox ID
	 * 
	 * @var string
	 */
	private $nsg_settings_page_id = 'nw_seo_page_page_nsg-settings';

	/**
	 * Creates an instance of NSG_Settings
	 */
	public function __construct()
	{
		$meta_box_config = array(
			'id'	=> 'nsg-meta-box-settings',
			'title'	=> __('SEOraket settings', 'nsg_seo_generator'),
			'context'	=> 'normal',
			'priority'	=> 'core',
			'screen'	=> 'nw_seo_page_page_settings'
		);

		$this->nonce_name 		= $meta_box_config['id'] . '_nonce';

		add_action('admin_menu', array($this, 'nsg_admin_menu'));
		add_action('admin_head', array($this, 'add_admin_styles'));
		if (nsg_is_settings_page()) {
			add_action('add_meta_boxes', array($this, 'add_meta_boxes'));

			// Load the JavaScript needed for the settings screen
			add_action('admin_enqueue_scripts', array($this, 'nsg_options_page_enqueue_scripts'));
		}
	}
	public function add_admin_styles()
	{
		echo '<style>
        .nsg-meta-box input[type="text"],
        .nsg-meta-box textarea,
        .nsg-meta-box select,
        .nsg-styled-radios {
            width: 100% !important;
            max-width: 100%;
            box-sizing: border-box;
        }
    </style>';
	}
	/**
	 * Adds new submenu page with tabs and fields to hold settings
	 */
	public function nsg_admin_menu()
	{
		// Add settings menu page
		$settings_page = add_submenu_page(
			'edit.php?post_type=nw_seo_page',
			__('Settings', 'nsg_seo_generator'),
			__('Settings', 'nsg_seo_generator'),
			'edit_posts',
			'nsg-settings',
			array($this, 'nsg_settings_page'),
			null
		);

		if ($settings_page) {
			$nsg = NSG_Seo_Generator::get_instance();

			$search_term_single = new NSG_Meta_Input_Field(
				array(
					'attr'          => array(
						'type'          => 'text',
						'id'    		=> 'search-term-placeholder',
						'placeholder'	=> $nsg->search_term_single_placeholder,
					),
					'label' 		=> __('Search term placeholder', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12 nsg-medium-6'),
					'wrapper_style' => 'width: 100%;',
					'default'		=> $nsg->search_term_single_placeholder,
					'is_option'		=> true,
					'desc'			=> ''
				)
			);

			$search_term_plural = new NSG_Meta_Input_Field(
				array(
					'attr'          => array(
						'type'          => 'text',
						'id'    		=> 'search-terms-placeholder',
						'placeholder'	=> $nsg->default_search_term_plural_placeholder,
					),
					'label' 		=> __('Search terms (plural) placeholder', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12 nsg-medium-6'),
					'wrapper_style' => 'width: 100%;',
					'default'		=> $nsg->default_search_term_plural_placeholder,
					'is_option'		=> true,
					'desc'			=> ''
				)
			);

			$enable_search_term_case_sensitivity = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "enable_search_term_case_sensitivity",
					),
					'label'         => __('Enable case sensitive placeholders', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12 nsg-medium-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('No', 'nsg_seo_generator'),
						1 => __('Yes', 'nsg_seo_generator'),
					),
					'default'       => 0,
					'is_option'     => true,
					'desc'			=> sprintf(
						__("If enabled you can use %s and %s for the single placeholder.<br>If enabled you can use %s and %s for the plural placeholder.", 'nsg_seo_generator'),
						strtolower($nsg->search_term_single_placeholder),
						$nsg->nsg_get_ucfirst_placeholder($nsg->search_term_single_placeholder),
						strtolower($nsg->search_term_plural_placeholder),
						$nsg->nsg_get_ucfirst_placeholder($nsg->search_term_plural_placeholder)
					)
				)
			);

			$location_single = new NSG_Meta_Input_Field(
				array(
					'attr'          => array(
						'type'          => 'text',
						'id'    		=> 'location-placeholder',
						'placeholder'	=> $nsg->default_location_single_placeholder,
					),
					'label' 		=> __('Location placeholder', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12 nsg-medium-6'),
					'wrapper_style' => 'width: 100%;',
					'default'		=> $nsg->default_location_single_placeholder,
					'is_option'		=> true,
					'desc'			=> ''
				)
			);

			$location_plural = new NSG_Meta_Input_Field(
				array(
					'attr'          => array(
						'type'          => 'text',
						'id'    		=> 'locations-placeholder',
						'placeholder'	=> $nsg->default_location_plural_placeholder,
					),
					'label' 		=> __('Locations (plural) placeholder', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12 nsg-medium-6'),
					'wrapper_style' => 'width: 100%;',
					'default'		=> $nsg->default_location_plural_placeholder,
					'is_option'		=> true,
					'desc'			=> ''
				)
			);

			$enable_location_case_sensitivity = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "enable_location_case_sensitivity",
					),
					'label'         => __('Enable case sensitive placeholders', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12 nsg-medium-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('No', 'nsg_seo_generator'),
						1 => __('Yes', 'nsg_seo_generator'),
					),
					'default'       => 0,
					'is_option'     => true,
					'desc'			=> sprintf(
						__("If enabled you can use %s and %s for the single placeholder.<br>If enabled you can use %s and %s for the plural placeholder.", 'nsg_seo_generator'),
						strtolower($nsg->location_single_placeholder),
						$nsg->nsg_get_ucfirst_placeholder($nsg->location_single_placeholder),
						strtolower($nsg->location_plural_placeholder),
						$nsg->nsg_get_ucfirst_placeholder($nsg->location_plural_placeholder)
					)
				)
			);

			$placeholder_warning_html_field = new NSG_Meta_HTML_Field(
				array(
					'attr'          => array(
						'type'      => 'html',
						'id'    	=> 'placeholders-warning',
					),
					'label'         => __('Placeholders', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-small-12'),
					'is_option'     => true
				)
			);

			$enable_adjacent_seo_pages_links = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "enable_adjacent_seo_pages_links",
					),
					'label'         => __('Enable adjacent SEO pages links', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('No', 'nsg_seo_generator'),
						1 => __('Yes', 'nsg_seo_generator'),
					),
					'default'       => 1,
					'is_option'     => true
				)
			);

			$include_styling = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "include_front_end_styling",
					),
					'label'         => __('Include styling', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('No', 'nsg_seo_generator'),
						1 => __('Yes', 'nsg_seo_generator'),
					),
					'default'       => 1,
					'is_option'     => true
				)
			);

			$enable_canonical_tag = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "enable_canonical_tag",
					),
					'label'         => __('Enable canonical tag', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('No', 'nsg_seo_generator'),
						1 => __('Yes', 'nsg_seo_generator'),
					),
					'default'       => 0,
					'is_option'     => true
				)
			);

			$enable_spintax = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "enable_spintax",
					),
					'label'         => __('Enable spintax', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('No', 'nsg_seo_generator'),
						1 => __('Yes', 'nsg_seo_generator'),
					),
					'default'       => 0,
					'is_option'     => true
				)
			);

			$randomize_spintax = new NSG_Meta_Radiobutton_Group_Field(
				array(
					'attr'          => array(
						'type'      => 'radio',
						'id'        => "randomize_spintax",
					),
					'label'         => __('Spintax rotation', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-col', 'nsg-small-12', 'nsg-styled-radios'),
					'radios'       => array(
						0 => __('Sequential', 'nsg_seo_generator'),
						1 => __('Random', 'nsg_seo_generator'),
					),
					'default'       => 0,
					'is_option'     => true,
					'desc'          => __("<strong>Random: </strong> Generate a random combination of the text each time. Adds variability and freshness to the content, as the combination will be different on each page load.<br><strong>Sequential:</strong> Generate a specific combination based on which SEO Page is shown. Ensures consistency where each page has a unique and fixed version of the text.", 'nsg_seo_generator')
				)
			);


			$html_field = new NSG_Meta_HTML_Field(
				array(
					'attr'          => array(
						'type'      => 'html',
						'id'    	=> 'sitemap',
					),
					'label'         => __('Sitemap', 'nsg_seo_generator'),
					'wrapper_class' => array('nsg-small-12'),
					'is_option'     => true
				)
			);

			$settings_general = new NSG_Meta_Block();

			$settings_general->add_field($placeholder_warning_html_field);

			$settings_general->add_field($search_term_single);
			$settings_general->add_field($search_term_plural);
			$settings_general->add_field($enable_search_term_case_sensitivity);

			$settings_general->add_field($location_single);
			$settings_general->add_field($location_plural);
			$settings_general->add_field($enable_location_case_sensitivity);

			$settings_general->add_field($enable_adjacent_seo_pages_links);
			$settings_general->add_field($include_styling);
			$settings_general->add_field($enable_canonical_tag);

			$spintax_block = new NSG_Meta_Block();
			$spintax_block->add_field($enable_spintax);
			$spintax_block->add_field($randomize_spintax);

			$sitemap_block = new NSG_Meta_Block();
			$sitemap_block->add_field($html_field);

			$this->add_block("nsg-settings-general", __('Settings', 'nsg_seo_generator'), $settings_general);
			$this->add_block("nsg-settings-spintax", __('Spintax', 'nsg_seo_generator'), $spintax_block);
			$this->add_block("nsg-settings-sitemap", __('Sitemap', 'nsg_seo_generator'), $sitemap_block);
		}
	}

	/**
	 * Loads script needed for the Metabox
	 * 
	 * @param string $hook_suffix The current admin page.
	 */
	public function nsg_options_page_enqueue_scripts($hook_suffix)
	{
		$page_hook_id = $this->nsg_settings_page_id;

		if ($hook_suffix == $page_hook_id) {
			wp_enqueue_script('common');
			wp_enqueue_script('wp-lists');
			wp_enqueue_script('postbox');
		}
	}

	/**
	 * Settings Page Callback
	 */
	function nsg_settings_page()
	{
		$hook_suffix = $this->nsg_settings_page_id;

		// enable add_meta_boxes function in this page.
		do_action('add_meta_boxes', $hook_suffix, false);
?>
		<div class="wrap">
			<h2><?php _e('SEOraket Settings', 'nsg_seo_generator'); ?></h2>

			<?php settings_errors(); ?>

			<div class="nsg-settings-meta-box-wrap">

				<form id="nsg-form" method="post" action="options.php">

					<?php settings_fields('nsg'); // options group  
					?>
					<?php wp_nonce_field('closedpostboxes', 'closedpostboxesnonce', false); ?>
					<?php wp_nonce_field('meta-box-order', 'meta-box-order-nonce', false); ?>

					<div id="poststuff">

						<div id="post-body" class="metabox-holder columns-<?php echo 1 == get_current_screen()->get_columns() ? '1' : '2'; ?>">

							<div id="postbox-container-1" class="postbox-container">
								<?php do_meta_boxes($hook_suffix, 'side', null); ?>
							</div>

							<div id="postbox-container-2" class="postbox-container">
								<?php do_meta_boxes($hook_suffix, 'normal', null); ?>
								<?php do_meta_boxes($hook_suffix, 'advanced', null); ?>
							</div>

						</div>
						<br class="clear">
					</div>
				</form>
			</div>
		</div>
	<?php
	}

	/**
	 * Adds meta boxes
	 */
	public function add_meta_boxes()
	{
		$page_hook_id = $this->nsg_settings_page_id;

		// Save Options page meta box on the right side:
		add_meta_box(
			'submitdiv',
			__('Save options', 'nsg_seo_generator'),
			array($this, 'nsg_submit_meta_box'),
			$page_hook_id,
			'side',
			'high'
		);

		add_meta_box(
			'nsg-settings',
			__('SEOraket settings', 'nsg_seo_generator'),
			array($this, 'show'),
			$page_hook_id,
			'normal',
			'default'
		);
	}

	/**
	 * Submit meta box callback
	 */
	public function nsg_submit_meta_box()
	{
	?>
		<div id="submitpost" class="submitbox">
			<div id="major-publishing-actions">
				<div id="publishing-action">
					<span class="spinner"></span>
					<?php submit_button(esc_attr('Save'), 'primary', 'submit', false); ?>
				</div>
				<div class="clear"></div>
			</div>
		</div>

<?php
	}

	/**
	 * Adds NSG_Meta_Block
	 * 
	 * @param int				$tab_id		The tab ID
	 * @param string			$tab_title	The tab title
	 * @param NSG_Meta_Block 	$block		The tab pabel content with a NSG_Meta_Block object
	 */
	public function add_block($tab_id, $tab_title, $block)
	{
		if (apply_filters('nsg-add-block', true, $tab_id, $tab_title, $block)) {
			$this->tabs[]	= array($tab_id, $tab_title);
			$this->blocks[]	= $block;
		}
	}

	/**
	 * Shows fake meta box with tabs and tab panels with custom NSG_Meta_Field fields
	 */
public function show()
{
	wp_nonce_field(basename(__FILE__), $this->nonce_name);

	echo "\r\n<div class='nsg-meta-box'>\r\n";
	echo "<div id='nsg-tabs' class='nsg-tabs ui-helper-clearfix'>\r\n";

	echo "<ul>\r\n";
	foreach ($this->tabs as $tab) {
		$tab_id = $tab[0];
		$tab_title = $tab[1];
		echo "<li><a href='#nsg-tabs-{$tab_id}'>{$tab_title}</a></li>\r\n";
	}
	echo "</ul>\r\n";

	$index = 0;
	foreach ($this->blocks as $block) {
		$tab = $this->tabs[$index];
		$tab_id = $tab[0];

		echo "<div id='nsg-tabs-{$tab_id}' class='nsg-meta-box-panel'>\r\n";
		echo "<div class='nsg-row'>\r\n";

		if ($tab_id == "nsg-settings-sitemap") {
			echo '<div class="nsg-field-container nsg-field-container-html nsg-small-12 css-id-nsg-sitemap css-value-">';
			echo '<div class="nsg-content">';
			echo '<label class="nsg-label" for="nsg-sitemap">Sitemap</label>';
			echo 'Add this sitemap to the Google Search Console Sitemaps:<br><br>';
			echo '<a href="https://ecommerce.reshortai.com/sitemap.xml" target="_blank">sitemap.xml</a>';
			echo '</div>';
			echo '</div>';
		} else {
			$block->show();
		}

		echo "</div>\r\n";
		echo "</div>\r\n";

		$index++;
	}

	echo "</div>\r\n";
	echo "</div>\r\n";
}

}

add_action('init', 'init_nsg_settings');
function init_nsg_settings()
{
	if (is_admin()) {
		new NSG_Settings();
	}
}
