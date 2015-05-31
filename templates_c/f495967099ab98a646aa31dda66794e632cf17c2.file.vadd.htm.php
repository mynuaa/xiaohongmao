<?php /* Smarty version Smarty 3.1.4, created on 2015-01-26 10:30:04
         compiled from "./templates/vadd.htm" */ ?>
<?php /*%%SmartyHeaderCode:12385909084fd6bdfe2436e4-86838279%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f495967099ab98a646aa31dda66794e632cf17c2' => 
    array (
      0 => './templates/vadd.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '12385909084fd6bdfe2436e4-86838279',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fd6bdfe37bcd',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fd6bdfe37bcd')) {function content_4fd6bdfe37bcd($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<style type="text/css">
div#ct div{ float:none; }
</style>
<div id='main'>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<div id="ct">
		<div>
			<form method="POST" action="" >
			<table width="100%">
				<tr><td class="" >标  题：</td><td><input type="text" size="30" name="title" /></td></tr>
				<tr><td>内  容：</td><td><textarea name="content"  style="width:700px;height:100px;" > </textarea></td></tr>
				<tr><td> </td><td><input type="submit" class="btn" /></td></tr>
			</table>
			</form>
		</div>
	</div>
	
<script type="text/javascript" src="./static/kindeditor/kindeditor-min.js"></script>
<script type="text/javascript" src="./static/kindeditor/lang/zh_CN.js"></script>
<script type="text/javascript" >
	$(function() {
		var editor = KindEditor.create('textarea[name="content"]',{
					width : '700px',
					height: '100px',
					items:EDITOR_ITEMS
				});
	});
</script>
<script type="text/javascript" >
	
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>