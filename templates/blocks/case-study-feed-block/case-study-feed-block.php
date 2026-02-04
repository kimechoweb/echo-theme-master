<?php
/**********************************************************
 *
 * File:         Case Study Block
 * Description:  Case Study Block
 * Author:       Echo Web Solutions
 * Version:      v0.1
 * Modified:     06/08/25
 *
 **********************************************************/
defined('ABSPATH') or die('No script kiddies please!');

$defaults = array(
	'heading_size_page_title' => get_field('heading_size_page_title') ?: '',
	'subheading_size_page_title' => get_field('subheading_size_page_title') ?: '',
	'heading_text_page_title' => get_field('heading_text_page_title') ?: '',
	'subheading_text_page_title' => get_field('subheading_text_page_title') ?: '',
	'link_page_title' => get_field('link_page_title') ?: '',
	'background_color' => get_field('background_color') ?: '',
);

$args = isset($args) ? wp_parse_args($args, $defaults) : $defaults;

$heading_size = $args['heading_size_page_title'];
$subheading_size = $args['subheading_size_page_title'];
$background_color = $args['background_color' ];


$acf_heading = $args['heading_text_page_title'];
$heading = $acf_heading ? sprintf('<%1$s class="text-block__heading">%2$s</%1$s>', $heading_size, $acf_heading) : '';

$acf_subheading = $args['subheading_text_page_title'];
$subheading = $acf_subheading ? sprintf('<%1$s class="text-block__subheading">%2$s</%1$s>', $subheading_size, $acf_subheading) : '';
$link_page_title = $args['link_page_title'];

$text_color_style = '';

if ($background_color === 'primary') {
	$text_color_style = 'text-light';
	$arrow_color = "text-light";
} elseif ($background_color === 'secondary') {
	$text_color_style = 'text-light'; 
	$arrow_color = "text-light";
}


$options = json_encode(array(
	'lazy'          => true,
	'loop'          => true,
	'spaceBetween'  => 30,
	// 'autoplay'      => array(
	// 	'delay'                => 7000,
	// 	'disableOnInteraction' => false,
	// ),
	'breakpoints'   => array(
		768 => array(
			'slidesPerView' => 2,
			'spaceBetween'  => 20,
		),
		992 => array(
			'slidesPerView' => 3,
			'spaceBetween'  => 30,
		)
	),
	'pagination'    => array(
		'el'        => '.swiper-pagination',
		'clickable' => true,
	),
	'navigation'    => array(
		'nextEl' => '.swiper-button-next',
		'prevEl' => '.swiper-button-prev',
	),
));
?>

<div class="case-study-block block--fullwidth block bg-<?php echo $background_color; ?> block--padded">

	<div class="container-fluid block--fg ">
		<div class="row">
			<div class="col-12 col-xl-6 m-auto">
				<div class="text-block__header text-center <?php echo $text_color_style?>">
					<?php echo $heading; ?>
					<?php if ($subheading) { ?>
						<?php echo $subheading; ?>
					<?php } ?>
				</div>
				</div>
				<div class="col-12 col-xl-10 mx-auto">
					<div class="swiper auto-init main--slider px-4 case-study__carousel" data-options='<?php echo $options ?>'>
						<div class="swiper-wrapper mb-4">
							<?php
							// Set up pagination arguments
							$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

							// Custom WP_Query to fetch blog posts with pagination
							$blog_query = new WP_Query( array(
								'post_type'      => 'echo_case_studies',  // Custom post type
								'posts_per_page' => -99,      // Number of posts per page
								'orderby'        => 'date',  // Order by date
								'order'          => 'DESC',   // Order descending
								'paged'          => $paged,  // Pagination variable
							) );
							?>
							<?php if ( $blog_query->have_posts() ) : ?>
								<?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); 
								$taxonomy = 'case_study_category';
								$primary_term = null;
								
								// Check if Yoast SEO's primary category functionality is available
								if ( class_exists( 'WPSEO_Primary_Term' ) ) {
									$wpseo_primary_term = new WPSEO_Primary_Term( $taxonomy, get_the_ID() );
									$primary_term_id = $wpseo_primary_term->get_primary_term();
								
									if ( is_numeric( $primary_term_id ) ) {
										$primary_term = get_term( $primary_term_id );
									}
								}
								
								// Fallback: use the first term if no primary term is set
								if ( ! $primary_term ) {
									$terms = get_the_terms( get_the_ID(), $taxonomy );
									if ( $terms && ! is_wp_error( $terms ) ) {
										$primary_term = $terms[0];
									}
								}
								
								// Output the primary term
								if ( $primary_term && ! is_wp_error( $primary_term ) ) {
									$term_link = get_term_link( $primary_term );
									$term_name = esc_html( $primary_term->name );
								}
								
								?>
				
							<div class="swiper-slide case-study__card bg-white rounded-4 overflow-hidden">
								<a href="<?php the_permalink(); ?>" class="card__link text-decoration-none">
									<div class="cards--inner position-relative">
										<?php
										if ( has_post_thumbnail() ) {
											$thumbnail_url = get_the_post_thumbnail_url();
										} else {
											$thumbnail_url = wp_get_attachment_image_src(237, 'full')[0];
										}
										?>
										<img width="2560" height="1708" src="<?php echo esc_url( $thumbnail_url ); ?>" class="card--img" alt="" loading="lazy" decoding="async">
										<?php if ( isset($term_name) ) : ?>
												<div class="cs__category position-absolute top-0 bg-primary end-0 py-2 px-3 text-light"><?php echo $term_name; ?></div>
											<?php endif; ?>
										<div class="card--info p-4 text-light">
											
											<h4 class="card--title">
												<?php echo the_title(); ?>
											</h4>
											<div class="cs__excerpt">
												<?php the_excerpt(); ?>
											</div>
										</div>
									</div>
								</a>

							</div>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
							<?php else : ?>
								<p><?php esc_html_e( 'No Courses found.' ); ?></p>
							<?php endif; ?>

							

						</div>
						<!-- Pagination dots -->
						<div class="swiper-pagination position-relative py-4"></div>

						<!-- Navigation arrows -->
						<div class="swiper-button-prev <?php echo $arrow_color;?>"></div>
						<div class="swiper-button-next <?php echo $arrow_color;?>"></div>
					</div>
				</div>
				<div class="col-12 col-xl-6 m-auto text-center ">
					<?php if (have_rows('buttons_page_title')): ?>
						<div class="block-buttons">
							<?php while (have_rows('buttons_page_title')): the_row(); ?>
								<?php
								$link = get_sub_field('link');
								$theme = get_sub_field('theme');
								if (empty($link)) {
									break;
								}

								echo sprintf(
									'<a class="btn btn--%1$s %5$s" href="%2$s" target="%3$s">%4$s</a>',
									$theme,
									esc_url($link['url']),
									esc_attr($link['target']),
									esc_html($link['title']),
									esc_attr($text_color_style)
								);
								?>
							<?php endwhile; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>