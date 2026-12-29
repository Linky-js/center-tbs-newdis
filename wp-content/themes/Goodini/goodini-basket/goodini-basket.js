class GoodiniBasket {
    constructor(settings) {
        this.coupons = new Array(); // Купоны
        this.currentCoupon = null;
        this.baskets = new Array(); // Массив всех корзин
        this.items = new Array(); // Массив всех товаров в корзине
        this.basketHTML = ""; // Шаблон корзины
        this.makingOrderHTML = ""; // Шаблон панели справа

        // Карточка товара
        this.classAddToBasket = settings.classAddToBasket
            ? settings.classAddToBasket
            : ".add-to-cart__gb";

        // Селекторы в корзине
        this.classBasket = settings.classBasket ? settings.classBasket : ".goodini-basket";
        this.classCountBasket = settings.classCountBasket ? settings.classCountBasket : ".count__gb";
        this.classInnerBasket = settings.classInnerBasket ? settings.classInnerBasket : ".inner__gb";
        this.classClearBasket = settings.classClearBasket ? settings.classClearBasket : ".clear__gb";
        this.classItemsBasket = settings.classItemsBasket ? settings.classItemsBasket : ".items__gb";
        this.classAmountBasket = settings.classAmountBasket
            ? settings.classAmountBasket
            : ".amount__gb";
        this.classAmountOldBasket = settings.classAmountOldBasket
            ? settings.classAmountOldBasket
            : ".old-amount__gb";
        this.classTextAmountBasket = settings.classTextAmountBasket
            ? settings.classTextAmountBasket
            : ".text-amount__gb";
        this.classTextAmountOldBasket = settings.classTextAmountOldBasket
            ? settings.classTextAmountOldBasket
            : ".text-old-amount__gb";
        this.classMakingOrderBasket = settings.classMakingOrderBasket
            ? settings.classMakingOrderBasket
            : ".making-order__gb";
        this.classBtnOrderBasket = settings.classBtnOrderBasket
            ? settings.classBtnOrderBasket
            : ".making-order__gb .button";
        this.classItem = settings.classItem ? settings.classItem : ".item__gb";
        this.classRemoveItem = settings.classRemoveItem ? settings.classRemoveItem : ".remove-item__gb";
        this.classPlusCountItem = settings.classPlusCountItem
            ? settings.classPlusCountItem
            : ".plus-count-item__gb";
        this.classMinusCountItem = settings.classMinusCountItem
            ? settings.classMinusCountItem
            : ".minus-count-item__gb";
        this.classCountItem = settings.classCountItem ? settings.classCountItem : ".count-item__gb";
        this.classPriceItem = settings.classPriceItem ? settings.classPriceItem : ".price-item__gb";
        this.classPriceOldItem = settings.classPriceOldItem
            ? settings.classPriceOldItem
            : ".old-price-item__gb";
        this.classCountPriceItem = settings.classCountPriceItem
            ? settings.classCountPriceItem
            : ".count-price-item__gb";
        this.classForm = settings.classForm ? settings.classForm : ".form__gb";
        this.classNameItem = settings.classNameItem ? settings.classNameItem : ".name-item__gb";
        this.classSkidkaBasket = settings.classSkidkaBasket
            ? settings.classSkidkaBasket
            : ".skidka__gb";
        this.classDostavkaBasket = settings.classDostavkaBasket
            ? settings.classDostavkaBasket
            : ".dostavka__gb";
        this.classItogoBasket = settings.classItogoBasket ? settings.classItogoBasket : ".itogo__gb";
        this.dostavkaPrice = settings.dostavkaPrice ? settings.dostavkaPrice : 0;

        this.variationCart = settings.variationCart ? settings.variationCart : ".variation-cart__gb";
        this.counterCart = settings.minusCounter ? settings.minusCounter : ".counter-cart__gb";
        this.minusCounterCart = settings.minusCounter
            ? settings.minusCounter
            : ".minus-counter-cart__gb";
        this.plusCounterCart = settings.plusCounterCart
            ? settings.plusCounterCart
            : ".plus-counter-cart__gb";
        this.oldPriceCart = settings.oldPriceCart ? settings.oldPriceCart : ".old-price-cart__gb";
        this.priceCart = settings.priceCart ? settings.priceCart : ".price-cart__gb";
        this.classMessageGoodiniBasket = settings.classMessageGoodiniBasket
            ? settings.classMessageGoodiniBasket
            : ".message-goodini-basket";

        this.classWrapperCoupon = settings.classWrapperCoupon
            ? settings.classWrapperCoupon
            : ".wrapper-coupon__gb";
        this.classInputCoupon = settings.classInputCoupon ? settings.classInputCoupon : ".coupon__gb";
        this.classButtonCoupon = settings.classButtonCoupon
            ? settings.classButtonCoupon
            : ".btn-coupon__gb";
        this.couponsItems = settings.coupons ? settings.coupons : null;
        this.classMessageCoupon = settings.classMessageCoupon
            ? settings.classMessageCoupon
            : ".message-coupon__gb";
        this.classActiveCoupons = settings.classActiveCoupon
            ? settings.classActiveCoupons
            : ".active-coupons__gb";
        this.classActiveCoupon = settings.classActiveCoupon
            ? settings.classActiveCoupon
            : ".active-coupon__gb";
        this.classRemoveCoupon = settings.classRemoveCoupon
            ? settings.classRemoveCoupon
            : ".remove-coupon__gb";

        // Настройки
        this.domain = settings.domain;
        this.cart = settings.cart;
        this.handler = settings.handler;
        this.thanks = settings.thanks;
        this.isInit = settings.isInit === false ? false : true;
        this.buttonAnimation = settings.buttonAnimation === true ? true : false;
        this.buttonReverse = settings.buttonReverse === true ? true : false;
        this.buttonReverseText = settings.buttonReverseText
            ? settings.buttonReverseText
            : "<span>Перейти в корзину</span>";
        this.classButtonReversed = settings.classButtonReversed ? settings.classButtonReversed : "btn";

        // Предустановки
        this.cookieName = settings.cookieName ? settings.cookieName : "gb";
        this.currency = settings.currency ? settings.currency : "руб.";
        this.minPrice = settings.minPrice ? settings.minPrice : 0;

        // Инициализация
        if (this.init) {
            this.init();
        }
    }

    /**
     * @method      init
     * @description Инициализируем всю работу экземпляра класса
     *              через промисы для асинхронности
     */
    async init() {
        // Проверяем существование корзин на странице
        this.checkBasketsInPage().then((resolve) => {
            // Добавляем слушатели
            this.addListeners();

            // Проверяем наличие товаров в куках
            this.checkCookie().then(() => {
                // Замена кнопко на ссылки
                if (this.buttonReverse) {
                    this.checkButtonForReversed();
                }
                this.addLoadingBasket();
                // Получаем HTML
                this.getHTML(this.items).then(() => {
                    // Корзины существуют на странице
                    if (resolve) {
                        // Вставляем HTML верстку корзины
                        this.setBasket().then(() => {
                            // Вставляем верстку оформления заказа
                            this.setMakingOrder();
                            // Производим рендер
                            this.render();
                            // Удаляем процесс загрузки
                            this.removeLoadingBasket();
                        });
                    }
                });
            });
        });
    }

    async couponLogic() {
        this.coupons = new Array();
        if (this.couponsItems !== null) {
            let coupons = JSON.parse(this.couponsItems);
            for (let coupon of coupons) {
                this.coupons.push({
                    name: coupon[0],
                    percent: coupon[1],
                });
            }
        }
    }

    async checkCoupon(valueInput) {
        for (let coupon of this.coupons) {
            if (atob(coupon.name.split("").reverse().join("")) === valueInput) {
                return coupon;
            }
        }
        return null;
    }

    async checkActiveCoupon() {
        this.couponLogic().then(() => {
            let couponSession = localStorage.getItem("coupon");
            if (couponSession !== null) {
                for (let coupon of this.coupons) {
                    if (atob(coupon.name.split("").reverse().join("")) === couponSession) {
                        this.activeCoupon(coupon);
                    }
                }
            }
        });
    }

    async emptyInputCoupon(e) {
        let currentBasket = e.closest(this.classBasket),
            messageElement = currentBasket.querySelector(this.classMessageCoupon);
        messageElement.innerHTML = "Введите промокод";
    }

    async errorCoupon(e) {
        let currentBasket = e.closest(this.classBasket),
            messageElement = currentBasket.querySelector(this.classMessageCoupon);
        messageElement.innerHTML = "Купон не найден";
    }

    async activeCoupon(coupon, e) {
        let couponName = atob(coupon.name.split("").reverse().join("")),
            couponPercent = atob(coupon.percent.split("").reverse().join("")),
            messageElements = document.querySelectorAll(this.classMessageCoupon),
            wrapperCoupon = document.querySelectorAll(this.classWrapperCoupon),
            inputsCoupon = document.querySelectorAll(this.classInputCoupon),
            activeElement = document.querySelectorAll(this.classActiveCoupons);
        for (let item of messageElements) {
            item.style.display = "none";
            item.innerHTML = "";
        }
        for (let item of wrapperCoupon) {
            item.style.display = "none";
        }
        for (let item of inputsCoupon) {
            item.value = "";
            item.setAttribute("value", "");
        }
        for (let item of activeElement) {
            item.innerHTML = `Активирован промокод:<br /><div class="${this.classActiveCoupon.slice(
                1
            )}"><span class="name-coupon__gb">${couponName}</span> скидка ${couponPercent}% <span class="${this.classRemoveCoupon.slice(
                1
            )}"><svg id="cancel" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21 4h-3.1A5.009 5.009 0 0 0 13 0h-2a5.009 5.009 0 0 0-4.9 4H3a1 1 0 0 0 0 2h1v13a5.006 5.006 0 0 0 5 5h6a5.006 5.006 0 0 0 5-5V6h1a1 1 0 0 0 0-2zM11 2h2a3.006 3.006 0 0 1 2.829 2H8.171A3.006 3.006 0 0 1 11 2zm7 17a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V6h12zm-8-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1zm4 0a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1z"></path></svg></span></div>`;
        }
        localStorage.setItem("coupon", couponName);
        this.currentCoupon = {name: couponName, percent: couponPercent};
    }

    async removeCoupon() {
        let messageElement = document.querySelectorAll(this.classMessageCoupon),
            wrapperCoupon = document.querySelectorAll(this.classWrapperCoupon),
            activeCoupons = document.querySelectorAll(this.classActiveCoupons);
        for (let item of messageElement) {
            item.style.removeProperty("display");
        }
        for (let item of wrapperCoupon) {
            item.style.removeProperty("display");
        }
        for (let item of activeCoupons) {
            item.innerHTML = "";
        }
        delete localStorage.coupon;
        this.currentCoupon = null;
    }

    checkButtonForReversed = () => {
        for (let button of document.querySelectorAll(this.classAddToBasket)) {
            let id = parseInt(button.getAttribute("data-id"));
            for (let item of this.items) {
                if (id === item.id) {
                    this.reverseButton(button);
                }
            }
        }
    };

    /**
     * @method      checkBasketsInPage
     * @description Проверяем существование корзин
     *              на странице по селектору
     * @return      {Promise(Boolean)}
     */
    async checkBasketsInPage() {
        let baskets = document.querySelectorAll(this.classBasket);
        if (baskets.length > 0) {
            this.baskets = baskets;
            return true;
        } else {
            return false;
        }
    }

    /**
     * @method      checkCookie
     * @description Получаем cookie
     *              и записываем их в переменную
     * @return      {Promise}
     */
    async checkCookie() {
        this.items = await this.getCookie();
    }

    /**
     * @method      getHTML
     * @description Получаем HTML разметку корзины с товарами внутри,
     *              формы оформления, верстку товара отдельно
     *              и записывает данные в переменные
     * @param       {Array}     items
     * @return      {Promise}
     */
    async getHTML(items) {
        await this.addLoadingBasket();
        // Получаем шаблон корзины
        await fetch(this.handler, {
            method: "POST",
            headers: {
                "Content-Type": "application/json;charset=utf-8",
            },
            body: JSON.stringify({template: "basket", items: items}),
        })
            .then((response) => response.text())
            .then((template) => {
                if (template.length > 0 && template !== null) {
                    this.basketHTML = template;
                } else {
                    console.log("Ошибка при получении корзины", template);
                }
            });
        // Получаем шаблон панели
        await fetch(this.handler, {
            method: "POST",
            headers: {
                "Content-Type": "application/json;charset=utf-8",
            },
            body: JSON.stringify({template: "making-order"}),
        })
            .then((response) => response.text())
            .then((template) => {
                if (template.length > 0 && template !== null) {
                    this.makingOrderHTML = template;
                } else {
                    console.log("Ошибка при получении панели", template);
                }
            });
    }

    /**
     * @method      setNewItemInBasket
     * @description Формирование FormData для запроса
     * @param       {Number}    id
     * @param       {Number}    variation
     * @param       {Number}    count
     * @return      {Promise}
     */
    async setNewItemInBasket(id, variation, count) {
        await fetch(this.handler, {
            method: "POST",
            headers: {
                "Content-Type": "application/json;charset=utf-8",
            },
            body: JSON.stringify({template: "item", id: id, variation: variation, count: count}),
        })
            .then((response) => response.text())
            .then((template) => {
                if (template.length > 0 && template !== null) {
                    for (let basket of this.baskets) {
                        basket.querySelector(this.classItemsBasket).innerHTML += template;
                    }
                }
            });
    }

    /**
     * @method      setBasket
     * @description Вставлет HTML разметку корзины
     *              в селекторы на странице
     * @return      {Promise}
     */
    async setBasket() {
        for (let basket of this.baskets) {
            basket.innerHTML = this.basketHTML;
        }
        this.removeLoadingBasket();
    }

    /**
     * @method      setMakingOrder
     * @description Вставляем разметку оформления заказа
     */
    setMakingOrder() {
        for (let basket of this.baskets) {
            basket.querySelector(this.classMakingOrderBasket).innerHTML = this.makingOrderHTML;
        }
        $("form").validate({hideLabels: !0});
    }

    /**
     * @method      getCookie
     * @description Получаем данные из document.cookie
     * @return      {Promise(Array || undefined)}
     */
    async getCookie() {
        let name = this.cookieName;
        let matches = document.cookie.match(
            new RegExp("(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, "\\$1") + "=([^;]*)")
        );
        return matches ? JSON.parse(decodeURIComponent(matches[1])) : [];
    }

    /**
     * @method      setCookie
     * @description Вставляем данные в document.cookie
     * @param       {Array}     value
     * @param       {Object}    options
     * @return      {Promise}
     */
    async setCookie(value = this.items, options = {}) {
        let name = this.cookieName;
        options = {
            path: "/",
            ...options,
        };
        if (options.expires instanceof Date) {
            options.expires = options.expires.toUTCString();
        }
        let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(JSON.stringify(value));
        for (let optionKey in options) {
            updatedCookie += "; " + optionKey;
            let optionValue = options[optionKey];
            if (optionValue !== true) {
                updatedCookie += "=" + optionValue;
            }
        }
        document.cookie = updatedCookie;
    }

    /**
     * @method      clearCookie
     * @description Очищаем document.cookie
     * @return      {Promise}
     */
    async clearCookie() {
        this.setCookie("", {
            "max-age": -1,
        });
    }

    /**
     * @method      updateCookie
     * @description Обновляем document.cookie
     * @return      {Promise}
     */
    async updateCookie() {
        this.clearCookie().then(() => {
            this.setCookie(this.items);
        });
    }

    /**
     * @method      addLoadingBasket
     * @description Добавляет класс блоку оформления заказа
     */
    async addLoadingBasket() {
        for (let basket of this.baskets) {
            basket.classList.add("loading__gb");
        }
    }

    /**
     * @method      removeLoadingInnerBasket
     * @description Удаляет класс блоку оформления заказа
     */
    async removeLoadingBasket() {
        for (let basket of this.baskets) {
            basket.classList.remove("loading__gb");
        }
    }

    /**
     * @method      animationButton
     * @description Анимация добавления товара в коризну
     * @param       {Object}    e
     */
    animationButton = (e) => {
        let animTo = document.querySelector(".animation__gc"),
            animElem = document.createElement("div"),
            endLeft = getCoords(animTo).left,
            endTop = getCoords(animTo).top,
            startWidth = 30,
            startHeight = 30,
            startLeft = e.pageX - 15,
            startTop = e.pageY - 15 - window.pageYOffset,
            milisecondAnimation = 100,
            leftStep = (startLeft - endLeft) / (milisecondAnimation * 0.075),
            topStep = (startTop - endTop) / (milisecondAnimation * 0.075),
            heightStep = startHeight / (milisecondAnimation * 0.075),
            widthStep = startWidth / (milisecondAnimation * 0.075);

        animElem.classList.add("animation-item__gb");
        animElem.style.left = startLeft + "px";
        animElem.style.top = startTop + "px";
        animElem.style.width = startWidth + "px";
        animElem.style.height = startHeight + "px";
        animElem.style.position = "fixed";
        animElem.style.zIndex = 999999;
        animElem.style.borderRadius = "50%";
        document.querySelector("body").append(animElem);

        let timer = setInterval(() => {
            if (startLeft > endLeft) {
                startLeft += leftStep;
            } else {
                startLeft -= leftStep;
            }
            if (startTop > endTop) {
                startTop -= topStep;
            } else {
                startTop += topStep;
            }
            startWidth -= widthStep;
            startHeight -= heightStep;
            animElem.style.left = startLeft + "px";
            animElem.style.top = startTop + "px";
            animElem.style.width = startWidth + "px";
            animElem.style.height = startHeight + "px";
            if (startWidth <= 0 || startHeight <= 0) {
                clearInterval(timer);
                animElem.parentElement.removeChild(animElem);
            }
        }, milisecondAnimation);

        function getCoords(elem) {
            var box = elem.getBoundingClientRect();
            return {
                top: box.top,
                left: box.left,
            };
        }
    };

    /**
     * @method      addListeners
     * @description Добавляет слушатели в документ
     */
    addListeners = () => {
        document.addEventListener("click", (e) => {
            // Добавление в корзину
            if (
                e.target.classList.contains(this.classAddToBasket.slice(1)) ||
                e.target.closest(this.classAddToBasket)
            ) {
                e.preventDefault();
                let eTarget = e.target.closest(this.classAddToBasket);
                this.addToBasket(
                    eTarget.getAttribute("data-id"),
                    eTarget.getAttribute("data-variation"),
                    eTarget.getAttribute("data-count"),
                    eTarget,
                    eTarget.getAttribute("data-step"),
                    eTarget.getAttribute("data-unit")
                );
                // Анимация добавления в корзину
                if (this.buttonAnimation) {
                    this.animationButton(e);
                }
            }

            // Удаление из корзини
            if (e.target.classList.contains(this.classRemoveItem.slice(1))) {
                e.preventDefault();
                let eTarget = e.target.closest(this.classItem);
                this.removeItemInBasket(
                    parseInt(eTarget.getAttribute("data-id")),
                    parseInt(eTarget.getAttribute("data-variation"))
                ).then(() => {
                    this.render();
                });
            }

            // Удаление из корзины всех товаров
            if (e.target.classList.contains(this.classClearBasket.slice(1))) {
                e.preventDefault();
                this.clearBasket().then(() => {
                    this.render();
                });
            }

            // Прибавление количества товара
            if (e.target.classList.contains(this.classPlusCountItem.slice(1))) {
                e.preventDefault();
                let eTarget = e.target.closest(this.classItem);
                this.plusCountItemInBasket(
                    parseInt(eTarget.getAttribute("data-id")),
                    parseInt(eTarget.getAttribute("data-variation"))
                ).then(() => {
                    this.render();
                });
            }

            // Убавление количества товара
            if (e.target.classList.contains(this.classMinusCountItem.slice(1))) {
                e.preventDefault();
                let eTarget = e.target.closest(this.classItem);
                this.minusCountItemInBasket(
                    parseInt(eTarget.getAttribute("data-id")),
                    parseInt(eTarget.getAttribute("data-variation"))
                ).then(() => {
                    this.render();
                });
            }

            // При нажатии на кнопки вариации товара
            if (
                e.target.classList.contains(this.variationCart.slice(1)) ||
                e.target.closest(this.variationCart)
            ) {
                e.preventDefault();
                let eTarget = e.target.closest(this.variationCart),
                    id = eTarget.getAttribute("data-id"),
                    variation = eTarget.getAttribute("data-variation"),
                    price = eTarget.getAttribute("data-price"),
                    oldprice = eTarget.getAttribute("data-oldprice"),
                    priceElem = document.querySelectorAll(this.priceCart + '[data-id="' + id + '"]'),
                    oldPriceElem = document.querySelectorAll(this.oldPriceCart + '[data-id="' + id + '"]'),
                    counterElem = document.querySelector(this.counterCart + '[data-id="' + id + '"]'),
                    variaionElems = document.querySelectorAll(this.variationCart + '[data-id="' + id + '"]'),
                    btn = document.querySelector(this.classAddToBasket + '[data-id="' + id + '"]'),
                    unit = btn.getAttribute("data-unit") ? '/' + btn.getAttribute("data-unit") : '',
                    minValueCount = counterElem.getAttribute('data-min') ? Number(counterElem.getAttribute('data-min')) : false;

                console.log(unit);
                if (minValueCount) {
                    counterElem.value = minValueCount;
                    btn.setAttribute("data-count", minValueCount);
                    btn.setAttribute("data-variation", variation);
                } else {
                    counterElem.value = 1;
                    btn.setAttribute("data-count", 1);
                    btn.setAttribute("data-variation", variation);
                }

                for (let elem of variaionElems) {
                    if (elem.getAttribute("data-variation") === variation) {
                        elem.classList.add("active");
                    } else {
                        elem.classList.remove("active");
                    }
                }

                for (let item of oldPriceElem) {
                    item.innerHTML = oldprice ? oldprice + " " + this.currency : '';
                }
                for (let item of priceElem) {
                    // Не знаю почему так нужно выяснить
                    // item.innerHTML = price ? price + " " + this.currency + unit : price;
                    item.innerHTML = price ? price + " " + this.currency : '';
                }
            }

            // Нажатие на кнопку прибавления количества в карточке
            if (e.target.classList.contains(this.plusCounterCart.slice(1))) {
                e.preventDefault();
                let eTarget = e.target.closest(this.plusCounterCart),
                    id = eTarget.getAttribute("data-id"),
                    btn = document.querySelectorAll(this.classAddToBasket + '[data-id="' + id + '"]'),
                    input = document.querySelector(this.counterCart + '[data-id="' + id + '"]'),
                    inputs = document.querySelectorAll(this.counterCart + '[data-id="' + id + '"]'),
                    inputValue = parseInt(input.value),
                    minValue = input.getAttribute('data-min') ? Number(input.getAttribute('data-min')) : 0,
                    step = input.getAttribute('data-step') ? Number(input.getAttribute('data-step')) : 1,
                    newValue = inputValue + step;

                for (let item of inputs) {
                    item.value = newValue;
                    item.setAttribute("value", newValue);
                }

                for (let item of btn) {
                    item.setAttribute("data-count", newValue);
                }
            }

            // Нажатие на кнопку вычитания количества в карточке
            if (e.target.classList.contains(this.minusCounterCart.slice(1))) {
                e.preventDefault();
                let eTarget = e.target.closest(this.minusCounterCart),
                    id = eTarget.getAttribute("data-id"),
                    btn = document.querySelectorAll(this.classAddToBasket + '[data-id="' + id + '"]'),
                    input = document.querySelector(this.counterCart + '[data-id="' + id + '"]'),
                    inputs = document.querySelectorAll(this.counterCart + '[data-id="' + id + '"]'),
                    inputValue = parseInt(input.value),
                    step = input.getAttribute('data-step') ? Number(input.getAttribute('data-step')) : 1,
                    newValue = inputValue - step,
                    minValue = input.getAttribute('data-min') ? Number(input.getAttribute('data-min')) : 0;
                if (minValue) {
                    if (newValue > minValue) {
                        for (let item of inputs) {
                            item.value = newValue;
                            item.setAttribute("value", newValue);
                        }
                        for (let item of btn) {
                            item.setAttribute("data-count", newValue);
                        }
                    } else {
                        for (let item of inputs) {
                            item.value = minValue;
                            item.setAttribute("value", minValue);
                        }
                        for (let item of btn) {
                            item.setAttribute("data-count", minValue);
                        }
                    }
                } else {
                    if (newValue > 0) {
                        for (let item of inputs) {
                            item.value = newValue;
                            item.setAttribute("value", newValue);
                        }
                        for (let item of btn) {
                            item.setAttribute("data-count", newValue);
                        }
                    } else {
                        for (let item of inputs) {
                            item.value = 1;
                            item.setAttribute("value", 1);
                        }
                        for (let item of btn) {
                            item.setAttribute("data-count", 1);
                        }
                    }
                }
            }

            if (
                e.target.classList.contains(this.classButtonCoupon.slice(1)) ||
                e.target.closest(this.classButtonCoupon)
            ) {
                let eTarget = e.target.closest(this.classButtonCoupon);
                this.couponLogic().then(() => {
                    let inputCoupon = eTarget.parentElement.querySelector(this.classInputCoupon);
                    if (inputCoupon.value.length > 0) {
                        this.checkCoupon(inputCoupon.value).then((resolve) => {
                            if (resolve !== null) {
                                this.activeCoupon(resolve, eTarget).then(() => {
                                    this.render();
                                });
                            } else {
                                this.errorCoupon(eTarget);
                            }
                        });
                    } else {
                        this.emptyInputCoupon(eTarget);
                    }
                });
            }

            if (
                e.target.classList.contains(this.classRemoveCoupon.slice(1)) ||
                e.target.closest(this.classRemoveCoupon)
            ) {
                let eTarget = e.target.closest(this.classRemoveCoupon);
                this.removeCoupon().then(() => {
                    this.render();
                });
            }

            if (
                e.target.classList.contains(".making-order__gc-inner button".slice(1)) ||
                e.target.closest(".making-order__gc-inner button")
            ) {
                e.preventDefault();
                let eTarget = e.target.closest(".making-order__gc-inner button"),
                    formData = new FormData(),
                    items = this.items.map((item) => {
                        return {
                            id: item.id,
                            name: document
                                .querySelector(
                                    this.classItem + `[data-id="${item.id}"][data-variation="${item.variation}"]`
                                )
                                .getAttribute("data-name"),
                            variation: item.variation,
                            count: item.count,
                            price: document
                                .querySelector(
                                    this.classItem + `[data-id="${item.id}"][data-variation="${item.variation}"]`
                                )
                                .getAttribute("data-price"),
                            oldprice: document
                                .querySelector(
                                    this.classItem + `[data-id="${item.id}"][data-variation="${item.variation}"]`
                                )
                                .getAttribute("data-old-price"),
                        };
                    });
                console.log(eTarget.getAttribute("href"), items);
                formData.append("items", JSON.stringify(items));
                formData.append("count", this.items.length);
                formData.append(
                    "amount",
                    document.querySelector(this.classAmountBasket).innerHTML.replace(/[^+\d]/g, "")
                );
                formData.append(
                    "amountold",
                    document.querySelector(this.classAmountOldBasket).innerHTML.replace(/[^+\d]/g, "")
                );
                formData.append("currency", this.currency);
                formData.append("coupon", this.currentCoupon.percent);
                this.redirectPostData(eTarget.getAttribute("href"), formData, false);
            }
        });

        document.addEventListener("change", (e) => {
            // Изменение количества товара
            if (e.target.classList.contains(this.classCountItem.slice(1))) {
                let eTarget = e.target.closest(this.classItem),
                    newCount = parseInt(e.target.value);
                this.changeCountItemInBasket(
                    parseInt(eTarget.getAttribute("data-id")),
                    parseInt(eTarget.getAttribute("data-variation")),
                    newCount
                ).then(() => {
                    this.render();
                });
            }

            if (e.target.classList.contains(this.counterCart.slice(1))) {
                e.preventDefault();

                let eTarget = e.target.closest(this.counterCart),
                    id = eTarget.getAttribute("data-id"),
                    step = eTarget.getAttribute("data-step") ? Number(eTarget.getAttribute("data-step")) : 1,
                    btn = document.querySelector(this.classAddToBasket + '[data-id="' + id + '"]'),
                    nValue = parseInt(eTarget.value),
                    newValue = nValue % 50 == 0 ? nValue : (parseInt(nValue / step) + 1) * step;
                console.log(newValue);
                if (newValue > step) {
                    eTarget.value = newValue;
                    eTarget.setAttribute("value", newValue);
                    btn.setAttribute("data-count", newValue);
                } else {
                    eTarget.value = step;
                    eTarget.setAttribute("value", step);
                    btn.setAttribute("data-count", step);
                }
            }
        });

        document.addEventListener("submit", (e) => {
            // При отправки формы заказа
            if (e.target.classList.contains(this.classForm.slice(1))) {
                e.preventDefault();
                let formData = new FormData(e.target),
                    basket = new Array(),
                    items = document.querySelector(this.classInnerBasket).querySelectorAll(this.classItem),
                    amount = 0,
                    percent = this.currentCoupon !== null ? parseInt(this.currentCoupon.percent) : null,
                    amountOld = 0;

                for (let i = 0; i < items.length; i++) {
                    let price = parseInt(items[i].getAttribute("data-price")),
                        count = parseInt(items[i].getAttribute("data-count"));
                    basket.push({
                        id: parseInt(items[i].getAttribute("data-id")),
                        name: items[i].querySelector(this.classNameItem + " > a").innerHTML,
                        count: count,
                        price: percent !== null ? parseInt(price - (price / 100) * percent) : parseInt(price),
                        // price: price
                    });
                    if (percent !== null) {
                        amount += count * parseInt(price - (price / 100) * percent);
                        amountOld += count * price;
                    } else {
                        amount += count * price;
                    }
                }
                formData.append("basket", JSON.stringify(basket));
                formData.append("amount", amount);
                if (percent !== null) {
                    formData.append("coupon", this.currentCoupon.name);
                    formData.append("skidka", amountOld - amount);
                }
                if (this.dostavkaPrice) {
                    formData.append("dostavka", this.dostavkaPrice);
                }
                this.redirectPostData(this.thanks, formData);
            }
        });

        // Возвращаемся на страницу
        window.addEventListener("focus", () => {
            this.checkCookie().then(() => {
                let countItemsInBasket = this.baskets[0].querySelectorAll(this.classItem).length;
                if (this.items.length == countItemsInBasket) {
                    this.render();
                } else {
                    this.getHTML(this.items, false).then(() => {
                        this.setBasket().then(() => {
                            this.setMakingOrder();
                            this.render();
                        });
                    });
                }
            });
        });
        // Перед уходом обновим куки
        window.addEventListener("blur", () => {
            this.render();
        });

        document.addEventListener("keydown", (e) => {
            if (
                e.target.classList.contains(this.classInputCoupon.slice(1)) ||
                e.target.closest(this.classInputCoupon)
            ) {
                if (e.keyCode === 13) {
                    document.querySelector(this.classButtonCoupon).click();
                }
            }
        });
    };

    /**
     * @method      redirectPostData
     * @description Переход на страницу с POST данными
     *              с формы оформления в панели
     * @param       {String}    url
     * @param       {PostData}  data
     */
    async redirectPostData(url, data, isClearBasket = true) {
        let form = document.createElement("form");
        document.body.appendChild(form);
        form.method = "post";
        form.action = url;
        for (let pair of data.entries()) {
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = pair[0];
            input.value = pair[1];
            form.appendChild(input);
        }
        if (isClearBasket) {
            this.clearBasket().then(() => {
                this.render().then(() => {
                    form.submit();
                });
            });
        } else {
            form.submit();
        }
    }

    /**
     * @method      addToBasket
     * @description Добавляет товар в корзину
     * @param       {Number}    id
     * @param       {Number}    variation
     * @param       {Number}    count
     * @param       {Number}    step
     */
    async addToBasket(id, variation, count, btn, step, unit) {
        id = parseInt(id);
        variation = parseInt(variation !== null && variation !== undefined ? variation : 0);
        count = parseInt(count !== null && count !== undefined ? count : 1);
        step = step ? Number(step) : 1;
        unit = unit ? unit : '';

        // Проверяем на дублирование товара в корзине
        this.isNewItem(id, variation).then((resolve) => {
            // Впервые будем добавлять
            if (resolve) {
                this.setNewItemInBasket(id, variation, count).then(() => {
                    this.render();
                });
                this.itemPushItems(id, variation, count, step, unit);
            // Такой товар уже есть в корзине
            } else {
                this.plusCountItemInBasket(id, variation, count).then(() => {
                    this.render();
                });
            }
        });

        // Заменяем текст внутри кнопки
        if (this.buttonReverse) {
            this.reverseButton(btn);
        }
    }

    /**
     * @method      reverseButton
     * @description Изменяет кнопку на ссылку в корзину
     * @param       {Object}    btn
     */
    reverseButton = (btn) => {
        let newButton = document.createElement("a");
        newButton.classList.add(this.classButtonReversed);
        newButton.setAttribute("href", this.cart);
        newButton.innerHTML = this.buttonReverseText;
        btn.replaceWith(newButton);
    };

    /**
     * @method      itemPushItems
     * @description Добавляет в массив товаров новый элемент
     * @param       {Number}    id
     * @param       {Number}    variation
     * @param       {Number}    count
     * @return      {Promise}
     */
    async itemPushItems(id, variation, count, step, unit) {
        this.items.push({id, variation, count, step, unit});
    }

    /**
     * @method      isNewItem
     * @description Проверяет, сущуествует ли такой товар в корзине
     * @param       {Number}    id
     * @param       {Number}    variation
     * @return      {Promise(Boolean)}
     */
    async isNewItem(id, variation) {
        for (let item of this.items) {
            if (item.id === id && item.variation === variation) {
                return false;
            }
        }
        return true;
    }

    /**
     * @method      plusCountItemInBasket
     * @description Меняет количество товара в корзине в большую сторону
     * @param       {Number}    id
     * @param       {Number}    variation
     * @param       {Number}    count   default = 1
     * @return      {Promise(Boolean)}
     */
    async plusCountItemInBasket(id, variation, count) {
        for (let key in this.items) {
            if (this.items[key].id === id && this.items[key].variation === variation) {
                let newCount = count ? this.items[key].count + count : this.items[key].count + this.items[key].step;
                this.items[key].count = newCount;
                for (let basket of this.baskets) {
                    let countItem = basket.querySelector(
                        this.classItem + `[data-id="${id}"][data-variation="${variation}"]`
                    );
                    countItem.setAttribute("data-count", newCount);
                }
                return true;
            }
        }
        return false;
    }

    /**
     * @method      minusCountItemInBasket
     * @description Меняет количество товара в корзине в меньшую сторону
     * @param       {Number}    id
     * @param       {Number}    variation
     * @param       {Number}    count   default = 1
     * @return      {Promise(Boolean)}
     */
    async minusCountItemInBasket(id, variation) {
        for (let key in this.items) {
            if (this.items[key].id === id && this.items[key].variation === variation) {
                let newCount = this.items[key].count - this.items[key].step;
                if (newCount > 0) {
                    this.items[key].count = newCount;
                    for (let basket of this.baskets) {
                        let countItem = basket.querySelector(
                            this.classItem + `[data-id="${id}"][data-variation="${variation}"]`
                        );
                        countItem.setAttribute("data-count", newCount);
                    }
                    return true;
                } else {
                    return this.removeItemInBasket(id, variation);
                }
            }
        }
        return false;
    }

    /**
     * @method      changeCountItemInBasket
     * @description Меняет количество товара в корзине в ручную
     * @param       {Number}    id
     * @param       {Number}    variation
     * @return      {Promise(Boolean)}
     */
    async changeCountItemInBasket(id, variation, newCount) {
        for (let key in this.items) {
            if (this.items[key].id === id && this.items[key].variation === variation) {
                newCount = newCount % this.items[key].step == 0 ? newCount : (parseInt(newCount / this.items[key].step) + 1) * this.items[key].step;
                if (newCount > 0) {
                    this.items[key].count = newCount;
                    for (let basket of this.baskets) {
                        let countItem = basket.querySelector(
                            this.classItem + `[data-id="${id}"][data-variation="${variation}"]`
                        );
                        countItem.setAttribute("data-count", newCount);
                    }
                    return true;
                } else {
                    return this.removeItemInBasket(id, variation);
                }
            }
        }
        return false;
    }

    /**
     * @method      removeItemInBasket
     * @description Удаляет товар из корзины
     * @param       {Number}    id
     * @param       {Number}    variation
     * @return      {Promise(Boolean)}
     */
    async removeItemInBasket(id, variation) {
        for (let key in this.items) {
            if (this.items[key].id === id && this.items[key].variation === variation) {
                // Удаляем из массива в экземпляре класса
                this.items.splice(key, 1);
                // Удаляем HTML элемент из корзин
                for (let basket of this.baskets) {
                    let item = basket.querySelector(
                        this.classItem + `[data-id="${id}"][data-variation="${variation}"]`
                    );
                    item.parentElement.removeChild(item);
                }
                return true;
            }
        }
        return false;
    }

    /**
     * @method      clearBasket
     * @description Удаляет все товары из корзины
     * @return      {Promise(Boolean)}
     */
    async clearBasket() {
        this.items = [];
        for (let basket of this.baskets) {
            basket.querySelector(this.classItemsBasket).innerHTML = "";
        }
        return true;
    }

    /**
     * @method      render
     * @description После любых изменений обновляются куки
     *              и происходит перерасчет разных данных
     */
    async render() {
        await this.checkActiveCoupon();
        await this.calc();
        await this.updateCookie();
        await this.countItemsInBasket();
    }

    /**
     * @method      countItemsInBasket
     * @description Выводим общее количство элементов в корзине
     */
    async countItemsInBasket() {
        for (let item of document.querySelectorAll(this.classCountBasket)) {
            item.innerHTML = this.items.length > 0 ? this.items.length : 0;
        }
    }

    /**
     * @method      calc
     * @description Происходит подсчет всех цен, количества и скидок
     */
    async calc() {

        // Общая старая цена
        let summOld = 0;
        // Общая новая цена
        let summ = 0;

        // Проходим по все товарам
        for (let item of this.baskets[0].querySelectorAll(this.classItem)) {
            let count = parseInt(item.getAttribute("data-count")),
                priceOld =
                    this.currentCoupon === null
                        ? item.getAttribute("data-old-price")
                            ? parseFloat(item.getAttribute("data-old-price"))
                            : null
                        : parseFloat(item.getAttribute("data-price")),
                price =
                    this.currentCoupon === null
                        ? parseFloat(item.getAttribute("data-price"))
                        : parseFloat(
                            parseFloat(item.getAttribute("data-price")) -
                            (parseFloat(item.getAttribute("data-price")) / 100) *
                            parseInt(this.currentCoupon.percent)
                        ),
                id = parseInt(item.getAttribute("data-id")),
                unitPrice = '',
                unitCount= '';

            let countElement = item.querySelector(this.classCountItem),
                priceOldElement = item.querySelector(this.classPriceOldItem),
                priceElement = item.querySelector(this.classPriceItem),
                countPriceElement = item.querySelector(this.classCountPriceItem);

            for (item of this.items) {
                if (item.id === id ) {
                    unitPrice = item.unit ? '/' + item.unit : '';
                    unitCount = item.unit ? item.unit : '';
                }
            }

            // Выводим количество товара
            countElement.value = count;
            countElement.setAttribute("value", count);


            // Подсчитывае сумму корзины
            summ += price * count;
            if (priceOld !== null) {
                summOld += priceOld * count;
                priceOldElement.innerHTML = `${(priceOld * count).toLocaleString("ru-RU")} ${
                    this.currency
                }`;
            } else {
                summOld += price * count;
                priceOldElement.innerHTML = "";
            }

            priceElement.innerHTML = `${(price * count).toLocaleString("ru-RU")} ${this.currency}`;

            // Выводим количество и сумму товара если больше одного
            if (count > 1) {
                countPriceElement.innerHTML = `${count}${unitCount} × ${price.toLocaleString("ru-RU")} ${this.currency}${unitPrice}`;
            } else {
                countPriceElement.innerHTML = "";
            }
        }

        // Минимальна сумма заказа
        if (this.minPrice > 0) {
            if (summ < this.minPrice) {
                this.minPriceMessage(summ);
            } else {
                this.isOkeyMinPrice();
            }
        }

        let amounts = document.querySelectorAll(this.classAmountBasket),
            amountsOld = document.querySelectorAll(this.classAmountOldBasket),
            textAmountsOld = document.querySelectorAll(this.classTextAmountOldBasket),
            textAmounts = document.querySelectorAll(this.classTextAmountBasket),
            itogoElemtns = document.querySelectorAll(this.classItogoBasket),
            dostavkaElements = document.querySelectorAll(this.classDostavkaBasket),
            skidkaElements = document.querySelectorAll(this.classSkidkaBasket);

        if (summ > 0) {
            // Корзина не пуста
            this.basketNotEmpty();
            // Выводим общую сумму заказа старой цены
            for (let amount of amounts) {
                amount.innerHTML = `${summ.toLocaleString("ru-RU")} ${this.currency}`;
            }
            for (let ta of textAmounts) {
                ta.classList.remove("d-none");
            }
            if (summ < summOld) {
                // Есть скидка
                for (let amountOld of amountsOld) {
                    amountOld.innerHTML = `${summOld.toLocaleString("ru-RU")} ${this.currency}`;
                }
                for (let skidka of skidkaElements) {
                    skidka.innerHTML = `<span>Скидка</span> <div class="dotted"></div> <span>-${(
                        summOld - summ
                    ).toLocaleString("ru-RU")} ${this.currency}</span>`;
                }
                for (let ta of textAmountsOld) {
                    ta.classList.remove("d-none");
                }
            } else {
                // Нет скидок
                for (let amountOld of amountsOld) {
                    amountOld.innerHTML = "";
                }
                for (let skidka of skidkaElements) {
                    skidka.innerHTML = "";
                }
                for (let ta of textAmountsOld) {
                    ta.classList.add("d-none");
                }
            }
            if (this.dostavkaPrice !== 0) {
                for (let dostavka of dostavkaElements) {
                    dostavka.innerHTML = `<span>Доставка</span> <div class="dotted"></div> <span>+${this.dostavkaPrice.toLocaleString(
                        "ru-RU"
                    )} ${this.currency}</span>`;
                }
                for (let itogo of itogoElemtns) {
                    itogo.innerHTML = `<span>Итого</span> <div class="dotted"></div> <span>${(
                        summ + this.dostavkaPrice
                    ).toLocaleString("ru-RU")} ${this.currency}</span>`;
                }
            }
        } else {
            // Корзина пуста
            this.basketIsEmpty();
            // Выводим общую сумму заказа старой цены
            for (let amount of amounts) {
                amount.innerHTML = "";
            }
            // Выводим общую сумму заказа новой цены
            for (let amountOld of amountsOld) {
                amountOld.innerHTML = "";
            }
            for (let ta of textAmounts) {
                ta.classList.add("d-none");
            }
            for (let skidka of skidkaElements) {
                skidka.innerHTML = "";
            }
        }
    }

    async basketIsEmpty() {
        for (let basket of this.baskets) {
            basket.classList.add("empty__gb");
        }
    }

    async basketNotEmpty() {
        for (let basket of this.baskets) {
            basket.classList.remove("empty__gb");
        }
    }

    async minPriceMessage(currentPrice) {
        for (let item of document.querySelectorAll(this.classMessageGoodiniBasket)) {
            item.innerHTML = `
                <p>Минимальная сумма заказа: <strong>${this.minPrice} ${
                this.currency
            }</strong>. Пополните корзину ещё на <strong>${this.minPrice - currentPrice} ${
                this.currency
            }</strong>
            `;
        }
        for (let btn of document.querySelectorAll(this.classBtnOrderBasket)) {
            btn.style.pointerEvents = "none";
        }
    }

    async isOkeyMinPrice() {
        for (let item of document.querySelectorAll(this.classMessageGoodiniBasket)) {
            item.innerHTML = "";
        }
        for (let btn of document.querySelectorAll(this.classBtnOrderBasket)) {
            btn.style.pointerEvents = "all";
        }
    }
}
