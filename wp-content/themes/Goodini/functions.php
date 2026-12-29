<?php
include('functions/functions-base.php');
include('functions/functions-shortcode.php');
include('functions/functions-update.php');
include('functions/functions-store.php');
// Если включена Goodini Basket
if (in_array("cart", get_field('sections','option'))) {
    include('functions/functions-goodini-basket.php');
}
