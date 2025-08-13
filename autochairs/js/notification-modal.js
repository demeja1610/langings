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

function NotificationModal(text){
  text = (!text || text == "" || text.length == 0) ? "Hi there!" : text;

  var modal = document.createElement('div');
  var modalClose = document.createElement('button');
  var modalContent = document.createElement('div');
  var overlay = document.createElement('div');

  modal.classList.add('notification-modal');
  modalClose.classList.add('notification-modal__close');
  modalContent.classList.add('notification-modal__content');
  overlay.classList.add('notification-modal-overlay');

  modalContent.innerHTML = text;

  modalClose.addEventListener('click', function(){
    var modalV = this.parentElement;
    modalV.classList.add('close');
    document.querySelector('.notification-modal-overlay').classList.add('close');
    setTimeout(function(){
      modalV.remove();
      document.querySelector('.notification-modal-overlay').remove();
    }, 300)
     document.querySelector('html').removeAttribute('style');
  })

  overlay.addEventListener('click', function(){
    var overlayV = this;
    overlayV.classList.add('close');
    document.querySelector('.notification-modal').classList.add('close');
    setTimeout(function(){
      overlayV.remove();
      document.querySelector('.notification-modal').remove();
    }, 300)
     document.querySelector('html').removeAttribute('style');
  })

  modal.appendChild(modalClose);
  modal.appendChild(modalContent);
 
  if(!document.querySelector('.notification-modal')){
    document.querySelector('body').appendChild(overlay);
    document.querySelector('body').appendChild(modal);
    document.querySelector('html').style.overflow = "hidden";
  }
}