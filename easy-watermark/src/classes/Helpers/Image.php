<?php
/**
 * Image helper
 *
 * @package easy-watermark
 */

namespace EasyWatermark\Helpers;

/**
 * Image helper
 */
class Image {
	/**
	 * Returns all registered image sizes
	 *
	 * @return array
	 */
	public static function get_available_sizes() {
		global $_wp_additional_image_sizes;

		$size_names = apply_filters( 'image_size_names_choose', [
			'thumbnail'    => __( 'Thumbnail' ),
			'medium'       => __( 'Medium' ),
			'medium_large' => __( 'Intermediate' ),
			'large'        => __( 'Large' ),
			'full'         => __( 'Full Size' ),
		] );

		$available_sizes = get_intermediate_image_sizes();
		array_push( $available_sizes, 'full' );

		$sizes = [];
		foreach ( $available_sizes as $size ) {
			if ( array_key_exists( $size, $size_names ) ) {
				$sizes[ $size ] = $size_names[ $size ];
			} else {
				$sizes[ $size ] = $size;
			}
		}

		return $sizes;
	}

	/**
	 * Returns available mime types, conditionally including WEBP/AVIF
	 * based on GD support (decoder + encoder present).
	 *
	 * @return array
	 */
	public static function get_available_mime_types() {
		$types = [
			'image/jpeg' => 'JPEG',
			'image/png'  => 'PNG',
			'image/gif'  => 'GIF',
		];

		// Detect GD support safely.
		$gdinfo = function_exists('gd_info') ? gd_info() : [];

		// WEBP (decoder + encoder)
		$has_webp =
			!empty($gdinfo['WebP Support']) &&
			function_exists('imagecreatefromwebp') &&
			function_exists('imagewebp');

		if ( $has_webp ) {
			$types['image/webp'] = 'WEBP';
		}

		// AVIF (PHP 8.1+ with libavif in GD; decoder + encoder)
		$has_avif =
			// Some builds expose 'AVIF Support' in gd_info(); guard with function_exists too.
			!empty($gdinfo['AVIF Support']) &&
			function_exists('imagecreatefromavif') &&
			function_exists('imageavif');

		if ( $has_avif ) {
			$types['image/avif'] = 'AVIF';
		}

		/**
		 * Filter to allow other modules/themes to alter available mime types.
		 * Example use: add/remove types if Imagick or a custom pipeline is available.
		 */
		return apply_filters( 'easy-watermark/available_mime_types', $types, $gdinfo );
	}
}