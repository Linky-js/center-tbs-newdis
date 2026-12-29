<?php

add_action('wp_ajax_get_items_for_basket', 'get_items_for_basket');
add_action('wp_ajax_nopriv_get_items_for_basket', 'get_items_for_basket');
function get_items_for_basket() {
    $str = preg_replace('/\\\"/',"\"", $_POST['data']);
    $data = json_decode($str);
    $return = '';
    
    for ($i = 0; $i < count($data); $i++) {
        $idItem = $data[$i]->id;
        $nameItem = get_the_title($idItem);
        $linkItem = get_permalink($idItem);
        $countItem = $data[$i]->count;
        $priceItem = get_field('price', $idItem);
        $amountItem = $priceItem * $countItem;
        $imageItem = get_field('image', $idItem);

        $return .= 
        '<div class="goodini-basket-item" data-id="'.$idItem.'">
            <div class="image__basket-item">
                <img src="'.$imageItem[0]['sizes']['thumbnail'].'" alt="'.$nameItem.'" />
            </div>
            <div class="name__basket-item">
                <a href="'.$linkItem.'" class="goodini-basket-item-name">'.$nameItem.'</a>
            </div>
            <div class="count__basket-item">
                <button class="goodini-basket-item-count-minus"><svg viewBox="0 0 24 24"><path d="M19,13H5V11H19V13Z"></path></svg></button>
                <input type="number" min="1" step="1" class="goodini-basket-item-count" value="'.$countItem.'" />
                <button class="goodini-basket-item-count-plus"><svg viewBox="0 0 24 24"><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"></path></svg></button>
            </div>
            <div class="price__basket-item">
                <div class="goodini-basket-item-price">'.number_format($priceItem, 0, '', ' ').' руб.</div>
                <div class="goodini-basket-item-amount">'.number_format($amountItem, 0, '', ' ').' руб.</div>
            </div>
            <div class="remove__basket-item">
                <button class="goodini-basket-item-remove">
                    <svg id="cancel" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21 4h-3.1A5.009 5.009 0 0 0 13 0h-2a5.009 5.009 0 0 0-4.9 4H3a1 1 0 0 0 0 2h1v13a5.006 5.006 0 0 0 5 5h6a5.006 5.006 0 0 0 5-5V6h1a1 1 0 0 0 0-2zM11 2h2a3.006 3.006 0 0 1 2.829 2H8.171A3.006 3.006 0 0 1 11 2zm7 17a3 3 0 0 1-3 3H9a3 3 0 0 1-3-3V6h12zm-8-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1zm4 0a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1z"></path></svg>
                </button>
            </div>
            
        </div>';
    }
    
    echo $return;
    die();
}
