<?php
/**
 * Template part for displaying a single Case Study card
 *
 * Variables:
 * - $args['term_name'] (string): The name of the primary term
 * - $args['term_link'] (string): The link to the primary term
 */

$term_name = $args['term_name'] ?? '';
$term_link = $args['term_link'] ?? '';

if ( has_post_thumbnail() ) {
    $thumbnail_url = get_the_post_thumbnail_url();
} else {
    $thumbnail_url = wp_get_attachment_image_src(237, 'full')[0]; // fallback image ID
}
?>

<div class="swiper-slide case-study__card bg-white rounded-4 overflow-hidden">
    <a href="<?php the_permalink(); ?>" class="card__link text-decoration-none">
        <div class="cards--inner position-relative">
            <img width="2560" height="1708" src="<?php echo esc_url( $thumbnail_url ); ?>" class="card--img" alt="" loading="lazy" decoding="async">
            
            <?php if ( $term_name ) : ?>
                <div class="cs__category position-absolute top-0 bg-primary end-0 py-2 px-3 text-light">
                    <?php echo esc_html( $term_name ); ?>
                </div>
            <?php endif; ?>

            <div class="card--info p-4 text-light">
                <h4 class="card--title"><?php the_title(); ?></h4>
                <div class="cs__excerpt"><?php the_excerpt(); ?></div>
            </div>
        </div>
    </a>
</div>
