const thumbs = new Swiper(".thumb-slider", {
        slidesPerView: 4,
        spaceBetween: 10,
        watchSlidesProgress: true,
    });

    const main = new Swiper(".main-slider", {
        spaceBetween: 10,
        thumbs: { swiper: thumbs },
    });
