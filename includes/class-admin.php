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
    private const FORM_ID = 'tda-generate-access-link-form';

    public function __construct(
        private readonly Token_Service $token_service
    ) {
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('admin_post_' . self::ADMIN_ACTION, [$this, 'handle_generate_link']);
        add_action('admin_footer', [$this, 'render_generate_link_form']);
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
        $form_id = self::FORM_ID . '-' . $post->ID;
        ?>

        <p>
            <button
                type="submit"
                class="button button-primary button-large"
                form="<?php echo esc_attr($form_id); ?>"
            >
                <?php esc_html_e('Generate Link', 'temporary-document-access'); ?>
            </button>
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

    public function render_generate_link_form(): void
    {
        $screen = get_current_screen();

        if ($screen === null || $screen->post_type !== Plugin::POST_TYPE) {
            return;
        }

        $post_id = isset($_GET['post']) ? absint(wp_unslash($_GET['post'])) : 0;

        if ($post_id <= 0) {
            global $post;

            $post_id = $post instanceof \WP_Post ? absint($post->ID) : 0;
        }

        if ($post_id <= 0) {
            return;
        }

        $form_id = self::FORM_ID . '-' . $post_id;
        ?>

        <form
            id="<?php echo esc_attr($form_id); ?>"
            method="post"
            action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
            style="display: none;"
        >
            <?php wp_nonce_field(self::NONCE_ACTION . '_' . $post_id); ?>
            <input type="hidden" name="action" value="<?php echo esc_attr(self::ADMIN_ACTION); ?>">
            <input type="hidden" name="post_id" value="<?php echo esc_attr((string) $post_id); ?>">
        </form>

        <?php
    }

    public function handle_generate_link(): void
    {
        $post_id = isset($_POST['post_id']) ? absint(wp_unslash($_POST['post_id'])) : 0;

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

        $edit_post_link = get_edit_post_link($post_id, 'raw');

        if (!is_string($edit_post_link)) {
            wp_die(esc_html__('Unable to redirect back to the document editor.', 'temporary-document-access'), '', ['response' => 500]);
        }

        $redirect_url = add_query_arg(
            'tda_link_generated',
            '1',
            $edit_post_link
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
