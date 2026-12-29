<?php
if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
   echo '<!--noindex-->';
}

$post_type_field = get_sub_field('type');

include_once(locate_template('template-parts/blog-content.php'));

if (in_array('noindex', get_sub_field('section-activity')['section-check'])) {
   echo '<!--/noindex-->';
}
?>