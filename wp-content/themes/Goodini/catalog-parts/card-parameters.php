<?php 

$diam = get_field('diam');



$b_arm = get_field('b-arm');

$prut_arm = get_field('prut-arm');



$cell = get_field('cell');

$b_set = get_field('b-set');

$karta = get_field('karta');



$prut_op = get_field('prut-op');

$uf = get_field('uf');

$zatochka = get_field('zatochka');



$coating = get_field('coating');

$length_sv = get_field('length-sv');

$ushirenie = get_field('ushirenie');



$length_fix = get_field('length-fix');

$utolshenie = get_field('utolshenie');





 ?>

<div class="card-parameters">

	<ul>

	 

		<?php if($diam){ ?>

		<li>Диаметр: <span class="value"><?php echo $diam['label']; ?></span></li><?php } ?>

		<?php if($b_arm){ ?>

		<li>В бухтах: <span class="value"><?php echo implode(' / ', $b_arm); ?></span></li><?php } ?>

		<?php if($prut_arm){ ?>

		<li>В прутах: <span class="value"><?php echo implode(' / ', $prut_arm); ?></span></li><?php } ?>

		

		

		<?php if($cell){ ?>

		<li>Ячейка: <span class="value"><?php echo $cell; ?></span></li><?php } ?>

		<?php if($b_set){ ?>

		<li>Бухты: <span class="value"><?php echo implode(' / ', $b_set); ?></span></li><?php } ?>

		<?php if($karta){ ?>

		<li>Карты: <span class="value"><?php echo implode(' / ', $karta); ?></span></li><?php } ?>

		

		

		<?php if($prut_op){ ?>

		<li>Прут: <span class="value"><?php echo implode(' / ', $prut_op); ?></span></li><?php } ?>

		<?php if($uf){ ?>

		<li>Защита от УФ: <span class="value"><?php echo implode(' / ', $uf); ?></span></li><?php } ?>

		<?php if($zatochka){ ?>

		<li>Заточка: <span class="value"><?php echo implode(' / ', $zatochka); ?></span></li><?php } ?>

		

		

		<?php if($coating){ ?>

		<li>Покрытие: <span class="value"><?php echo implode(' / ', $coating); ?></span></li><?php } ?>

		<?php if($length_sv){ ?>

		<li>Длина: <span class="value"><?php echo implode(' / ', $length_sv); ?></span></li><?php } ?>

		<?php if($ushirenie){ ?>

		<li>Уширение: <span class="value"><?php echo implode(' / ', $ushirenie); ?></span></li><?php } ?>

	<ul>

</div>