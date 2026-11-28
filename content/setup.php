<?php
/**
 * Configuração inicial do site: tema, opções, páginas, posts e links permanentes.
 * Pode rodar mais de uma vez: o que já existe não é recriado.
 *
 * No servidor: wp eval-file setup.php
 */

/**
 * Devolve o ID do conteúdo com o slug informado e o cria se ainda não existir.
 * Se já existir, atualiza os campos informados, menos o conteúdo, que pode ter sido editado no painel.
 */
function carvalho_setup_content(string $type, string $slug, array $fields): int
{
    $existing = get_page_by_path($slug, OBJECT, $type);
    if ($existing) {
        $changes = array_diff_key($fields, array('post_content' => true));
        wp_update_post(array_merge($changes, array('ID' => $existing->ID)));
        return $existing->ID;
    }

    return wp_insert_post(array_merge($fields, array(
        'post_type' => $type,
        'post_status' => 'publish',
        'post_name' => $slug,
    )));
}

/**
 * Troca o slug de um post e atualiza os links internos que apontam para ele.
 * O WordPress guarda o slug antigo e redireciona o endereço antigo para o novo.
 */
function carvalho_setup_rename_post(string $old_slug, string $new_slug): void
{
    $post = get_page_by_path($old_slug, OBJECT, 'post');
    if (! $post) {
        return;
    }

    wp_update_post(array('ID' => $post->ID, 'post_name' => $new_slug));
    carvalho_setup_replace_in_content("/blog/{$old_slug}/", "/blog/{$new_slug}/");
}

/**
 * Troca um trecho exato no conteúdo de posts e páginas. Sem o trecho, não muda nada.
 */
function carvalho_setup_replace_in_content(string $search, string $replace): void
{
    global $wpdb;

    $wpdb->query($wpdb->prepare(
        "UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, %s, %s)",
        $search,
        $replace
    ));
    wp_cache_flush();
}

/**
 * Aplica a configuração do The SEO Framework sobre a que já existe.
 */
function carvalho_setup_seo(array $settings): void
{
    $current = (array) get_option('autodescription-site-settings', array());
    update_option('autodescription-site-settings', array_merge($current, $settings));
}

/**
 * Envia para a lixeira o post de exemplo criado na instalação do WordPress.
 */
function carvalho_setup_trash_sample_post(): void
{
    foreach (array('hello-world', 'ola-mundo') as $slug) {
        $sample = get_page_by_path($slug, OBJECT, 'post');
        if ($sample) {
            wp_trash_post($sample->ID);
        }
    }
}

switch_theme('carvalho');

update_option('blogname', 'João Carvalho');
update_option('blogdescription', '');
update_option('date_format', 'j \d\e F \d\e Y');

$carvalho_front = carvalho_setup_content('page', 'sobre', array('post_title' => 'Sobre'));
$carvalho_blog = carvalho_setup_content('page', 'blog', array('post_title' => 'Blog'));
carvalho_setup_content('page', 'links', array('post_title' => 'Links'));

update_option('show_on_front', 'page');
update_option('page_on_front', $carvalho_front);
update_option('page_for_posts', $carvalho_blog);

carvalho_setup_rename_post(
    'myths-and-truths-a-recap-of-my-talk-on-headless-wordpress',
    'mitos-e-verdades-resumo-da-minha-palestra-sobre-wordpress-headless'
);

$carvalho_posts = array(
    'mitos-e-verdades-resumo-da-minha-palestra-sobre-wordpress-headless' => array(
        'post_title' => 'Mitos e verdades: resumo da minha palestra sobre WordPress headless',
        'post_date' => '2025-11-29 17:45:00',
    ),
    'cnn-brasil-no-wordcamp-us-2024' => array(
        'post_title' => 'A CNN Brasil no WordCamp US 2024: resumo da palestra',
        'post_date' => '2024-09-20 09:00:00',
    ),
);
foreach ($carvalho_posts as $carvalho_slug => $carvalho_fields) {
    $carvalho_fields['post_date_gmt'] = get_gmt_from_date($carvalho_fields['post_date']);
    $carvalho_fields['post_content'] = wp_slash(file_get_contents(__DIR__ . "/posts/{$carvalho_slug}.html"));
    carvalho_setup_content('post', $carvalho_slug, $carvalho_fields);
}

carvalho_setup_replace_in_content(
    'O plugin de documentação de APIs citado na palestra é o <a href="https://restpress.org/">restpress</a>.',
    'O plugin de documentação de APIs citado na palestra é o <a href="https://clavis.carvalho.cc/">Clavis</a>, que na época se chamava restpress.'
);
carvalho_setup_replace_in_content(
    'Para as APIs, criamos o <a href="https://restpress.org/">restpress</a>, um plugin de código aberto que gera a documentação da REST API.',
    'Para as APIs, criamos o restpress, hoje <a href="https://clavis.carvalho.cc/">Clavis</a>, um plugin de código aberto que gera a documentação da REST API.'
);

carvalho_setup_trash_sample_post();

$carvalho_social_image = add_query_arg(
    'ver',
    substr(md5_file(get_theme_file_path('assets/images/talks/wordcamp-us-2024.jpg')), 0, 8),
    get_theme_file_uri('assets/images/talks/wordcamp-us-2024.jpg')
);
carvalho_setup_seo(array(
    'title_separator' => 'ndash',
    'homepage_title' => 'João Carvalho',
    'homepage_tagline' => 1,
    'homepage_title_tagline' => 'Head of Engineering da 42WP',
    'homepage_description' => 'Head of Engineering da 42WP. Lidero arquitetura, migrações e times de projetos em WordPress VIP para grandes empresas de mídia. Professor e palestrante.',
    'homepage_social_image_url' => $carvalho_social_image,
    'social_image_fb_url' => $carvalho_social_image,
    'author_noindex' => 1,
    'knowledge_output' => 1,
    'knowledge_type' => 'person',
    'knowledge_name' => 'João Carvalho',
    'knowledge_logo' => 0,
    'knowledge_linkedin' => 'https://www.linkedin.com/in/jovtrc/',
    'knowledge_instagram' => 'https://www.instagram.com/joao.carvalho.cc/',
    'ld_json_searchbox' => 0,
    'theme_color' => '#173f2e',
    'sitemap_logo' => 0,
    'sitemap_color_main' => '173f2e',
    'sitemap_color_accent' => '47695a',
));

global $wp_rewrite;
$wp_rewrite->set_permalink_structure('/blog/%postname%/');
$wp_rewrite->flush_rules();
