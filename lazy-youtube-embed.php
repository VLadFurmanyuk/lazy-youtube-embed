<?php
/**
 * Plugin Name: Lazy Video Embed
 * Description: Optimized lazy loading for YouTube videos using a shortcode.
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Artilab
 * Author URI: https://artilab.pro/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

add_shortcode('arti_lazy_youtube', 'arti_lazy_youtube_shortcode');
add_action('wp_enqueue_scripts', 'arti_lazy_youtube_enqueue_assets');

/**
 * Enqueue JS script
 */
function arti_lazy_youtube_enqueue_assets() {
    wp_register_script(
        'arti-lazy-youtube-js',
        plugin_dir_url(__FILE__) . 'assets/js/lazy-youtube.js',
        [],
        '1.0',
        true
    );
    wp_register_style(
        'arti-lazy-youtube-css',
        plugin_dir_url(__FILE__) . 'assets/css/lazy-youtube.css',
        [],
        '1.0'
    );

}



/**
 * Shortcode handler for lazy YouTube video embedding.
 *
 * @param array $atts Shortcode attributes.
 * @return string HTML output for the embedded video.
 */
function arti_lazy_youtube_shortcode($atts) {
    $atts = shortcode_atts([
        'video_id'      => '',
        'thumb_url'     => '',
        'thumb_id'      => '',
        'fetchpriority' => '',
        'loading'       => 'eager', 
        'no_lazy'       => '',
        'width'         => '',
        'height'        => '',      
    ], $atts, 'lazy_youtube');

    if (empty($atts['video_id'])) {
        return ''; // Exit if no video ID
    }

    // Get thumbnail URL
    if (!empty($atts['thumb_id'])) {
        $thumb_url = wp_get_attachment_image_url($atts['thumb_id'], 'full');
    } elseif (!empty($atts['thumb_url'])) {
        $thumb_url = esc_url($atts['thumb_url']);
    } else {
        $thumb_url = 'https://img.youtube.com/vi/' . esc_attr($atts['video_id']) . '/hqdefault.jpg';
    }

    wp_enqueue_style('arti-lazy-youtube-css');
    wp_enqueue_script('arti-lazy-youtube-js');

    // Validate fetchpriority
    $fetchpriority_attr = '';
    if (!empty($atts['fetchpriority']) && in_array($atts['fetchpriority'], ['high', 'low', 'auto'], true)) {
        $fetchpriority_attr = ' fetchpriority="' . esc_attr($atts['fetchpriority']) . '"';
    }

    // Validate loading attribute
    $loading_attr = in_array($atts['loading'], ['eager', 'lazy'], true) ? $atts['loading'] : 'eager';

    // data-no-lazy attribute
    $no_lazy_attr = '';
    if ($atts['no_lazy'] === '1') {
        $no_lazy_attr = ' data-no-lazy="1"';
    }

    // Prepare image attributes
    $img_attributes = array(
        'src'          => esc_url($thumb_url),
        'alt'          => 'YouTube video preview',
        'loading'      => esc_attr($loading_attr)
    );
    
    // Add optional attributes
    if (!empty($fetchpriority_attr)) {
        $img_attributes['fetchpriority'] = esc_attr($atts['fetchpriority']);
    }
    
    if ($atts['no_lazy'] === '1') {
        $img_attributes['data-no-lazy'] = '1';
    }
    
    // Add width and height attributes if specified
    if (!empty($atts['width']) && is_numeric($atts['width'])) {
        $img_attributes['width'] = intval($atts['width']);
    }
    
    if (!empty($atts['height']) && is_numeric($atts['height'])) {
        $img_attributes['height'] = intval($atts['height']);
    }
    
    // Build image HTML properly
    $img_html = '<img';
    foreach ($img_attributes as $attr => $value) {
        $img_html .= ' ' . $attr . '="' . $value . '"';
    }
    $img_html .= ' />';
    
    // Create wrapper with properly escaped attributes
    $output = '<div class="lazy-yt-wrapper" data-video-id="' . esc_attr($atts['video_id']) . '">';
    $output .= '<div class="lazy-yt-thumb">';
    
    // Add image with proper escaping
    $output .= wp_kses($img_html, array(
        'img' => array(
            'src'           => true,
            'alt'           => true,
            'loading'       => true,
            'fetchpriority' => true,
            'data-no-lazy'  => true,
            'width'         => true,
            'height'        => true
        )
    ));
    
    $output .= '<div class="lazy-yt-play"></div>';
    $output .= '</div>';
    $output .= '</div>';
    
    return $output;
}