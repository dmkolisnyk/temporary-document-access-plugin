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

    /**
     * @return array{url: string, token: string, expires: int}
     */
    public function create_access_data(int $post_id): array
    {
        $expires = $this->create_expires_timestamp();
        $token = $this->generate_token($post_id, $expires);

        $url = add_query_arg(
            [
                'view_doc' => $post_id,
                'token' => $token,
                'expires' => $expires,
            ],
            home_url('/')
        );

        return [
            'url' => esc_url_raw($url),
            'token' => $token,
            'expires' => $expires,
        ];
    }

    public function create_expires_timestamp(): int
    {
        return time() + self::ACCESS_TTL;
    }

    public function generate_token(int $post_id, int $expires): string
    {
        return hash_hmac(
            'sha256',
            $post_id . '|' . $expires,
            wp_salt()
        );
    }

    public function is_valid_request(int $post_id, string $token, int $expires): bool
    {
        if ($post_id <= 0 || $token === '' || $expires <= 0) {
            return false;
        }

        if ($expires <= time()) {
            return false;
        }

        $post = get_post($post_id);

        if (!$post instanceof \WP_Post || $post->post_type !== Plugin::POST_TYPE) {
            return false;
        }

        $expected_token = $this->generate_token($post_id, $expires);

        if (!hash_equals($expected_token, $token)) {
            return false;
        }

        $saved_token = (string) get_post_meta($post_id, self::META_ACCESS_TOKEN, true);
        $saved_expires = absint(get_post_meta($post_id, self::META_ACCESS_EXPIRES, true));

        return hash_equals($saved_token, $token) && $saved_expires === $expires;
    }
}
