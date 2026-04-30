<?php

declare(strict_types=1);

namespace Temporary_Document_Access;

if (!defined('ABSPATH')) {
    exit;
}

final class Admin
{
    private const NONCE_ACTION = 'tda_generate_access_link';
    private const ADMIN_ACTION = 'tda_generate_link';

    public function __construct(
        private readonly Token_Service $token_service
    ) {
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('admin_post_' . self::ADMIN_ACTION, [$this, 'handle_generate_link']);
        add_action('admin_notices', [$this, 'maybe_show_admin_notice']);
    }

    public function add_meta_box(): void
    {
        add_meta_box(
            'tda_access_management',
            __('Access Management', 'temporary-document-access'),
            [$this, 'render_meta_box'],
            Plugin::POST_TYPE,
            'side',
            'high'
        );
    }

    public function render_meta_box(\WP_Post $post): void
    {
        $access_url = (string) get_post_meta($post->ID, Token_Service::META_ACCESS_URL, true);
        $expires = absint(get_post_meta($post->ID, Token_Service::META_ACCESS_EXPIRES, true));

        $generate_url = wp_nonce_url(
            add_query_arg(
                [
                    'action' => self::ADMIN_ACTION,
                    'post_id' => $post->ID,
                ],
                admin_url('admin-post.php')
            ),
            self::NONCE_ACTION . '_' . $post->ID
        );
        ?>

        <p>
            <a href="<?php echo esc_url($generate_url); ?>" class="button button-primary button-large">
                <?php esc_html_e('Generate Link', 'temporary-document-access'); ?>
            </a>
        </p>

        <?php if ($access_url !== '') : ?>
            <hr>

            <p>
                <strong><?php esc_html_e('Temporary Link:', 'temporary-document-access'); ?></strong>
            </p>

            <input
                type="text"
                readonly
                value="<?php echo esc_attr($access_url); ?>"
                style="width: 100%;"
                onclick="this.select();"
            >

            <?php if ($expires > 0) : ?>
                <p>
                    <small>
                        <?php
                        printf(
                            esc_html__('Expires: %s', 'temporary-document-access'),
                            esc_html(wp_date(get_option('date_format') . ' ' . get_option('time_format'), $expires))
                        );
                        ?>
                    </small>
                </p>
            <?php endif; ?>
        <?php else : ?>
            <p>
                <small>
                    <?php esc_html_e('No temporary access link has been generated yet.', 'temporary-document-access'); ?>
                </small>
            </p>
        <?php endif; ?>

        <?php
    }

    public function handle_generate_link(): void
    {
        $post_id = isset($_GET['post_id']) ? absint(wp_unslash($_GET['post_id'])) : 0;

        if ($post_id <= 0) {
            wp_die(esc_html__('Invalid document ID.', 'temporary-document-access'), '', ['response' => 400]);
        }

        check_admin_referer(self::NONCE_ACTION . '_' . $post_id);

        if (!current_user_can('edit_post', $post_id)) {
            wp_die(esc_html__('You do not have permission to generate this link.', 'temporary-document-access'), '', ['response' => 403]);
        }

        $post = get_post($post_id);

        if (!$post instanceof \WP_Post || $post->post_type !== Plugin::POST_TYPE) {
            wp_die(esc_html__('Document not found.', 'temporary-document-access'), '', ['response' => 404]);
        }

        $access = $this->token_service->create_access_data($post_id);

        update_post_meta($post_id, Token_Service::META_ACCESS_URL, $access['url']);
        update_post_meta($post_id, Token_Service::META_ACCESS_TOKEN, $access['token']);
        update_post_meta($post_id, Token_Service::META_ACCESS_EXPIRES, $access['expires']);

        $redirect_url = add_query_arg(
            'tda_link_generated',
            '1',
            get_edit_post_link($post_id, 'raw')
        );

        wp_safe_redirect($redirect_url);
        exit;
    }

    public function maybe_show_admin_notice(): void
    {
        $link_generated = isset($_GET['tda_link_generated'])
            ? sanitize_text_field(wp_unslash($_GET['tda_link_generated']))
            : '';

        if ($link_generated !== '1') {
            return;
        }

        $screen = get_current_screen();

        if ($screen === null || $screen->post_type !== Plugin::POST_TYPE) {
            return;
        }
        ?>

        <div class="notice notice-success is-dismissible">
            <p><?php esc_html_e('Temporary access link has been generated.', 'temporary-document-access'); ?></p>
        </div>

        <?php
    }
}