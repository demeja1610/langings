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

(function (ELEMENT) {
  ELEMENT.matches =
    ELEMENT.matches ||
    ELEMENT.mozMatchesSelector ||
    ELEMENT.msMatchesSelector ||
    ELEMENT.oMatchesSelector ||
    ELEMENT.webkitMatchesSelector;
  ELEMENT.closest =
    ELEMENT.closest ||
    function closest(selector) {
      if (!this) return null;
      if (this.matches(selector)) return this;
      if (!this.parentElement) {
        return null;
      } else return this.parentElement.closest(selector);
    };
})(Element.prototype);

(function (arr) {
  arr.forEach(function (item) {
    if (item.hasOwnProperty("remove")) {
      return;
    }
    Object.defineProperty(item, "remove", {
      configurable: true,
      enumerable: true,
      writable: true,
      value: function remove() {
        if (this.parentNode === null) {
          return;
        }
        this.parentNode.removeChild(this);
      },
    });
  });
})([Element.prototype, CharacterData.prototype, DocumentType.prototype]);

window.addEventListener("DOMContentLoaded", () => {
  new LazyLoad({ elements_selector: ".lazy" });

  new WOW().init();

  new SmoothScroll('a[href*="#"]');

  if (document.querySelector(".accordeon")) {
    new Accordion(".accordeon", {
      aria: false,
      duration: 300,
    });
  }
  circleProgress(".canvas-counter");

  document.querySelectorAll(".anchor-link").forEach((link) => {
    link.addEventListener("click", () => {
      closeMenu();
      closeOverlay();
      closeAllModals();
    });
  });

  document.querySelectorAll(".parallax").forEach((item) => {
    new Parallax(item, {
      hoverOnly: true,
      scalarX: 20,
      scalarY: 20,
      selector: ".layer",
      calibrateX: true,
      calibrateY: true,
    });
  });

  window.addEventListener("scroll", () => {
    if (
      (document.body.scrollTop || document.documentElement.scrollTop > 0) &&
      !document
        .querySelector(".main-header")
        .classList.contains("main-header--light")
    ) {
      document
        .querySelector(".main-header")
        .classList.add("main-header--light");
      document
        .querySelector(".navbar-nav")
        .lastChild.querySelector(".nav-link")
        .classList.add("btn", "btn--small");
    } else if (
      (document.body.scrollTop || document.documentElement.scrollTop <= 0) &&
      document
        .querySelector(".main-header")
        .classList.contains("main-header--light")
    ) {
      document
        .querySelector(".main-header")
        .classList.remove("main-header--light");
      document
        .querySelector(".navbar-nav")
        .lastChild.querySelector(".nav-link")
        .classList.remove("btn", "btn--small");
    }
  });

  if(document.querySelector(".contact-form__phone")){
    document.querySelectorAll(".contact-form__phone").forEach((input) => {
        input.addEventListener("input", mask, false);
    });
  }

  if(document.querySelector('.js_recaptcha')){
    // подгрузка рекапчи по требованию, сделано для того чтобы pagespeed не ругался на скорость
    document.querySelectorAll('.js_recaptcha').forEach(item=>{
      item.addEventListener('click', reCaptchaAdd)
    })
  }

  document.querySelectorAll(".policy-trigger").forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      getPolicy();
    });
  });

  document.querySelector(".overlay").addEventListener("click", () => {
    closeOverlay();
    if (document.querySelector(".modal.active")) {
      closeAllModals();
    }
    if (document.querySelector("body").classList.contains("active-menu")) {
      closeMenu();
    }
  });

  document.querySelectorAll(".modal__close").forEach((btn) => {
    btn.addEventListener("click", function () {
      closeModal(this.parentElement);
    });
  });

  document.querySelectorAll(".contact-form__send").forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      let form = this.parentElement.parentElement;
      let data = {};
      data["grecaptcha_id"] = form.querySelector(".grecapcha").id;

      form.querySelectorAll("[data-name]").forEach((input) => {
        data[input.getAttribute("data-name")] = input.value || input.innerHTML;
      });
      if (check_contact_form(data)) {
        new NotificationModal(
          'Это шаблон сайта, на нем отключена возможность отправлять письма. <br>Если вам понравилась работа, связаться с разработчиком можно на <a href="http://nima-dev.wp/contact" target="_blank" style="font-size: 18px;color: #E40045;display: block;text-align:center;">официальном сайте</a>'
        );
        // sendMail(data, form);
      }
    });
  });

  document.querySelector(".header-toggler").addEventListener("click", function () {
    if (!document.querySelector("body").classList.contains("active-menu")) {
        openMenu();
    if (
        !document.querySelector("body").classList.contains("active-overlay")
    ) {
        showOverlay();
    }
    } else {
    closeMenu();
    if (!document.querySelector(".modal.active")) {
        closeOverlay();
    }
    }
  });
});

var circleProgress = function (selector) {
  var wrapper = document.querySelectorAll(selector);

  wrapper.forEach(function (wrapper, i) {
    var canvas = wrapper.querySelector("canvas"),
      wrapperWidth = parseInt(window.getComputedStyle(wrapper).width),
      wrapperHeight = wrapperWidth;

    wrapper.style.height = canvas.style.width = canvas.style.height =
      wrapperWidth + "px";
    canvas.width = `${wrapperWidth * 2}`;
    canvas.height = `${wrapperHeight * 2}`;

    var wrapperHeight = wrapperWidth,
      percent = canvas.getAttribute("data-cp-percentage"),
      context = canvas.getContext("2d"),
      lineWidth = canvas.getAttribute("data-cp-thickness")
        ? parseInt(canvas.getAttribute("data-cp-thickness"))
        : 25,
      linecap = canvas.getAttribute("data-cp-linecap")
        ? canvas.getAttribute("data-cp-linecap")
        : "round",
      centerX = canvas.width / 2,
      centerY = canvas.height / 2,
      radius = canvas.width / 2 - lineWidth,
      strokeColor = canvas.getAttribute("data-cp-stroke-color")
        ? canvas.getAttribute("data-cp-stroke-color")
        : "#ddd",
      newPercent = 0,
      speed = 1,
      from = 0,
      to = percent,
      duration = canvas.getAttribute("data-cp-duration")
        ? canvas.getAttribute("data-cp-duration")
        : 1500,
      start = new Date().getTime(),
      strokeStyle = canvas.getAttribute("data-cp-color"),
      text = wrapper.querySelector(".cp-percentage");

    function animate() {
      requestAnimationFrame(animate);
      var time = new Date().getTime() - start;
      if (time <= duration) {
        var x = easeInOutQuart(time, from, to - from, duration);
        newPercent = x;
        text ? (text.innerHTML = Math.round(newPercent) + " %") : 0;
        drawArc();
      }
    }

    function drawArc() {
      var circleStart = 1.5 * Math.PI;
      var circleEnd = circleStart + (newPercent / 50) * Math.PI;
      context.clearRect(0, 0, canvas.width, canvas.height);
      context.beginPath();
      context.arc(centerX, centerY, radius, circleStart, 4 * Math.PI, false);
      context.lineWidth = lineWidth;
      context.strokeStyle = strokeColor;
      context.lineCap = linecap;
      context.stroke();
      context.beginPath();
      context.arc(centerX, centerY, radius, circleStart, circleEnd, false);
      context.lineWidth = lineWidth;
      context.strokeStyle = strokeStyle;
      context.stroke();
    }

    var update = function () {
      animate();
    };
    update();
  });

  function easeInOutQuart(t, b, c, d) {
    if ((t /= d / 2) < 1) return (c / 2) * t * t * t * t + b;
    return (-c / 2) * ((t -= 2) * t * t * t - 2) + b;
  }
};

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

function openMenu() {
  document.querySelector("body").classList.add("active-menu");
}

function closeMenu() {
  document.querySelector("body").classList.remove("active-menu");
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

function check_contact_form(data) {
  let s = check_fields(data);
  if (s && grecaptcha.getResponse(eval(data.grecaptcha_id))) {
    return true;
  } else if (s && !grecaptcha.getResponse(eval(data.grecaptcha_id))) {
    show_notification(`Проверка на робота не пройдена!`);
    return false;
  }
}

function check_fields(data) {
  let ar = Object.keys(data);
  let k = 0;
  for (let i = 0; i < ar.length; i++) {
    if (
      (data[ar[i]] == "" ||
        data[ar[i]].length == 0 ||
        (ar[i] == "Телефон" && data[ar[i]].length < 16)) &&
      ar[i] != "Сообщение"
    ) {
      show_notification(`Поле "${ar[i]}" заполнено неверно!`);
      break;
    } else {
      k++;
    }
  }

  if (k == ar.length) {
    return true;
  } else {
    return false;
  }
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

function sendMail(data, form) {
  let xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4) {
      if (this.status == 200 && xhttp.responseText == "ok") {
        show_notification(
          "Спасибо. Мы свяжемся с вами в ближайшее время",
          "success"
        );
        form.reset();
        grecaptcha.reset(eval(data.grecaptcha_id));
        closeAllModals();
        if (!document.querySelector("body").classList.contains("active-menu")) {
          closeOverlay();
        }
        console.log(xhttp.responseText);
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

let reCaptchaAdd = function () {
  let head = document.getElementsByTagName("head")[0];
  let script = document.createElement("script");
  script.type = "text/javascript";
  script.src =
    "https://www.google.com/recaptcha/api.js?onload=renderReCaptcha&render=explicit";
  head.appendChild(script);

  document.querySelectorAll(".js_recaptcha").forEach((item) => {
    item.removeEventListener("click", reCaptchaAdd);
  });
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
