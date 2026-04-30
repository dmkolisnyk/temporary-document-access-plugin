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
}
