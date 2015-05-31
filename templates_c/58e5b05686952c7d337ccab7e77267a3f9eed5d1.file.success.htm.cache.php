<?php /* Smarty version Smarty 3.1.4, created on 2012-06-05 21:02:38
         compiled from "./templates/success.htm" */ ?>
<?php /*%%SmartyHeaderCode:3381740114fce036e31b340-21016516%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '58e5b05686952c7d337ccab7e77267a3f9eed5d1' => 
    array (
      0 => './templates/success.htm',
      1 => 1338731303,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3381740114fce036e31b340-21016516',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'WAIT_TIME' => 0,
    'URL' => 0,
    'MSG' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce036e38866',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce036e38866')) {function content_4fce036e38866($_smarty_tpl) {?><?php $_smarty_tpl->tpl_vars['title'] = new Smarty_variable("操作提", null, 0);?>
<?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<meta http-equiv="refresh" content="<?php echo $_smarty_tpl->tpl_vars['WAIT_TIME']->value;?>
;url=<?php echo $_smarty_tpl->tpl_vars['URL']->value;?>
" />
<div id="main">
	<div class="dt">
		<div class="error">
			<p class="cont-title" style="width:430px;color:black;font-size:14px;line-height:30px;text-align:left;">系统提示：</p>
			<div class="mention">
				<p><?php echo $_smarty_tpl->tpl_vars['MSG']->value;?>
</p>
				<p><a href="<?php echo $_smarty_tpl->tpl_vars['URL']->value;?>
" >[ 点击进行跳转 ]</a></p>
			</div>
		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>