$(document).ready(function () {
    $('.btn').on('mouseenter', function(e) {
			var parentOffset = $(this).offset(),
      		relX = e.pageX - parentOffset.left,
      		relY = e.pageY - parentOffset.top;
			$(this).find('.btn__hover').css({top:relY, left:relX})
    }).on('mouseout', function(e) {
			var parentOffset = $(this).offset(),
      		relX = e.pageX - parentOffset.left,
      		relY = e.pageY - parentOffset.top;
    	$(this).find('.btn__hover').css({top:relY, left:relX})
    });

    $('.accordeon').on('click', '.accordeon__title', function(e){
        var content = $(this).parent().find('.accordeon__content'),
            item = $(this).parent();

        if(item.hasClass('active')){
            item.removeClass('active').find('.accordeon__content').slideUp('fast');
            return;
        }else{
            $('.accordeon__item.active').removeClass('active').find('.accordeon__content').slideUp('fast');
        }

        item.addClass('active')
        content.slideDown('fast')
    })

    $('.slider').slick({
        dots: false,
        infinite: true,
        speed: 300,
        slidesToShow: 1,
        adaptiveHeight: true
    });

    $('.main-nav__toggler').on('click', function(){
        $(this).toggleClass('active');
        $('.main-nav').toggleClass('active');
    })

    $('.privacy-policy').on('click', function(){
        $.ajax({
            url: '/core/get_privacy_policy.php',
            type: 'GET',
            success: function(data){
                $('.modal__content').html(data);
            },
            error: function(data){
                $('.modal__content').html('Ooops, something went wrong...');
            }
        })
        openModal();
    })

    $('.section-map__open').on('click', function(){
        $('.modal__content').html('<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1792.0045886272578!2d16.597402697490928!3d49.17139276194564!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x471295a6d4c2faef%3A0x4ba8be7b849e4ded!2zTG9uZMO9bnNrw6kgbsOhbS4sIDYzOSAwMCBCcm5vLXN0xZllZCwgQ3plY2hpYQ!5e0!3m2!1sen!2sru!4v1581427340998!5m2!1sen!2sru" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen=""></iframe>')
        openModal();
    })

    $('.overlay').on('click', function(){
        closeModal();
    })

    $('.modal__close').on('click', function(){
        closeModal();
    })

    $(window).on('scroll', function(e){
        var f = $('.first-section').height();
        if($(this).scrollTop() > f && !($('.main-header').hasClass('scrolled'))){
            $('.main-header').addClass('scrolled')
            $('.main-nav__toggler').addClass('scrolled')
        }else if($(this).scrollTop() < f && $('.main-header').hasClass('scrolled')){
            $('.main-header').removeClass('scrolled')
            $('.main-nav__toggler').removeClass('scrolled')
        }
    })

    $('.js-scroll>a').on('click', function(e){
        e.preventDefault();
        var id  = $(this).attr('href'),
            top = $(id).offset().top;
        $('body,html').animate({scrollTop: top}, 1500);
    })

    function openModal(){
        $('.modal').removeClass('dn');
        $('.overlay').removeClass('dn');
        $('html').addClass('active-modal')
        setTimeout(()=>{
            $('.modal').addClass('active');
            $('.overlay').addClass('active');
        },10)
    }

    function closeModal(){
        $('.modal').removeClass('active');
        $('.overlay').removeClass('active');
        $('html').removeClass('active-modal')
        setTimeout(()=>{
            $('.modal').find('.modal__content').text('')
            $('.modal').addClass('dn');
            $('.overlay').addClass('dn');
        },500)
    }
});