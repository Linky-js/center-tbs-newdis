<?php

$container = $args['container'];

$total   = isset( $wp_query->max_num_pages ) ? $wp_query->max_num_pages : 1;
$current = get_query_var( 'paged' ) ? (int) get_query_var( 'paged' ) : 1;
$pagenum_link =  get_pagenum_link(++$current) ;

if($current <= $total){
    ?>
	<div id="pagination-next">
		<div class="container-fluid">
			<div class="button ct">
				<a class="page-next btn btn-gray" href="<?php echo $pagenum_link?>">
					<span>Показать ещё</span>
				</a>
			</div>
		</div>
	</div>
<?php } ?>
<script>
    $(function() {
        // Функция AJAX запроса страницы
        let ajaxNext;
        $(document).on('click', '#pagination-next .page-next', function () {
            if (ajaxNext) {
                return false;
            }

            // Отправляем AJAX запрос
            $.ajax({
                url: this.href,
                type: 'GET',
                beforeSend: function () {
                    ajaxNext = true;
                    //console.log(dataAjax);
                },
                success: function (data) {
                    // console.log(data);
                    let newPage = $(data);
                    $('<?php echo $container?>').append(newPage.find('<?php echo $container?>').html());
                    lazyLoadInstance.update();
                    setTimeout(function () {
                        $('<?php echo $container?>').find('.autoheight').matchHeight();
                    }, 150);
                    $('#pagination').html(newPage.find('#pagination').length ? newPage.find('#pagination').html() : '');
                    $('#pagination-next').html(newPage.find('#pagination-next').length ? newPage.find('#pagination-next').html() : '');
                    ajaxNext = false;
                },
                error: function (data) {
                    console.log('error: ', data);
                    ajaxNext = false;
                }
            });
            return false;

        });
    });
</script>
