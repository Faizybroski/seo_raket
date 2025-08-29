<?php
class NSG_Kennisbank
{
	private $nsg_kennisbank_page_id = 'nw_seo_page_page_nsg-kennisbank';
	private $nonce_name = 'nsg-kennisbank-nonce';

	public function __construct()
	{
		add_action('admin_menu', array($this, 'nsg_admin_menu'));

		if (function_exists('nsg_is_kennisbank_page') && nsg_is_kennisbank_page()) {
			add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
			add_action('admin_enqueue_scripts', array($this, 'nsg_options_page_enqueue_scripts'));
		}
	}

	public function nsg_admin_menu()
	{
		add_submenu_page(
			'edit.php?post_type=nw_seo_page',
			__('Kennisbank', 'nsg_seo_generator'),
			__('Kennisbank', 'nsg_seo_generator'),
			'edit_posts',
			'nsg-kennisbank',
			array($this, 'nsg_kennisbank_page'),
			null
		);
	}

	public function nsg_options_page_enqueue_scripts($hook_suffix)
	{
		if ($hook_suffix == $this->nsg_kennisbank_page_id) {
			wp_enqueue_script('common');
			wp_enqueue_script('wp-lists');
			wp_enqueue_script('postbox');
		}
	}

	public function nsg_kennisbank_page()
	{
		$hook_suffix = $this->nsg_kennisbank_page_id;
		do_action('add_meta_boxes', $hook_suffix, false);
		?>
		<div class="wrap">
			<h2><?php _e('SEOraket Kennisbank', 'nsg_seo_generator'); ?></h2>
			<div class="nsg-documentation-meta-box-wrap">
				<form id="nsg-form" method="post" action="options.php">
					<?php settings_fields('nsg'); ?>
					<?php wp_nonce_field($this->nonce_name); ?>
					<div id="poststuff">
						<div id="post-body" class="metabox-holder columns-2">
							<div id="postbox-container-1" class="postbox-container">
								<?php do_meta_boxes($hook_suffix, 'side', null); ?>
							</div>
							<div id="postbox-container-2" class="postbox-container">
								<div class="postbox">
									<div class="inside">
										<style>
											.responsive-video {
												position: relative;
												padding-bottom: 56.25%;
												padding-top: 30px;
												height: 0;
												overflow: hidden;
												max-width: 100%;
												margin-bottom: 30px;
											}
											.responsive-video iframe,
											.responsive-video object,
											.responsive-video embed {
												position: absolute;
												top: 0;
												left: 0;
												width: 100%;
												height: 100%;
											}
										</style>

										<h2>Kennisbank</h2>
										<p>Please refer to our latest documentation at 
											<a href="http://seoraket.com/documentation/" target="_blank">http://seoraket.com/documentation/</a>
										</p>
										<hr>

										<h2>Video Tutorial</h2>
										<div class="responsive-video">
											<iframe width="560" height="315" src="https://www.youtube.com/embed/-uE4WxFX5XY" frameborder="0" allowfullscreen></iframe>
										</div>
										<hr>

										<h2>Spintax Manual</h2>
										<div class="responsive-video">
											<iframe width="560" height="315" src="https://www.youtube.com/embed/-uE4WxFX5XY" frameborder="0" allowfullscreen></iframe>
										</div>
									</div>
								</div>
							</div>
						</div>
						<br class="clear">
					</div>
				</form>
			</div>
		</div>
		<?php
	}

	public function add_meta_boxes()
	{
		add_meta_box(
			'submitdiv',
			__('Save options', 'nsg_seo_generator'),
			array($this, 'nsg_submit_meta_box'),
			$this->nsg_kennisbank_page_id,
			'side',
			'high'
		);
	}

	public function nsg_submit_meta_box()
	{
		?>
		<div id="submitpost" class="submitbox">
			<div id="major-publishing-actions">
				<div id="publishing-action">
					<span class="spinner"></span>
					<?php submit_button(__('Save'), 'primary', 'submit', false); ?>
				</div>
				<div class="clear"></div>
			</div>
		</div>
		<?php
	}
}

add_action('init', function () {
	if (is_admin()) {
		new NSG_Kennisbank();
	}
});
