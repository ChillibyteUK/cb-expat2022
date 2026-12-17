<?php
/**
 * Image helpers.
 *
 * @package expat2022
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render a responsive <img> tag for an attachment.
 *
 * Wraps wp_get_attachment_image() so templates emit srcset, sizes, width,
 * height and alt text rather than a bare src. Without srcset a phone
 * downloads exactly the same file as a desktop.
 *
 * @param mixed  $image ACF image value (ID, array or URL), or an attachment ID.
 * @param string $size  Registered image size to use as the default src.
 * @param string $class Value for the class attribute.
 * @param string $sizes Optional sizes attribute describing the layout slot the
 *                      image occupies. Without it WordPress assumes the image
 *                      fills the viewport, which makes the browser pick a
 *                      larger file than a narrow column needs.
 * @param array  $attrs Optional extra attributes, e.g. style.
 * @return string Image markup, or an empty string when there is no image.
 */
function cb_img( $image, $size = 'large', $class = '', $sizes = '', $attrs = array() ) {

    $id = 0;

    if ( is_array( $image ) && isset( $image['ID'] ) ) {
        $id = (int) $image['ID'];
    } elseif ( is_numeric( $image ) ) {
        $id = (int) $image;
    } elseif ( is_string( $image ) && '' !== $image ) {
        $id = attachment_url_to_postid( $image );
    }

    if ( ! $id ) {
        return '';
    }

    $attr = is_array( $attrs ) ? $attrs : array();

    if ( '' !== $class ) {
        $attr['class'] = $class;
    }

    if ( '' !== $sizes ) {
        $attr['sizes'] = $sizes;
    }

    return wp_get_attachment_image( $id, $size, false, $attr );
}
