<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package test-technique
 */

?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'test-technique' ); ?></a>

	<header id="masthead" class="site-header">
        <div class="site-logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/logo.svg">
            </a>
        </div>
    <nav id="site-navigation" class="main-navigation">
        <?php
        wp_nav_menu(
         array('theme_location' => 'menu-1', 'menu_id' => 'primary-menu', 'container' => false, 'menu_class' => 'nav-menu',));
        ?>
        </nav>
    <div class="header-cta">
        <a href="#" class="btn-header">Fusce</a>
    </div>

	</header><!-- #masthead -->
