# Lazy Video Embed

A lightweight WordPress plugin that provides a shortcode for embedding YouTube videos with custom thumbnails that load only when clicked.

## Description

Lazy Video Embed improves your page load time by replacing standard YouTube embeds with a lightweight thumbnail image. The actual YouTube video iframe is loaded only when a visitor clicks the play button, reducing initial page load time and saving bandwidth.

## Installation

1. Upload the `lazy-youtube-embed` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Use the shortcode in your posts or pages

## Usage

Use the shortcode `[arti_lazy_youtube]` in your posts or pages:

```
[arti_lazy_youtube video_id="dQw4w9WgXcQ"]
```

### Shortcode Parameters

| Parameter | Description | Default | Required |
|-----------|-------------|---------|----------|
| video_id | YouTube video ID | none | Yes |
| thumb_url | Custom thumbnail URL | YouTube default thumbnail | No |
| thumb_id | WordPress media library image ID | none | No |
| fetchpriority | HTML fetch priority attribute (high, low, auto) | none | No |
| loading | Image loading attribute (eager, lazy) | eager | No |
| no_lazy | Disable lazy loading for image (set to 1) | none | No |

## Examples

### Basic Usage
```
[arti_lazy_youtube video_id="dQw4w9WgXcQ"]
```

### With Custom Thumbnail URL
```
[arti_lazy_youtube video_id="dQw4w9WgXcQ" thumb_url="https://example.com/my-custom-thumbnail.jpg"]
```

### With WordPress Media Library Image
```
[arti_lazy_youtube video_id="dQw4w9WgXcQ" thumb_id="123"]
```

### With High Priority Loading (for LCP images)
```
[arti_lazy_youtube video_id="dQw4w9WgXcQ" fetchpriority="high" loading="eager"]
```

### Disable Lazy Loading for WP Rocket
```
[arti_lazy_youtube video_id="dQw4w9WgXcQ" no_lazy="1"]
```

## How It Works

The plugin creates a responsive container with your thumbnail image and a play button overlay. When a visitor clicks on the thumbnail, the JavaScript replaces it with the actual YouTube iframe while maintaining the correct dimensions and aspect ratio.

## Styling

The plugin includes default styling for the YouTube player and play button. You can customize the appearance by adding custom CSS to your theme.

## Credits

Developed by Artilab

## License

This plugin is licensed under the GPL-2.0-or-later license. See [GNU GPL-2.0](https://www.gnu.org/licenses/gpl-2.0.html) for details.