// polylills
if (!Element.prototype.matches) {
  Element.prototype.matches = Element.prototype.msMatchesSelector || 
                              Element.prototype.webkitMatchesSelector;
}

if (!Element.prototype.closest) {
  Element.prototype.closest = function(s) {
    var el = this;

    do {
      if (Element.prototype.matches.call(el, s)) return el;
      el = el.parentElement || el.parentNode;
    } while (el !== null && el.nodeType === 1);
    return null;
  };
}

if ('NodeList' in window && !NodeList.prototype.forEach) {
  console.info('polyfill for IE11');
  NodeList.prototype.forEach = function (callback, thisArg) {
      thisArg = thisArg || window;
      for (var i = 0; i < this.length; i++) {
          callback.call(thisArg, this[i], i, this);
      }
  };
}

window.addEventListener('DOMContentLoaded', ()=>{
  new LazyLoad({elements_selector: ".lazy"});
  new WOW().init();

  setMap();
  GLightbox();

  window.addEventListener('scroll', setMap) // отложенная загрузка карты, если она есть на странице

  document.querySelectorAll('.js_modal_order').forEach(btn=>{
    if(btn){
      btn.addEventListener('click', ()=>{
        showModal('order');
      })
    }
  })
  document.querySelectorAll('.overlay').forEach(item=>{
    if(item){
      item.addEventListener('click', closeAllModals);
    }
  })
  document.querySelectorAll('.modal__close').forEach(btn=>{
    if(btn){
      btn.addEventListener('click', ()=>{
        closeModal(btn.parentElement);
      })
    }
  })
  document.querySelectorAll('.js_input_tel').forEach(input=>{
    if(input){
      IMask(input, {mask: '+{7}(000)000-00-00'});
    }
  });
  document.querySelectorAll('.js_form_submit').forEach(btn=>{
    if(btn){
      btn.addEventListener('click', function(e){
        e.preventDefault();
        let tel = btn.closest('form').querySelector('.js_input_tel');

        if(tel.value != '' && tel.value.length >=16){
          showModal('thank');
          new NotificationModal('Это шаблон сайта, на нем отключена возможность отправлять письма. <br>Если вам понравилась работа, связаться с разработчиком можно на <a href="http://nima-dev.wp/contact" target="_blank" style="font-size: 18px;color: #E40045;display: block;text-align:center;">официальном сайте</a>');
          btn.closest('form').reset();

          if(btn.closest('form').parentElement.parentElement.classList.contains('modal')){
            closeModal(tel.parentElement.parentElement.parentElement);
          }
        }else{
          if(!tel.classList.contains('wrong')){
            tel.classList.add('wrong');
            setTimeout(() => {
              tel.classList.remove('wrong')
            }, 1000);
          }
        }
      })
    }
  })
})

function setMap(){
  if(document.querySelector('#map')){
    var documentScrollTop = document.body.scrollTop || document.documentElement.scrollTop;

    if(documentScrollTop > 1500){
      var frame = `<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1139.5481070371802!2d61.29238315219403!3d55.16409280233373!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x43c59252d501470f%3A0x6fc5c036d8cac25e!2sUlitsa%20Akademika%20Korolova%2C%2038%2C%20Chelyabinsk%2C%20Chelyabinskaya%20oblast&#39;%2C%20454004!5e0!3m2!1sen!2sru!4v1589355243033!5m2!1sen!2sru" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>`
      document.querySelector('#map').innerHTML = frame;
      window.removeEventListener('scroll', setMap);
    }
  }
}

function showOverlay(){
  let overlay = document.querySelector('.overlay');

  if(overlay.classList.contains('dn')){
    overlay.classList.remove('dn');
    document.querySelector('body').classList.add('active-overlay');
  }
}

function closeOverlay(){
  let overlay = document.querySelector('.overlay');

  overlay.classList.add('overlay--disabled');
  document.querySelector('body').classList.remove('active-overlay');
  setTimeout(()=>{
    overlay.classList.add('dn');
    overlay.classList.remove('overlay--disabled')
  }, 300)
}

function showModal(type){
  var modal = document.querySelector(`.modal--${type}`);
  if(!(document.querySelector('body').classList.contains('active-overlay'))){
    showOverlay();
  }
  if(modal.classList.contains('dn')){
    modal.classList.remove('dn');
    modal.classList.add('active');
  }
}

function closeModal(modal){
  modal.classList.add('modal--disabled');
  modal.classList.remove('active');
  setTimeout(()=>{
    modal.classList.add('dn')
    modal.classList.remove('modal--disabled');
  }, 300)
  if(!(document.querySelector('body').classList.contains('active-menu')) && document.querySelector('.modal.active') <= 1){
    closeOverlay();
  }
}

function closeAllModals(){
  document.querySelectorAll('.modal.active').forEach(modal=>{
    modal.classList.add('modal--disabled');
    modal.classList.remove('active');
    setTimeout(()=>{
      modal.classList.add('dn')
      modal.classList.remove('modal--disabled');
    }, 300)
  })
  closeOverlay();
}