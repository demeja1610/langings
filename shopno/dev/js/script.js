// polyfills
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
  
  window.addEventListener('scroll', setMap);
  getBodyScrollTop() > 1500 && setMap();

	window.addEventListener('scroll', ()=>{
		getBodyScrollTop() > 500 ? document.querySelector('.to-up-btn').classList.add('active') : document.querySelector('.to-up-btn').classList.remove('active');
	})

	document.querySelector('body').addEventListener('click', function(e){
		e.target.classList.contains('main-menu') && closeMenu();

		if (e.target.classList.contains("lightbox")) {
      let full = e.target.hasAttribute("data-full")
        ? e.target.getAttribute("data-full")
        : e.target.getAttribute('src');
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
	})

	if(document.querySelector('.about-us__slider')){
    let slider1 = new Splide( '.about-us__slider', {
      type : 'loop',
      lazyLoad : true,
      arrows : false
    }).mount();
  }

	if(document.querySelector('.testimonial__slider')){
    let slider2 = new Splide( '.testimonial__slider', {
      type : 'loop',
      lazyLoad : true
    }).mount();
  }

	document.querySelectorAll('a[href^="#"]').forEach(item=>{
		item.addEventListener('click', function(e) {
			e.preventDefault();
			toSection(item.getAttribute('href'));
			closeMenu();
		})
	})

	document.querySelector('.open-menu-btn').addEventListener('click',()=>{
		document.querySelector('body').classList.contains('active-menu') ? closeMenu() : openMenu();
	})

	document.querySelector('.to-up-btn').addEventListener('click',	toTop);

	document.querySelectorAll('.services__tale-btn').forEach(item=>{
		item.addEventListener('click', function(e){
			document.querySelector('.services__tale.active').classList.remove('active');
			e.target.closest('.services__tale').classList.toggle('active');
		})
	})
})

function openMenu(){
	document.querySelector('.main-menu').style.display = 'flex';
	setTimeout(() => {
		document.querySelector('body').classList.add('active-menu');
	}, 10);
}

function closeMenu(){
	document.querySelector('body').classList.remove('active-menu');
	setTimeout(() => {
		document.querySelector('.main-menu').style.display = 'none';
	}, 300);
}

function toTop(){
	var scroll = new SmoothScroll();
	scroll.animateScroll(0);
	scroll.destroy();
}

function toSection(id){
	var scroll = new SmoothScroll();
	scroll.animateScroll(document.querySelector(id));
	scroll.destroy();
}

function getBodyScrollTop(){
  return self.pageYOffset || (document.documentElement && document.documentElement.scrollTop) || (document.body && document.body.scrollTop);
}

function setMap(){
  if(document.querySelector('#map') && getBodyScrollTop() > 1500){
    document.querySelector('#map').innerHTML = '<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d781.5051437598426!2d-157.82761961217997!3d21.291807971086936!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7c006d920e939923%3A0xc14280caca5ae60e!2sParkside%20Tower!5e0!3m2!1sen!2sru!4v1591357081141!5m2!1sen!2sru" width="455" height="225" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>';
    window.removeEventListener('scroll', setMap, false);
  }
}