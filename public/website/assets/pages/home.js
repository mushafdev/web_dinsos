document.addEventListener("DOMContentLoaded", function () {

    
    const heroSwiper = new Swiper(".heroSwiper", {
        loop: true,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        autoplay: {
        delay: 5000,
        },
        effect: "fade",
    });

    const newsSwiper = new Swiper(".newsSwiper", {
      loop: true,
      slidesPerView: 1,
      spaceBetween: 20,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
        },
      autoplay: {
        delay: 5000,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        768: {
          slidesPerView: 3,
        },
        992: {
          slidesPerView: 4,
        },
      },
    });

   const swiperBanner = new Swiper(".swiperBanner", {
    effect: "coverflow",
    grabCursor: true,
    centeredSlides: true,
    slidesPerView: 1.2, // biar aktif + sisi kiri-kanan kelihatan
    loop: true,
    loopedSlides: 10, // atau {{ count($banners) }}
    coverflowEffect: {
      rotate: 30,
      stretch: 0,
      depth: 200,
      modifier: 1,
      slideShadows: true,
    },
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      768: {
        slidesPerView: 1.5,
        spaceBetween: 30,
      },
      480: {
        slidesPerView: 1.2,
        spaceBetween: 20,
      }
    },
    watchSlidesProgress: true,
  });


//     const swiperBanner = new Swiper(".swiperBanner", {
//   effect: "coverflow",
//   grabCursor: true,
//   centeredSlides: true,
//   slidesPerView: 1,
//   loop: true,
//   coverflowEffect: {
//     rotate: 0,
//     stretch: 0,
//     depth: 100,
//     modifier: 2,
//     slideShadows: false,
//   },
// });
    
    const videoSwiper = new Swiper(".videoSwiper", {
      loop: true,
      slidesPerView: 1,
      spaceBetween: 20,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
        },
      autoplay: {
        delay: 5000,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        768: {
          slidesPerView: 3,
        },
        992: {
          slidesPerView: 3,
        },
      },
    });

    const linkSwiper = new Swiper('.linkSwiper', {
      loop: true,
      slidesPerView: 2,
      spaceBetween: 20,
      breakpoints: {
        576: { slidesPerView: 3 },
        768: { slidesPerView: 4 },
        992: { slidesPerView: 5 },
        1200: { slidesPerView: 4 },
      },
      loop: false,
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });



    const scrollDownBtn = document.getElementById('scrollDownBtn');
    const heroSection = document.querySelector('.hero-section');
    
    // Smooth scroll to next section
    scrollDownBtn.addEventListener('click', function() {
        const nextSection = heroSection.nextElementSibling;
        if (nextSection) {
            nextSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
    
    // Optional: Hide button when user starts scrolling
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            heroSection.classList.add('scrolled');
        } else {
            heroSection.classList.remove('scrolled');
        }
        
        // Clear previous timeout
        clearTimeout(scrollTimeout);
        
        // Set timeout to show button again after scroll stops
        scrollTimeout = setTimeout(function() {
            if (window.scrollY <= 50) {
                heroSection.classList.remove('scrolled');
            }
        }, 150);
    });
    
    // Optional: Add pulse animation on page load
    setTimeout(function() {
        scrollDownBtn.classList.add('pulse');
    }, 3000);

    var modal = document.getElementById('videoModal');
    var iframe = document.getElementById('youtubePlayer');

    // Saat modal dibuka, set iframe src dengan ID video
    document.querySelectorAll('.video-thumbnail').forEach(function (el) {
        el.addEventListener('click', function () {
            const videoId = this.getAttribute('data-video-id');
            iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
        });
    });

    // Reset iframe saat modal ditutup
    modal.addEventListener('hidden.bs.modal', function () {
        iframe.src = '';
    });
});
