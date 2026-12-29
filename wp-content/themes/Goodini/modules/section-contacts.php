<?php

if(in_array('noindex',get_sub_field('section-activity')['section-check'])){

	echo '<!--noindex-->';

}

?>

<section class="contact-section">

<?php 



	$map_i = 1;

	$map_section = 1;

	include(locate_template('template-parts/contacts.php')); 

	$map_i ++;

 ?>

</section>

<?php

if(in_array('noindex',get_sub_field('section-activity')['section-check'])){

	echo '<!--/noindex-->';

}

?>