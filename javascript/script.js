let menu = document.querySelector('#menu-bars');
let navbar = document.querySelector('.navbar');

menu.onclick = () =>{
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');

}

window.onscroll = () =>{
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');

    
    };
  
document.querySelector('#bars').onclick = () => {
    document.querySelector('#shoppi-form').classList.toggle('active');
}
document.querySelector('#close').onclick = () => {
    document.querySelector('#shoppi-form').classList.remove('active');
}

var swiper = new Swiper(".home-slider", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
      delay: 7500,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    loop:true,
    },
  );
  
var swiper = new Swiper(".review-slider", {
  spaceBetween: 20,
  centeredSlides: true,
  autoplay: {
    delay: 7500,
    disableOnInteraction: false,
  },
  loop:true,
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    640: {
      slidesPerView: 2,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
  },
  });

  function cardspace(){
    var carddigit = document.getElementById('cardno').value;
    if(carddigit.length == 4 || carddigit.length == 9 || carddigit.length == 14 ){
      document.getElementById('cardno').value = carddigit + " ";
      document.getElementById('cardno').max = 1;
       }
  }
  function addslashes(){
    var expiredate = document.getElementById('validtill').value;
    if(expiredate.length == 2 ){
      document.getElementById('validtill').value = expiredate + "/";
      document.getElementById('validtill').max = 1;
       }
  }
