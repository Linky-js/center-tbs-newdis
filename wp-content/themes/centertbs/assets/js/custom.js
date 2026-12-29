function reachGoal(target) {
    try {
        ym(95460393, 'reachGoal', target);
    } catch (e) {
        console.warn('Ошибка при срабатывании цели ' + target);
    }
}
//Cookies
function setCookie(name, value, options = {}) {
	options = {
		path: '/',
		// при необходимости добавьте другие значения по умолчанию
	};

	if (options.expires instanceof Date) {
		options.expires = options.expires.toUTCString();
	}

	let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

	for (let optionKey in options) {
		updatedCookie += "; " + optionKey;
		let optionValue = options[optionKey];
		if (optionValue !== true) {
			updatedCookie += "=" + optionValue;
		}
	}

	document.cookie = updatedCookie;
}
// Инициализация после загрузки DOM
function initCustom() {

    // Согласие куки
    if (document.querySelector('#cookies-accept')) {

        document.querySelector('#cookies-accept').addEventListener('click', function () {

            setCookie('cookie_alert', '1');

            document.querySelector('#cookies').style.display = 'none';

        });

    }

}

if (document.readyState === 'loading') {

    document.addEventListener('DOMContentLoaded', initCustom);

} else {

    initCustom();

}


document.addEventListener('DOMContentLoaded', () => {
    const formBtns = document.querySelectorAll('button[data-callback]');
    formBtns.forEach(btn => {
        const callbackName = btn.dataset.callback;

        btn.addEventListener('click', () => {
            if (callbackName && typeof window[callbackName] === 'function') {
                window[callbackName](btn);
            } else {
                console.warn(`Функция ${callbackName} не найдена`);
            }
        });
    });
});
/**
 * Обработка форм с попапа
 *
 * @param token
 */
function onSubmitW23CallbackFormPopup(token) {
    const $form = $('#form-popup');
    const $phoneInput = $form.find('.phone-lang');

    let goalName = 'poluchit-consultaciyu';

    //Проверка номера телефона
    const placeholderLength = $phoneInput.attr('placeholder').length;
    const phoneLength = $phoneInput.val().length;
    if( phoneLength !== placeholderLength){
        return;
    }

    const $formType = $form.find('input[name="form-type"]');
    if ( $formType.length > 0 && $formType.val() === 'form-call'){
        goalName = 'zakazak-zvonok';
    }

    $.ajax({
        type: "POST",
        url: "/wp-content/themes/centertbs/template-parts/form-handler.php",
        data: $form.serialize(),
        success: function(data) {
            reachGoal(goalName);
            window.location.href = 'https://centertbs.ru/thanks/';
        }
    });
}

//Обработка форм со статичной формы
function onSubmitW23CallbackFormStatic(token) {
    const $form = $('#form-static');
    const $phoneInput = $form.find('.phone-lang');
    const $agreement = $form.find('.agreement');
    //Проверка номера телефона
    const placeholderLength = $phoneInput.attr('placeholder').length;
    const phoneLength = $phoneInput.val().length;
    if(phoneLength !== placeholderLength){
        return;
    }
    // Проверка согласия на обработку данных
    if (!$agreement.is(':checked')) {
        return;
    }
    $.ajax({
        type: "POST",
        url: "/wp-content/themes/centertbs/template-parts/form-handler.php",
        data: $form.serialize(),
        success: function(data) {
            reachGoal('ostavit-zayavku');
            window.location.href = 'https://centertbs.ru/thanks/';
        }
    });
}

$(document).ready(function() {
    let iti;
    const phoneInputClass = '.phone-lang';
    const input = document.querySelectorAll('.phone-lang');
    for (let elem of input) {
        iti = window.intlTelInput(elem, {
            countrySearch: false,
            formatOnDisplay: true,
            hiddenInput: 'full_number',
            preferredCountries: ['ru'],
            utilsScript: '/wp-content/themes/centertbs/assets/js/utils.js',
            customPlaceholder: function(placeholder, countryData) {
                if (countryData.iso2 === 'ru') {
                    return '8 (___) ___-__-__';
                }
                return placeholder;
            }
        });
    }

    $(phoneInputClass).on("countrychange", function(event) {
        iti = window.intlTelInputGlobals.getInstance(this);
        // Get the selected country data to know which country is selected.
        const selectedCountryData = iti.getSelectedCountryData();

        // Get an example number for the selected country to use as placeholder.
        newPlaceholder = intlTelInputUtils.getExampleNumber(selectedCountryData.iso2, true, intlTelInputUtils.numberFormat.INTERNATIONAL),

            // Reset the phone number input.
            iti.setNumber("");

        // Convert placeholder as exploitable mask by replacing all 1-9 numbers with 0s
        mask = newPlaceholder.replace(/[1-9]/g, "0");

        // Apply the new mask for the input
        $(this).mask(mask);
    });


    // When the plugin loads for the first time, we have to trigger the "countrychange" event manually,
    // but after making sure that the plugin is fully loaded by associating handler to the promise of the
    // plugin instance.

    iti.promise.then(function() {
        $(phoneInputClass).trigger("countrychange");
    });

});

if (typeof WOW !== 'undefined') {
    new WOW().init();
} else {
    console.warn('WOW.js не загружен');
}
$(document).ready(function () {
    const cards = document.querySelectorAll("#features .features__card");
    const cardsMako = document.querySelectorAll("#features-mako .features__card");
    $("#features .features__slider").on("init", function (event, slick, currentSlide) {
        for (let i = 0; i < slick.$slides.length; i++) {
            if (slick.$slides[i].classList.contains("slick-current")) {
                cards[i].classList.add("active");
            }
        }
    });
    $("#features-mako .features__slider").on("init", function (event, slick, currentSlide) {
        for (let i = 0; i < slick.$slides.length; i++) {
            if (slick.$slides[i].classList.contains("slick-current")) {
                cardsMako[i].classList.add("active");
            }
        }
    });
    $('.slider-nav').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        fade: true,
        arrows: false,
        // centerMode: true,
        // variableWidth: true,
    });
    $("#features .features__slider").on("afterChange", findCurInd);
    $("#features-mako .features__slider").on("afterChange", findCurIndMako);
    $('#features .features__slider').on('init', function (event, slick) {
        $('#features .features__slider-wrap .slick-pagin').html('<div class="slider-count"><span id="current">1</span>/<span id="total">' + slick.slideCount + '</span></div>');
    });
    $('#features-mako .features__slider').on('init', function (event, slick) {
        $('#features-mako .features__slider-wrap .slick-pagin').html('<div class="slider-count"><span id="current">1</span>/<span id="total">' + slick.slideCount + '</span></div>');
    });
    $("#features .features__slider").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        fade: true,
        appendArrows: $('#features .features__slider-wrap .title__btns'),
        prevArrow: $('#features .features__slider-wrap .title__btns .slick-prev'),
        nextArrow: $('#features .features__slider-wrap .title__btns .slick-next'),
        asNavFor: '#features .slider-nav',
        responsive: [

            {
                breakpoint: 1023,
                settings: {
                    adaptiveHeight: true
                }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
        ]
    });
    $("#features-mako .features__slider").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        fade: true,
        appendArrows: $('#features-mako .features__slider-wrap .title__btns'),
        prevArrow: $('#features-mako .features__slider-wrap .title__btns .slick-prev'),
        nextArrow: $('#features-mako .features__slider-wrap .title__btns .slick-next'),
        asNavFor: '#features-mako .slider-nav',
        responsive: [

            {
                breakpoint: 1023,
                settings: {
                    adaptiveHeight: true
                }
            }
            // You can unslick at a given breakpoint now by adding:
            // settings: "unslick"
            // instead of a settings object
        ]
    });
    const clickSelect = document.querySelectorAll('.select-wrapper select')
    clickSelect.forEach(item => {
        item.addEventListener('click', function () {
            item.parentElement.classList.toggle('active')
        })
    })
    function findCurInd() {
        let curInd = $("#features .features__slider").slick("slickCurrentSlide");
        for (let i = 0; i < cards.length; i++) {
            if (curInd == i) {
                cards[i].classList.add("active");
            } else cards[i].classList.remove("active");
        }
    }
    function findCurIndMako() {
        let curInd = $("#features-mako .features__slider").slick("slickCurrentSlide");
        for (let i = 0; i < cardsMako.length; i++) {
            if (curInd == i) {
                cardsMako[i].classList.add("active");
            } else cardsMako[i].classList.remove("active");
        }
    }
    for (let i = 0; i < cards.length; i++) {
        cards[i].addEventListener("click", function () {
            let ind = i;
            $("#features .features__slider").slick("slickGoTo", ind);
        });
    }
    for (let i = 0; i < cardsMako.length; i++) {
        cardsMako[i].addEventListener("click", function () {
            let ind = i;
            $("#features-mako .features__slider").slick("slickGoTo", ind);
        });
    }
    $('#features .features__slider')
        .on('afterChange', function (event, slick, currentSlide, nextSlide) {
            // finally let do this after changing slides
            $('#features .features__slider-wrap .slick-pagin').html('<div class="slider-count"><span id="current">' + (currentSlide + 1) + '</span>/<span id="total">' + slick.slideCount + '</span></div>');
        });

    $('#features-mako .features__slider')
        .on('afterChange', function (event, slick, currentSlide, nextSlide) {
            // finally let do this after changing slides
            $('#features-mako .features__slider-wrap .slick-pagin').html('<div class="slider-count"><span id="current">' + (currentSlide + 1) + '</span>/<span id="total">' + slick.slideCount + '</span></div>');
        });

    //Клик по кнопке вызова fancyBox и передача атрибутов в формы
    $('[data-fancybox]:not([data-fancybox="rutube"])').click(function () {
        var src = $(this).data('src'),
            formtitle = $(this).data('formtitle'),
            pagetitle = $(this).data('pagetitle'),
            formdesk = $(this).data('formdesk'),
            formtextarea = $(this).data('formtextarea'),
            formbtn = $(this).data('formbtn');

        $(src).find('.form-head').text(formtitle);
        $(src).find('.form-desk').text(formdesk);
        if (formtextarea.length > 0) {
            $(src).find('.form-textarea').css('display', 'block');
            $(src).find('.form-textarea label').text(formtextarea);
        } else {
            $(src).find('.form-textarea').css('display', 'none');
        }
        $(src).find('button[name="send"] span').text(formbtn);
        $(src).find('button[name="send"] span').text(formbtn);

        const type = $(src).find('input[name="form-type"]');
        if ( type.length > 0 ) {
            if (formtitle === 'Заказать звонок') {
                type.val('form-call');
            } else {
                type.val('');
            }
        }

        $(src).find('input[name="title"]').val(pagetitle);
    });

    // Обработка клика по ссылкам RuTube
    $('[data-fancybox="rutube"]').on('click', function(e) {
        e.preventDefault();

        const $el = $(this);
        const href = $el.attr('href') || $el.data('src');

        let videoId = null;
        const match = href.match(/rutube\.ru\/video\/([a-f0-9]+)\//i);
        if (match && match[1]) {
            videoId = match[1];
        }

        if (!videoId) {
            console.warn('Не удалось получить ID видео RuTube из:', href);
            return;
        }

        const embedUrl = 'https://rutube.ru/play/embed/' + videoId;

        if (typeof window.Fancybox !== 'undefined') {
            const instance = window.Fancybox.show([{
                src: embedUrl,
                type: 'iframe'
            }], {
                iframe: {
                    css: {
                        width: '100%',
                        height: '100%'
                    },
                    attr: {
                        allow: 'clipboard-write; autoplay'
                    }
                }
            });

            setTimeout(() => {
                const slide = instance?.selectedSlide || instance?.getSlide(0);

                if (slide && slide.el) {
                    $(slide.el).addClass('has-rutube');

                    const $content = $(slide.el).find('.fancybox__content');

                    if ($content.length) {
                        $content.css({
                            'aspect-ratio': '1.77778 / 1',
                            'height': 'auto',
                            'padding': '0',
                            'background': 'rgba(24, 24, 27, 0.9)'
                        });

                        const iframe = $content.find('iframe')[0];
                        if (iframe) {
                            // Проверяем, загружен ли iframe
                            if (iframe.readyState === 'complete') {
                                sendPlayCommand(iframe);
                            } else {
                                iframe.addEventListener('load', function() {
                                    sendPlayCommand(iframe);
                                });
                            }
                        }
                    }
                }
            }, 200);
        } else {
            console.warn('Fancybox не загружен');
        }
    });
});

function sendPlayCommand(iframe) {
    const playCommand = {
        type: 'player:play',
        data: {}
    };

    iframe.contentWindow.postMessage(JSON.stringify(playCommand), '*');
}


const progressBtns = document.querySelectorAll('.progress-btn');
progressBtns.forEach(btn => {
    btn.addEventListener('click', function () {
        this.classList.toggle('active');
        this.parentElement.classList.toggle('active');
        this.classList.contains('active') ? this.textContent = "Скрыть" : this.textContent = "Читать далее"
    });
});


$('.team-items .team__item-wrapper:nth-child(6)').nextAll().hide();
let countTeam = $('.team__item-wrapper').length;
if (countTeam > 6) {
    $('.btn-show').show()
    $('.btn-show').click(function () {
        $('.team-items .team__item-wrapper:nth-child(6)').nextAll().show();
        $(this).hide();
    });
} else {
    $('.btn-show').hide()
}


//Подключаем Yandex.SmarCaptcha

(function() {
    let smartCaptchaLoaded = false;

    function loadSmartCaptcha() {
        if (smartCaptchaLoaded) return;
        smartCaptchaLoaded = true;

        const script = document.createElement('script');
        script.src = 'https://smartcaptcha.cloud.yandex.ru/captcha.js';
        script.async = true;
        script.defer = true;

        document.head.appendChild(script);
    }

    function isPopupCallTrigger(target) {
        return target.closest('[data-src="#popup-call"]');
    }

    // Клик по кнопке открытия попапа
    document.addEventListener('click', function(e) {
        if (isPopupCallTrigger(e.target)) {
            loadSmartCaptcha();
        }
    }, { passive: true });

    // Наведение на десктопе
    document.addEventListener('mouseover', function(e) {
        if (isPopupCallTrigger(e.target)) {
            loadSmartCaptcha();
        }
    }, { passive: true });

    // Касание на мобилке
    document.addEventListener('touchstart', function(e) {
        if (isPopupCallTrigger(e.target)) {
            loadSmartCaptcha();
        }
    }, { passive: true });

    // Скролл на 1.5 экрана
    function checkScrollDepth() {
        const scrollTriggerPoint = window.innerHeight * 1.5;

        if (window.scrollY >= scrollTriggerPoint) {
            loadSmartCaptcha();

            window.removeEventListener('scroll', checkScrollDepth);
            window.removeEventListener('touchmove', checkScrollDepth);
        }
    }

    window.addEventListener('scroll', checkScrollDepth, { passive: true });
    window.addEventListener('touchmove', checkScrollDepth, { passive: true });
})();




// $(document).ready(function () {
//     const imgLinks = document.querySelectorAll('#reviews .image-section .btn-link')
//     imgLinks.forEach(item => {
//         item.addEventListener('click', function () {
//             item.parentElement.querySelector('.image').classList.toggle('active');
//             if (item.parentElement.querySelector('.image').classList.contains('active')) {
//                 item.textContent = "Скрыть"
//             } else {
//                 item.textContent = "Смотреть полностью"
//             }


//         })
//     })
// })
//
//
//


// Make sure to place this snippet in the footer or at least after
// the HTML input we're targeting.
