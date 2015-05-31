<?php /* Smarty version Smarty 3.1.4, created on 2015-05-17 15:44:53
         compiled from "./templates/login.htm" */ ?>
<?php /*%%SmartyHeaderCode:899367094fce12d8b08500-72129381%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b10496ace7d27f98dc374442c24024fb9c6d4f82' => 
    array (
      0 => './templates/login.htm',
      1 => 1431877489,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '899367094fce12d8b08500-72129381',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12d8be5f1',
  'variables' => 
  array (
    'title' => 0,
    'files' => 0,
    'url' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12d8be5f1')) {function content_4fce12d8be5f1($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</title>

		<?php  $_smarty_tpl->tpl_vars['url'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['url']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['files']->value['css']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['url']->key => $_smarty_tpl->tpl_vars['url']->value){
$_smarty_tpl->tpl_vars['url']->_loop = true;
?>
		<link rel="stylesheet" type="text/css" href="./static/css/<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
.css" />
		<?php } ?>
		<?php  $_smarty_tpl->tpl_vars['url'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['url']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['files']->value['js']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['url']->key => $_smarty_tpl->tpl_vars['url']->value){
$_smarty_tpl->tpl_vars['url']->_loop = true;
?>
		<script type="text/javascript" src="./static/js/<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
.js" ></script>
		<?php } ?>
	</head>
	<body>
<div id="ct_main">
<div id="main">
<style type="text/css" >
	div#logform{
		float:none;
		position:absolute;
		width:400px;
		margin:100px auto auto 690px;
	}
	#logform div{
		float:none;
	}
	div.log_btn{
	margin:10px auto 0 auto;
	padding:0px;
	padding-left:20px;
	}
	#login_bg{
		width:960px;
		height:420px;
		margin-top:10px;
		background:url('./static/img/login/bg.png');
		background-repeat:no-repeat;
		background-position:0px 0px;
		padding-top:120px;
	}
	#regist_btn{
		position:absolute;
		margin-top:25px;
		margin-left:835px;
		border:none;
	}
</style>
	<div class="dt" id="login_bg" >
		<a href="/sso/?page=login&redirect_uri=L3hpYW9ob25nbWFvLw==" id="regist_btn" ><img src="./static/img/login/regist_btn.png" border=0 /></a>
		<div id="logform" class="logform" >
			<form method="POST" action="./index.php?a=login">
				<div class="input-wrap" style="margin-top:40px;" ><label>请在这里输入纸飞机帐号</label><input type="text" name="username"  class="input-text" /></div>
				<div class="input-wrap" ><label>请在这里输入密码</label><input type="password" name="password"  class="input-text" /></div>
				<div class="log_btn" >
					<input type="image" src="./static/img/login/login_btn.png" /> 
					<a  href="/member.php?mod=logging&action=login&lostpasswd=yes" style="text-align:center;padding-top:10px;height:32px;margin:5px 0 0 50px ;"><img src="./static/img/login/find_my_pwd.png" /></a></div>
			</form>
		</div>
	</div>
<script type="text/javascript" >
$('.input-text').focus(function(){
	$(this).css('background-position', '0 0');
});
$('.input-text').blur(function(){
	$(this).css('background-position', '0 51px');
	if($(this).val() != ""){
		$(this).prev('label').empty()
	}
});
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<?php }} ?>