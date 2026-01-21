let navbar = document.querySelector('.header .flex .navbar');
let userBox = document.querySelector('.header .flex .account-box');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   userBox.classList.remove('active');
}

document.querySelector('#user-btn').onclick = () =>{
   userBox.classList.toggle('active'); 
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   navbar.classList.remove('active');
   userBox.classList.remove('active');
}
document.querySelectorAll('.slider-container').forEach(container => {
   const slider = container.querySelector('.slider');
   const prevBtn = container.querySelector('.prev');
   const nextBtn = container.querySelector('.next');
   const slides = container.querySelectorAll('.slide');
   let currentSlide = 0;

   function updateButtons() {
       prevBtn.style.display = currentSlide === 0 ? 'none' : 'block';
       nextBtn.style.display = currentSlide === slides.length - 1 ? 'none' : 'block';
   }

   nextBtn.addEventListener('click', () => {
       if (currentSlide < slides.length - 1) {
           currentSlide++;
           slider.style.transform = `translateX(-${currentSlide * 100}%)`;
           updateButtons();
       }
   });

   prevBtn.addEventListener('click', () => {
       if (currentSlide > 0) {
           currentSlide--;
           slider.style.transform = `translateX(-${currentSlide * 100}%)`;
           updateButtons();
       }
   });

   // Hide arrows if only one image
   if (slides.length <= 1) {
       prevBtn.style.display = 'none';
       nextBtn.style.display = 'none';
   } else {
       updateButtons();
   }
});