<?php

declare(strict_types=1);

namespace Temporary_Document_Access;

if (!defined('ABSPATH')) {
    exit;
}

require_once TDA_PLUGIN_DIR . 'includes/class-token-service.php';
require_once TDA_PLUGIN_DIR . 'includes/class-post-type.php';
require_once TDA_PLUGIN_DIR . 'includes/class-admin.php';
require_once TDA_PLUGIN_DIR . 'includes/class-frontend.php';

final class Plugin
{
    public const POST_TYPE = 'shared_document';

    public static function init(): void
    {
        $token_service = new Token_Service();

        new Post_Type();
        new Admin($token_service);
        new Frontend($token_service);
    }
}
