<?php
$args = array(
	'prev_text'   => '<span class="visually-hidden">Предыдущая страница</span><svg viewBox="0 0 24 24"><path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" aria-hidden="true" focusable="false"/></svg>',
	'next_text'   => '<span class="visually-hidden">Следующая страница</span><svg viewBox="0 0 24 24"><path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" aria-hidden="true" focusable="false"/></svg>',
);

$pagination = paginate_links($args);

if ($pagination) {
?>
	<section id="pagination">
		<div class="container-fluid">
			<div class="pages">
				<?php echo $pagination; ?>
			</div>
		</div>
	</section>
<?php } ?>