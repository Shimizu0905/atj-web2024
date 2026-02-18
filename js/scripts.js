//loading
window.onload = function () {
  const loader_element = document.getElementById('loader_wrap');
  loader_element.classList.add('loaded');
};

//fadein
  let fadeInTarget = document.querySelectorAll('.fadein');
  window.addEventListener('scroll', () => {
    for (let i = 0; i < fadeInTarget.length; i++){
      const rect = fadeInTarget[i].getBoundingClientRect().top;
      const scroll = window.scrollY || document.documentElement.scrollTop;
      const offset = rect + scroll;
      const windowHeight = window.innerHeight; // 現在のブラウザの高さ
      if (scroll > offset - windowHeight + 150) {
        fadeInTarget[i].classList.add('scrollin');
      }
    }
});

//navigation
document.getElementById('toggle').addEventListener('click',function() {
document.getElementById('navi_container').classList.toggle('active');
document.getElementById('toggle').classList.toggle('active');
document.getElementById('search_content').classList.remove('active');
document.getElementById('search').classList.remove('active');
});

document.getElementById('navi_container').addEventListener('click',function() {
document.getElementById('navi_container').classList.remove('active');
document.getElementById('toggle').classList.remove('active');
});

//検索フォーム
const toggle = document.getElementsByClassName('search');
const menu = document.getElementsByClassName("search_content");
 
 toggle[0].onclick = function() {
   toggle[0].classList.toggle("active");
 
   const toggleActive = toggle[0].classList.contains("active")
   if(toggleActive){
     menu[0].classList.add("active");
     document.getElementById('navi_container').classList.remove('active');
     document.getElementById('toggle').classList.remove('active');
   }else{
     menu[0].classList.remove("active");
   }
 };

//header
window.addEventListener("scroll", function () {
  // ヘッダーを変数の中に格納する
  const headerlogo = document.querySelector(".head_logo");
  // 100px以上スクロールしたらヘッダーに「scroll-nav」クラスをつける
  headerlogo.classList.toggle("scroll-nav", window.scrollY > 80);
});
//catnavi
window.addEventListener("scroll", function () {
  // ヘッダーを変数の中に格納する
  const header = document.querySelector(".top_caticon");
  // 100px以上スクロールしたらヘッダーに「scroll-nav」クラスをつける
  header.classList.toggle("scroll-nav", window.scrollY > 80);
});







//#smoothscroll
const smoothScrollTrigger = document.querySelectorAll('a[href^="#"]');
  for (let i = 0; i < smoothScrollTrigger.length; i++){
    smoothScrollTrigger[i].addEventListener('click', (e) => {
      e.preventDefault();
      let href = smoothScrollTrigger[i].getAttribute('href');
       let targetElement = document.getElementById(href.replace('#', ''));
      const rect = targetElement.getBoundingClientRect().top;
      const offset = window.scrollY;
      const gap = document.querySelector('header').clientHeight;
      const target = rect + offset - gap - 20;
      window.scrollTo({
        top: target,
        behavior: 'smooth',
      });
    });
}



//mainimg swiper
var swiper = new Swiper(".main-swiper", {
  slidesPerView:1,
  spaceBetween: 0,
  centeredSlides: true,
  loop:true,
  effect:'slide',
  speed:800,
  autoplay: {
    delay: 5000,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  keyboard: true,
  breakpoints: {
    1080: {
      slidesPerView:1.3,
      spaceBetween: 30,
    },
    1280: {
      slidesPerView:1.6,
      spaceBetween: 40,
    },
    1560: {
      slidesPerView:2.3,
      spaceBetween: 40,
    }
  },
});


//caticonswiper
var caticonswiper = new Swiper(".caticonswiper", {
  slidesPerView: 6.5,
  effect:'slide',
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    580: {
      slidesPerView:8,
    },
    680: {
      slidesPerView:11,
    },
    1023: {
      slidesPerView:13,
    },
  },
});



//featureswiper
var featureswiper = new Swiper(".featureswiper", {
  slidesPerView: 1,
  loop:true,
  loopAdditionalSlides:true,
  effect:'fade',
  speed:800,
  fadeEffect: {
    crossFade: true
  },
  autoplay: {
    delay: 5000,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
});


//single swiper
var singlethumbswiper = new Swiper(".singlethumbswiper", {
  cssMode: true,
  watchSlidesProgress: true,
  allowTouchMove:true,
  spaceBetween: 10,
  slidesPerView: 6,
});

var singleswiper = new Swiper(".singleswiper", {
  autoHeight: true,
  centeredSlides: true,
  allowTouchMove:true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  thumbs: {
    swiper: singlethumbswiper,
  },
});

//propertyswiper
var propertyswiper = new Swiper(".propertyswiper", {
  slidesPerView: 1,
  effect:'slide',
  speed:800,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
});

// テキストをクリップボードへコピー
const copyButton = document.getElementById('copyButton')
const tagText = document.getElementById('tagText')
const message = document.getElementById('message')


copyButton.addEventListener('click', () => {
  const tagValue = tagText.value
  copyToClipboard(tagValue)
})

function copyToClipboard (tagValue) {
  if (navigator.clipboard) {
    return navigator.clipboard.writeText(tagValue).then(function () {
      messageActive()
    })
  } else {
    tagText.select()
    navigator.clipboard.writeText($target.innerText);
    messageActive()
  }
}

function messageActive () {
  message.classList.add('is-active')
  setTimeout(() => {
    message.classList.remove('is-active')
  }, 1600)
}


// テキストをクリップボードへコピー2
const copyButton2 = document.getElementById('copyButton2')
const tagText2 = document.getElementById('tagText2')
const message2 = document.getElementById('message2')

copyButton2.addEventListener('click', () => {
  const tagValue = tagText2.value
  copyToClipboard2(tagValue)
})

function copyToClipboard2 (tagValue) {
  if (navigator.clipboard) {
    return navigator.clipboard.writeText(tagValue).then(function () {
      message2Active()
    })
  } else {
    tagText2.select()
    navigator.clipboard.writeText($target.innerText);
    message2Active()
  }
}

function message2Active () {
  message2.classList.add('is-active')
  setTimeout(() => {
    message2.classList.remove('is-active')
  }, 1600)
}