<?php
/**
 * Tema Carvalho — setup, estilos e categoria de patterns.
 *
 * @package Carvalho
 */

if (!defined('ABSPATH')) {
    exit;
}

const CARVALHO_LINKEDIN_URL = 'https://www.linkedin.com/in/jovtrc/';
const CARVALHO_42WP_URL = 'https://42wp.cloud/';
const CARVALHO_INSTAGRAM_URL = 'https://www.instagram.com/joao.carvalho.cc/';

/**
 * Devolve o endereço de uma página do site no idioma atual, a partir do caminho em português.
 * Sem o Polylang ou sem tradução, devolve o endereço em português.
 */
function carvalho_url(string $path = '/'): string
{
    $url = home_url($path);
    if (!function_exists('pll_get_post')) {
        return $url;
    }

    if ('/' === $path || str_starts_with($path, '/#')) {
        return pll_home_url() . ltrim($path, '/');
    }

    $slug = trim($path, '/');
    $original = str_starts_with($slug, 'blog/')
        ? get_page_by_path(substr($slug, 5), OBJECT, 'post')
        : get_page_by_path($slug, OBJECT, 'page');
    $translation = $original ? pll_get_post($original->ID) : 0;
    return $translation ? get_permalink($translation) : $url;
}

/**
 * Devolve o link para a página atual no outro idioma, ou null sem o Polylang.
 *
 * @return array{name: string, url: string, locale: string}|null
 */
function carvalho_language_switch(): ?array
{
    if (!function_exists('pll_the_languages')) {
        return null;
    }

    foreach ((array) pll_the_languages(array('raw' => 1, 'hide_if_no_translation' => 0)) as $language) {
        if (empty($language['current_lang'])) {
            return array('name' => $language['name'], 'url' => $language['url'], 'locale' => $language['locale']);
        }
    }

    return null;
}

/**
 * Carrega as traduções e aplica o style.css também no editor.
 */
function carvalho_setup(): void
{
    load_theme_textdomain('carvalho', get_template_directory() . '/languages');
    add_editor_style('style.css');
}
add_action('after_setup_theme', 'carvalho_setup');

/**
 * Devolve uma versão que muda quando o conteúdo do arquivo do tema muda.
 * A CDN guarda arquivos estáticos por dias; com a versão na URL, um arquivo alterado é buscado de novo.
 */
function carvalho_asset_version(string $path): string
{
    return substr(md5_file(get_theme_file_path($path)), 0, 8);
}

/**
 * Devolve a URL de um arquivo do tema com a versão do conteúdo.
 */
function carvalho_asset_url(string $path): string
{
    return add_query_arg('ver', carvalho_asset_version($path), get_theme_file_uri($path));
}

/**
 * Enfileira o style.css no front-end.
 */
function carvalho_enqueue_styles(): void
{
    wp_enqueue_style('carvalho', get_stylesheet_uri(), array(), carvalho_asset_version('style.css'));
}
add_action('wp_enqueue_scripts', 'carvalho_enqueue_styles');

/**
 * Registra a categoria que agrupa os patterns do tema.
 */
function carvalho_register_pattern_category(): void
{
    register_block_pattern_category('carvalho', array('label' => __('João Carvalho', 'carvalho')));
}
add_action('init', 'carvalho_register_pattern_category');
