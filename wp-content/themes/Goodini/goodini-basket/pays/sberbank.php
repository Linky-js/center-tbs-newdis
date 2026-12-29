<?php
$json = file_get_contents('php://input');
$post = json_decode($json, true);


// Данные
$homeUrl    = home_url();
$orderId    = $post['id'];
$amount     = (int) $post['amount'];
$address    = $post['address'];
$flat       = $post['flat'];
$entrance   = $post['entrance'];
$floor      = $post['floor'];
$time       = $post['time'];
$comment    = $post['comment'];
$items      = $post['items'];
$name       = $post['name'];
$email      = $post['email'];
$phone      = $post['phone'];
$dostavka   = (int) get_field('gb_dostavka', 'option');

$cart = array();
for ($i = 0; $i < count($items); $i++) {
    $cart[] = array(
        'positionId' => $items[$i]['id'].'.'.$items[$i]['variation'],
        'name' => $items[$i]['name'],
        'quantity' => array(
            'value' => (int) $items[$i]['count'],
            'measure' => 'шт'
        ),
        'itemAmount' => (int) $items[$i]['count'] * ((int) $items[$i]['price'] * 100),
//        'itemCode' => (string) $items[$i]['variation'],
        'itemCode' => '0',
        'tax' => array(
            'taxType' => 0,
            'taxSum' => 0
        ),
        'itemPrice' => (int) $items[$i]['price'] * 100,
    );
}

// Добавляем доставку
if (!empty($dostavka) && $dostavka > 0) {
    $cart[] = array(
        'positionId' => 0,
        'name' => 'Доставка по городу Москва',
        'quantity' => array(
            'value' => 1,
            'measure' => 'шт'
        ),
        'itemAmount' => 1 * ($dostavka * 100),
        'itemCode' => '0',
        'tax' => array(
            'taxType' => 0,
            'taxSum' => 0
        ),
        'itemPrice' => $dostavka * 100,
    );
}

$vars = array();
$vars['userName'] = get_field('gc_sberbank', 'option')['id'];
$vars['password'] = get_field('gc_sberbank', 'option')['password'];
// $vars['description'] = '';
$vars['amount'] = $amount * 100;
$vars['description'] = 'Заказ № '.$orderId.' на сайте '.$homeUrl;
$vars['orderNumber'] = $orderId;
$vars['orderBundle'] = json_encode(array(
    'cartItems' => array(
        'items' => $cart
    )
),JSON_UNESCAPED_UNICODE);
$vars['returnUrl'] = $homeUrl.'/pay-success/';
$vars['failUrl'] = $homeUrl.'/pay-error/';
$vars['email'] = $post['email'];
$vars['phone'] = preg_replace('/[^0-9]/', '', $post['phone']);
$vars['jsonParams'] = json_encode(Array(
    'address' => $address,
    'flat' => $flat,
    'entrance' => $entrance,
    'floor' => $floor,
    'time' => $time,
    'comment' => $comment,
    'name' => $name,
    'phone' => $phone,
    'email' => $email
), JSON_UNESCAPED_UNICODE);

// Отправялем запрос
if (get_field('gc_sberbank', 'option')['is-not-test']) {
    $ch = curl_init('https://securepayments.sberbank.ru/payment/rest/register.do?' . http_build_query($vars));
} else {
    $ch = curl_init('https://3dsec.sberbank.ru/payment/rest/register.do?' . http_build_query($vars));
}
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HEADER, false);
$res = curl_exec($ch);
curl_close($ch);
$res = json_decode($res, JSON_OBJECT_AS_ARRAY);

// Получаем ссылку на оплату
if (!empty($res['orderId'])){
    echo $res['formUrl'];
} else {
    echo 'error';
}

die();