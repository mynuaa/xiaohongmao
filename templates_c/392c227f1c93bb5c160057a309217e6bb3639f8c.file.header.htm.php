<?php /* Smarty version Smarty 3.1.4, created on 2015-05-31 12:42:39
         compiled from "./templates/header.htm" */ ?>
<?php /*%%SmartyHeaderCode:5875633484fce12cd81e6e8-62854271%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '392c227f1c93bb5c160057a309217e6bb3639f8c' => 
    array (
      0 => './templates/header.htm',
      1 => 1433076158,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5875633484fce12cd81e6e8-62854271',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12cd8af0f',
  'variables' => 
  array (
    'title' => 0,
    'files' => 0,
    'url' => 0,
    'UN_VERIFY' => 0,
    'menu' => 0,
    'a' => 0,
    'li' => 0,
    'user' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12cd8af0f')) {function content_4fce12cd8af0f($_smarty_tpl) {?><!DOCTYPE html>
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
	<?php if ($_smarty_tpl->tpl_vars['UN_VERIFY']->value=='1'){?>
	<div class="hdmention">
		系统发现你为通过实名认证，请到 <a href="index.php?a=selfinfo">个人信息</a> --&gt; <a href="index.php?a=selfinfo&m=4">实名认证</a> 进行重新认证。
		以免给你的使用造成不便。 &nbsp;&nbsp;&nbsp;&nbsp; <a href="index.php?a=selfinfo&m=4">进入&gt;&gt;</a>
	</div>
	<?php }?>
		<div id="hd">
			<div id="web_name">
			</div>
			<div id="menu" class="menu" >
				<ul>
					<?php  $_smarty_tpl->tpl_vars['li'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['li']->_loop = false;
 $_smarty_tpl->tpl_vars['url'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menu']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['li']->key => $_smarty_tpl->tpl_vars['li']->value){
$_smarty_tpl->tpl_vars['li']->_loop = true;
 $_smarty_tpl->tpl_vars['url']->value = $_smarty_tpl->tpl_vars['li']->key;
?>
					<li <?php if ($_smarty_tpl->tpl_vars['url']->value==$_smarty_tpl->tpl_vars['a']->value){?>class="over"<?php }?> ><a href="index.php?a=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" <?php if ($_smarty_tpl->tpl_vars['url']->value=="reconiz"){?>target="_blank"<?php }?>><span><?php echo $_smarty_tpl->tpl_vars['li']->value;?>
</span></a></li>
					<?php } ?>
				</ul>
				<?php if ($_smarty_tpl->tpl_vars['user']->value['uid']==0){?>
				<span class="ext_menu">
					<!-- <span style="margin-left:15px;"><a href="/sso/?page=login&redirect_uri=L3hpYW9ob25nbWFvLw==">注册</a></span> -->
					<span><a href="index.php?a=login">登陆</a></span>	
				</span>
				<?php }else{ ?>
				<div class="ext_menu">
					<span><a href="index.php?a=logout" id="logout" onclick="return confirm('纸飞机帐号将一起退出？');"  title="单击后退出登录" >退出</a></span>
					<span style="overflow:hidden;">欢迎您，<a href='index.php?a=selfinfo' title="用户:<?php echo $_smarty_tpl->tpl_vars['user']->value['name'];?>
  现有积分 <?php echo $_smarty_tpl->tpl_vars['user']->value['act_time'];?>
 小时" style="width:158px;"><div style="width:100px;display:inline;float:none;overflow:hidden;"><?php echo $_smarty_tpl->tpl_vars['user']->value['name'];?>
</div> | 个人信息</a></span>
				</div>
				<?php }?>
				<div class="cls"></div>
			</div>
		</div>
		<div id="ct_main" >
<?php }} ?>