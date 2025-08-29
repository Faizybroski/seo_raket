<?php

class NSG_Rapport
{
    private $nsg_rapport_page_id = 'nw_seo_page_page_nsg-rapport';

    public function __construct()
    {
        add_action('admin_menu', array($this, 'nsg_rapport_menu'));
        add_action('phpmailer_init', array($this, 'configure_smtp'));
    }

    public function configure_smtp($phpmailer)
    {
        $phpmailer->isSMTP();
        $phpmailer->Host       = 'smtp.gmail.com';
        $phpmailer->SMTPAuth   = true;
        $phpmailer->Port       = 587;
        $phpmailer->Username   = 'globalsmtp2024@gmail.com';
        $phpmailer->Password   = 'fbhn rvvh zpin lxvv';
        $phpmailer->SMTPSecure = 'tls';
        $phpmailer->From       = 'globalsmtp2024@gmail.com';
        $phpmailer->FromName   = 'SEO Page Report';
    }

    public function nsg_rapport_menu()
    {
        $license = get_option('seo_license_key');
        if (!$license) return;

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
        if (is_wp_error($info_response)) return;

        $info_body = json_decode(wp_remote_retrieve_body($info_response), true);
        if (
            !isset($info_body['data']['timesActivatedMax']) ||
            (int)$info_body['data']['timesActivatedMax'] <= 1
        ) return;

        add_submenu_page(
            'edit.php?post_type=nw_seo_page',
            __('Rapport', 'nsg_seo_generator'),
            __('Rapport', 'nsg_seo_generator'),
            'manage_options',
            'nsg-rapport',
            array($this, 'rapport_page_callback')
        );
    }

    public function rapport_page_callback()
    {
        if (isset($_POST['send_report'])) {
            $introText = sanitize_text_field($_POST['intro_text']);
            $clientEmail = sanitize_email($_POST['client_email']);
            $startDate = sanitize_text_field($_POST['start_date']);
            $endDate = sanitize_text_field($_POST['end_date']);

            if (isset($_FILES['agency_logo']) && !empty($_FILES['agency_logo']['name'])) {
                $uploaded = media_handle_upload('agency_logo', 0);
                $logo_url = wp_get_attachment_url($uploaded);
            } else {
                $logo_url = '';
            }

            global $wpdb;
            $nsg = NSG_Seo_Generator::get_instance();
            $pages = [];

            $start = $startDate . ' 00:00:00';
            $end   = $endDate . ' 23:59:59';

            $seo_pages = $wpdb->get_results("
                SELECT 
                    p.*,
                    u.display_name AS author_name,
                    u.user_email AS author_email
                FROM {$wpdb->prefix}posts p
                INNER JOIN {$wpdb->prefix}users u ON p.post_author = u.ID
                WHERE p.post_type = 'nw_seo_page'
                  AND p.post_status = 'publish'
                  AND p.post_date BETWEEN '$start' AND '$end'
                ORDER BY p.post_date DESC
            ");

            foreach ($seo_pages as $page) {
                $post_id = $page->ID;
                $post_name = $page->post_name;
                $slugs = $nsg->nsg_get_seo_page_slugs($post_id, 1);
                $url = isset($slugs[0]) ? esc_url(home_url($post_name . '/' . $slugs[0])) : '';
                $keywords = $nsg->nsg_get_search_terms($post_id);
                $pages[] = [
                    'url' => $url,
                    'guid' => $page->guid . "&preview=true",
                    'keywords' => is_array($keywords) ? array_slice($keywords, 0, 5) : []
                ];
            }

            $csv_path = WP_CONTENT_DIR . '/uploads/seo_report.csv';
            $csv_file = fopen($csv_path, 'w');
            fputcsv($csv_file, [
                'ID',
                'Title',
                'Slug',
                'Status',
                'Author Name',
                'Author Email',
                'Post Date',
                'Modified Date',
                'Excerpt',
                'Content',
                'GUID',
                'Comment Count',
                'Post Type',
                'Menu Order',
                'Ping Status',
                'Comment Status'
            ]);

            foreach ($seo_pages as $page) {
                fputcsv($csv_file, [
                    $page->ID,
                    $page->post_title,
                    $page->post_name,
                    $page->post_status,
                    $page->author_name,
                    $page->author_email,
                    $page->post_date,
                    $page->post_modified,
                    mb_substr(strip_tags($page->post_excerpt), 0, 100),
                    mb_substr(strip_tags($page->post_content), 0, 200),
                    $page->guid,
                    $page->comment_count,
                    $page->post_type,
                    $page->menu_order,
                    $page->ping_status,
                    $page->comment_status,
                ]);
            }

            fclose($csv_file);

            ob_start();
?>
            <div style="font-family:Segoe UI, sans-serif; background:#f7f9fc; max-width:700px; margin:0 auto; padding:30px; border-radius:10px; border:1px solid #ddd;">
                <div style="text-align:center; margin-bottom:20px;">
                    <?php if ($logo_url): ?>
                        <img src="<?php echo esc_url($logo_url); ?>" style="height:100px; border-radius:8px; border:1px solid #ccc; padding:6px; background:#fff;" />
                    <?php endif; ?>
                </div>
                <h2 style="margin-top:0; color:#333; font-size:22px;">SEO Report – <?php echo esc_html($startDate); ?> to <?php echo esc_html($endDate); ?></h2>
                <p style="font-size:15px; line-height:1.6; color:#444;"><?php echo esc_html($introText); ?></p>
                <?php foreach ($pages as $page): ?>
                    <div style="margin-top:25px; padding:15px; background:#fff; border:1px solid #e1e1e1; border-radius:8px;">
                        <p style="margin:0 0 8px 0;">
                            <a href="<?php echo esc_url($page['guid']); ?>" target="_blank" style="font-weight: 700;font-size: large;">
                                <span style="word-break: break-word;"><?php echo esc_html($page['url']); ?></span>
                            </a>
                        </p>
                        <div style="font-size:14px; color:#666;">
                            <?php foreach ($page['keywords'] as $kw): ?>
                                <span style="display:inline-block; background:#e8f0fe; color:#2a6edb; padding:3px 10px; margin:3px 5px 0 0; border-radius:4px; font-size:13px;">
                                    <?php echo esc_html($kw); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
<?php
            $email_content = ob_get_clean();
            $headers = ['Content-Type: text/html; charset=UTF-8'];
            $attachments = [$csv_path];

            wp_mail($clientEmail, 'Rapport – ' . $startDate . ' to ' . $endDate, $email_content, $headers, $attachments);

            echo '<div class="notice notice-success"><p>✅ Rapport sent to client successfully with CSV attached.</p></div>';
        }
?>
        <style>
            .nsg-rapport-card {
                background: #fff;
                border: 1px solid #ddd;
                padding: 25px 30px;
                border-radius: 12px;
                margin: 42px auto;
                max-width: 700px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                font-family: "Segoe UI", Roboto, sans-serif;
            }

            .nsg-rapport-card h2 {
                margin-top: 0;
                font-size: 24px;
                border-bottom: 1px solid #eee;
                padding-bottom: 15px;
                margin-bottom: 25px;
            }

            .nsg-rapport-card label {
                font-weight: 600;
                display: block;
                margin-bottom: 6px;
                margin-top: 15px;
            }

            .nsg-rapport-card input[type="text"],
            .nsg-rapport-card input[type="email"],
            .nsg-rapport-card input[type="date"],
            .nsg-rapport-card textarea {
                width: 100%;
                padding: 10px 14px;
                border: 1px solid #ccc;
                border-radius: 6px;
                font-size: 14px;
            }

            .nsg-rapport-card textarea {
                resize: vertical;
            }

            .nsg-rapport-card input[type="file"] {
                font-size: 14px;
                padding: 8px 12px;
                border: 1px solid #ccc;
                border-radius: 6px;
                width: 100%;
                background: #f9f9f9;
                cursor: pointer;
            }

            .nsg-rapport-card .image-preview {
                margin-top: 10px;
                max-height: 80px;
            }

            .nsg-rapport-card .button-primary {
                margin-top: 20px;
                font-size: 15px;
                padding: 8px 25px;
                border-radius: 6px;
            }
        </style>
        <div class="nsg-rapport-card">
            <h2><?php _e('Send Rapport to Client', 'nsg_seo_generator'); ?></h2>
            <form method="post" enctype="multipart/form-data" id="rapportForm">
                <label>Upload Agency Logo:</label>
                <input type="file" name="agency_logo" accept="image/*" id="agencyLogoInput" class="form-control" required>
                <img id="agencyLogoPreview" class="image-preview" style="display:none;" />
                <label>Intro Text:</label>
                <textarea name="intro_text" rows="3" placeholder="e.g. This is the report for June 2025" required></textarea>
                <label>Client Email:</label>
                <input type="email" name="client_email" placeholder="client@email.com" required>
                <label>Start Date:</label>
                <input type="date" name="start_date" required>
                <label>End Date:</label>
                <input type="date" name="end_date" required>
                <button type="submit" name="send_report" class="button button-primary">
                    <span class="dashicons dashicons-email-alt" style="vertical-align:middle; margin-right:6px;"></span>
                    Stuur rapport naar de klant
                </button>
            </form>
        </div>
        <script>
            document.getElementById("agencyLogoInput").addEventListener("change", function(event) {
                const [file] = event.target.files;
                if (file) {
                    const preview = document.getElementById("agencyLogoPreview");
                    preview.src = URL.createObjectURL(file);
                    preview.style.display = "block";
                }
            });
        </script>
<?php
    }
}

add_action('init', 'init_nsg_rapport');
function init_nsg_rapport()
{
    if (is_admin()) {
        new NSG_Rapport();
    }
}
