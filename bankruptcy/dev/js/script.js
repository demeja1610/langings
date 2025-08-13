if (!SVGElement.prototype.contains) {
  SVGElement.prototype.contains = HTMLDivElement.prototype.contains;
}

if ("NodeList" in window && !NodeList.prototype.forEach) {
  console.info("polyfill for IE11");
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

document.addEventListener("DOMContentLoaded", function (event) {
  new LazyLoad({ elements_selector: ".lazy" });
  new SmoothScroll('a[href*="#"]');
  new WOW().init();

  var slider1 = tns({
    container: "#first-section-slider",
    items: 1,
    controlsPosition: "bottom",
    navPosition: "bottom",
    loop: false,
    rewind: true,
    mouseDrag: true,
    speed: 500,
  });

  if (document.querySelector(".map__wrapper")) {
    // карты
    window.addEventListener("scroll", setMap); // отложенная загрузка карты, если она есть на странице
    setMap();

    if (document.querySelector(".map-section__enable")) {
      // включение/отключение управление картой
      document
        .querySelector(".map-section__enable")
        .addEventListener("click", toggleMapOverlay);
    }
  }

  if (document.querySelector(".contact-form__input--phone")) {
    document
      .querySelectorAll(".contact-form__input--phone")
      .forEach((input) => {
        input.addEventListener("input", mask, false);
      });
  }

  if(document.querySelector('.js_recaptcha')){
    // подгрузка рекапчи по требованию, сделано для того чтобы pagespeed не ругался на скорость
    document.querySelectorAll('.js_recaptcha').forEach(item=>{
      item.addEventListener('click', reCaptchaAdd)
    })
  }

  document.querySelectorAll(".enable-map").forEach((btn) => {
    btn.addEventListener("click", () => {
      toggleMapOverlay();
    });
  });

  document.querySelectorAll(".privacy-policy").forEach((btn) => {
    btn.addEventListener("click", () => {
      getPolicy();
    });
  });

  document.querySelectorAll(".modal__close").forEach((btn) => {
    btn.addEventListener("click", () => {
      closeModal(btn.parentElement);
    });
  });

  document.querySelectorAll(".contact-form__send").forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      let form = e.target.closest('form');
      let phone = form.querySelector('[name="phone"]');
      let data = {};

      if(phone.value == '' || phone.value.length == 0 || phone.value.length < 17 || phone.value.replace(/[^+\d]/g, '').length < 12){
        show_notification(`Поле "${phone.getAttribute('data-name')}" заполнено неверно!`)
        return 0;
      }

      if(!grecaptcha.getResponse(widgets[form.getAttribute('data-widget')])){
        show_notification(`Проверка на робота не пройдена!`);
        return 0;
      }

      data[phone.getAttribute('data-name')] = phone.value;
      sendMail(data, form, widgets[form.getAttribute('data-widget')]);
    });
  });

  document.querySelector(".overlay").addEventListener("click", () => {
    closeAllModals();
  });
});

function setMap() {
  var triggerSection = document.querySelector(".sixth-section").offsetTop,
    documentScrollTop =
      document.body.scrollTop || document.documentElement.scrollTop;

  if (documentScrollTop > triggerSection) {
    var s = document.createElement("script");
    s.setAttribute("type", "text/javascript");
    s.setAttribute("charset", "utf-8");
    s.setAttribute("async", "async");
    s.setAttribute(
      "src",
      "https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A7cc806d1227d28483d291657aaf934c6cf570950f349a4ac6faf2fc814d139e5&amp;width=100%25&amp;height=536&amp;lang=ru_RU&amp;scroll=true"
    );
    document.querySelector(".map__wrapper").appendChild(s);
    window.removeEventListener("scroll", setMap);
  }
}

function toggleMapOverlay() {
  let activateMapBtn = document.querySelector(".map__enable-map");
  let mapOverlay = document.querySelector(".map__overlay");
  let contactsPane = document.querySelector(".map__contacts");

  if (!activateMapBtn.classList.contains("active")) {
    activateMapBtn.classList.add("active");
    activateMapBtn.innerHTML = "Выключить управление картой";
    mapOverlay.classList.add("disabled");
    mapOverlay.style.transition = ".3s";
    mapOverlay.style.opacity = "0";

    if (contactsPane) {
      contactsPane.style.transition = ".3s";
      contactsPane.style.opacity = "0";
    }

    setTimeout(() => {
      mapOverlay.style.display = "none";

      if (contactsPane) {
        contactsPane.style.display = "none";
      }
    }, 300);
  } else {
    mapOverlay.style.display = null;

    if (contactsPane) {
      contactsPane.style.display = null;
    }

    setTimeout(() => {
      mapOverlay.style.opacity = "1";

      if (contactsPane) {
        contactsPane.style.opacity = "1";
      }
    }, 10);
    activateMapBtn.classList.remove("active");
    activateMapBtn.innerHTML = "Включить управление картой";
  }
}

function showOverlay() {
  let overlay = document.querySelector(".overlay");

  if (overlay.classList.contains("dn")) {
    overlay.classList.remove("dn");
    document.querySelector("html").classList.add("active-overlay");
  }
}

function closeOverlay() {
  let overlay = document.querySelector(".overlay");

  overlay.classList.add("disabled");
  document.querySelector("html").classList.remove("active-overlay");
  setTimeout(() => {
    overlay.classList.add("dn");
    overlay.classList.remove("disabled");
  }, 300);
}

function showModal(type) {
  var modal = document.querySelector(`.modal--${type}`);
  if (!document.querySelector("html").classList.contains("active-overlay")) {
    showOverlay();
  }
  if (modal.classList.contains("dn")) {
    modal.classList.remove("dn");
    modal.classList.add("active");
  }
}

function closeModal(modal) {
  modal.classList.add("disabled");
  modal.classList.remove("active");
  setTimeout(() => {
    modal.classList.add("dn");
    modal.classList.remove("disabled");
  }, 300);
  if (
    !document.querySelector("body").classList.contains("active-menu") &&
    document.querySelector(".modal.active") <= 1
  ) {
    closeOverlay();
  }
}

function closeAllModals() {
  document.querySelectorAll(".modal.active").forEach((modal) => {
    closeModal(modal);
  });
}

function getPolicy() {
  let wrapper = document
    .querySelector(".modal--policy")
    .querySelector(".modal__content");
  if (wrapper.innerHTML == "") {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        wrapper.innerHTML = xhttp.responseText;
      }
    };
    xhttp.open("POST", "/core/get_policy.php", false);
    xhttp.send();
  }
  showModal("policy");
}

function show_notification(text, className) {
  Toastify({
    text: text,
    duration: 5000,
    newWindow: true,
    close: true,
    gravity: "bottom", // `top` or `bottom`
    position: "right", // `left`, `center` or `right`
    stopOnFocus: true, // Prevents dismissing of toast on hover
    className: className,
  }).showToast();
}

function sendMail(data, form, recaptcha) {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4) {
      if (this.status == 200 && xhttp.responseText.substr(0,2) == 'ok') {
        show_notification(
          "Спасибо. Мы свяжемся с вами в ближайшее время",
          "success"
        );
        form.reset();
        grecaptcha.reset(recaptcha);
        closeAllModals();
        if (!document.querySelector("body").classList.contains("active-menu")) {
          closeOverlay();
        }
      } else {
        show_notification(
          "Ошибка! Сообщение не отправлено. Пожалуйста, обратитесь к владельцу сайта",
          "error"
        );
      }
    }
  };
  xhttp.open("POST", "/core/mail.php", true);
  xhttp.setRequestHeader(
    "Content-Type",
    "application/x-www-form-urlencoded; charset=UTF-8"
  );
  xhttp.send("client_data=" + JSON.stringify(data));
}

let reCaptchaAdd = function() {
	let head = document.getElementsByTagName('head')[0];
	let script = document.createElement('script');
	script.type = 'text/javascript';
  script.src = 'https://www.google.com/recaptcha/api.js?onload=renderReCaptcha&render=explicit';
  head.appendChild(script);
  
	document.querySelectorAll('.js_recaptcha').forEach(item=>{
    item.removeEventListener('click', reCaptchaAdd);
  })
};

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
