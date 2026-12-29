<link rel="stylesheet" type="text/css" href="<?php echo THEME_CSS_GOODINI; ?>widget-whatsapp.css" />

    <div class="consultation">
        <div class="consultation__wrapper">
            <div class="consultation__info">
                <span class="czm-speech-bubble-close czm-speech-bubble-close-show">
                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 428.001 428">
                        <path id="czm-chat-support-close-black" d="M284.621,214.013,417.029,81.605a37.433,37.433,0,0,0,0-52.955L399.377,11a37.43,37.43,0,0,0-52.959,0l-132.4,132.4L81.607,10.972a37.433,37.433,0,0,0-52.955,0L10.973,28.624a37.438,37.438,0,0,0,0,52.959L143.4,214.013,11,346.417a37.43,37.43,0,0,0,0,52.959l17.652,17.652a37.433,37.433,0,0,0,52.955,0L214.014,284.62l132.4,132.408a37.438,37.438,0,0,0,52.959,0l17.652-17.652a37.438,37.438,0,0,0,0-52.959Zm0,0" fill="#bdbdbd" />
                    </svg>
                </span>
                ⚡️ Мгновенная консультация
            </div>
        </div>

        <a class="consultation__wrapper-icon" href="https://api.whatsapp.com/send?phone=7<?php echo substr(preg_replace('#[^\d]#', '', get_field('wa', 'option')), 1); ?>" target="_blank"   onclick="ym(89378603, 'reachGoal', 'button_WA'); return true;">
            <div class="consultation__icon-inner">
                <div class="consultation-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26.637" height="26.849" viewBox="0 0 26.637 26.849">
                        <g id="Layer_2" data-name="Layer 2" transform="translate(-1.527 -1.423)">
                            <g id="_09.whatsapp" data-name="09.whatsapp">
                                <g id="icon" transform="translate(1.527 1.422)">
                                    <path id="Контур_5719" data-name="Контур 5719" d="M56.238,36.973A13.323,13.323,0,0,0,34.9,52.386l-1.414,6.863a.508.508,0,0,0,.081.4.515.515,0,0,0,.547.212l6.726-1.594a13.32,13.32,0,0,0,15.4-21.291Zm-2.1,16.738a10.435,10.435,0,0,1-12.017,1.953l-.937-.464-4.124.977.012-.051.854-4.15-.459-.906a10.43,10.43,0,0,1,16.67-12.107.557.557,0,0,0,.054.054A10.43,10.43,0,0,1,54.141,53.711Z" transform="translate(-33.447 -33.024)" fill="#fff" />
                                    <path id="Контур_5720" data-name="Контур 5720" d="M74.233,72.009a4.332,4.332,0,0,1-2.307,2.012c-1.758.425-4.456.015-7.812-3.115l-.042-.037c-2.952-2.737-3.718-5.015-3.533-6.821a4.318,4.318,0,0,1,1.677-2.559.959.959,0,0,1,1.5.344L64.8,64.275a.955.955,0,0,1-.12.977l-.549.713a.945.945,0,0,0-.085,1.055,10.264,10.264,0,0,0,1.863,2.068,10.871,10.871,0,0,0,2.581,1.848.933.933,0,0,0,1.023-.215l.637-.642a.977.977,0,0,1,.952-.244l2.581.732a.977.977,0,0,1,.547,1.443Z" transform="translate(-53.905 -54.366)" fill="#fff" />
                                </g>
                            </g>
                        </g>
                    </svg>
                </div>
                <div class="consultation-pulse" style="background-color: rgb(16, 195, 121)"></div>
                <div class="consultation-pulse" style="background-color: rgb(16, 195, 121)"></div>
                <div class="czm-notify">
                    <div class="czm-notify-circle czm-notify-circle-show">1</div>
                </div>
            </div>
        </a>

    </div>

    <script>
        const close = document.querySelector(".czm-speech-bubble-close-show");
        let matches;
    
        //Получение куки
        let get = function getCookie(name) {
            matches = document.cookie.match(
                new RegExp(name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, "\\$1"))
            );
            return matches ? decodeURIComponent(matches[1]) : "";
        };
        get("close");
    
        close.addEventListener("click", function() {
            this.parentElement.style.opacity = "0";
            this.parentElement.style.pointerEvents = "none";
            setCookie();
        });
    
        //Условие если есть куки.По умолчанию opacity 0
        if (get("close")) {
            close.parentElement.style.opacity = "0";
            close.parentElement.style.pointerEvents = "none";
        } else {
            close.parentElement.style.opacity = "1";
            close.parentElement.style.pointerEvents = "auto";
        }
        const iconNum = document.querySelector(".czm-notify");
    
        function iconBounce() {
            iconNum.classList.toggle("czm-bounce");
        }
        setInterval(iconBounce, 2000);
    
        //Создание куки
        function setCookie() {
            document.cookie = "close=1";
        }
    </script>