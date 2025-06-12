<?php
/**
 * Plugin Name: Lazy YouTube Embed
 * Description: Shortcode for lazy YouTube video upload with custom thumbnail.
 * Version: 1.0
 * Author: Artilab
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
 * Shortcode handler
 */
function arti_lazy_youtube_shortcode($atts) {
    $atts = shortcode_atts([
        'video_id'      => '',
        'thumb_url'     => '',
        'thumb_id'      => '',
        'fetchpriority' => '',
        'loading'       => 'eager', 
        'no_lazy'       => '',      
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
    $no_lazy_attr = ($atts['no_lazy'] === '1') ? ' data-no-lazy="1"' : '';

    ob_start();
    ?>
<div class="lazy-yt-wrapper" data-video-id="<?php echo esc_attr($atts['video_id']); ?>">
  <div class="lazy-yt-thumb">
    <img src="<?php echo esc_url($thumb_url); ?>" alt="YouTube video preview"
      loading="<?php echo esc_attr($loading_attr); ?>" <?php echo $fetchpriority_attr; ?><?php echo $no_lazy_attr; ?> />
    <div class="lazy-yt-play"></div>
  </div>
</div>
<?php
    return ob_get_clean();
}