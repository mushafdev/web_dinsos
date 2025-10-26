
let lightbox;
if (lightbox) {
    lightbox.destroy();
}

lightbox = GLightbox({
    touchNavigation: true,
    loop: true,
    autoplayVideos: true,
    plyr: {
        css: 'https://cdn.plyr.io/3.6.8/plyr.css',
        js: 'https://cdn.plyr.io/3.6.8/plyr.js',
        config: {
            ratio: '16:9',
            youtube: {
                noCookie: true,
                rel: 0,
                showinfo: 0,
                iv_load_policy: 3
            },
            vimeo: {
                byline: false,
                portrait: false,
                title: false
            }
        }
    }
});
        