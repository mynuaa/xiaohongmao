<?php /* Smarty version Smarty 3.1.4, created on 2012-06-05 21:03:04
         compiled from "./templates/error.htm" */ ?>
<?php /*%%SmartyHeaderCode:17078148384fce0388280ef1-47216779%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '916242b0aa4337af9dda77b1f8b926ad89bfe4d5' => 
    array (
      0 => './templates/error.htm',
      1 => 1338731302,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17078148384fce0388280ef1-47216779',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'error' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce03882eb67',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce03882eb67')) {function content_4fce03882eb67($_smarty_tpl) {?><?php $_smarty_tpl->tpl_vars['title'] = new Smarty_variable("错误提示", null, 0);?>
<?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<div id="main">
	<div class="dt">
		<div class="error">
			<p class="cont-title" style="width:430px;color:black;font-size:14px;line-height:30px;text-align:left;">系统提示：</p>
			<div class="mention" >
				<p><?php echo $_smarty_tpl->tpl_vars['error']->value;?>
</p>
				<p style="margin-top:10px;"><a href="javascript:window.history.back(2);" onclick="window.history.back(2);">[点击返回上一页]</a></p>
			</div>
		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>