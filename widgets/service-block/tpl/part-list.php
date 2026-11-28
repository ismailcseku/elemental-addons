<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 if ( $settings['show_features_list'] == 'yes' ) { ?>
		<?php echo wp_kses( $service_list, 'post' ); ?>
<?php } ?>