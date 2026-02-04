<?php
/**
 * The template for displaying archive pages
 *
 * @package Understrap
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main">
	<div class="content" id="content" tabindex="-1">
		<?php if ( have_posts() ) : ?>

			<?php
			$post_type = get_post_type();
			$template_part_path = locate_template( "template-parts/archive/archive-{$post_type}.php" );

			if ( $template_part_path ) {
				// Load custom template part for the post type if it exists
				get_template_part( "template-parts/archive/archive", $post_type );
			} else {
				// Default loop
				while ( have_posts() ) {
					the_post();
					get_template_part( 'templates/loops/content', get_post_format() );
				}
			}
			?>

		<?php else : ?>
			<?php get_template_part( 'templates/loops/content', 'none' ); ?>
		<?php endif; ?>

		<?php understrap_pagination(); ?>
	</div><!-- #content -->
</main><!-- #main -->

<?php get_footer(); ?>
