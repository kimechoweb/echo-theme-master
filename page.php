<?php

get_header();
?>

<main id="primary" class="site-main">

    <?php
    if (have_rows('layout')):

        while (have_rows('layout')):
            the_row();

            $layout = get_row_layout();
            $template_path = get_template_directory() . '/templates/blocks/' . $layout . '/' . $layout . '.php';

            if (file_exists($template_path)) {
                // Get all ACF sub fields as $args array
                $args = get_row(true);

                // Make $args available in the template
                include $template_path;

            }

        endwhile;
    else:
        if ( have_posts() ) {
			while ( have_posts() ) {
				get_template_part( 'template-parts/partials/header/header_single', get_post_type() );

				the_post();

				get_template_part( 'template-parts/single/single', get_post_type() );
			}
		} else {
			get_template_part( 'template-parts/single/single', 'none' );
		}
    endif;
    ?>


</main><!-- #main -->

<?php

get_footer();
