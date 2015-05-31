<?php /* Smarty version Smarty 3.1.4, created on 2015-01-24 15:25:01
         compiled from "./templates/admin/mention.htm" */ ?>
<?php /*%%SmartyHeaderCode:14982871624fd2e23fe6d467-25023821%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dfad76b8d056c58740cbcee60790fa18931f914a' => 
    array (
      0 => './templates/admin/mention.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14982871624fd2e23fe6d467-25023821',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fd2e240024bb',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fd2e240024bb')) {function content_4fd2e240024bb($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<meta http-equiv="refresh" content="3,url=./index.php?a=notice"/>
<div id="main">
	<div style="float:none;width:800px;margin:50px auto;background:#EDEDED;padding:20px 30px;font-size:1.2em;color:red;padding:20px;" >
		<p>公告内容已提交，请等待审核。</p>
		<p><br/></p>
		<p><a href="./index.php?a=notice">点击跳转</a></p>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>