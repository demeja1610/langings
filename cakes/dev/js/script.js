if ('NodeList' in window && !NodeList.prototype.forEach) {
  console.info('polyfill for IE11');
  NodeList.prototype.forEach = function (callback, thisArg) {
    thisArg = thisArg || window;
    for (var i = 0; i < this.length; i++) {
      callback.call(thisArg, this[i], i, this);
    }
  };
}

var ua = window.navigator.userAgent; //Check the userAgent property of the window.navigator object
var msie = ua.indexOf('MSIE '); // IE 10 or older
var msedge = ua.indexOf('Edge/'); // EDGE
var trident = ua.indexOf('Trident/'); //IE 11

if(msie > 0 || trident > 0 || msedge > 0){
  document.querySelectorAll('source').forEach((pic)=>{
    pic.style.display = "none";
  })
}

if(msie > 0 || trident > 0){
  let svgPolyfill = document.createElement('script');
  svgPolyfill.setAttribute('src', 'js/svgxuse.min.js');
  document.querySelector('body').appendChild(svgPolyfill);
}

document.addEventListener("DOMContentLoaded", function(event) {

  if(window.innerWidth <= 1180){
    moveFooterSocial();
  }

  if(window.innerWidth <= 980){
    document.querySelector('.pick-deco__slider').querySelector('.slider__viewport').setAttribute('data-item-width', '200')
  }

  document.querySelector('.main-nav__toggle').addEventListener('click', function(){
    menuToggle(this);
  })

  let lazyLoadInstance = new LazyLoad({
    elements_selector: ".lazy"
  });

  let scroll = new SmoothScroll('a[href*="#"]');

  document.querySelectorAll('.pick-filling__pick').forEach((button)=>{
    button.addEventListener('click', function(){
      pickFilling(button)
    })
  });

  document.querySelectorAll('.pick-size__add, .pick-size__item').forEach((button)=>{
    button.addEventListener('click', function(){
      pickSize(button)
    })
  });

  document.querySelectorAll('.pick-deco__add, .pick-deco__slider-item').forEach((button)=>{
    button.addEventListener('click', function(){
      pickDeco(button)
    })
  })

  document.querySelectorAll('.privacy-policy').forEach((link)=>{
    link.addEventListener('click', function(e){
      e.preventDefault();
      var xhttp = new XMLHttpRequest();
      xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
          document.querySelector('.modal').querySelector('.modal__content').innerHTML += xhttp.responseText;
          activateOverlay();
          activateModal();
        }
      };
      xhttp.open("GET", "/core/get_privacy_policy.php", true);
      xhttp.send();
    })
  })

  document.querySelector('.overlay').addEventListener('click',()=>{
    disableOverlay();
    disableModal();
  })
  
  document.querySelector('.modal__close').addEventListener('click',()=>{
    disableOverlay();
    disableModal();
  })

  function activateOverlay() {
    var overlay = document.querySelector('.overlay');
    overlay.classList.remove('dn');
    setTimeout(()=>{
      overlay.classList.add('overlay--active')
    },1)
  }
  
  function activateModal() {
    var modal = document.querySelector('.modal');
    modal.classList.remove('dn');
    setTimeout(()=>{
      modal.classList.add('modal--active')
    },1)
  }
    
  function disableModal() {
    var modal = document.querySelector('.modal--active');
    modal.classList.remove('modal--active');
    setTimeout(()=>{
      if(modal.classList.contains('modal--thank')){
        modal.classList.remove('modal--thank');
      }
      modal.classList.add('dn')
      modal.querySelector('.modal__content').innerHTML = "";
    },300)
  }
  
  function disableOverlay() {
    var overlay = document.querySelector('.overlay--active');
    overlay.classList.remove('overlay--active');
    setTimeout(()=>{
      overlay.classList.add('dn')
    },300)
  }

  function pickFilling(button){
    let pick = button.parentElement.querySelector('.pick-filling__name').innerHTML,
        inp = document.querySelector('.individual-order__choice-picked--filling');
        inp.innerHTML = pick;

    checkOrderBtn();
  }

  function pickSize(button){
    let inp = document.querySelector('.individual-order__choice-picked--size'),
        pick;

    if(button.tagName == 'BUTTON'){
      pick = button.parentElement.querySelector('.pick-size__weight').innerHTML;
    }else{
      pick = button.querySelector('.pick-size__weight').innerHTML;
    }

    inp.innerHTML = pick;
    checkOrderBtn();
  }

  function pickDeco(button){
    let pick,
        inp = document.querySelector('.individual-order__choice-picked--deco');

    if(button.tagName == 'BUTTON'){
      pick = button.parentElement.querySelector('.pick-deco__name').innerHTML;
    }else{
      pick = button.querySelector('.pick-deco__name').innerHTML;
    }
    
    inp.innerHTML = pick;
    checkOrderBtn();
  }

  function checkOrderBtn(){
    let inp = document.querySelector('.individual-order__choice-picked--filling'),
        inp2 = document.querySelector('.individual-order__choice-picked--size'),
        inp3 = document.querySelector('.individual-order__choice-picked--deco'),
        button = document.querySelector('.individual-order__choice-order');
    if(inp.innerHTML !='' && inp2.innerHTML !='' && inp3.innerHTML !=''){
      button.disabled = false;
    }
  }

  function menuToggle(button){
    let menu = document.querySelector('.main-nav');
    
    if(!menu.classList.contains('main-nav--active')){
      menu.classList.remove('main-nav--disabled');
      menu.classList.add('df');
      menu.classList.add('main-nav--active');
      button.classList.add('main-nav__toggle--active')
    }else{
      menu.classList.add('main-nav--disabled');
      menu.classList.remove('main-nav--active');
      button.classList.remove('main-nav__toggle--active')
      setTimeout(()=>{
        menu.classList.remove('df');
      }, 300)
    } 
  }

  function moveFooterSocial () {
    let socials = document.querySelector('.main-footer__socials').cloneNode(true);
    document.querySelector('.main-footer__copy').appendChild(socials);
  }
});

