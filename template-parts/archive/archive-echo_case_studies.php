	<?php get_template_part( 'template-parts/partials/header/header-archive', 'echo_case_studies' ); ?>
<div class="container">

	<?php if ( have_posts() ) : ?>
		<div class="case-study-block row row-cols-1 row-cols-lg-3 p-4">
			<?php while ( have_posts() ) : the_post(); ?>
				<div class="col echo-case-studies__cards p-3">
					<?php get_template_part( 'template-parts/partials/card/card', 'echo_case_studies' ); ?>
				</div>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p>No case studies found.</p>
	<?php endif; ?>
</div>


