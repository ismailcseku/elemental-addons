<?php
/**
 * Top-level admin menu, About page, and admin bootstrapping.
 *
 * @package Elemental_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Elemental_Addons_Admin' ) ) {

	class Elemental_Addons_Admin {

		const MENU_SLUG = 'kodely-widgets-for-elementor';

		/**
		 * @var self|null
		 */
		private static $instance = null;

		/**
		 * @return self
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		public function __construct() {
			add_action( 'admin_menu', array( $this, 'register_menu' ), 9 );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_about_assets' ) );
		}

		public function register_menu() {
			add_menu_page(
				esc_html__( 'Kodely Widgets', 'kodely-widgets-for-elementor' ),
				esc_html__( 'Kodely Widgets', 'kodely-widgets-for-elementor' ),
				'manage_options',
				self::MENU_SLUG,
				array( $this, 'render_about_page' ),
				'dashicons-screenoptions',
				58
			);

			add_submenu_page(
				self::MENU_SLUG,
				esc_html__( 'About', 'kodely-widgets-for-elementor' ),
				esc_html__( 'About', 'kodely-widgets-for-elementor' ),
				'manage_options',
				self::MENU_SLUG,
				array( $this, 'render_about_page' )
			);
		}

		/**
		 * @param string $hook_suffix Current admin page.
		 */
		public function enqueue_about_assets( $hook_suffix ) {
			if ( empty( $_GET['page'] ) || self::MENU_SLUG !== $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return;
			}

			wp_enqueue_style(
				'elemental-addons-admin-about',
				ELEMENTAL_ADDONS_ASSETS_URI . '/css/admin-about.css',
				array(),
				ELEMENTAL_ADDONS_VERSION
			);
		}

		public function render_about_page() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You are not allowed to access this page.', 'kodely-widgets-for-elementor' ) );
			}

			$counts          = function_exists( 'elemental_addons_widgets_manager' ) ? elemental_addons_widgets_manager()->get_counts() : array( 'total' => 0, 'enabled' => 0 );
			$skin_counts     = function_exists( 'elemental_addons_skins_manager' ) ? elemental_addons_skins_manager()->get_counts() : array( 'total' => 0, 'enabled' => 0 );
			$widgets_url     = admin_url( 'admin.php?page=' . Elemental_Addons_Widgets_Manager::PAGE_SLUG );
			$skins_url       = admin_url( 'admin.php?page=' . Elemental_Addons_Skins_Manager::PAGE_SLUG );
			$converter_url   = admin_url( 'admin.php?page=' . Elemental_Addons_Converter_Page::SLUG );
			$elementor_ok    = did_action( 'elementor/loaded' );
			?>
			<div class="wrap elemental-about">
				<div class="elemental-about__hero">
					<div>
						<p class="elemental-about__eyebrow"><?php esc_html_e( 'Elementor Addon', 'kodely-widgets-for-elementor' ); ?></p>
						<h1><?php esc_html_e( 'Kodely Widgets for Elementor', 'kodely-widgets-for-elementor' ); ?></h1>
						<p class="elemental-about__lead">
							<?php esc_html_e( 'Extra Elementor widgets for teams, services, galleries, testimonials, features, and accordions. Works with any theme, including Hello Elementor.', 'kodely-widgets-for-elementor' ); ?>
						</p>
						<p class="elemental-about__meta">
							<span><?php
							echo esc_html(
								sprintf(
									/* translators: %s: plugin version number. */
									__( 'Version %s', 'kodely-widgets-for-elementor' ),
									ELEMENTAL_ADDONS_VERSION
								)
							);
							?></span>
							<span><?php
							echo esc_html(
								sprintf(
									/* translators: 1: number of enabled widgets, 2: total widgets. */
									__( '%1$d of %2$d widgets enabled', 'kodely-widgets-for-elementor' ),
									(int) $counts['enabled'],
									(int) $counts['total']
								)
							);
							?></span>
							<span><?php
							echo esc_html(
								sprintf(
									/* translators: 1: number of enabled skins, 2: total skins. */
									__( '%1$d of %2$d skins enabled', 'kodely-widgets-for-elementor' ),
									(int) $skin_counts['enabled'],
									(int) $skin_counts['total']
								)
							);
							?></span>
							<span><?php echo $elementor_ok ? esc_html__( 'Elementor: Active', 'kodely-widgets-for-elementor' ) : esc_html__( 'Elementor: Not detected', 'kodely-widgets-for-elementor' ); ?></span>
						</p>
					</div>
				</div>

				<div class="elemental-about__grid">
					<div class="elemental-about__card">
						<h2><?php esc_html_e( 'Widgets Manager', 'kodely-widgets-for-elementor' ); ?></h2>
						<p><?php esc_html_e( 'Enable or disable individual widgets. Disabled widgets are not loaded in the Elementor editor.', 'kodely-widgets-for-elementor' ); ?></p>
						<p><a class="button button-primary" href="<?php echo esc_url( $widgets_url ); ?>"><?php esc_html_e( 'Manage Widgets', 'kodely-widgets-for-elementor' ); ?></a></p>
					</div>

					<div class="elemental-about__card">
						<h2><?php esc_html_e( 'Skins Manager', 'kodely-widgets-for-elementor' ); ?></h2>
						<p><?php esc_html_e( 'Visually enable or disable design skins. Disabled skins are not registered, which keeps the Elementor editor lighter.', 'kodely-widgets-for-elementor' ); ?></p>
						<p><a class="button button-primary" href="<?php echo esc_url( $skins_url ); ?>"><?php esc_html_e( 'Manage Skins', 'kodely-widgets-for-elementor' ); ?></a></p>
					</div>

					<div class="elemental-about__card">
						<h2><?php esc_html_e( 'Layout Converter', 'kodely-widgets-for-elementor' ); ?></h2>
						<p><?php esc_html_e( 'Convert Elementor JSON layouts so unsupported widgets become placeholders and supported widgets stay intact.', 'kodely-widgets-for-elementor' ); ?></p>
						<p><a class="button" href="<?php echo esc_url( $converter_url ); ?>"><?php esc_html_e( 'Open Converter', 'kodely-widgets-for-elementor' ); ?></a></p>
					</div>

					<div class="elemental-about__card">
						<h2><?php esc_html_e( 'Base default colors', 'kodely-widgets-for-elementor' ); ?></h2>
						<p><?php esc_html_e( 'Set Theme Color 1–4 used by widget skins (--theme-color1 through --theme-color4).', 'kodely-widgets-for-elementor' ); ?></p>
						<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=' . Elemental_Addons_Base_Colors::SLUG ) ); ?>"><?php esc_html_e( 'Edit colors', 'kodely-widgets-for-elementor' ); ?></a></p>
					</div>

					<div class="elemental-about__card">
						<h2><?php esc_html_e( 'Getting Started', 'kodely-widgets-for-elementor' ); ?></h2>
						<ol>
							<li><?php esc_html_e( 'Make sure Elementor is installed and active.', 'kodely-widgets-for-elementor' ); ?></li>
							<li><?php esc_html_e( 'Edit a page with Elementor.', 'kodely-widgets-for-elementor' ); ?></li>
							<li><?php esc_html_e( 'Open the “Kodely Widgets” category in the widget panel.', 'kodely-widgets-for-elementor' ); ?></li>
						</ol>
					</div>

					<div class="elemental-about__card">
						<h2><?php esc_html_e( 'Plugin Info', 'kodely-widgets-for-elementor' ); ?></h2>
						<ul class="elemental-about__list">
							<li><strong><?php esc_html_e( 'Author:', 'kodely-widgets-for-elementor' ); ?></strong> KodeSolution</li>
							<li><strong><?php esc_html_e( 'Requires:', 'kodely-widgets-for-elementor' ); ?></strong> WordPress 6.2+, PHP 7.4+, Elementor</li>
							<li><strong><?php esc_html_e( 'License:', 'kodely-widgets-for-elementor' ); ?></strong> GPL-2.0-or-later</li>
							<li><strong><?php esc_html_e( 'Text Domain:', 'kodely-widgets-for-elementor' ); ?></strong> elemental-addons</li>
						</ul>
						<p>
							<a href="https://wordpress.org/plugins/elemental-addons/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WordPress.org page', 'kodely-widgets-for-elementor' ); ?></a>
							&nbsp;·&nbsp;
							<a href="https://kodesolution.com" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Author site', 'kodely-widgets-for-elementor' ); ?></a>
						</p>
					</div>
				</div>
			</div>
			<?php
		}
	}
}
