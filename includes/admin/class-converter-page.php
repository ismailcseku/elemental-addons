<?php
/**
 * Admin UI: Elementor JSON layout converter.
 *
 * @package Elemental_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Elemental_Addons_Converter_Page' ) ) {

	class Elemental_Addons_Converter_Page {

		const SLUG = 'elemental-addons-converter';

		public static function init() {
			add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
			add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
			add_action( 'admin_post_elemental_addons_convert_layout', array( __CLASS__, 'handle_convert' ) );
		}

		/**
		 * @param string $hook_suffix Current admin screen.
		 */
		public static function enqueue_assets( $hook_suffix ) {
			if ( false === strpos( (string) $hook_suffix, self::SLUG ) ) {
				return;
			}

			wp_enqueue_script(
				'elemental-addons-converter',
				ELEMENTAL_ADDONS_ASSETS_URI . '/js/admin-converter.js',
				array(),
				ELEMENTAL_ADDONS_VERSION,
				true
			);
		}

		public static function register_menu() {
			add_submenu_page(
				Elemental_Addons_Admin::MENU_SLUG,
				__( 'Layout Converter', 'elemental-addons-for-elementor' ),
				__( 'Layout Converter', 'elemental-addons-for-elementor' ),
				'manage_options',
				self::SLUG,
				array( __CLASS__, 'render_page' )
			);
		}

		public static function render_page() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$result   = get_transient( 'elemental_addons_convert_result_' . get_current_user_id() );
			$download = '';
			$report   = null;
			$template = 0;

			if ( is_array( $result ) ) {
				delete_transient( 'elemental_addons_convert_result_' . get_current_user_id() );
				$download = isset( $result['json'] ) ? $result['json'] : '';
				$report   = isset( $result['report'] ) ? $result['report'] : null;
				$template = isset( $result['template_id'] ) ? (int) $result['template_id'] : 0;
			}

			$supported = Elemental_Addons_Layout_Converter::supported_widget_types();
			$tm_types  = array_values( array_filter( $supported, function ( $t ) {
				return 0 === strpos( $t, 'tm-ele-' );
			} ) );
			sort( $tm_types );
			?>
			<div class="wrap">
				<h1><?php echo esc_html__( 'Elemental Layout Converter', 'elemental-addons-for-elementor' ); ?></h1>
				<p><?php echo esc_html__( 'Paste or upload exported Elementor JSON. Widgets this plugin does not include are converted so the layout can be imported with Hello Elementor and Elemental Addons.', 'elemental-addons-for-elementor' ); ?></p>

				<div class="card" style="max-width:960px;padding:16px 20px;margin-top:16px;">
					<h2 style="margin-top:0;"><?php echo esc_html__( 'How to use', 'elemental-addons-for-elementor' ); ?></h2>
					<ol>
						<li><?php echo esc_html__( 'In Elementor, save the section or page as a template, then Templates → Saved Templates → Export (JSON).', 'elemental-addons-for-elementor' ); ?></li>
						<li><?php echo esc_html__( 'Upload that JSON here (or paste it). Choose what to do with widgets not included in Elemental Addons.', 'elemental-addons-for-elementor' ); ?></li>
						<li><?php echo esc_html__( 'Download the converted JSON and import it via Elementor → Templates → Import, or save it directly as a library template.', 'elemental-addons-for-elementor' ); ?></li>
						<li><?php echo esc_html__( 'Shortcut: for a single widget/section that only uses supported widgets (same tm-ele-* IDs), Elementor Ctrl+C / Ctrl+V between sites should work after a hard refresh.', 'elemental-addons-for-elementor' ); ?></li>
					</ol>
					<p><strong><?php echo esc_html__( 'Supported Elemental widgets right now:', 'elemental-addons-for-elementor' ); ?></strong> <?php echo esc_html( implode( ', ', $tm_types ) ); ?></p>
				</div>

				<?php if ( is_array( $report ) ) : ?>
					<div class="notice notice-success" style="max-width:960px;">
						<p><strong><?php echo esc_html__( 'Conversion complete.', 'elemental-addons-for-elementor' ); ?></strong></p>
						<ul>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of containers kept. */
									__( 'Containers/sections kept: %d', 'elemental-addons-for-elementor' ),
									(int) $report['containers']
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of widget types kept. */
									__( 'Widgets kept: %d types', 'elemental-addons-for-elementor' ),
									count( $report['kept'] )
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of mapped IDs. */
									__( 'Mapped IDs: %d', 'elemental-addons-for-elementor' ),
									count( $report['mapped'] )
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of items replaced with HTML. */
									__( 'Replaced with HTML: %d', 'elemental-addons-for-elementor' ),
									count( $report['replaced'] )
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of items removed. */
									__( 'Removed: %d', 'elemental-addons-for-elementor' ),
									count( $report['removed'] )
								)
							);
							?></li>
						</ul>
						<?php if ( ! empty( $report['replaced'] ) ) : ?>
							<p><code><?php echo esc_html( implode( ', ', array_unique( $report['replaced'] ) ) ); ?></code></p>
						<?php endif; ?>
						<?php if ( $template ) : ?>
							<p>
								<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post.php?post=' . $template . '&action=elementor' ) ); ?>">
									<?php echo esc_html__( 'Open converted template in Elementor', 'elemental-addons-for-elementor' ); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="max-width:960px;margin-top:20px;">
					<input type="hidden" name="action" value="elemental_addons_convert_layout" />
					<?php wp_nonce_field( 'elemental_addons_convert_layout' ); ?>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="elemental_json_file"><?php echo esc_html__( 'Upload JSON', 'elemental-addons-for-elementor' ); ?></label></th>
							<td><input type="file" name="elemental_json_file" id="elemental_json_file" accept=".json,application/json" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="elemental_json"><?php echo esc_html__( 'Or paste JSON', 'elemental-addons-for-elementor' ); ?></label></th>
							<td><textarea name="elemental_json" id="elemental_json" rows="14" class="large-text code" placeholder="{ &quot;content&quot;: [ ... ] }"></textarea></td>
						</tr>
						<tr>
							<th scope="row"><?php echo esc_html__( 'Unsupported widgets', 'elemental-addons-for-elementor' ); ?></th>
							<td>
								<label><input type="radio" name="unsupported_mode" value="html" checked /> <?php echo esc_html__( 'Replace with HTML placeholder (recommended)', 'elemental-addons-for-elementor' ); ?></label><br />
								<label><input type="radio" name="unsupported_mode" value="remove" /> <?php echo esc_html__( 'Remove them', 'elemental-addons-for-elementor' ); ?></label><br />
								<label><input type="radio" name="unsupported_mode" value="keep" /> <?php echo esc_html__( 'Keep as-is (import may show missing widgets)', 'elemental-addons-for-elementor' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="template_title"><?php echo esc_html__( 'Template title', 'elemental-addons-for-elementor' ); ?></label></th>
							<td><input type="text" class="regular-text" name="template_title" id="template_title" value="Converted Layout" /></td>
						</tr>
						<tr>
							<th scope="row"><?php echo esc_html__( 'After convert', 'elemental-addons-for-elementor' ); ?></th>
							<td>
								<label><input type="checkbox" name="save_template" value="1" checked /> <?php echo esc_html__( 'Save as Elementor library template', 'elemental-addons-for-elementor' ); ?></label>
							</td>
						</tr>
					</table>

					<?php submit_button( __( 'Convert layout', 'elemental-addons-for-elementor' ) ); ?>
				</form>

				<?php if ( $download ) : ?>
					<h2><?php echo esc_html__( 'Converted JSON', 'elemental-addons-for-elementor' ); ?></h2>
					<p>
						<button type="button" class="button" id="elemental-download-json"><?php echo esc_html__( 'Download JSON', 'elemental-addons-for-elementor' ); ?></button>
					</p>
					<textarea id="elemental-converted-json" rows="16" class="large-text code" readonly><?php echo esc_textarea( $download ); ?></textarea>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Sanitize layout JSON before it is decoded or stored.
		 *
		 * @param mixed $raw Raw JSON.
		 * @return string
		 */
		public static function sanitize_layout_json( $raw ) {
			$raw = is_string( $raw ) ? wp_check_invalid_utf8( $raw, true ) : '';
			$decoded = json_decode( $raw, true );
			if ( ! is_array( $decoded ) ) {
				return wp_kses_post( $raw );
			}

			array_walk_recursive(
				$decoded,
				static function ( &$value ) {
					if ( is_string( $value ) ) {
						$value = wp_kses_post( $value );
					}
				}
			);

			$encoded = wp_json_encode( $decoded );
			return is_string( $encoded ) ? $encoded : '';
		}

		public static function handle_convert() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'Forbidden', 'elemental-addons-for-elementor' ) );
			}
			check_admin_referer( 'elemental_addons_convert_layout' );

			$raw = '';
			if ( ! empty( $_FILES['elemental_json_file']['tmp_name'] ) ) {
				$tmp = sanitize_text_field( wp_unslash( $_FILES['elemental_json_file']['tmp_name'] ) );
				$size = isset( $_FILES['elemental_json_file']['size'] ) ? absint( $_FILES['elemental_json_file']['size'] ) : 0;
				if ( is_uploaded_file( $tmp ) && $size > 0 && $size <= 5 * MB_IN_BYTES ) {
					// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
					$raw = self::sanitize_layout_json( (string) file_get_contents( $tmp ) );
				}
			}
			if ( '' === $raw && isset( $_POST['elemental_json'] ) && is_string( $_POST['elemental_json'] ) ) {
				$raw = filter_var(
					wp_unslash( $_POST['elemental_json'] ),
					FILTER_CALLBACK,
					array(
						'options' => array( __CLASS__, 'sanitize_layout_json' ),
					)
				);
				if ( ! is_string( $raw ) ) {
					$raw = '';
				}
			}
			$raw = trim( $raw );

			$document = Elemental_Addons_Layout_Converter::decode( $raw );
			if ( is_wp_error( $document ) ) {
				wp_die( esc_html( $document->get_error_message() ) );
			}

			$mode = isset( $_POST['unsupported_mode'] ) ? sanitize_key( wp_unslash( $_POST['unsupported_mode'] ) ) : 'html';
			if ( ! in_array( $mode, array( 'html', 'remove', 'keep' ), true ) ) {
				$mode = 'html';
			}

			$title = isset( $_POST['template_title'] ) ? sanitize_text_field( wp_unslash( $_POST['template_title'] ) ) : 'Converted Layout';
			$document['title'] = $title;

			$result   = Elemental_Addons_Layout_Converter::convert( $document, $mode );
			$json     = wp_json_encode( $result['document'] );
			$template = 0;

			if ( ! empty( $_POST['save_template'] ) ) {
				$saved = Elemental_Addons_Layout_Converter::save_as_template( $result['document'], $title );
				if ( ! is_wp_error( $saved ) ) {
					$template = $saved;
				}
			}

			set_transient(
				'elemental_addons_convert_result_' . get_current_user_id(),
				array(
					'json'        => $json,
					'report'      => $result['report'],
					'template_id' => $template,
				),
				10 * MINUTE_IN_SECONDS
			);

			wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG ) );
			exit;
		}
	}
}
