<?php
/**
 * DataViews provider for Social Packages column.
 *
 * @package PRC\Platform\Social_Builder
 */

declare(strict_types=1);

namespace PRC\Platform\Social_Builder;

use WP_Post;

/**
 * Enriches shared admin DataViews rows with associated social packages.
 */
class DataViews_Provider {
	public const FIELD_MODULE = '@prc/social-builder/admin-dataview-fields';

	private const FIELD_MODULE_PATH = '/build/admin-dataview-fields/index.js';

	/**
	 * Constructor.
	 *
	 * @param Loader $loader Loader.
	 */
	public function __construct( $loader ) {
		$loader->add_filter( 'prc_wp_admin_dataview_shape_row', $this, 'shape_row', 10, 3 );
		$loader->add_action( 'prc_wp_admin_dataview_register_fields', $this, 'register_fields' );
		$loader->add_action( 'init', $this, 'register_field_module' );
		$loader->add_action( 'admin_enqueue_scripts', $this, 'enqueue_field_style', 20 );
	}

	/**
	 * Declare the Social Packages field on every list whose post type supports social builder.
	 *
	 * @hook prc_wp_admin_dataview_register_fields
	 *
	 * @param object $fields Entity Fields bridge.
	 */
	public function register_fields( $fields ): void {
		foreach ( get_post_types_by_support( 'prc-social-builder' ) as $post_type ) {
			$fields->register(
				'prc-social-builder',
				$post_type,
				array(
					array(
						'id'                 => 'socialPackages',
						'label'              => __( 'Social Packages', 'prc-social-builder' ),
						'enableSorting'      => false,
						'enableGlobalSearch' => false,
						'filterBy'           => false,
						'readOnly'           => true,
					),
				),
				self::FIELD_MODULE
			);
		}
	}

	/**
	 * Register the script module with the JS parts of the Social Packages field.
	 *
	 * @hook init
	 */
	public function register_field_module(): void {
		$path = PRC_SOCIAL_BUILDER_DIR . self::FIELD_MODULE_PATH;
		if ( ! file_exists( $path ) ) {
			return;
		}

		wp_register_script_module(
			self::FIELD_MODULE,
			plugins_url( self::FIELD_MODULE_PATH, PRC_SOCIAL_BUILDER_FILE ),
			array(),
			(string) filemtime( $path )
		);
	}

	/**
	 * Enqueue the Social Packages field style with the shared DataViews shell.
	 *
	 * @hook admin_enqueue_scripts
	 */
	public function enqueue_field_style(): void {
		$path = PRC_SOCIAL_BUILDER_DIR . '/build/admin-dataview-fields/style-index.css';
		if ( ! wp_script_is( 'prc-wp-admin-dataview', 'enqueued' ) || ! file_exists( $path ) ) {
			return;
		}

		wp_enqueue_style(
			'prc-social-builder-admin-dataview',
			plugins_url( '/build/admin-dataview-fields/style-index.css', PRC_SOCIAL_BUILDER_FILE ),
			array(),
			(string) filemtime( $path )
		);
	}

	/**
	 * Whether the post type supports social builder.
	 *
	 * @param string $post_type Post type.
	 * @return bool
	 */
	private function supports( string $post_type ): bool {
		return post_type_supports( $post_type, 'prc-social-builder' );
	}

	/**
	 * Enrich rows with social package links.
	 *
	 * @param array   $row       Row.
	 * @param WP_Post $post      Post.
	 * @param string  $post_type Post type.
	 * @return array
	 */
	public function shape_row( $row, $post, $post_type ) {
		if ( ! $post instanceof WP_Post || ! $this->supports( (string) $post_type ) ) {
			return $row;
		}

		$packages = get_posts(
			array(
				'post_type'   => Content_Type::$post_type,
				'meta_key'    => Content_Type::$meta_key_associated_posts,
				'meta_value'  => $post->ID,
				'numberposts' => 5,
				'post_status' => array( 'draft', 'publish' ),
			)
		);

		$row['socialPackages'] = array_map(
			static function ( $pkg ) {
				$status = 'publish' === $pkg->post_status
					? __( 'Published', 'prc-social-builder' )
					: __( 'Draft', 'prc-social-builder' );

				return array(
					'id'       => (int) $pkg->ID,
					'title'    => $pkg->post_title
						? (string) $pkg->post_title
						: sprintf(
							/* translators: %d: social package ID */
							__( 'Package #%d', 'prc-social-builder' ),
							(int) $pkg->ID
						),
					'status'   => $status,
					'edit_url' => (string) get_edit_post_link( $pkg->ID, 'raw' ),
				);
			},
			$packages
		);

		return $row;
	}
}
