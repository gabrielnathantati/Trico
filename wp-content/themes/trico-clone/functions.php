<?php
/**
 * Theme setup.
 *
 * @package TricoCloneStatic
 */

if (! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', 'trico_clone_setup');

function trico_clone_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(
        [
            'primary' => __('Menu Principal', 'trico-clone-static'),
        ]
    );
}

add_action('wp_enqueue_scripts', 'trico_clone_enqueue_assets');

function trico_clone_enqueue_assets(): void
{
    wp_enqueue_style(
        'trico-clone-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'trico-clone-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );
}

add_action('after_switch_theme', 'trico_clone_create_homepage');

/**
 * Cria página inicial estática na instalação do tema.
 */
function trico_clone_create_homepage(): void
{
    $existing_page = get_page_by_path('inicio-clone');

    if (! $existing_page) {
        $page_id = wp_insert_post(
            [
                'post_title'   => 'Início Clone',
                'post_name'    => 'inicio-clone',
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_content' => '',
            ]
        );
    } else {
        $page_id = $existing_page->ID;
    }

    if (! empty($page_id) && ! is_wp_error($page_id)) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_id);
    }
}

/**
 * Menu fallback.
 */
function trico_clone_default_menu(): void
{
    echo '<ul>';
    echo '<li><a href="#inicio">Início</a></li>';
    echo '<li><a href="#servicos">Serviços</a></li>';
    echo '<li><a href="#sobre">Sobre</a></li>';
    echo '<li><a href="#contato">Contato</a></li>';
    echo '</ul>';
}
