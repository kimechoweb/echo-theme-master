<?php
/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

use Automattic\WooCommerce\Enums\ProductType;

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters(
	'woocommerce_single_product_image_gallery_classes',
	array(
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . ( $post_thumbnail_id ? 'with-images' : 'without-images' ),
		'woocommerce-product-gallery--columns-' . absint( $columns ),
		'images',
	)
);
?>


<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">

    <?php
    // Get gallery image IDs
    $gallery_image_ids = $product->get_gallery_image_ids();
    $image_id = (int) $product->get_image_id();
    $all_image_ids = $image_id ? array_merge( [$image_id], $gallery_image_ids ) : $gallery_image_ids;

    ?>

    <?php if ( $all_image_ids ) : ?>
    <div class="echo-wc-product-image-gallery">
        <?php foreach ( $all_image_ids as $image_id ) : ?>
        <div class="image-wrap">
            <a href="<?php echo wp_get_attachment_url( $image_id ); ?>" class="glightbox">
                <?php
                    echo wp_get_attachment_image( $image_id, '', false, [
                        'loading'  => 'eager',
                        'class'    => 'echo-object-fit-cover'
                    ]);
                ?>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="echo-wc-product-image-gallery-thumbnails">
        <?php foreach ( $all_image_ids as $image_id ) : ?>
        <div class="image-wrap">
            <?php
                echo wp_get_attachment_image( $image_id, '', false, [
                    'loading'  => 'eager',
                    'class'    => 'echo-object-fit-cover'
                ]);
            ?>
        </div>
        <?php endforeach; ?>
    </div>

    <script>
        var slider = tns({
            "container": ".echo-wc-product-image-gallery",
            "items": 1,
            "controls": false,
            "swipeAngle": false,
            "speed": 400,
            "autoplay": true,
            "navContainer": ".echo-wc-product-image-gallery-thumbnails",
            "navAsThumbnails": true,
        });

        jQuery(function($) {
            GLightbox({selector: '.glightbox'});
        });
    </script>
    <style>
        .woocommerce-product-gallery .tns-nav {
            display: none;
        }

        .woocommerce-product-gallery button[data-action=start],
        .woocommerce-product-gallery button[data-action=stop] {
            display: none;
        }

        .echo-wc-product-image-gallery .image-wrap {
            position: relative;
            padding-top: 10%;
        }

        .woocommerce-product-gallery .echo-object-fit-cover {
            position: absolute;
            top: 0;
            left: 0;
            width: 100% !important;
            height: 100% !important;
            box-sizing: border-box;
            -o-object-fit: cover;
            object-fit: cover;
            -o-object-position: center;
            object-position: center;
        }

        .echo-wc-product-image-gallery-thumbnails {
            display: flex;
            gap: 13px;
            margin-top: 10px;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .echo-wc-product-image-gallery-thumbnails .image-wrap {
            flex: 0 0 calc(25% - 13px);
            position: relative;
            padding-top: 15%;
            cursor: pointer;
        }
    </style>
    <?php endif; ?>

</div>