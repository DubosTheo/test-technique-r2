<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package test-technique
 */
get_header();
?>

	<main id="primary" class="site-main">
        <?php
        $background_hero = get_field('background_hero');
        $hero_bg_url = '';
        if (is_array($background_hero)) {
            if (!empty($background_hero['src'])) {
                $hero_bg_url = $background_hero['src'];
            } elseif (!empty($background_hero['url'])){
                $hero_bg_url = $background_hero['url'];
            }
        } elseif ( is_string( $background_hero ) ) {
            $hero_bg_url = $background_hero;
        }
        ?>
        <section class="hero-section" style="background-image: url('<?php echo esc_url($hero_bg_url); ?>');">
            <div class="hero-container">
                <h1 class="hero-title"><?php the_field('titre_hero'); ?></h1>
                <div class="hero-divider"></div>
                <div class="hero-text">
                    <?php the_field('texte_hero'); ?>
                </div>
                <?php if (get_field('label_button')) : ?>
                    <a href="#" class="btn-hero-main"><?php the_field('label_button'); ?></a>
                <?php endif; ?>
            </div>
        </section>
    <?php
    $image_robot = get_field('image_robot');
    $robot_img_url = '';

    if ( is_array($image_robot) ) {
        $robot_img_url = !empty($image_robot['src']) ? $image_robot['src'] : $image_robot['url'];
    }
    ?>
    <section class="robot-section">
        <div class="robot-container">

            <div class="robot-image-box">
                <?php if ( !empty($robot_img_url) ) : ?>
                    <img src="<?php echo esc_url($robot_img_url); ?>" alt="Robot" class="robot-img">
                <?php endif; ?>
            </div>

            <div class="robot-content-box">
                <h2 class="robot-title"><?php the_field('titre_robot'); ?></h2>

                <div class="robot-text">
                    <?php the_field('texte_robot'); ?>
                </div>
                <a href="#" class="btn-robot-main">Fusce <span class="arrow-icon">→</span></a>
            </div>

        </div>
    </section>
	</main><!-- #main -->

<?php
get_sidebar();
get_footer();