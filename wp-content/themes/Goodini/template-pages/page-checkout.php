<?php
//	Template Name: Страница оформления заказа
?>
<?php get_header(); ?>	

<?php
print("<pre>".print_r($_POST,true)."</pre>");

?>
<form>
	<input type="hidden" name="basket" value='<?php echo $_POST['basket']; ?>'>
	<input type="hidden" name="amount" value="<?php echo $_POST['amount']; ?>">
</form>
<?php get_footer(); ?>