<div id="slim-bar">
	
	<div id="mobile_bar">
		<div class="mobile_wrapper wrapper-bar">
		
			<a class="item <?php echo is_front_page() ? "current" : "" ; ?>" href="<?php echo home_url(); ?>">
				<div class="icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M23.121 9.069l-7.585-7.586a5.008 5.008 0 0 0-7.072 0L.879 9.069A2.978 2.978 0 0 0 0 11.19v9.817a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V11.19a2.978 2.978 0 0 0-.879-2.121zM15 22.007H9v-3.934a3 3 0 0 1 6 0zm7-1a1 1 0 0 1-1 1h-4v-3.934a5 5 0 0 0-10 0v3.934H3a1 1 0 0 1-1-1V11.19a1.008 1.008 0 0 1 .293-.707L9.878 2.9a3.008 3.008 0 0 1 4.244 0l7.585 7.586a1.008 1.008 0 0 1 .293.704z"/></svg>
				</div>
				<div class="text">
					Главная
				</div>
			</a>
			
			<?php if (in_array("catalog", get_field('sections','option'))) { ?>
			<a class="item <?php echo is_post_type_archive('catalog') ? "current" : "" ; ?>" href="<?php echo home_url('catalog'); ?>">
				<div class="icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" ><path d="M7 6h16a1 1 0 0 0 0-2H7a1 1 0 0 0 0 2zm16 5H7a1 1 0 0 0 0 2h16a1 1 0 0 0 0-2zm0 7H7a1 1 0 0 0 0 2h16a1 1 0 0 0 0-2z"/><circle cx="2" cy="5" r="2"/><circle cx="2" cy="12" r="2"/><circle cx="2" cy="19" r="2"/></svg>
				</div>
				<div class="text">
					Каталог
				</div>
			</a>
			<?php } ?>
			
			<div class="item" id="search" data-layout="mobile_search">
				<div class="icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M23.707 22.293l-5.969-5.969a10.016 10.016 0 1 0-1.414 1.414l5.969 5.969a1 1 0 0 0 1.414-1.414zM10 18a8 8 0 1 1 8-8 8.009 8.009 0 0 1-8 8z"/></svg>
				</div>
				<div class="text">
					Поиск
				</div>
			</div>
			
			<div class="item" id="burger" data-layout="mobile_menu">
				<div class="icon">
					<div class="burger-icon">
						<span class="line-top"></span>
						<span class="line-center"></span>
						<span class="line-bottom"></span>
					</div>
				</div>
				<div class="text">
					Меню
				</div>
			</div>
			
			<?php if (in_array("catalog", get_field('sections','option'))) { ?>
			<div class="item" id="mobile-cart" data-layout="mobile_cart">
				<div class="icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21 6h-3A6 6 0 0 0 6 6H3a3 3 0 0 0-3 3v10a5.006 5.006 0 0 0 5 5h14a5.006 5.006 0 0 0 5-5V9a3 3 0 0 0-3-3zm-9-4a4 4 0 0 1 4 4H8a4 4 0 0 1 4-4zm10 17a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V9a1 1 0 0 1 1-1h3v2a1 1 0 0 0 2 0V8h8v2a1 1 0 0 0 2 0V8h3a1 1 0 0 1 1 1z"/></svg>
				</div>
				<div class="text">
					Корзина
				</div>
			</div>
			<?php } ?>
			
			<div class="item" data-layout="mobile_contacts">
				<div class="icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M492.3 357.6c25.7 25.8 25.7 67.6 0 93.4l-19.5 22.4C298.1 640.6-127.1 215.6 37.6 40.3L62.1 19c25.9-25 67-24.7 92.4.8.7.6 40.2 52 40.2 52 24.3 25.6 24.2 65.8-.1 91.3l-24.7 31.1c27.6 67.1 80.8 120.4 147.9 148.2l31.3-24.9c25.5-24.4 65.7-24.5 91.3-.1-.2 0 51.2 39.5 51.9 40.2h0zm-29.4 31l-51.7-39.9c-9.1-9.1-23.9-9.1-33 0-.6.6-43.6 34.9-43.6 34.9-5.9 4.7-13.8 5.9-20.9 3.2-87-32.4-155.7-101-188.3-188-2.9-7.1-1.7-15.3 3.1-21.3l34.9-43.5c9.1-9.1 9.1-23.9 0-33-.6-.6-39.9-51.7-39.9-51.7-9.3-8.3-23.4-7.9-32.2.8L66.7 71.3C-53.7 216 314.8 564.1 441.6 444.3l19.5-22.4c9.5-8.8 10.3-23.5 1.8-33.3z"/></svg>
				</div>
				<div class="text">
					Контакты
				</div>
			</div>
			
		</div>
	</div>
	
	<div id="mobile_menu" class="mobile_layout">
		<div class="mobile_wrapper wrapper-menu">
			<div class="head">
				Меню
			</div>
			<!--noindex-->
			<nav class="">
				<?php wp_nav_menu( array(
					'theme_location' => 'main_menu',
					'fallback_cb' => ''
				) ); ?>
			</nav>
			<!--/noindex-->			
		</div>
	</div>
	
	<?php 
	$page_ID_contacts = get_page_by_title('Контакты')-> ID; // ID страницы контактов
	$page_ID_current = get_the_ID(); // ID текущей страницы
	
	// Отключить блок контактов, если мы уже на страницы Контакты
	if($page_ID_contacts != $page_ID_current){
	?>
	<div id="mobile_contacts" class="mobile_layout">
		<div class="mobile_wrapper wrapper-contacts">			
			<?php 
			$map_i = 1;
			$map_off = 1;
			include(locate_template('template-parts/contacts.php')); 
			$map_off = "";
			$map_i ++;
			?>
		
		</div>
	</div>
	<?php } ?>
	
	<div id="mobile_search" class="mobile_layout">
		<div class="mobile_wrapper wrapper-search">
			<form class="search-form" role="search" method="get" action="<?php echo home_url( '/' ); ?>">
				<input class="search-field" type="search" placeholder="Что ищем?" value="<?php echo get_search_query(); ?>" name="s" />
				<button type="submit" class="search-button"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M400 24c-13.3 0-24 10.7-24 24v272a31.97 31.97 0 0 1-32 32H169.9l47-47c9.4-9.4 9.4-24.6 0-33.9-9.4-9.4-24.6-9.4-33.9 0l-88 88c-9.4 9.4-9.4 24.6 0 33.9l88 88c9.4 9.4 24.6 9.4 33.9 0 9.4-9.4 9.4-24.6 0-33.9h0l-47-47H344c44.2 0 80-35.8 80-80V48c0-13.3-10.7-24-24-24z"/></svg></button>
			</form>
		</div>
	</div>
	
	<div id="mobile_cart" class="jqcart-layout mobile_layout">
		<div class="jqcart-wrapper"></div>
	</div>
		
	
</div>