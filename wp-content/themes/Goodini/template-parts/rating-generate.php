<?php
// Формирование звездного рейтинга
$leight_header 	= mb_strlen(get_the_title(),'UTF-8')+10;
$leight_date 	= date("d",strtotime(get_the_date()));
$leight 		= $leight_header * $leight_date / 4.24;
$leight_2 		= round($leight , 2);
$leight_0 		= floor($leight);
$leight_dif 	= ($leight_2 - $leight_0);

$rating_min 	= $rating_min ?? 4; // минимальное значение рейтинга
$rating_dif 	= 5 - $rating_min;
$ratings 		= round($leight_dif * $rating_dif, 1) + $rating_min; // оценка (от минимального значения и до 5)

$date_post 		= strtotime(get_the_date('d.m.Y H:i'));
$date_current 	= strtotime(date('d.m.Y H:i'));
$rating_count 	= floor((($date_current - $date_post)/10000)*$leight_header/4.24); // количество оценок
?>

<div class="g-ratings">
	<div class="ratings-stars">
		<div class="ratings-stars-mess message-tooltip message-tooltip-center">Ваш голос учтен</div>
		<div class="ratings-stars-active" style="width: <? echo floor($ratings*20); ?>%"></div>
		<div class="ratings-stars-inputs">
			<div class="rating__label"></div>
			<div class="rating__label"></div>
			<div class="rating__label"></div>
			<div class="rating__label"></div>
			<div class="rating__label"></div>
		</div>
	</div>
	<div class="ratings-value">
		<?php echo $ratings; ?>
	</div>
</div>