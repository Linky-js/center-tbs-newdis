<?php

if(in_array('noindex',get_sub_field('section-activity')['section-check'])){

	echo '<noindex>';

}

?>

<?php get_template_part('blocks-custom/block-'.get_sub_field('custom-name')); ?>

<?php

if(in_array('noindex',get_sub_field('section-activity')['section-check'])){

	echo '</noindex>';

}

?>