if ('NodeList' in window && !NodeList.prototype.forEach) {
    console.info('polyfill for IE11');
    NodeList.prototype.forEach = function (callback, thisArg) {
        thisArg = thisArg || window;
        for (var i = 0; i < this.length; i++) {
            callback.call(thisArg, this[i], i, this);
        }
    };
}

window.addEventListener('DOMContentLoaded', () => {
    new WOW().init();
    new LazyLoad({ elements_selector: ".lazy"});
    new SmoothScroll('a[href*="#"]');

    if(document.querySelector('.to-up')){
        window.addEventListener('scroll', ()=>{
          if(pageYOffset > 500){
            !(document.querySelector('.to-up').classList.contains('active')) ? document.querySelector('.to-up').classList.add('active') : 0;
          }else{
            document.querySelector('.to-up').classList.contains('active') ? document.querySelector('.to-up').classList.remove('active') : 0;
          }
        });
    }
});