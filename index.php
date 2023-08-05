<?php
/**
 * Plugin Name: Video Background Block
 * Description: Use video as background in section.
 * Version: 1.0.2
 * Author: bPlugins LLC
 * Author URI: http://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: video-background
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

// Constant
define( 'VBB_PLUGIN_VERSION', isset( $_SERVER['HTTP_HOST'] ) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.2' );
define( 'VBB_ASSETS_DIR', plugin_dir_url( __FILE__ ) . 'assets/' );

// Video Background Block
class VBBVideoBackground{
	function __construct(){
		add_action( 'enqueue_block_assets', [$this, 'enqueueBlockAssets'] );
		add_action( 'wp_enqueue_scripts', [$this, 'enqueueScripts'] );
		add_action( 'init', [$this, 'onInit'] );
	}

	function has_reusable_block( $block_name ){
		if( get_the_ID() ){
			if ( has_block( 'block', get_the_ID() ) ){
				// Check reusable blocks
				$content = get_post_field( 'post_content', get_the_ID() );
				$blocks = parse_blocks( $content );
	
				if ( !is_array( $blocks ) || empty( $blocks ) ) {
					return false;
				}
	
				foreach ( $blocks as $block ) {
					if ( $block['blockName'] === 'core/block' && ! empty( $block['attrs']['ref'] ) ) {
						if( has_block( $block_name, $block['attrs']['ref'] ) ){
						 	return true;
						}
					}
				}
			}
		}
		return false;
	}

	function enqueueBlockAssets(){
		wp_register_style( 'vbb-video-bg-style', plugins_url( 'dist/style.css', __FILE__ ), [], VBB_PLUGIN_VERSION ); // Both Style

		if( $this->has_reusable_block( 'vbb/video-bg' ) || has_block( 'vbb/video-bg', get_the_ID() ) ){
			wp_enqueue_style( 'vbb-video-bg-style' );
		}
	}

	function enqueueScripts(){
		wp_register_script( 'vbb-video-bg-script', plugins_url( 'dist/script.js', __FILE__ ), [ 'react', 'react-dom' ], VBB_PLUGIN_VERSION, true ); // Frontend Script

		if( $this->has_reusable_block( 'vbb/video-bg' ) || has_block( 'vbb/video-bg', get_the_ID() ) ){
			wp_enqueue_script( 'vbb-video-bg-script' );
		}
	}

	function onInit() {
		wp_register_style( 'vbb-video-bg-editor-style', plugins_url( 'dist/editor.css', __FILE__ ), [ 'wp-edit-blocks' ], VBB_PLUGIN_VERSION ); // Backend Style

		register_block_type( __DIR__, [
			'editor_style'		=> 'vbb-video-bg-editor-style',
			'render_callback'	=> [$this, 'render']
		] ); // Register Block

		wp_set_script_translations( 'vbb-video-bg-editor-script', 'video-background', plugin_dir_path( __FILE__ ) . 'languages' ); // Translate
	}

	function render( $attributes, $content ){
		extract( $attributes );

		$className = $className ?? '';
		$blockClassName = 'wp-block-vbb-video-bg ' . $className . ' align' . $align;

		ob_start(); ?>
		<div class='<?php echo esc_attr( $blockClassName ); ?>' id='vbbVideoBG-<?php echo esc_attr( $cId ) ?>' data-props='<?php echo esc_attr( wp_json_encode( [ 'attributes' => $attributes, 'content' => $content ] ) ); ?>'></div>

		<?php return ob_get_clean();
	} // Render
}
new VBBVideoBackground;