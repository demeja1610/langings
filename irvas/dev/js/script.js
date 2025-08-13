window.addEventListener("DOMContentLoaded", () => {
  window.addEventListener('scroll', setMap);
  getBodyScrollTop() > 1500 && setMap();

  // инициализация таймеров
  document.querySelectorAll(".timer").forEach((item) => {
    countdown(item, "06/12/2022 09:06:00 PM");
  });

  // ленивая подгрузка изображений
  new LazyLoad({ elements_selector: ".lazy" });

  // инициализация, настройка и монтирование сайдеров
  if(document.querySelector('#splide')){
    let slider1 = new Splide( '#splide', {
      type : 'loop'
    }).mount();

    slider1.on('move', function() {
      document.querySelector('.glazing__type.active').classList.remove('active');
      document.querySelector(`.glazing__type[data-type="${slider1.index}"]`).classList.add('active');
    } );

    document.querySelectorAll('.trim__type').forEach(item=>{
      item.addEventListener('click', ()=>{
        document.querySelector('.trim__type.active').classList.remove('active');
        item.classList.add('active');
        slider2.go(item.getAttribute('data-type'));
      })
    })
  }

  if(document.querySelector('#splide2')){
    let slider2 = new Splide( '#splide2', {
      type : 'loop',
      width : "67%",
      lazyLoad : true,
      arrows : false,
      breakpoints : {
        960 : {
          width : "100%",
        }
      }
    }).mount();

    slider2.on('move', function() {
      document.querySelector('.trim__type.active').classList.remove('active');
      document.querySelector(`.trim__type[data-type="${slider2.index}"]`).classList.add('active');
    });

    document.querySelectorAll('.glazing__type').forEach(item=>{
      item.addEventListener('click', ()=>{
        document.querySelector('.glazing__type.active').classList.remove('active');
        item.classList.add('active');
        slider1.go(item.getAttribute('data-type'));
      })
    })
  }

  // маска для телефона
  document.querySelectorAll('[name="phone"]').forEach((input)=>{
		input.addEventListener('input', mask, false)
  });
  
  // header
  document.querySelector('.main-header__toggler').addEventListener('click', open_menu);

  // просмотр изображений в лайтбоксе
  document.querySelector("body").addEventListener("click", function (e) {
    if (e.target.classList.contains("lightbox")) {
      let full = e.target.hasAttribute("data-full")
        ? e.target.getAttribute("data-full")
        : 0;
      if (!full) {
        full =
          e.target.tagName == "PICTURE"
            ? e.target.querySelector("img").getAttribute("src")
            : e.target.getAttribute("src");
      }
      e.preventDefault();
      lightGallery(e.target, {
        dynamic: true,
        dynamicEl: [
          {
            src: full,
          },
        ],
        speed: 400,
      });
    }
  });

  // модалки
  document.querySelectorAll('.js_trigger_call').forEach(item=>{
    item.addEventListener('click', function(e){
      openModal(item, document.querySelector('.modal'));
    })
  })

  // закрытие модалок
  document.querySelector('.overlay').addEventListener('click', function(e){
    document.querySelectorAll('.modal.active').forEach(item=>{
      closeModal(item);
    })
  })

  document.querySelectorAll('.modal__close').forEach(item=>{
    item.addEventListener('click', function(e){
      closeModal(item.parentElement);
    })
  })

  // отправка формы
  document.querySelectorAll('.contact-form__send').forEach(item=>{
    item.addEventListener('click', function(e){
      e.preventDefault();
      let form = item.closest('form');
      let name = form.querySelector('[name="name"]');
      let phone = form.querySelector('[name="phone"]');

      if(checkField(name) && checkField(phone)){
        show_notification('Спасибо. Ваша заявка принята, с вами свяжутся в ближайшее время', 'success');
      }
    })
  })
});

function setCursorPosition(pos, elem) {
  elem.focus();
  if (elem.setSelectionRange) elem.setSelectionRange(pos, pos);
  else if (elem.createTextRange) {
    var range = elem.createTextRange();
    range.collapse(true);
    range.moveEnd("character", pos);
    range.moveStart("character", pos);
    range.select();
  }
}

function mask(event) {
  var matrix = "+7 (___) ___ ____",
    i = 0,
    def = matrix.replace(/\D/g, ""),
    val = this.value.replace(/\D/g, "");

  if (def.length >= val.length) val = def;
  this.value = matrix.replace(/./g, function (a) {
    return /[_\d]/.test(a) && i < val.length
      ? val.charAt(i++)
      : i >= val.length
      ? ""
      : a;
  });
  if (event.type == "blur") {
    if (this.value.length == 2) this.value = "";
  } else setCursorPosition(this.value.length, this);
}

function open_menu() {
  document.querySelector(".main-header").classList.toggle("active");
}

function countdown(wrapper, endDate, endPhrase) {
  let declOfNum = function (number, titles) {
    cases = [2, 0, 1, 1, 1, 2];
    return titles[
      number % 100 > 4 && number % 100 < 20
        ? 2
        : cases[number % 10 < 5 ? number % 10 : 5]
    ];
  };
  let days, hours, minutes, seconds;

  endDate = new Date(endDate).getTime();

  if (isNaN(endDate) || endDate < 0) {
    return;
    clearInterval(cd);
  }

  let cd = setInterval(calculate, 1000);

  function calculate() {
    let startDate = new Date().getTime();
    let timeRemaining = parseInt((endDate - startDate) / 1000);

    if (timeRemaining >= 0) {
      days = parseInt(timeRemaining / 86400);
      timeRemaining = timeRemaining % 86400;
      hours = parseInt(timeRemaining / 3600);
      timeRemaining = timeRemaining % 3600;
      minutes = parseInt(timeRemaining / 60);
      timeRemaining = timeRemaining % 60;
      seconds = parseInt(timeRemaining);

      wrapper.querySelector(
        ".timer__item--days .timer__item-count"
      ).innerHTML = parseInt(days, 10);
      wrapper.querySelector(
        ".timer__item--days .timer__item-text"
      ).innerHTML = declOfNum(days, ["день", "дня", "дней"]);
      wrapper.querySelector(
        ".timer__item--hours .timer__item-count"
      ).innerHTML = hours < 10 ? "0" + hours : hours;
      wrapper.querySelector(
        ".timer__item--hours .timer__item-text"
      ).innerHTML = declOfNum(hours, ["час", "часа", "часов"]);
      wrapper.querySelector(
        ".timer__item--minutes .timer__item-count"
      ).innerHTML = minutes < 10 ? "0" + minutes : minutes;
      wrapper.querySelector(
        ".timer__item--minutes .timer__item-text"
      ).innerHTML = declOfNum(minutes, ["минута", "минуты", "минут"]);
      wrapper.querySelector(
        ".timer__item--seconds .timer__item-count"
      ).innerHTML = seconds < 10 ? "0" + seconds : seconds;
      wrapper.querySelector(
        ".timer__item--seconds .timer__item-text"
      ).innerHTML = declOfNum(seconds, ["секунда", "секунды", "секунд"]);
    } else {
      wrapper.innerHTML = endPhrase ? endPhrase : "Время закончилось!";
      clearInterval(cd);
    }
  }
}

function fadeIn(el){
  el.classList.remove('dn');
  setTimeout(() => {
    el.classList.add('active');
  }, 10);
}

function fadeOut(el, time){
  el.classList.remove('active');
  setTimeout(() => {
    el.classList.add('dn');
  }, time);
}

function openModal(ref,modal){
  !document.querySelector('.overlay').classList.contains('active') && fadeIn(document.querySelector('.overlay'));
  !document.querySelector('body').classList.contains('active-modal') && document.querySelector('body').classList.add('active-modal');
  let title = ref.classList.contains('js_modal_count') ? "Рассчитать стоимость <strong>СО СКИДКОЙ</strong>" : "Закажите сейчас <strong>ОБРАТНЫЙ ЗВОНОК</strong>";
  let btnText = ref.classList.contains('js_modal_count') ? "РАССЧИТАТЬ СТОИМОСТЬ" : "Отправить заявку";
  modal.querySelector('.contact-form__title').innerHTML = title;
  modal.querySelector('.btn').innerHTML = btnText;
  fadeIn(modal);
}

function closeModal(modal){
  document.querySelectorAll('.modal').length <= 1 && fadeOut(document.querySelector('.overlay'), 300);
  document.querySelectorAll('.modal').length <= 1 && document.querySelector('body').classList.remove('active-modal');
  fadeOut(modal, 300);
}

function setMap(){
  if(document.querySelector('#map') && getBodyScrollTop() > 1500){
    document.querySelector('#map').innerHTML = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2235.2619907578405!2d37.60290921621989!3d55.92749598060046!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b53a0ac32d875f%3A0xe1064c1e68c2b74a!2sUlitsa%20Vystavochnaya%2C%2053%2C%20Veshki%2C%20Moskovskaya%20oblast&#39;%2C%20127543!5e0!3m2!1sen!2sru!4v1579702088781!5m2!1sen!2sru" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen=""></iframe>';
    window.removeEventListener('scroll', setMap, false);
  }
}

function getBodyScrollTop(){
  return self.pageYOffset || (document.documentElement && document.documentElement.scrollTop) || (document.body && document.body.scrollTop);
}

function checkField(el){
  let val = false;
  if(el.value != '' && el.value.length > 0){
    val = true;
  }
  
  if(el.getAttribute('name') == 'phone' && el.value.length < 17){
    val = false;
  }
  
  if(!val){
    el.classList.add('wrong');
    show_notification('Поле не заполнено или заполнено неверно!', 'error');
    setTimeout(() => {
      el.classList.remove('wrong');
    }, 1000);
  }
  return val;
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