document.addEventListener("DOMContentLoaded", function () {
   // ===== Navbar toggle =====
   const menu = document.querySelector('#menu-btn');
   const navbar = document.querySelector('.header .navbar');

   if (menu && navbar) {
      menu.addEventListener("click", () => {
         menu.classList.toggle('fa-times');
         navbar.classList.toggle('active');
      });

      window.addEventListener("scroll", () => {
         menu.classList.remove('fa-times');
         navbar.classList.remove('active');
      });
   }

   // ===== Swiper: Home Slider =====
   new Swiper(".home-slider", {
      loop: true,
      navigation: {
         nextEl: ".swiper-button-next",
         prevEl: ".swiper-button-prev",
      },
   });

   // ===== Swiper: Reviews Slider =====
   new Swiper(".reviews-slider", {
      grabCursor: true,
      loop: true,
      autoHeight: true,
      spaceBetween: 20,
      breakpoints: {
         0: {
            slidesPerView: 1,
         },
         700: {
            slidesPerView: 2,
         },
         1000: {
            slidesPerView: 3,
         },
      },
   });

   // ===== Load More Button =====
   const loadMoreBtn = document.querySelector('.packages .load-more .btn');
   if (loadMoreBtn) {
      let currentItem = 3;

      loadMoreBtn.addEventListener("click", () => {
         const boxes = [...document.querySelectorAll('.packages .box-container .box')];

         for (let i = currentItem; i < currentItem + 3 && i < boxes.length; i++) {
            boxes[i].style.display = 'inline-block';
         }

         currentItem += 3;

         if (currentItem >= boxes.length) {
            loadMoreBtn.style.display = 'none';
         }
      });
   }
});
