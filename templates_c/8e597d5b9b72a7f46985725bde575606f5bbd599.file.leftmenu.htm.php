<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 17:49:23
         compiled from "./templates/leftmenu.htm" */ ?>
<?php /*%%SmartyHeaderCode:13045477654fce12cd8b3420-78536640%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8e597d5b9b72a7f46985725bde575606f5bbd599' => 
    array (
      0 => './templates/leftmenu.htm',
      1 => 1421463175,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13045477654fce12cd8b3420-78536640',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12cd8ef9f',
  'variables' => 
  array (
    'leftmenu' => 0,
    'key' => 0,
    'm' => 0,
    'a' => 0,
    'li' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12cd8ef9f')) {function content_4fce12cd8ef9f($_smarty_tpl) {?><div id="lm" class="clear-after">
	<ul class=".clear-after">
		<?php  $_smarty_tpl->tpl_vars['li'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['li']->_loop = false;
 $_smarty_tpl->tpl_vars['key'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['leftmenu']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['li']->key => $_smarty_tpl->tpl_vars['li']->value){
$_smarty_tpl->tpl_vars['li']->_loop = true;
 $_smarty_tpl->tpl_vars['key']->value = $_smarty_tpl->tpl_vars['li']->key;
?>
		<li><span <?php if ($_smarty_tpl->tpl_vars['key']->value==$_smarty_tpl->tpl_vars['m']->value){?>class="over"<?php }?> ><a href="index.php?a=<?php echo $_smarty_tpl->tpl_vars['a']->value;?>
&m=<?php echo $_smarty_tpl->tpl_vars['key']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['li']->value;?>
</a></span></li>
		<?php } ?>
	</ul>
</div><?php }} ?>