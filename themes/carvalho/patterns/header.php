<?php
/**
 * Title: Header
 * Slug: carvalho/header
 * Categories: carvalho
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package Carvalho
 */

$carvalho_menu = array(
    __('About', 'carvalho') => carvalho_url('/'),
    __('Talks', 'carvalho') => carvalho_url('/#palestras'),
    __('Blog', 'carvalho')  => carvalho_url('/blog/'),
    __('Links', 'carvalho') => carvalho_url('/links/'),
);
$carvalho_language = carvalho_language_switch();
if ($carvalho_language) {
    $carvalho_menu[$carvalho_language['name']] = $carvalho_language['url'];
}
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","justifyContent":"left"}} -->
<?php foreach ($carvalho_menu as $carvalho_label => $carvalho_url) : ?>
<!-- wp:navigation-link {"label":"<?php echo esc_attr($carvalho_label); ?>","url":"<?php echo esc_url($carvalho_url); ?>","kind":"custom"} /-->
<?php endforeach; ?>
<!-- /wp:navigation --></div>
<!-- /wp:group -->
