if ('NodeList' in window && !NodeList.prototype.forEach) {
  console.info('polyfill for IE11');
  NodeList.prototype.forEach = function (callback, thisArg) {
      thisArg = thisArg || window;
      for (var i = 0; i < this.length; i++) {
          callback.call(thisArg, this[i], i, this);
      }
  };
}

(function(ELEMENT) {
  ELEMENT.matches = ELEMENT.matches || ELEMENT.mozMatchesSelector || ELEMENT.msMatchesSelector || ELEMENT.oMatchesSelector || ELEMENT.webkitMatchesSelector;
  ELEMENT.closest = ELEMENT.closest || function closest(selector) {
      if (!this) return null;
      if (this.matches(selector)) return this;
      if (!this.parentElement) {return null}
      else return this.parentElement.closest(selector)
    };
}(Element.prototype));

(function (arr) {
  arr.forEach(function (item) {
    if (item.hasOwnProperty('remove')) {
      return;
    }
    Object.defineProperty(item, 'remove', {
      configurable: true,
      enumerable: true,
      writable: true,
      value: function remove() {
        if (this.parentNode === null) {
          return;
        }
        this.parentNode.removeChild(this);
      }
    });
  });
})([Element.prototype, CharacterData.prototype, DocumentType.prototype]);

window.addEventListener("DOMContentLoaded", function(event) {
  let lazyImages = new LazyLoad({elements_selector: ".lazy",}); // отложеная загрузка картинок
  new SmoothScroll('a[href*="#"]'); // плавный скролл 
  setCart();

  document.querySelector('body').addEventListener('click', function(e){
    if(e.target.classList.contains('mini-cart__item-button--minus')){
      changeCartItemCount('minus', e.target.closest('.mini-cart__item').getAttribute('data-id'));
    }

    if(e.target.classList.contains('mini-cart__item-button--plus')){
      changeCartItemCount('plus', e.target.closest('.mini-cart__item').getAttribute('data-id'));
    }

    if(e.target.classList.contains('mini-cart__item-remove')){
      removeCartItem(e.target.closest('.mini-cart__item').getAttribute('data-id'));
    }
  })

  document.querySelector('body').addEventListener('change', function(e){
    if(e.target.classList.contains('mini-cart__item-counter')){
      e.target.value = parseInt(e.target.value) == 0 ? "1" : onlyDigits(e.target.value);
      changeCartItemCount('change', e.target.closest('.mini-cart__item').getAttribute('data-id'), e.target.value)
    }
  })
  
  // маска для телефона
  if(document.querySelector('[name="phone"]')){
    document.querySelectorAll('[name="phone"]').forEach((input)=>{
      input.addEventListener('input', mask, false)
    });
  }

  // карта
  if(document.querySelector('.map__wrapper')){
    window.addEventListener('scroll', setMap) // отложенная загрузка карты, если она есть на странице
    setMap();

    if(document.querySelector('.map__activate')){ // включение/отключение управление картой
      document.querySelector('.map__activate').addEventListener('click', toggleMapOverlay);
    }
  }

  // кнопка наверх
  if(document.querySelector('.to-top')){
    window.addEventListener('scroll', function(){
      if(pageYOffset > 500 && window.innerWidth > 950){
        !(document.querySelector('.to-top').classList.contains('to-top--active')) ? document.querySelector('.to-top').classList.add('to-top--active') : 0;
      }else{
        document.querySelector('.to-top').classList.contains('to-top--active') ? document.querySelector('.to-top').classList.remove('to-top--active') : 0
      }
    });
  }

  // переключатель меню
  document.querySelector('.header-toggler').addEventListener('click', function(){
    toggleMenu();
  });

  // принажании убрать все модалки и пр
  document.querySelectorAll('.main-nav__link').forEach(btn=>{
    btn.addEventListener('click',()=>{
      if(document.querySelector('html').classList.contains('active-menu')){
        closeMenu();
        closeOverlay();
        closeAllModals();
      }
    })
  })

  // закрытие модалок по клику на о оверлей
  document.querySelector('.overlay').addEventListener('click', function(){
    closeOverlay()
    if(document.querySelector('.modal.active')){
      closeAllModals();
    }
    if(document.querySelector('html').classList.contains('active-menu')){
      closeMenu();
    }
    if(document.querySelector('html').classList.contains('cart-active')){
      toggleMinicart();
    }
    if(document.querySelector('html').classList.contains('place-order-active')){
      togglePlaceOrder();
    }
  })
  
  // открые модалок
  document.querySelectorAll('.js_order_call').forEach(item=>{
    item.addEventListener('click',()=>{
      showModal('order-call');
    })
  })
  
  // подгрузка рекапчи по требованию, сделано для того чтобы pagespeed не ругался на скорость
  document.querySelectorAll('.js_recaptcha').forEach(item=>{
    item.addEventListener('click', reCaptchaAdd)
  })

  // закрытие модалок на крестик
  document.querySelectorAll('.modal__close').forEach(function(btn){
    btn.addEventListener('click', function(){
      closeModal(btn.parentElement);
    })
  })

  // ajax политика
  document.querySelectorAll('.policy__trigger').forEach(btn=>{
    btn.addEventListener('click', getPolicy)
  })

  // модалка обратной связи
  document.querySelector('form#order-call .modal__send').addEventListener('click', function(e){
    e.preventDefault();
    
    let form = e.target.parentElement;
    let name = form.querySelector('[name="name"]');
    let phone = form.querySelector('[name="phone"]');
    let data = {};

    if(name.value == '' || name.value.length == 0){
      show_notification(`Поле "${name.getAttribute('data-name')}" заполнено неверно!`);
      return 0;
    }

    if(phone.value == '' || phone.value.length == 0 || phone.value.length < 17 || phone.value.replace(/[^+\d]/g, '').length < 12){
      show_notification(`Поле "${phone.getAttribute('data-name')}" заполнено неверно!`)
      return 0;
    }

    if(!grecaptcha.getResponse(widgets[form.getAttribute('data-widget')])){
      show_notification(`Проверка на робота не пройдена!`);
      return 0;
    }

    this.classList.add('loading');

    data[name.getAttribute('data-name')] = name.value;
    data[phone.getAttribute('data-name')] = phone.value;

    sendMail(data, form, widgets[form.getAttribute('data-widget')]);
  })

  // мини корзина
  document.querySelector('.mini-cart__toggler').addEventListener('click', toggleMinicart);

  document.querySelectorAll('.js_to_cart').forEach(item=>{
    item.addEventListener('click', ()=>{
      !item.closest('.shop__item').classList.contains('added') ? addToCart(item.closest('.shop__item').getAttribute('data-id')) : 0;
      item.closest('.shop__item').classList.add('added');
      item.innerHTML = "Добавлено";
    })
  })

  document.querySelector('.mini-cart__checkout').addEventListener('click', ()=>{
    togglePlaceOrder();
  });

  document.querySelector('.place-order__close').addEventListener('click', ()=>{
    togglePlaceOrder();
  });

  document.querySelector('.place-order__send').addEventListener('click', function(e){
    e.preventDefault();

    if(isEmptyCart()){
      show_notification(`Корзина пуста!`);
      return 0;
    }
    
    let form = this.closest('form');
    let name = form.querySelector('[name="name"]');
    let phone = form.querySelector('[name="phone"]');
    let data = {};
    let contacts = {};

    if(name.value == '' || name.value.length == 0){
      show_notification(`Поле "${name.getAttribute('data-name')}" заполнено неверно!`);
      return 0;
    }

    if(phone.value == '' || phone.value.length == 0 || phone.value.length < 17  || phone.value.replace(/[^+\d]/g, '').length < 12){
      show_notification(`Поле "${phone.getAttribute('data-name')}" заполнено неверно!`)
      return 0;
    }

    if(!grecaptcha.getResponse(widgets[form.getAttribute('data-widget')])){
      show_notification(`Проверка на робота не пройдена!`);
      return 0;
    }

    this.classList.add('loading');

    contacts[name.getAttribute('data-name')] = name.value;
    contacts[phone.getAttribute('data-name')] = phone.value;
    data["contacts"] = contacts;
    data['order'] = localStorage.getItem('cart');
    data['wishes'] = form.querySelector('[name="wishes"]').value;

    sendOrder(data, form, widgets[form.getAttribute('data-widget')]);
  });
});

function setMap(){
  var triggerSection = document.querySelector('section.advantages').offsetTop,
      documentScrollTop = document.body.scrollTop || document.documentElement.scrollTop;;

  if(documentScrollTop > triggerSection){
    var s = document.createElement('script');
    s.setAttribute('type', 'text/javascript');
    s.setAttribute('charset', 'utf-8');
    s.setAttribute('async', 'async');
    s.setAttribute('src', 'https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A2efa11db7927e827d937fdc6edf3ef4195415d0342fa2ba67268898de74934b5&amp;width=100%25&amp;height=520&amp;lang=ru_RU&amp;scroll=true');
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
    document.querySelector('html').style.paddingRight = `${scrollbarWidth()}px`;
    document.querySelector('html').classList.add('active-overlay');
  }
}

function closeOverlay(){
  if(
      !document.querySelector('.modal.active') &&
      !document.querySelector('html').classList.contains('active-menu')&&
      !document.querySelector('html').classList.contains('cart-active')
  ){
    let overlay = document.querySelector('.overlay');
    overlay.classList.add('overlay--disabled');
    document.querySelector('html').style.paddingRight = `0px`;
    document.querySelector('html').classList.remove('active-overlay');
    setTimeout(()=>{
      overlay.classList.add('dn');
      overlay.classList.remove('overlay--disabled')
    }, 300)
  }
}

function toggleMenu(){
  !document.querySelector('html').classList.contains('active-menu') ? openMenu() : closeMenu();
}

function openMenu(){
  document.querySelector('html').classList.add('active-menu');
  !document.querySelector('html').classList.contains('active-overlay') && showOverlay();
}

function closeMenu(){
  document.querySelector('html').classList.remove('active-menu');
  if(document.querySelector('html').classList.contains('active-overlay') && !document.querySelector('.modal.active')){
    closeOverlay();
  }
}

function showModal(type){
  var modal = document.querySelector(`.modal--${type}`);
  if(!(document.querySelector('html').classList.contains('active-overlay'))){
    showOverlay();
  }

  if(!(document.querySelector('html').classList.contains('active-modal'))){
    document.querySelector('html').classList.add('active-modal');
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

  if(!(document.querySelector('html').classList.contains('active-menu')) && document.querySelector('.modal.active') <= 1){
    closeOverlay();
  }

  if(document.querySelector('.modal.active') <= 1){
    document.querySelector('html').classList.remove('active-modal');
  }
}

function closeAllModals(){
  document.querySelectorAll('.modal.active').forEach(modal=>{
    closeModal(modal);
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

function sendMail(data, form, recaptcha){
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      show_notification("Спасибо. Мы свяжемся с вами в ближайшее время", 'success');
      form.reset();
      grecaptcha.reset(recaptcha);
      closeAllModals();
      document.querySelector('form#order-call .modal__send').classList.add('loading');
      if(!(document.querySelector('html').classList.contains('active-menu'))){
        closeOverlay();
      }
    }
  };
  xhttp.open("POST", "/core/mail.php", true);
  xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
  xhttp.send('client_data=' + JSON.stringify(data));
}

function show_notification(text, className, isInfinite){
  Toastify({
    text: text,
    duration: isInfinite ? -1 : 3000, 
    newWindow: true,
    close: true,
    gravity: "top", // `top` or `bottom`
    position: 'right', // `left`, `center` or `right`
    stopOnFocus: true, // Prevents dismissing of toast on hover
    className: className
  }).showToast();
}

function setCursorPosition(pos, elem) {
	elem.focus();
	if (elem.setSelectionRange) elem.setSelectionRange(pos, pos);
	else if (elem.createTextRange) {
			var range = elem.createTextRange();
			range.collapse(true);
			range.moveEnd("character", pos);
			range.moveStart("character", pos);
			range.select()
	}
}

function mask(event) {
	var matrix = "+7 (___) ___ ____",
			i = 0,
			def = matrix.replace(/\D/g, ""),
			val = this.value.replace(/\D/g, "");

	if (def.length >= val.length) val = def;
		this.value = matrix.replace(/./g, function(a) {
		return /[_\d]/.test(a) && i < val.length ? val.charAt(i++) : i >= val.length ? "" : a
	});
	if (event.type == "blur") {
			if (this.value.length == 2) this.value = ""
	} else setCursorPosition(this.value.length, this)
}

let reCaptchaAdd = function() {
	let head = document.getElementsByTagName('head')[0];
	let script = document.createElement('script');
	script.type = 'text/javascript';
  script.src = 'https://www.google.com/recaptcha/api.js?onload=renderReCaptcha&render=explicit';
  head.appendChild(script);
  
	document.querySelectorAll('.js_order_call').forEach(item=>{
    item.removeEventListener('click', reCaptchaAdd);
  })
};

function onlyDigits(val){
  return val.replace(/[^\d;]/g, '');
}

function toggleMinicart(){
  if(!document.querySelector('html').classList.contains('cart-active')){
    document.querySelector('.mini-cart').classList.add('active');
    document.querySelector('html').classList.add('cart-active');
    showOverlay();
  }else{
    document.querySelector('.mini-cart').classList.add('turnsoff');
    document.querySelector('.mini-cart').classList.remove('active');
    document.querySelector('html').classList.remove('cart-active');
    closeOverlay();
    setTimeout(() => {
      document.querySelector('.mini-cart').classList.remove('turnsoff');
    }, 500);
  }
}

function addToCart(id){
  if(id && id.length >= 1){
    let xhttp = new XMLHttpRequest();
    let data = new FormData;
    data.append('action', 'get_products');
    data.append('ids', id);

    xhttp.onreadystatechange = function() {
      if (this.readyState == 4){
        if(this.status == 200){
          let resp = xhttp.responseText
          
          try{
            resp = JSON.parse(resp);
          }catch(error){}

          if(typeof(resp) == "object"){
            setLocalCartItem(resp);
          }
        }else{
          show_notification('Ошибка, обратитесь в администратору сайта!');
        }
      }
    };
    xhttp.open("POST", wp_ajax.url, true);
    xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
    xhttp.send('action=get_products&id=' + id);
  }else{
    return false;
    // show_notification('Ошибка, обратитесь в администратору сайта!');
  }
}

function setLocalCartItem(localItem){
  let localCart = localStorage.getItem('cart');

  if(isEmptyCart()){
    localStorage.setItem('cart', JSON.stringify({}));
    localCart = localStorage.getItem('cart');
  }
  localCart = JSON.parse(localStorage.getItem('cart'))
  
  localItem.count = localCart[localItem.id] ? ++localCart[localItem.id]['count'] : 1;
  console.log(localItem);
  

  localCart[localItem.id] = localItem;
  localStorage.setItem('cart', JSON.stringify(localCart));
  setCartItem(localItem, localCart);
}

function setCartItem(localItem, localCart){
  let wrapper = document.querySelector('.js_cart_items');

  if(wrapper.querySelector(`.mini-cart__item[data-id="${localItem.id}"]`)){
    changeCartItemCount('plus', localItem.id);
  }else{
    let good = document.createElement('div');
    good.classList.add('mini-cart__item');
    good.setAttribute('data-id', localItem.id);
    let template = `<button class="mini-cart__item-remove"></button>
                    <picture class="mini-cart__item-image">
                      <source srcset="${localItem.images['webp']}" type="image/webp">
                      <img class="mini-cart__item-img" src="${localItem.images['img']}" alt="">
                    </picture>
                    <div class="mini-cart__item-content">
                      <h3 class="mini-cart__item-name">${localItem.title}</h3>
                      <div class="mini-cart__item-buttons">
                        <button class="mini-cart__item-button mini-cart__item-button--minus"></button>
                        <input type="number" min="1" class="mini-cart__item-counter" value="${localItem.count}">
                        <button class="mini-cart__item-button mini-cart__item-button--plus"></button>
                      </div>
                      <p class="mini-cart__item-cost">
                        <span class="mini-cart__item-price">${(localItem.sale && localItem.sale != '' ? localItem.sale : localItem.price) * localItem.count}</span>
                        <span class="mini-cart__item-currency"> ${localItem.currency}</span></p>
                    </div>`;
      good.innerHTML = template;
      if(!wrapper.querySelector('.mini-cart__item')){
        wrapper.innerHTML = '';
      }
      wrapper.appendChild(good);
      setCartItemsCount();
      setCartTotal(localCart);
  }
}

function setCartItemsCount(){
  let localCart = localStorage.getItem('cart');
  document.querySelectorAll('.js_cart_items_counter').forEach(item=>{
    let count = 0;
    if(!isEmptyCart()){
      count = Object.keys(JSON.parse(localStorage.getItem('cart'))).length;
    }
    item.innerHTML = count;
  })
}

function setCartItemCount(localItem){
  if(localItem){
    if(!(localItem.count <= 0)){
      let item = document.querySelector('.js_cart_items').querySelector(`.mini-cart__item[data-id="${localItem.id}"]`);
      item.querySelector('.mini-cart__item-counter').value = localItem.count;
      setCartItemCost(localItem)
    }
  }
}

function getCartItemCost(localItem){
  return parseInt(localItem.sale && localItem.sale != '' ? localItem.sale : localItem.price) * parseInt(localItem.count);
}

function setCartItemCost(localItem){
    let item = document.querySelector('.js_cart_items').querySelector(`.mini-cart__item[data-id="${localItem.id}"]`);
    item.querySelector('.mini-cart__item-price').innerHTML = getCartItemCost(localItem);
}

function setCart(){
  let localCart = localStorage.getItem('cart');
  if(isEmptyCart()){
    document.querySelector('.js_cart_items').innerHTML = '<span class="mini-cart__empty">Корзина пока пуста</span>';
    setCartItemsCount();
    setCartTotal();
    document.querySelectorAll(`.shop__item`).forEach(item=>{
      if(item.classList.contains('added')){
        item.classList.remove('added');
        item.querySelector('.js_to_cart').innerHTML = "Купить";
      }
    });
  }else{
    localCart = JSON.parse(localCart);
    Object.keys(localCart).forEach(num=>{
      if(document.querySelector(`.shop__item[data-id="${num}"]`)){
        document.querySelector(`.shop__item[data-id="${num}"]`).classList.add('added');
        document.querySelector(`.shop__item[data-id="${num}"]`).querySelector('.js_to_cart').innerHTML = "Добавлено";
      }
      setCartItem(localCart[num], localCart);
    });
  }
}

function changeCartItemCount(action, id, count){
  let localCart = localStorage.getItem('cart');

  if(isEmptyCart()){
    return false;
  }else{
    localCart = JSON.parse(localCart);
    let localItem = localCart[id];

    if(localItem && localItem.count){
      switch (action) {
        case "minus":
          if(parseInt(localItem.count) !== 1){
            localItem.count = --localItem.count;
          }
          break;
        case "plus":
          localItem.count = ++localItem.count;
          break;
        case "change":
          if(count){
            localItem.count = count >= 1 ? count : 1;
          }
          break;
        default:
          localItem.count = count >= 1 ? count : 1;
      }
      
      localStorage.setItem('cart', JSON.stringify(localCart));
      setCartItemCount(localItem);
      setCartTotal(localCart);
    }else{
      return false;
    }
  }
}

function removeCartItem(id){
  let localCart = localStorage.getItem('cart');

  if(isEmptyCart()){
    return false;
  }else{
    localCart = JSON.parse(localCart);

    if(localCart[id]){
      delete localCart[id];
      localStorage.setItem('cart', JSON.stringify(localCart));
      if(document.querySelector(`.shop__item[data-id="${id}"]`)){
        document.querySelector(`.shop__item[data-id="${id}"]`).classList.remove('added');
        document.querySelector(`.shop__item[data-id="${id}"]`).querySelector('.js_to_cart').innerHTML = "Купить";
      }
      document.querySelector(`.mini-cart__item[data-id="${id}"]`).remove();

      if(!document.querySelector('.mini-cart__item')){
        document.querySelector('.mini-cart__items').innerHTML = '<span class="mini-cart__empty">Корзина пока пуста</span>';
      }

      setCartTotal(localCart);
      setCartItemsCount();
    }else{
      return false;
    }
  }
}

function getCartTotal(localCart){
  let total = 0;
  if(!isEmptyCart()){
    Object.keys(localCart).forEach(id=>{
      total = total + getCartItemCost(localCart[id]);
    })
  }
  return total;
}

function setCartTotal(localCart){
  document.querySelectorAll('.js_cart_total').forEach(item=>{
    item.innerHTML = `${getCartTotal(localCart)} руб.`;
  })
}

function isEmptyCart(){
  let cart = localStorage.getItem('cart');
  let isEmpty = false;
  if(!cart){
    isEmpty = true;
  }else{
    cart = JSON.parse(cart);
    if(typeof(cart) == "object"){
      if(Object.keys(cart).length === 0){
        isEmpty = true;
      }else{
        isEmpty = false;
      }
    }
  }
  return isEmpty;
}

function togglePlaceOrder(){
  if(!isEmptyCart() && !document.querySelector('html').classList.contains('place-order-active')){
    document.querySelector('.place-order').classList.add('active');
    document.querySelector('html').classList.add('place-order-active');
    showOverlay();
    return;
  }

  if(isEmptyCart() && !document.querySelector('html').classList.contains('place-order-active')){
    show_notification('Корзина пуста');
  }else{
    document.querySelector('.place-order').classList.remove('active');
    document.querySelector('html').classList.remove('place-order-active');
    closeOverlay();
  }
}

function sendOrder(data, form, recaptcha){
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      if(xhttp.responseText == 'ok'){
        form.reset();
        grecaptcha.reset(recaptcha);
        localStorage.removeItem('cart');
        setCart();
        document.querySelector('html').classList.contains('cart-active') && toggleMinicart();
        document.querySelector('html').classList.contains('place-order-active') && togglePlaceOrder();
        show_notification("Спасибо за заказ. <br/>Мы свяжемся с вами в ближайшее время.", 'success')
      }else{
        show_notification("При отправке произошла ошибка.<br/> Обратитесь к владельцу сайта, свособы связи указаны в разделе 'Контакты'", 'error', 1)
      }
      document.querySelector('.place-order__send').classList.remove('loading');
    }
  };
  xhttp.open("POST", "/core/mail_order.php", true);
  xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
  xhttp.send('data=' + JSON.stringify(data));
}

function scrollbarWidth(){
  var documentWidth = parseInt(document.documentElement.clientWidth);
  var windowsWidth = parseInt(window.innerWidth);
  var scrollbarWidth = windowsWidth - documentWidth;
  return scrollbarWidth;
}