<?php
/**********************************************************
 *
 * File:         USP Block
 * Description:  USP block
 * Author:       Echo Web Solutions
 * Version:      v0.1
 * Modified:     23/05/2025
 *
 **********************************************************/
defined('ABSPATH') or die('No script kiddies please!');

$defaults = array(
	'layout' => get_field('layout')
);

$args = isset($args) ? wp_parse_args($args, $defaults) : $defaults;

$layout = $args['layout'];

$auxCarousel = "usp-carousel__carousel";

if ($layout == 'grid') {
	$auxCarousel = "row gy-5";
}
?>

<?php if (have_rows('usp', 'options')): ?>
	<div class="usp-block block block--fullwidth block--margin">
		<div class="container-fluid">
			<div class="row jsutify-content-center">
				<div class="col-12">
					<div class="usp-carousel carousel">
						<div class="<?php echo $auxCarousel; ?>">
							<?php while (have_rows('usp', 'options')):
								the_row();
								$icon = get_sub_field('icon');
								$title = get_sub_field('title');
								?>
								<div class="col-12 col-sm-6 col-lg-4 usp__item carousel__item text-center">
									<?php echo wp_get_attachment_image($icon, 'full', false, array('class' => 'usp__img img-fluid', 'loading' => 'lazy')) ?>
									<div class="usp__content">
										<p class="usp__title"><?php echo $title ?></p>
									</div>
								</div>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>