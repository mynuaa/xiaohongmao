<?php /* Smarty version Smarty 3.1.4, created on 2015-04-03 14:23:03
         compiled from "./templates/admin/hosteredit.htm" */ ?>
<?php /*%%SmartyHeaderCode:11278219314fcf7976cf3e50-81474345%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '12d0fe2d0420539d810e6ef90764f3ee62e060ba' => 
    array (
      0 => './templates/admin/hosteredit.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11278219314fcf7976cf3e50-81474345',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf7976db716',
  'variables' => 
  array (
    'hoster_info' => 0,
    'info' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf7976db716')) {function content_4fcf7976db716($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct">
<style type="text/css">
	#ct{ width:800px;padding-left:10px;float:left; }
	.manage-info{ margin:40px auto 0 100px;font-size:14px;line-height:16px; }
	.manage-info span{ display:inline-block;min-width:160px;_width:160px;padding:5px 0; }
	.info{ font-size:0.9em;color:red; }
</style>
	<div class="manage-info">
		<span class="info">选择要修改的项目，然后在编辑框进行修改，每次只能修改 1 项内容。</span>
		<?php if (!empty($_smarty_tpl->tpl_vars['hoster_info']->value)){?>
	<form method="POST" action=""  onsubmit="return checkEdit();">
		<p>
			<span>组织者ID：</span><span><?php echo $_smarty_tpl->tpl_vars['hoster_info']->value['hoster_id'];?>
</span>
		</p>
		<p>
			<span><label><input type="radio" onchange="S[0]= this.checked;" name="modify" value="1" />组织名称： </label></span>
			<span><input type="text" name="hoster_name" value="<?php echo $_smarty_tpl->tpl_vars['hoster_info']->value['hoster_name'];?>
" /></span>
		</p>
		<p>
			<span><label><input type="radio" onchange="S[1]= this.checked;" name="modify" value="2" />管理帐号UID：</label></span>
			<span><input type="text" name="manage_uid"  value="<?php echo $_smarty_tpl->tpl_vars['hoster_info']->value['uid'];?>
" /></span>
		</p>
		<p>
			<span><label><input type="radio"  onchange="S[2]= this.checked;" name="modify" value="3" />管理者名字：</label></span>
			<span><input type="text" name="manage_name"  value="<?php echo $_smarty_tpl->tpl_vars['hoster_info']->value['name'];?>
" /></span>
		</p>
		<p>
			<span></span><span><input type="submit" class="btn" /></span>
		</p>
	</form>
		<?php }?>
		<p class="info" ><?php if ($_smarty_tpl->tpl_vars['info']->value){?> <?php echo $_smarty_tpl->tpl_vars['info']->value;?>
 <?php }?></p>
	</div>
</div>
<script type="text/javascript">
	var S = [ 0,0,0];
	function checkEdit()
	{
		if( !(S[0] | S[1] | S[2]))
		{
			alert( '请单选要修改的项目！');
			return false;
		}
	}

</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>