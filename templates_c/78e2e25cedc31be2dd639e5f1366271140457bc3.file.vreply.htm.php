<?php /* Smarty version Smarty 3.1.4, created on 2015-01-19 04:30:03
         compiled from "./templates/admin/vreply.htm" */ ?>
<?php /*%%SmartyHeaderCode:11910557864fd46bdecde629-56949478%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '78e2e25cedc31be2dd639e5f1366271140457bc3' => 
    array (
      0 => './templates/admin/vreply.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11910557864fd46bdecde629-56949478',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fd46bded8ea9',
  'variables' => 
  array (
    'V' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fd46bded8ea9')) {function content_4fd46bded8ea9($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<style type="text/css">
#ct div{
	float:none;
}
.v-content{
	min-height:160px;
	width:80%;
	margin:15px 5px;
}
.v-describe{
	padding:5px 0;
}
.reply-edit{
	margin:10px 0;
}
</style>
<div id='main'>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<div id="ct">
		<div>
			<span class="title"><?php echo $_smarty_tpl->tpl_vars['V']->value['title'];?>
</span>
		</div>
		<div class="v-describe" >
			<span class="v-time" >发布时间：</span><span ><?php echo $_smarty_tpl->tpl_vars['V']->value['time'];?>
</span>
			<span class="v-owner" >发布者：</span><span ><?php echo $_smarty_tpl->tpl_vars['V']->value['name'];?>
</span>
		</div>
		<div class="v-content">
			<?php echo $_smarty_tpl->tpl_vars['V']->value['content'];?>

		</div>
		<hr width="700" color="#AAAAAA" />
		<form method="POST" action="" >
		<div class="reply-edit"><textarea name="content"  style="width:700px;height:100px;" ><?php if ($_smarty_tpl->tpl_vars['V']->value['reply']){?>  <?php echo $_smarty_tpl->tpl_vars['V']->value['reply'];?>
  <?php }?></textarea></div>
		<div ><input type="submit" class="btn" ></div>
		</form>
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
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>