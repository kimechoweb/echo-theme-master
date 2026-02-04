<?php
/**********************************************************
 *
 * File:         Page Title Block
 * Description:  Page Title Block
 * Author:       Echo Web Solutions
 * Version:      v0.1
 * Modified:     31/07/25
 *
 **********************************************************/
defined('ABSPATH') or die('No script kiddies please!');

$defaults = array(
	'heading_size_page_title' => get_field('heading_size_page_title') ?: '',
	'subheading_size_page_title' => get_field('subheading_size_page_title') ?: '',
	'heading_text_page_title' => get_field('heading_text_page_title') ?: '',
	'subheading_text_page_title' => get_field('subheading_text_page_title') ?: '',
	'paragraph_text_page_title' => get_field('paragraph_text_page_title') ?: '',
	'background_image_page_title' => get_field('background_image_page_title') ?: '',
	'link_page_title' => get_field('link_page_title') ?: '',
	'add_overlay_page_title' => get_field('add_overlay_page_title') ?: '',
);

$args = isset($args) ? wp_parse_args($args, $defaults) : $defaults;

$heading_size = $args['heading_size_page_title'];
$subheading_size = $args['subheading_size_page_title'];

$acf_heading = $args['heading_text_page_title'];
$heading = $acf_heading ? sprintf('<%1$s class="text-block__heading">%2$s</%1$s>', $heading_size, $acf_heading) : '';

$acf_subheading = $args['subheading_text_page_title'];
$subheading = $acf_subheading ? sprintf('<%1$s class="text-block__subheading">%2$s</%1$s>', $subheading_size, $acf_subheading) : '';

$paragraph_text = $args['paragraph_text_page_title'];
$link_page_title = $args['link_page_title'];
$acf_image = $args['background_image_page_title'];
$overlay = $args['add_overlay_page_title'];

$auxOverlay = $overlay == 'yes' ? 'block--overlay' : '';

?>

<div class="page-header-block block--fullwidth block block--bg block--padded <?php echo $auxOverlay; ?>">
	<?php echo wp_get_attachment_image($acf_image, 'full', false, array('class' => 'img-fluid block__bg', 'loading' => 'eager')) ?>
	<div class="container-fluid block--fg ">
		<div class="row">
			<div class="col-12 col-xl-6">
				<div class="text-block__header">
					<?php echo $heading; ?>
					<?php if ($subheading) { ?>
						<?php echo $subheading; ?>
					<?php } ?>
					<?php if ($paragraph_text) { ?>
						<?php echo $paragraph_text; ?>
					<?php } ?>
					<?php if (have_rows('buttons_page_title')): ?>
						<div class="block-buttons">
							<?php while (have_rows('buttons_page_title')):
								the_row(); ?>
								<?php
								$link = get_sub_field('link');
								$theme = get_sub_field('theme');
								if (empty($link)) {
									break;
								}

								echo sprintf('<a class="btn btn--%1$s" href="%2$s" target="%3$s">%4$s</a>', $theme, $link['url'], $link['target'], $link['title']);

								?>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>