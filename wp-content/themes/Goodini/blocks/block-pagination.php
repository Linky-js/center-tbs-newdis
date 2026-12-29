	<section id="pagination">
		<div class="container-fluid">
            <div class="pages">
                <?php
                $args = array(
                    'prev_text'   => '<svg viewBox="0 0 24 24"><path  d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" /></svg>',
                    'next_text'   => '<svg viewBox="0 0 24 24"><path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" /></svg>',
                );
                $result = paginate_links( $args );

                // удаляем добавку к пагинации для первой страницы
                $result = preg_replace( '~/page/1([/?])~', '\1', $result );
                echo $result;
                ?>
            </div>
		</div>
	</section>