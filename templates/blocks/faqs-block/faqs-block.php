<?php
/**********************************************************
 *
 * File:         FAQs Block
 * Description:  FAQs Block
 * Author:       Echo Web Solutions
 * Version:      v0.1
 * Modified:     13/05/25
 *
 **********************************************************/
defined('ABSPATH') or die('No script kiddies please!');

$defaults = array(
	'heading_size_faq' => get_field('heading_size_faq') ?: '',
	'subheading_size_faq' => get_field('subheading_size_faq') ?: '',
	'heading_text_faq' => get_field('heading_text_faq') ?: '',
	'subheading_text_faq' => get_field('subheading_text_faq') ?: '',
	'paragraph_text_faq' => get_field('paragraph_text_faq') ?: '',
	'link_all_faqs' => get_field('link_all_faqs') ?: '',
	'questions' => get_field('questions') ?: [],
);

$args = isset($args) ? wp_parse_args($args, $defaults) : $defaults;

$heading_size = $args['heading_size_faq'];
$subheading_size = $args['subheading_size_faq'];

$acf_heading = $args['heading_text_faq'];
$heading = $acf_heading ? sprintf('<%1$s class="text-block__heading">%2$s</%1$s>', $heading_size, $acf_heading) : '';

$acf_subheading = $args['subheading_text_faq'];
$subheading = $acf_subheading ? sprintf('<%1$s class="text-block__subheading">%2$s</%1$s>', $subheading_size, $acf_subheading) : '';

$paragraph_text_faq = $args['paragraph_text_faq'];

$link = $args['link_all_faqs'];

?>

<?php if (have_rows('questions')): ?>
	<div class="accordion-block block block--margin">
		<div class="container-fluid">
			<div class="row justify-content-center">
				<div class="col-12">
					<?php if ($heading) { ?>
						<div class="text-block__header">
							<?php echo $heading; ?>
							<?php if ($subheading) { ?>
								<?php echo $subheading; ?>
							<?php } ?>
							<?php if ($paragraph_text_faq) { ?>
								<?php echo $paragraph_text_faq; ?>
							<?php } ?>
						</div>
					<?php } ?>

					<div class="accordion-items">
						<?php while (have_rows('questions')):
							the_row();
							$i = 0; ?>
							<details id="accordion-item-id-<?php echo $i ?>" class="accordion-items__item">
								<summary class="accordion accordion-items__item__question">
									<span><?php echo get_sub_field('q'); ?></span>
								</summary>
								<div class="accordion__answer">
									<?php echo wpautop(get_sub_field('a')); ?>
								</div>
							</details>
							<?php $i++; endwhile;
						?>
					</div>

					<?php if ($link) { ?>
						<div class="block--margin-md">
							<a href="<?php echo $link['url'] ?>" target="<?php echo $link['target'] ?>"
								class="btn btn--transparent btn-arrow-right">
								<?php echo $link['title'] ?>
							</a>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>


		<script type="application/ld+json">
			{
				"@context": "https://schema.org",
				"@type": "FAQPage",
				"mainEntity": [
					<?php $i = 0;
					while (have_rows('questions')):
						the_row();
						$i++; ?>
								{
									"@type": "Question",
									"name": "<?php echo esc_attr(get_sub_field('q')); ?>",
									"acceptedAnswer": {
										"@type": "Answer",
										"text": "<?php echo esc_attr(wp_strip_all_tags(get_sub_field('a'))); ?>"
									}
								}<?php if ($i < count($args['questions']))
									echo ','; ?>
					<?php endwhile; ?>
				]
			}
		</script>

	</div>
<?php endif; ?>