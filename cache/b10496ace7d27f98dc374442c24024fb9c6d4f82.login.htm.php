<?php /*%%SmartyHeaderCode:5156740794fce0373b00f06-36489985%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b10496ace7d27f98dc374442c24024fb9c6d4f82' => 
    array (
      0 => './templates/login.htm',
      1 => 1338802687,
      2 => 'file',
    ),
    '9b1f47c9c951427837eb500c7a8e6b411e31a13d' => 
    array (
      0 => './templates/footer.htm',
      1 => 1338731302,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5156740794fce0373b00f06-36489985',
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12032003d',
  'has_nocache_code' => false,
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12032003d')) {function content_4fce12032003d($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>登  陆 - 志愿服务认证管理系统</title>

				<link rel="stylesheet" type="text/css" href="./static/css/default.css" />
						<script type="text/javascript" src="./static/js/jquery-1.6.3.min.js" ></script>
				<script type="text/javascript" src="./static/js/func.lib.js" ></script>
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
		<a href="/member.php?mod=register" id="regist_btn" ><img src="./static/img/login/regist_btn.png" border=0 /></a>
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
</div>
<div id="ft">
	<hr/>
	<div id="site_info" >
		<div class="row" style="font-weight:900;font-size:1.1em;" >共青团南京航空航天大学委员会</div>
		<div class="row">
			<span>
				Powered by:
					<span id="my_tech">
						<a	href="http://my.nuaa.edu.cn" target="_blank" >纸飞机南航青年网络社区</a>
					</span>
			</span>
		</div>
	</div>
</div>
<script type="text/javascript">
jQuery(function($){
	
});
</script>
</body></html><?php }} ?>