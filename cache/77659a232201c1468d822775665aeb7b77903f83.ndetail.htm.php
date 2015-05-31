<?php /*%%SmartyHeaderCode:13430757554fce12881ce641-31773868%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '77659a232201c1468d822775665aeb7b77903f83' => 
    array (
      0 => './templates/ndetail.htm',
      1 => 1338731302,
      2 => 'file',
    ),
    '392c227f1c93bb5c160057a309217e6bb3639f8c' => 
    array (
      0 => './templates/header.htm',
      1 => 1338731302,
      2 => 'file',
    ),
    '8e597d5b9b72a7f46985725bde575606f5bbd599' => 
    array (
      0 => './templates/leftmenu.htm',
      1 => 1338731302,
      2 => 'file',
    ),
    '9b1f47c9c951427837eb500c7a8e6b411e31a13d' => 
    array (
      0 => './templates/footer.htm',
      1 => 1338731302,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13430757554fce12881ce641-31773868',
  'variables' => 
  array (
    'N' => 0,
    'user' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce1288322f6',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce1288322f6')) {function content_4fce1288322f6($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>公  告 - 志愿服务认证管理系统</title>

				<link rel="stylesheet" type="text/css" href="./static/css/default.css" />
						<script type="text/javascript" src="./static/js/jquery-1.6.3.min.js" ></script>
				<script type="text/javascript" src="./static/js/func.lib.js" ></script>
			</head>
	<body>
		<div id="hd">
			<div id="web_name">
			</div>
			<div id="menu" class="menu" >
				<ul>
										<li  ><a href="?a=homepage" ><span>首 页</span></a></li>
										<li  ><a href="?a=activities" ><span>志愿活动</span></a></li>
										<li class="over" ><a href="?a=notice" ><span>公告</span></a></li>
										<li  ><a href="?a=advice" ><span>意见箱</span></a></li>
										<li  ><a href="?a=reconiz" target="_blank"><span>服务认证</span></a></li>
										<li  ><a href="?a=about" ><span>导 航</span></a></li>
									</ul>
								<span class="ext_menu">
					<span><a href='/member.php?mod=register'>注册</a></span> 
					<span><a href="index.php?a=login">登陆</a></span>	
				</span>
								<div class="cls"></div>
			</div>
		</div>
		<div id="ct_main" >
<div id='main'>
<style type="text/css">
.title{
font-size:18px;
margin:10px auto 10px 12px;
}
.title-cont{
background:#CBF3FB;
font-size:1.2em;
font-weight:bold;
height:22px;
text-align:center;
margin-top:10px;
margin-bottom:10px;
padding:10px 0;
}
.n-detail{
padding:0px 12px;
margin-top:-20px;
text-align:center;
}
.n-content{
margin:10px 0px ;
background:#EDF3F3;
padding:12px 15px;
min-height:300px;
}
.delete{
	font-size:12px;
	float:right;
	margin-right:120px;
	margin-top:-40px;
	color:red;
}
#ct{
float:left;
width:800px;
margin-left:10px;
}
</style>
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=notice&m=1">公告列表</a></span></li>
			</ul>
</div>
	<div id="ct">
		<div class="title-cont" >
			<span class="title">第二次验收</span>
		</div>
				<div class="n-detail">
			<span >发布时间：</span><span >2012-06-05 20:06</span>
			<span >发布者：</span><span >青工部</span>
		</div>
		<div class="n-content">
			还行
		</div>
	</div>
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