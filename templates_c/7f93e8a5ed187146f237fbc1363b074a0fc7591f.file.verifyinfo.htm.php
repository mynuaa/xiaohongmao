<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 21:16:46
         compiled from "./templates/verifyinfo.htm" */ ?>
<?php /*%%SmartyHeaderCode:1336447106506acb2db8b7a6-60260176%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7f93e8a5ed187146f237fbc1363b074a0fc7591f' => 
    array (
      0 => './templates/verifyinfo.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1336447106506acb2db8b7a6-60260176',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_506acb2dc8aaf',
  'variables' => 
  array (
    'U' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_506acb2dc8aaf')) {function content_506acb2dc8aaf($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">
#lm{
display:inline-block;
*display:inline;*zoom:1;
}
#rm table{
margin:50px auto;
}
#rm td{ text-align:center;border:1px solid white; }
#rm { width:780px;float:left;margin-left:10px;padding-left:10px; }

</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="rm">
	  <form name="reverify_form" method="POST" action="" onsubmit="return false;" >
		<table>
			<thead>
				<tr><td colspan="2" class="title red" >你已经通过了实名认证</td></tr>
			</thead>
			<tr><td>学号：</td><td><?php echo $_smarty_tpl->tpl_vars['U']->value['stu_num'];?>
</td></tr>
			<tr><td>姓名：</td><td><?php echo $_smarty_tpl->tpl_vars['U']->value['name'];?>
</td></tr>
		</table>
	  </form>
</div>
</div>
<script type="text/javascript">

</script>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>