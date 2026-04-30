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
        ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field(self::NONCE_ACTION . '_' . $post->ID); ?>

            <input type="hidden" name="action" value="<?php echo esc_attr(self::ADMIN_ACTION); ?>">
            <input type="hidden" name="post_id" value="<?php echo esc_attr((string) $post->ID); ?>">

            <p>
                <button type="submit" class="button button-primary button-large">
                    <?php esc_html_e('Generate Link', 'temporary-document-access'); ?>
                </button>
            </p>
        </form>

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
}
