<?php

declare(strict_types=1);

namespace Temporary_Document_Access;

if (!defined('ABSPATH')) {
    exit;
}

final class Frontend
{
    public function __construct(
        private readonly Token_Service $token_service
    ) {
        add_action('template_redirect', [$this, 'maybe_render_document']);
    }

    public function maybe_render_document(): void
    {
        if (!isset($_GET['view_doc'])) {
            return;
        }

        $post_id = absint(wp_unslash($_GET['view_doc']));
        $token = isset($_GET['token'])
            ? sanitize_text_field(wp_unslash($_GET['token']))
            : '';
        $expires = isset($_GET['expires']) ? absint(wp_unslash($_GET['expires'])) : 0;

        if (!$this->token_service->is_valid_request($post_id, $token, $expires)) {
            wp_die(esc_html__('Access denied or link expired.', 'temporary-document-access'), '', ['response' => 403]);
        }

        $post = get_post($post_id);

        if (!$post instanceof \WP_Post || $post->post_type !== Plugin::POST_TYPE) {
            wp_die(esc_html__('Document not found.', 'temporary-document-access'), '', ['response' => 404]);
        }

        status_header(200);
        nocache_headers();

        require TDA_PLUGIN_DIR . 'templates/document-view.php';

        exit;
    }
}
