<?php

declare(strict_types=1);

namespace Temporary_Document_Access;

if (!defined('ABSPATH')) {
    exit;
}

final class Token_Service
{
    public const META_ACCESS_URL = '_tda_access_url';
    public const META_ACCESS_TOKEN = '_tda_access_token';
    public const META_ACCESS_EXPIRES = '_tda_access_expires';

    private const ACCESS_TTL = HOUR_IN_SECONDS;
}
