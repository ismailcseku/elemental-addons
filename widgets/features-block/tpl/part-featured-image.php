<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$image_id = ( is_array( $featured_image ) && ! empty( $featured_image['id'] ) ) ? (int) $featured_image['id'] : 0;
$size     = isset( $featured_image_size ) ? $featured_image_size : 'full';
$image    = $image_id ? wp_get_attachment_image_src( $image_id, $size ) : false;
if ( empty( $image[0] ) ) {
	return;
}
$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
?>
<img src="<?php echo esc_url( $image[0] ); ?>" width="<?php echo esc_attr( $image[1] ); ?>" height="<?php echo esc_attr( $image[2] ); ?>" alt="<?php echo esc_html( $image_alt ); ?>">
