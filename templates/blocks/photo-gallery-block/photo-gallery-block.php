<?php
/**********************************************************
 *
 * File:         Photo Gallery Block
 * Description:  Photo Gallery Block with FS Lightbox
 * Author:       Echo Web Solutions
 * Version:      v0.4
 * Modified:     06/08/25
 *
 **********************************************************/
defined('ABSPATH') or die('No script kiddies please!');

// Setup defaults and override via $args if passed (Gutenberg compatible)
$defaults = array(
	'photo_gallery' => get_field('photo_gallery') ?: [],
);

$args = isset($args) ? wp_parse_args($args, $defaults) : $defaults;
$photo_gallery = $args['photo_gallery'];
$count = is_array($photo_gallery) ? count($photo_gallery) : 0;

// Determine wrapper class
$wrapper_class = '';
if ($count === 1) {
	$wrapper_class = 'row';
} elseif ($count === 2) {
	$wrapper_class = 'row row-cols-1 row-cols-lg-2 justify-content-center';
} elseif ($count === 3) {
	$wrapper_class = 'row row-cols-1 row-cols-md-2 row-cols-lg-3 justify-content-center';
} elseif ($count === 4) {
	$wrapper_class = 'parent';
} elseif ($count === 5 || $count === 6) {
	$wrapper_class = 'parent2';
}
?>

<?php if ($count): ?>
	<div class="photo-gallery-block block block--margin">
		<div class="container-fluid">
			<div class="<?php echo esc_attr($wrapper_class); ?>">
				<?php foreach ($photo_gallery as $index => $image_id): ?>
					<?php
					$image_url = wp_get_attachment_image_url($image_id, 'full');
					$class_name = ($count >= 4) ? 'div' . ($index + 1) : '';
					?>
					<div class="<?php echo ($count >= 4) ? 'photo ' . esc_attr($class_name) : 'photo col'; ?>">
						<a href="<?php echo esc_url($image_url); ?>" data-fslightbox="gallery">
							<?php
							echo wp_get_attachment_image($image_id, 'medium', false, [
								'loading' => 'lazy',
								'class'   => esc_attr($class_name),
							]);
							?>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
<?php endif; ?>
