<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 echo wp_kses( $content, 'post' ); ?>