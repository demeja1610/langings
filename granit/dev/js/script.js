if ('NodeList' in window && !NodeList.prototype.forEach) {
  console.info('polyfill for IE11');
  NodeList.prototype.forEach = function (callback, thisArg) {
      thisArg = thisArg || window;
      for (var i = 0; i < this.length; i++) {
          callback.call(thisArg, this[i], i, this);
      }
  };
}

document.addEventListener("DOMContentLoaded", function(event) {
  new LazyLoad({
    elements_selector: ".lazy",
    
  }); // отложеная загрузка картинок
  let scroll = new SmoothScroll('a[href*="#"]'); // плавный скролл 
  var maskOptions = {
    mask: '+{7}(000)000-00-00'
  };

  document.querySelectorAll('.input-text--tel').forEach((input)=>{
    var mask = IMask(input, maskOptions);
  });

  if(document.querySelector('.map__wrapper')){ // карты
    window.addEventListener('scroll', setMap) // отложенная загрузка карты, если она есть на странице
    setMap();

    if(document.querySelector('.map__activate')){ // включение/отключение управление картой
      document.querySelector('.map__activate').addEventListener('click', toggleMapOverlay);
    }
  }

  if(document.querySelector('.to-top')){
    window.addEventListener('scroll', function(){
      if(pageYOffset > 500){
        !(document.querySelector('.to-top').classList.contains('to-top--active')) ? document.querySelector('.to-top').classList.add('to-top--active') : 0;
      }else{
        document.querySelector('.to-top').classList.contains('to-top--active') ? document.querySelector('.to-top').classList.remove('to-top--active') : 0
      }
    });
  }

  document.querySelector('.main-nav__toggle').addEventListener('click', function(){
    openMenu();
    showOverlay();
  });

  document.querySelectorAll('.main-nav__link').forEach(btn=>{
    btn.addEventListener('click',()=>{
      if(document.querySelector('body').classList.contains('active-menu')){
        closeMenu();
        closeOverlay();
        closeAllModals();
      }
    })
  })

  document.querySelector('.overlay').addEventListener('click', function(){
    closeOverlay()
    if(document.querySelector('.modal.active')){
      closeAllModals();
    }
    if(document.querySelector('body').classList.contains('active-menu')){
      closeMenu();
    }
  })

  document.querySelectorAll('.order-call').forEach(button=>{
    button.addEventListener('click', function() {
      showModal('order-call')
    });
  });

  document.querySelectorAll('.trigger-call').forEach(button=>{
    button.addEventListener('click', function() {
      showModal('order-call')
    });
  });

  document.querySelectorAll('.buy-trigger').forEach(button=>{
    button.addEventListener('click', function(e){
      e.preventDefault();
      document.querySelector('p.modal__trigger').innerHTML = button.parentNode.querySelector('.buy-trigger-name').innerHTML;
      showModal('buy');
    })
  });

  document.querySelectorAll('.modal__close').forEach(function(btn){
    btn.addEventListener('click', function(){
      closeModal(btn.parentElement);
    })
  })

  document.querySelectorAll('.policy__trigger').forEach(btn=>{
    btn.addEventListener('click', getPolicy)
  })

  document.querySelectorAll('.modal__send').forEach(button=>{
    button.addEventListener('click', function(e){
      e.preventDefault();
      new NotificationModal('Это шаблон сайта, на нем отключена возможность отправлять письма. <br>Если вам понравилась работа, связаться с разработчиком можно на <a href="http://nima-dev.wp/contact" target="_blank" style="font-size: 18px;color: #E40045;display: block;text-align:center;">официальном сайте</a>');
    })
  })

  document.querySelector('form#order-call .modal__send').addEventListener('click', function(){
    let form = this.parentElement;
    let data = {};
    form.querySelectorAll('[data-name]');
    form.querySelectorAll('[data-name]').forEach(input=>{
      data[input.getAttribute('data-name')] = input.value || input.innerHTML;
    })
    // if(check_order_call(data)){
    //   sendMail(data, form, widgetId1);
    // }
  })

  document.querySelector('form#buy-form .modal__send').addEventListener('click', function(){
    let form = this.parentElement;
    let data = {};
    form.querySelectorAll('[data-name]');
    form.querySelectorAll('[data-name]').forEach(input=>{
      data[input.getAttribute('data-name')] = input.value || input.innerHTML;
    })
    // if(check_buy(data)){      
    //   sendMail(data, form, widgetId2);
    // }
  })
});

function setMap(){
  var triggerSection = document.querySelector('section.advantages').offsetTop,
      documentScrollTop = document.body.scrollTop || document.documentElement.scrollTop;;

  if(documentScrollTop > triggerSection){
    var s = document.createElement('script');
    s.setAttribute('type', 'text/javascript');
    s.setAttribute('charset', 'utf-8');
    s.setAttribute('async', 'async');
    s.setAttribute('src', 'https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Aeb3b3f6726b0a44f8a67beaa7f8d5f42ae21d4d02dfd1ee7f28ca966c444f530&amp;width=100%25&amp;height=520&amp;lang=ru_RU&amp;scroll=true');
    document.querySelector('.map__wrapper').appendChild(s);
    window.removeEventListener('scroll', setMap);
  }
}

function toggleMapOverlay(){
  let activateMapBtn = document.querySelector('.map__activate');
  let mapOverlay = document.querySelector('.map__overlay')
  let contactsPane = document.querySelector('.contacts-pane');

  if(!(activateMapBtn.classList.contains('map__activate--active'))){
    activateMapBtn.classList.add('map__activate--active');
    activateMapBtn.innerHTML = "Выключить управление картой";
    mapOverlay.classList.remove('map__overlay--active');
    mapOverlay.classList.add('map__overlay--disabled');
    contactsPane ? contactsPane.classList.add('dn') : 0;
    setTimeout(()=>{
      mapOverlay.classList.add('dn');
      contactsPane ? contactsPane.classList.add('contacts-pane--disabled') : 0;
    },300)
  }else{
    mapOverlay.classList.remove('dn');
    mapOverlay.classList.remove('map__overlay--disabled');
    mapOverlay.classList.add('map__overlay--active');
    contactsPane ? contactsPane.classList.remove('dn') : 0;
    contactsPane ? contactsPane.classList.remove('contacts-pane--disabled') : 0;
    activateMapBtn.classList.remove('map__activate--active')
    activateMapBtn.innerHTML = "Включить управление картой";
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

function openMenu(){
  document.querySelector('body').classList.add('active-menu');
}

function closeMenu(){
  document.querySelector('body').classList.remove('active-menu');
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
}

function getPolicy(){
  let wrapper = document.querySelector('.modal--policy').querySelector('.modal__content');
  if(wrapper.innerHTML == ''){
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        wrapper.innerHTML = xhttp.responseText;
      }
    };
    xhttp.open("POST", "/core/get_policy.php", false);
    xhttp.send();
  }
  showModal('policy');
}

function check_order_call(data){
  let s = check_fields(data);
  if(s && grecaptcha.getResponse(widgetId1)){
    return true;
  }else if(s && !(grecaptcha.getResponse(widgetId1))){
    show_notification(`Проверка на робота не пройдена!`);
    return false;
  }
}

function check_buy(data){
  let s = check_fields(data);
  if(s && grecaptcha.getResponse(widgetId2)){
    return true;
  }else if(s && !(grecaptcha.getResponse(widgetId2))){
    show_notification(`Проверка на робота не пройдена!`);
    return false;
  }
}

function check_fields(data){
  let ar = Object.keys(data);
  let k = 0;
  for(let i = 0; i < ar.length; i++){
    if((data[ar[i]] == '' || data[ar[i]].length == 0 || (ar[i] == "Телефон" && data[ar[i]].length < 16)) && ar[i] != "Пожелания"){
      show_notification(`Поле "${ar[i]}" заполнено неверно!`);
      break;
    }else{
      k++
    }
  }

  if(k == ar.length){
    return true;
  }else{
    return false;
  }
}

function sendMail(data, form, recaptcha){
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      show_notification("Спасибо. Мы свяжемся с вами в ближайшее время", 'success');
      form.reset();
      grecaptcha.reset(recaptcha);
      closeAllModals();
      if(!(document.querySelector('body').classList.contains('active-menu'))){
        closeOverlay();
      }
      console.log(xhttp.responseText);
    }
  };
  xhttp.open("POST", "/core/mail.php", true);
  xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
  xhttp.send('client_data=' + JSON.stringify(data));
}

function show_notification(text, className){
  Toastify({
    text: text,
    duration: 3000, 
    newWindow: true,
    close: true,
    gravity: "bottom", // `top` or `bottom`
    position: 'right', // `left`, `center` or `right`
    stopOnFocus: true, // Prevents dismissing of toast on hover
    className: className
  }).showToast();
}