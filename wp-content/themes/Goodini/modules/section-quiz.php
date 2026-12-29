<?php

$quiz = get_sub_field("quiz-block");



$quiz_image 	= $quiz['quiz-img'];

$quiz_bg_image 	= $quiz['quiz-bg-image'];

$quiz_bg_color 	= $quiz['quiz-bg-color'];

$quiz_style 	= "";

if($quiz_bg_image){

	$quiz_style = 'style="background-image: url('.$quiz_bg_image['url'].');"';

}



$quiz_manager 	= $quiz['quiz-manager'];

$autor 			= $quiz_manager['name'];

$position 		= $quiz_manager['position'];

$avatar 		= $quiz_manager['avatar'];



//print("<pre>".strip_tags(print_r($quiz,true))."</pre>");



if( have_rows('quiz-block') ):

while( have_rows("quiz-block") ): the_row();

?>



<section id="opros" class="<?php echo $quiz_bg_color; ?>" <?php echo $quiz_style; ?>>

	<div class="container-fluid">

		<div class="questionnaire">

			<div class="js-formApp form hideLabels">

				<!--div class="slide-num js-form-question">Вопрос

					<span class="js-questionCurrent">1</span> из

					<span class="js-questionSum"></span>

				</div-->

				<form method="post" action="<?php echo get_page_link(get_page_by_title('Страница благодарности'));?>">

					<input type="hidden" name="utm" value="<?php echo $utm ?>">

					<div class="slides js-questionSlidesWrap">



						<div class="row slide js-questionSlide current autoheight">

							<?php if($quiz_image) { ?>

							<div class="col-ml-6 col-12">

								<div class="img" style="background-image: url(<?php echo $quiz_image['url'];?>)"></div>

							</div>

							<?php } ?>

							<div class="col-ml-6 col-12">

								<div class="main">

									<div class="header list">

										<?php echo $quiz['quiz-text'];?>

									</div>

									<div class="button jc-between">

										<div class="btn btn-next active start js-questionControlStart">

											<span><?php echo $quiz['quiz-button'];?></span>

											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M23.12 9.91L19.25 6a1 1 0 0 0-1.42 0h0a1 1 0 0 0 0 1.41L21.39 11H1a1 1 0 0 0-1 1h0a1 1 0 0 0 1 1h20.45l-3.62 3.61a1 1 0 0 0 0 1.42h0a1 1 0 0 0 1.42 0l3.87-3.88a3 3 0 0 0 0-4.24z"/></svg>

										</div>

									</div>

								</div>

							</div>

						</div>



						<?php

						//Шаги опросника

						if( have_rows('quiz-step') ) {

						

						$colstep = count ($quiz['quiz-step']) + 1;

						$numstep = 0;

						while( have_rows('quiz-step') ): the_row();

							$question = get_sub_field('question');

							$desc = get_sub_field('desc');

							$numstep++;

						?>

						<div class="row slide js-questionSlide">

							<div class="col-md-7 col-12">

								<div class="slide-line">

									Пройдено <?php echo round(100*$numstep/$colstep); ?>%

									<div class="line" style="width: <?php echo 100*$numstep/$colstep; ?>%;"></div>

								</div>

								<div class="slide-head js-question">

									<?php echo $question;?>

								</div>

								<div class="slide-desc js-questionRadioWrap">

									<?php if(get_sub_field('input')){ ?>

									<div class="form-group animate-top">

										<input type="text" class="js-answer form-control" name="answers[]">

									</div>

									<?php }else{ ?>

									<input type="hidden" class="js-answer" name="answers[]">

									<ul>

										<?php 

										while( have_rows('answers') ): the_row();

										$answer = get_sub_field('answer');

										?>

										<li class="radio-li js-radioBtn">

											<label>

												<input type="radio" id="s-option" name="selector">

												<?php echo $answer;?>

											</label>

											<div class="check">

												<div class="inside"></div>

											</div>

										</li>

										<?php endwhile; ?>

									</ul>

									<?php } ?>

								</div>

								<div class="buttons jc-between justify-content-between">

									<div class="js-message"></div>

									<div class="btn btn-back js-questionControlBack">

										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M.88 14.09L4.75 18a1 1 0 0 0 1.42 0h0a1 1 0 0 0 0-1.42L2.61 13H23a1 1 0 0 0 1-1h0a1 1 0 0 0-1-1H2.55l3.62-3.62a1 1 0 0 0 0-1.38h0a1 1 0 0 0-1.42 0L.88 9.85a3 3 0 0 0 0 4.24z"/></svg>

										<span>Назад</span>

									</div>

									<div class="btn btn-next js-questionControlNext">

										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22.319 4.431L8.5 18.249a1 1 0 0 1-1.417 0L1.739 12.9a1 1 0 0 0-1.417 0h0a1 1 0 0 0 0 1.417l5.346 5.345a3.008 3.008 0 0 0 4.25 0L23.736 5.847a1 1 0 0 0 0-1.416h0a1 1 0 0 0-1.417 0z"/></svg>

										<span id="vopros<?php echo $numstep;?>">Далее</span>

									</div>

								</div>

							</div>

							<?php if($desc){?>

							<div class="col-md-5 col-12">

								<div class="quiz-blockquote">

									<div class="text">

										<?php echo $desc;?>

									</div>

									<?php if($autor){?>

									<div class="quiz-autor">

										<?php if($avatar){?>

										<div class="avatar image_circle">

											<img src="<?php echo $avatar;?>">

										</div>

										<?php } ?>

										<div class="name">

											<?php echo $autor;?>

										</div>

										<?php if($position){?>

										<div class="position">

											<?php echo $position;?>

										</div>

										<?php } ?>

									</div>

									<?php } ?>

								</div>

							</div>

							<?php }?>

						</div>

						<?php 

						endwhile; 

						}

						?>

						

						<div class="slide js-questionSlide">

							<div class="col-lg-6 col-12">

								<div class="slide-head slide-head-end">

									<div class="build__list">

										<?php echo $quiz['quiz-list'];?>

									</div>

									<div class="checkmark-loader">

										<div class="loader-build">

											<div class="spinner"></div>

										</div>

										<svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">

											<circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />

											<path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />

										</svg>

									</div>

								</div>



								<div class="finish">

									<div class="desk">

										<?php echo $quiz['quiz-form'];?>

									</div>

									<div class="slide-desc">

										<div class="form-group animate-top">

											<input type="text" name="name1" class="form-control "/>

											<label>Ваше имя</label>

										</div>

										

										<div class="form-group animate-top">

											<input type="tel" name="phone" class="form-control required  inp"/>

											<label>Номер телефона</label>

										</div>

									</div>

									<div class="">

										<button type="submit" name="send" class="btn btn-next active">

											<span><?php echo $quiz['quiz-btn'];?></span>

											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22.319 4.431L8.5 18.249a1 1 0 0 1-1.417 0L1.739 12.9a1 1 0 0 0-1.417 0h0a1 1 0 0 0 0 1.417l5.346 5.345a3.008 3.008 0 0 0 4.25 0L23.736 5.847a1 1 0 0 0 0-1.416h0a1 1 0 0 0-1.417 0z"/></svg>

										</button>

									</div>

								</div>

							</div>

						</div>

					</div>

				</form>

			</div>

		</div>

	</div>

</section>



<?php 

endwhile; 

endif;

?>



<script>

// Опросник

//==============

$(function () {

	var formApp = $('.js-formApp'),

		slides = formApp.find('.js-questionSlide'),

		controlNext = formApp.find('.js-questionControlNext'),

		controlBack = formApp.find('.js-questionControlBack'),

		controlStart = formApp.find('.js-questionControlStart'),

		questionSum = formApp.find('.js-questionSum'),

		questionCurrent = formApp.find('.js-questionCurrent'),

		questionNum = formApp.find('.js-form-question');

		

	questionSum.text(formApp.find('.js-questionSlide').length - 2);//-первый слайд, - последний слайд

	

	questionNum.hide();

	

	slides.each(function () {

		var el = $(this),

			questionTxt = el.find('.js-question').text(),

			input = el.find('input.js-answer'),            

			radio = el.find('.js-radioBtn');

			

		function addValue() {

			var answerTxt = el.find('.js-radioBtn.active label').text(); 

			input.attr('value', questionTxt + ' : <b>' + answerTxt + '</b>');

		}

		

		radio.click(function () {

			$(this).addClass('active').siblings('.active').removeClass('active');

			addValue();

		});

	});

	

	controlNext.click(function(e){

		e.preventDefault(); 

		

		//проверяем выбран ли вариант

		var $curSlide = $('.js-questionSlide.current'); 

		if ($curSlide.find('input.js-answer').length && ! $curSlide.find('input.js-answer').val()) {

		   $curSlide.find('.js-message').html('Вы не ответили на вопрос');

		   return;

		};

		$curSlide.find('.js-message').html('');

		

		var next = $('.js-questionSlide.current').next().length; 

		if (next) {

			$('.js-questionSlide.current').removeClass('current').next().addClass('current');

			questionCurrent.text(+questionCurrent.text()+1);

		

			//если это последний слайд с анимашкой

			if ( $('.js-questionSlide.current .checkmark-loader').length ) {

				$('.js-formApp .jc-between').hide();

				questionNum.html('Заключительный этап');

				$(".build__list li").each(function(index) {        

					(function(that, i) { 

						var t = setTimeout(function() { 

							$(that).siblings().removeClass("active");

							$(that).addClass("active"); 

						}, 1800 * i);

					})(this, index);

				});

				setTimeout(function() { 

					$('.js-formApp .finish').addClass("active");

					$('.js-formApp .checkmark').css("display", "block");

				}, ($(".build__list li").length - 1) * 1800 + 1500);



			}

		}

		

	});

	

	controlBack.click(function(e){

		e.preventDefault(); 

		var index = $('.js-questionSlide.current').index('.js-questionSlide'); 

		//назад только для 2 и дальше слайда

		if (index > 1) { 

			$('.js-questionSlide.current').removeClass('current').prev().addClass('current');

			questionCurrent.text(+questionCurrent.text()-1); 

		}

	});

	

	controlStart.click(function(e){

		e.preventDefault(); 

		$('.js-questionSlide.current').removeClass('current').next().addClass('current');

		questionNum.show();

		

	});





});

</script>