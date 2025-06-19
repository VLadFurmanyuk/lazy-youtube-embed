=== Lazy Video Embed ===
Contributors: artilab
Tags: youtube, embed, lazy loading, performance
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight WordPress plugin for embedding YouTube videos with lazy loading thumbnails to improve page performance.

== Description ==

Lazy Video Embed improves your website's performance by replacing standard YouTube embeds with lightweight thumbnail images. The actual YouTube video iframe is loaded only when a visitor clicks the play button, significantly reducing initial page load time and saving bandwidth.

**Key Features:**

* **Improved Performance** - Reduces page load time by deferring YouTube iframe loading
* **Bandwidth Savings** - Only loads video content when requested
* **Custom Thumbnails** - Use custom thumbnail images or WordPress media library images
* **Responsive Design** - Maintains proper aspect ratio on all devices
* **Easy to Use** - Simple shortcode implementation
* **SEO Friendly** - Faster loading pages improve search rankings
* **Customizable** - Full control over loading attributes and priorities

== Installation ==

1. Upload the `lazy-youtube-embed` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Use the `[arti_lazy_youtube]` shortcode in your posts or pages

== Usage ==

Use the shortcode `[arti_lazy_youtube]` with the required `video_id` parameter:

`[arti_lazy_youtube video_id="dQw4w9WgXcQ"]`

**Shortcode Parameters:**

* `video_id` (required) - YouTube video ID
* `thumb_url` (optional) - Custom thumbnail URL
* `thumb_id` (optional) - WordPress media library image ID
* `fetchpriority` (optional) - HTML fetch priority (high, low, auto)
* `loading` (optional) - Image loading attribute (eager, lazy)
* `no_lazy` (optional) - Disable lazy loading (set to 1)

== Examples ==

**Basic Usage:**
`[arti_lazy_youtube video_id="dQw4w9WgXcQ"]`

**With Custom Thumbnail:**
`[arti_lazy_youtube video_id="dQw4w9WgXcQ" thumb_url="https://example.com/thumbnail.jpg"]`

**With WordPress Media Image:**
`[arti_lazy_youtube video_id="dQw4w9WgXcQ" thumb_id="123"]`

**High Priority Loading:**
`[arti_lazy_youtube video_id="dQw4w9WgXcQ" fetchpriority="high" loading="eager"]`

== Frequently Asked Questions ==

= How do I get a YouTube video ID? =

The video ID is the string of characters after `v=` in a YouTube URL. For example, in `https://www.youtube.com/watch?v=dQw4w9WgXcQ`, the video ID is `dQw4w9WgXcQ`.

= Can I use custom thumbnail images? =

Yes, you can use either a direct URL with the `thumb_url` parameter or an image from your WordPress media library with the `thumb_id` parameter.

= Does this plugin affect SEO? =

Yes, positively! Faster loading pages improve your SEO rankings. The plugin reduces initial page load time while still providing access to YouTube content.

= Is the plugin responsive? =

Yes, the embedded videos maintain proper aspect ratios and work on all device sizes.

= Can I customize the styling? =

Yes, you can add custom CSS to your theme to modify the appearance of the video containers and play buttons.

== Screenshots ==

1. YouTube video with custom thumbnail before clicking
2. Video playing after clicking the thumbnail
3. Shortcode usage in the WordPress editor

== Changelog ==

= 1.0.0 =
* Initial release
* Basic YouTube lazy loading functionality
* Custom thumbnail support
* WordPress media library integration
* Responsive design
* Performance optimization features

== Upgrade Notice ==

= 1.0.0 =
Initial release of Lazy Video Embed