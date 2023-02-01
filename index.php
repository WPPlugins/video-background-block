<?php
/**
 * Plugin Name: Video Background Block
 * Description: Use video as background in section.
 * Version: 1.0.1
 * Author: bPlugins LLC
 * Author URI: http://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: video-background
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

// Constant
define( 'VBB_PLUGIN_VERSION', isset($_SERVER['HTTP_HOST']) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.1' );
define( 'VBB_ASSETS_DIR', plugin_dir_url( __FILE__ ) . 'assets/' );

// Video Background Block
class VBBVideoBackground{
	function __construct(){
		add_action( 'init', [$this, 'onInit'] );
	}

	function onInit() {
		wp_register_style( 'vbb-video-bg-editor-style', plugins_url( 'dist/editor.css', __FILE__ ), [ 'wp-edit-blocks' ], VBB_PLUGIN_VERSION ); // Backend Style
		wp_register_style( 'vbb-video-bg-style', plugins_url( 'dist/style.css', __FILE__ ), [ 'wp-editor' ], VBB_PLUGIN_VERSION ); // Both Style

		register_block_type( __DIR__, [
			'editor_style'		=> 'vbb-video-bg-editor-style',
			'style'				=> 'vbb-video-bg-style',
			'render_callback'	=> [$this, 'render']
		] ); // Register Block

		wp_set_script_translations( 'vbb-video-bg-editor-script', 'video-background', plugin_dir_path( __FILE__ ) . 'languages' ); // Translate
	}

	function render( $attributes, $content ){
		extract( $attributes );

		$className = $className ?? '';
		$vbbBlockClassName = 'wp-block-vbb-video-bg ' . $className . ' align' . $align;

		ob_start(); ?>
		<div class='<?php echo esc_attr( $vbbBlockClassName ); ?>' id='vbbVideoBG-<?php echo esc_attr( $cId ) ?>' data-props='<?php echo esc_attr( wp_json_encode( [ 'attributes' => $attributes, 'content' => $content ] ) ); ?>'></div>

		<?php return ob_get_clean();
	} // Render
}
new VBBVideoBackground;