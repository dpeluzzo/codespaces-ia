<?php
/**
 * Plugin Name: Hola Copilot
 * Plugin URI: https://example.com/hola-copilot
 * Description: Un plugin que saluda personalizadamente usando un nombre configurable.
 * Version: 1.0.0
 * Author: GitHub Copilot
 * Author URI: https://github.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hola-copilot
 * Domain Path: /languages
 *
 * @package Hola_Copilot
 */

// Prevent direct access to this file
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main class for Hola Copilot plugin
 *
 * @class Hola_Copilot
 */
class Hola_Copilot {

	/**
	 * Plugin version
	 *
	 * @var string
	 */
	const VERSION = '1.0.0';

	/**
	 * Option name for storing the greeting name
	 *
	 * @var string
	 */
	const OPTION_NAME = 'hola_copilot_name';

	/**
	 * Initialize the plugin
	 */
	public static function init() {
		// Register shortcode
		add_shortcode( 'hola_copilot', array( __CLASS__, 'render_greeting_shortcode' ) );

		// Admin menu
		add_action( 'admin_menu', array( __CLASS__, 'add_admin_menu' ) );

		// Load text domain for translations
		add_action( 'plugins_loaded', array( __CLASS__, 'load_text_domain' ) );

		// Register settings
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );

		// Handle form submission
		add_action( 'admin_init', array( __CLASS__, 'handle_form_submission' ) );

		// Enqueue frontend styles
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_frontend_styles' ) );

		// Enqueue admin styles
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_styles' ) );
	}

	/**
	 * Enqueue frontend styles
	 */
	public static function enqueue_frontend_styles() {
		wp_add_inline_style(
			'wp-admin',
			self::get_frontend_styles()
		);
	}

	/**
	 * Enqueue admin styles
	 */
	public static function enqueue_admin_styles() {
		wp_add_inline_style(
			'wp-admin',
			self::get_admin_styles()
		);
	}

	/**
	 * Get frontend CSS styles
	 *
	 * @return string CSS styles
	 */
	private static function get_frontend_styles() {
		return '
		.hola-copilot-greeting {
			display: flex;
			justify-content: center;
			align-items: center;
			padding: 40px 20px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%);
			background-size: 400% 400%;
			animation: hola-copilot-gradient 15s ease infinite;
			border-radius: 15px;
			margin: 20px 0;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
			font-size: 28px;
			font-weight: bold;
			color: white;
			text-align: center;
			text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
			font-family: "Arial", sans-serif;
			letter-spacing: 1px;
		}

		@keyframes hola-copilot-gradient {
			0% { background-position: 0% 50%; }
			50% { background-position: 100% 50%; }
			100% { background-position: 0% 50%; }
		}

		@media (max-width: 768px) {
			.hola-copilot-greeting {
				padding: 30px 15px;
				font-size: 20px;
			}
		}
		';
	}

	/**
	 * Get admin CSS styles
	 *
	 * @return string CSS styles
	 */
	private static function get_admin_styles() {
		return '
		.hola-copilot-admin-header {
			text-align: center;
			padding: 30px 20px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
			border-radius: 10px;
			margin-bottom: 30px;
			color: white;
			box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
		}

		.hola-copilot-admin-header h1 {
			color: white;
			font-size: 32px;
			margin: 10px 0;
			text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
		}

		.hola-copilot-thanks-section {
			background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
			border-left: 5px solid #ff6b6b;
			padding: 20px;
			margin: 25px 0;
			border-radius: 8px;
			font-size: 16px;
			line-height: 1.6;
		}

		.hola-copilot-thanks-section h3 {
			color: #c92a2a;
			margin-top: 0;
			font-size: 22px;
		}

		.hola-copilot-shortcode-box {
			background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
			border-left: 5px solid #00d2d3;
			padding: 25px;
			margin: 25px 0;
			border-radius: 8px;
			text-align: center;
		}

		.hola-copilot-shortcode-box h3 {
			color: #0c5460;
			margin-top: 0;
			font-size: 22px;
		}

		.hola-copilot-shortcode-code {
			background: white;
			padding: 15px;
			border-radius: 5px;
			font-family: "Courier New", monospace;
			font-size: 18px;
			color: #333;
			border: 2px solid #00d2d3;
			display: inline-block;
			margin: 10px 0;
			font-weight: bold;
		}

		.hola-copilot-form-section {
			background: white;
			padding: 25px;
			border-radius: 8px;
			box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
			margin-bottom: 25px;
		}

		.hola-copilot-form-section .form-table th {
			font-size: 16px;
			color: #333;
		}

		.hola-copilot-form-section input[type="text"] {
			min-width: 300px;
			padding: 10px;
			font-size: 16px;
			border: 2px solid #667eea;
			border-radius: 5px;
		}

		.hola-copilot-form-section input[type="text"]:focus {
			outline: none;
			border-color: #764ba2;
			box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.1);
		}

		#submit.button.button-primary {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border: none;
			padding: 12px 30px;
			font-size: 16px;
			font-weight: bold;
			border-radius: 5px;
			cursor: pointer;
			transition: all 0.3s ease;
		}

		#submit.button.button-primary:hover {
			background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
			transform: translateY(-2px);
			box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
		}
		';
	}

	/**
	 * Load plugin text domain for translations
	 */
	public static function load_text_domain() {
		load_plugin_textdomain(
			'hola-copilot',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	/**
	 * Add admin menu
	 */
	public static function add_admin_menu() {
		add_options_page(
			esc_html__( 'Hola Copilot Settings', 'hola-copilot' ),
			esc_html__( 'Hola Copilot', 'hola-copilot' ),
			'manage_options',
			'hola-copilot-settings',
			array( __CLASS__, 'render_admin_page' )
		);
	}

	/**
	 * Register settings
	 */
	public static function register_settings() {
		register_setting(
			'hola-copilot-settings',
			self::OPTION_NAME,
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'show_in_rest'      => true,
			)
		);
	}

	/**
	 * Handle form submission from admin page
	 */
	public static function handle_form_submission() {
		// Check if we're on the settings page and the form was submitted
		if (
			! isset( $_POST['hola_copilot_nonce'] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hola_copilot_nonce'] ) ), 'hola_copilot_save' )
		) {
			return;
		}

		// Check user permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Get and sanitize the name input
		$name = isset( $_POST['hola_copilot_name'] ) ? sanitize_text_field( wp_unslash( $_POST['hola_copilot_name'] ) ) : '';

		// Update the option
		update_option( self::OPTION_NAME, $name );

		// Redirect with success message
		wp_safe_remote_post( admin_url( 'admin.php?page=hola-copilot-settings&message=saved' ) );
	}

	/**
	 * Render the admin settings page
	 */
	public static function render_admin_page() {
		// Check user permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'hola-copilot' ) );
		}

		$greeting_name = get_option( self::OPTION_NAME, '' );
		$message_saved = isset( $_GET['message'] ) && 'saved' === sanitize_text_field( wp_unslash( $_GET['message'] ) );
		?>
		<div class="wrap">
			<div class="hola-copilot-admin-header">
				<h1>👋 ¡Hola Copilot! 🚀</h1>
				<p style="font-size: 18px; margin: 10px 0 0 0;">
					<?php echo esc_html__( 'Customize your greeting and celebrate innovation!', 'hola-copilot' ); ?>
				</p>
			</div>

			<?php if ( $message_saved ) : ?>
				<div class="notice notice-success is-dismissible" style="margin-bottom: 25px;">
					<p>
						<strong>✨ <?php echo esc_html__( 'Settings saved successfully!', 'hola-copilot' ); ?> ✨</strong>
					</p>
				</div>
			<?php endif; ?>

			<div class="hola-copilot-thanks-section">
				<h3>🎉 ¡Gracias por participar en el Workshop! 🎉</h3>
				<p style="margin: 0;">
					Nos alegra mucho que formes parte de nuestro workshop de <strong>GitHub Copilot</strong> y <strong>GitHub Codespaces</strong>. 
					Este plugin es una demostración de lo que puedes crear con la ayuda de IA en tu desarrollo. 
					¡Esperamos que disfrutes de la experiencia y que este sea el comienzo de grandes proyectos! 💡✨
				</p>
			</div>

			<div class="hola-copilot-form-section">
				<h2><?php echo esc_html__( '⚙️ Personalize Your Greeting', 'hola-copilot' ); ?></h2>
				<form method="post" action="">
					<?php wp_nonce_field( 'hola_copilot_save', 'hola_copilot_nonce' ); ?>
					
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="hola_copilot_name">
									<?php echo esc_html__( '📝 Your Name', 'hola-copilot' ); ?>
								</label>
							</th>
							<td>
								<input 
									type="text" 
									id="hola_copilot_name" 
									name="hola_copilot_name" 
									value="<?php echo esc_attr( $greeting_name ); ?>" 
									class="regular-text"
									placeholder="<?php echo esc_attr__( 'Enter your name or your team name', 'hola-copilot' ); ?>"
								/>
								<p class="description">
									<?php echo esc_html__( 'Enter your name or your team name to be used in the greeting. If empty, a generic greeting will be shown.', 'hola-copilot' ); ?>
								</p>
							</td>
						</tr>
					</table>

					<?php submit_button( '💾 ' . esc_html__( 'Save Settings', 'hola-copilot' ) ); ?>
				</form>
			</div>

			<div class="hola-copilot-shortcode-box">
				<h3>📌 <?php echo esc_html__( 'How to Use the Shortcode', 'hola-copilot' ); ?></h3>
				<p><?php echo esc_html__( 'Use the following shortcode in your posts or pages to display the greeting:', 'hola-copilot' ); ?></p>
				<div class="hola-copilot-shortcode-code">[hola_copilot]</div>
				<p style="margin-top: 20px; color: #0c5460;">
					<?php echo esc_html__( 'The greeting will display with your name if configured, or a generic message if not.', 'hola-copilot' ); ?>
				</p>
			</div>

			<div style="background: linear-gradient(135deg, #fff5e6 0%, #ffe0b2 100%); border-left: 5px solid #ff9800; padding: 20px; margin-top: 25px; border-radius: 8px; text-align: center;">
				<p style="margin: 0; font-size: 16px; color: #e65100;">
					<strong>🌟 <?php echo esc_html__( 'Made with ❤️ using GitHub Copilot & GitHub Codespaces', 'hola-copilot' ); ?> 🌟</strong>
				</p>
			</div>
		</div>
		<?php
	}

	/**
	 * Render the greeting shortcode
	 *
	 * @return string HTML content for the shortcode
	 */
	public static function render_greeting_shortcode() {
		$greeting_name = get_option( self::OPTION_NAME, '' );

		if ( ! empty( $greeting_name ) ) {
			// Personalized greeting with emojis
			$message = sprintf(
				/* translators: %s: user's name */
				'👋 ¡Hola, <strong>%s</strong>! 🎉<br><span style="font-size: 18px; font-weight: normal;">Bienvenido al workshop de GitHub Copilot & Codespaces 🚀✨</span>',
				esc_html( $greeting_name )
			);
		} else {
			// Generic festive greeting with emojis
			$message = '👋 ¡Hola! 🎉<br><span style="font-size: 18px; font-weight: normal;">Bienvenido al workshop de GitHub Copilot & Codespaces 🚀✨</span>';
		}

		return sprintf(
			'<div class="hola-copilot-greeting">%s</div>',
			wp_kses_post( $message )
		);
	}
}

// Initialize the plugin when WordPress is ready
Hola_Copilot::init();
