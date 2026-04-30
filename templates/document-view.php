<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @var WP_Post $post
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <?php wp_head(); ?>

    <style>
        .tda-document-wrap {
            max-width: 820px;
            margin: 48px auto;
            padding: 0 20px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        .tda-document-title {
            margin-bottom: 24px;
            font-size: 36px;
            line-height: 1.2;
        }
    </style>
</head>
<body <?php body_class('tda-document-view'); ?>>
    <?php wp_body_open(); ?>

    <main class="tda-document-wrap">
        <h1 class="tda-document-title">
            <?php echo esc_html(get_the_title($post)); ?>
        </h1>

        <article class="tda-document-content">
            <?php echo apply_filters('the_content', $post->post_content); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </article>
    </main>

    <?php wp_footer(); ?>
</body>
</html>
