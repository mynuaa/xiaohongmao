<?php /* Smarty version Smarty 3.1.4, created on 2015-01-21 16:52:38
         compiled from "./templates/admin/nadd.htm" */ ?>
<?php /*%%SmartyHeaderCode:4280208784fcf6cedce8373-62884030%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bad4d61eb7e4e01ddda51bc90833b20defe499ca' => 
    array (
      0 => './templates/admin/nadd.htm',
      1 => 1421463175,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '4280208784fcf6cedce8373-62884030',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf6cedd7c0f',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf6cedd7c0f')) {function content_4fcf6cedd7c0f($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<style type="text/css">
div#ct div{ float:none; }
#ct{ width:810px;float:left; }
</style>
<div id='main'>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<div id="ct">
		<div style="margin:10px 0 0 10px;">
			<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">添加公告</p>
			<form method="POST" action="" >
			<table width="810">
				<tr>
					<td class="" >标  题：</td>
					<td>
						<input type="text" size="30" name="title" />
						<select name='type'>
							<option value='0'>公告</option>
							<option value='1'>往期回顾</option>		
						</select>
					</td>
				</tr>
				<tr>
					<td>内  容：</td>
					<td><textarea name="content"  style="width:700px;height:100px;" > </textarea></td>
				</tr>
				<tr>
					<td> </td>
					<td><input type="submit" class="btn" /></td>
				</tr>
			</table>
			</form>
		</div>
	</div>
	
<script type="text/javascript" src="./static/kindeditor/kindeditor-min.js"></script>
<script type="text/javascript" src="./static/kindeditor/lang/zh_CN.js"></script>
<script type="text/javascript" >
	var hasInput = false;
	$(function() {
		var editor = KindEditor.create('textarea[name="content"]',{
					width : '700px',
					height : '100px',
					items:EDITOR_ITEMS,
					afterFocus : function(){ if(!hasInput) editor.text('');hasInput=true; }
				});
	});
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>