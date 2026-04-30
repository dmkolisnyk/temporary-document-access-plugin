<?php

declare(strict_types=1);

namespace Temporary_Document_Access;

if (!defined('ABSPATH')) {
    exit;
}

final class Post_Type
{
    public function __construct()
    {
        add_action('init', [$this, 'register']);
    }

    public function register(): void
    {
        register_post_type(Plugin::POST_TYPE, [
            'labels' => [
                'name' => __('Documents', 'temporary-document-access'),
                'singular_name' => __('Document', 'temporary-document-access'),
                'add_new_item' => __('Add New Document', 'temporary-document-access'),
                'edit_item' => __('Edit Document', 'temporary-document-access'),
                'new_item' => __('New Document', 'temporary-document-access'),
                'view_item' => __('View Document', 'temporary-document-access'),
                'search_items' => __('Search Documents', 'temporary-document-access'),
                'not_found' => __('No documents found.', 'temporary-document-access'),
                'not_found_in_trash' => __('No documents found in Trash.', 'temporary-document-access'),
                'menu_name' => __('Documents', 'temporary-document-access'),
            ],
            'public' => false,
            'has_archive' => false,
            'publicly_queryable' => false,
            'exclude_from_search' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'supports' => ['title', 'editor'],
            'capability_type' => 'post',
            'map_meta_cap' => true,
            'menu_icon' => 'dashicons-media-document',
        ]);
    }
}
