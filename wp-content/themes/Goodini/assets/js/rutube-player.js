/* Изолированный скрипт для Rutube */
"use strict";

function findRutubeVideos() {
    // Ищем только контейнеры с классом .js-rutube-video
    var containers = document.querySelectorAll(".js-rutube-video");
    for (var i = 0; i < containers.length; i++) {
        setupRutubeVideo(containers[i]);
    }
}

function setupRutubeVideo(container) {
    // ID видео Rutube, который вы передадите через data-video-id
    var videoId = container.getAttribute('data-video-id');
    
    // Элементы, которые нужно убрать/заменить
    var media = container.querySelector(".video__media"); 
    var playIcon = container.querySelector(".rev__play"); 
    
    if (!videoId) return;

    container.addEventListener("click", function() {
        var iframe = createRutubeIframe(videoId);
        
        // Удаляем превью и иконку
        if (media && media.parentNode) media.parentNode.removeChild(media);
        if (playIcon && playIcon.parentNode) playIcon.parentNode.removeChild(playIcon);
        
        // Вставляем iframe внутрь .video
        var videoDiv = container.querySelector(".video");
        if (videoDiv) videoDiv.appendChild(iframe);
        
        container.classList.add("video--enabled");
    });
}

function createRutubeIframe(videoId) {
    var iframe = document.createElement("iframe");
    iframe.setAttribute("allowfullscreen", "");
    iframe.setAttribute("allow", "autoplay");
    iframe.setAttribute("src", generateRutubeURL(videoId)); 
    iframe.classList.add("video__media");
    return iframe;
}

function generateRutubeURL(videoId) {
    // Формат URL для Rutube embed с автозапуском
    return "https://rutube.ru/play/embed/" + videoId + "/?autoplay=1";
}

findRutubeVideos();