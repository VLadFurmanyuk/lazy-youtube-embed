document.addEventListener('DOMContentLoaded', function() {
    const lazyYoutubeWrappers = document.querySelectorAll('.lazy-yt-wrapper');
    
    lazyYoutubeWrappers.forEach(wrapper => {
        const thumbContainer = wrapper.querySelector('.lazy-yt-thumb');
        const playButton = wrapper.querySelector('.lazy-yt-play');
        
        if (thumbContainer && playButton) {
            thumbContainer.addEventListener('click', function() {
                const videoId = wrapper.getAttribute('data-video-id');
                if (!videoId) return;
                
                // Get current dimensions of the wrapper and thumb
                const thumbWidth = thumbContainer.offsetWidth;
                const thumbHeight = thumbContainer.offsetHeight;
                const aspectRatio = thumbHeight / thumbWidth;
                
                // Set explicit dimensions on the wrapper to prevent collapse
                wrapper.style.width = thumbWidth + 'px';
                wrapper.style.height = thumbHeight + 'px';
                wrapper.style.position = 'relative';
                
                // Create iframe
                const iframe = document.createElement('iframe');
                iframe.width = '100%';
                iframe.height = '100%';
                iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                iframe.frameBorder = "0";
                iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
                iframe.allowFullscreen = true;
                iframe.classList.add('lazy-yt-iframe');
                
                // Replace thumbnail with iframe but maintain wrapper dimensions
                wrapper.innerHTML = '';
                wrapper.appendChild(iframe);
                
                // Add aspect ratio as data attribute for responsive scaling
                wrapper.setAttribute('data-aspect-ratio', aspectRatio);
                wrapper.classList.add('lazy-yt-active');
            });
        }
    });
    
    // Handle resize events to maintain aspect ratio
    window.addEventListener('resize', function() {
        const activeWrappers = document.querySelectorAll('.lazy-yt-wrapper.lazy-yt-active');
        activeWrappers.forEach(wrapper => {
            const aspectRatio = wrapper.getAttribute('data-aspect-ratio');
            if (aspectRatio) {
                const width = wrapper.offsetWidth;
                wrapper.style.height = (width * aspectRatio) + 'px';
            }
        });
    });
});