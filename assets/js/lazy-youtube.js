document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.lazy-yt-wrapper').forEach(function (el) {
    el.addEventListener('click', function () {
      const videoId = el.dataset.videoId;

      const iframe = document.createElement('iframe');
      iframe.setAttribute('src', 'https://www.youtube.com/embed/' + videoId + '?autoplay=1');
      iframe.setAttribute('frameborder', '0');
      iframe.setAttribute('allowfullscreen', '');
      iframe.setAttribute('allow', 'autoplay');
      iframe.setAttribute('loading', 'lazy');
      iframe.setAttribute('width', '640');
      iframe.setAttribute('height', '360');

      el.innerHTML = '';
      el.appendChild(iframe);
    });
  });
});
