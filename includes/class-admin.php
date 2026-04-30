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
}
