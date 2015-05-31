<?php /*%%SmartyHeaderCode:10289783954fce074a5763d5-66399527%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3f285b3288f44f4fcb98ccc6ce80000f20a6042c' => 
    array (
      0 => './templates/vdetail.htm',
      1 => 1338731303,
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
  'nocache_hash' => '10289783954fce074a5763d5-66399527',
  'variables' => 
  array (
    'V' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce074a67545',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce074a67545')) {function content_4fce074a67545($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>意见箱 - 志愿服务认证管理系统</title>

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
										<li  ><a href="?a=notice" ><span>公告</span></a></li>
										<li class="over" ><a href="?a=advice" ><span>意见箱</span></a></li>
										<li  ><a href="?a=reconiz" target="_blank"><span>服务认证</span></a></li>
										<li  ><a href="?a=about" ><span>导 航</span></a></li>
									</ul>
								<div class="ext_menu">
					<span>欢迎您，<a href='index.php?a=selfinfo' title="现有积分 0 小时" >孙圣舒 | 个人信息</a></span> 	
					<span><a href="index.php?a=logout" id="logout" onclick="return confirm('纸飞机帐号将一起退出？');"  title="单击后退出登录" >退出</a><span>
				</div>
								<div class="cls"></div>
			</div>
		</div>
		<div id="ct_main" >
<style type="text/css">
#ct div{
	float:none;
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
.v-content{
margin:10px 0px ;
background:#EDF3F3;
padding:12px 15px;
min-height:300px;
}
.v-describe{
	padding:5px 0;
	text-align:center;
}
.v-reply{
	margin:8px 0;
	padding:12px 10px;
	width:950px;
	background:#FFFFFF;
}
</style>
<div id='main'>
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=advice&m=1">意见列表</a></span></li>
				<li><span  ><a href="?a=advice&m=2">发表意见</a></span></li>
			</ul>
</div>
	<div id="ct">
		<div  class="title-cont" >
			<span class="title">还是有问题</span>
		</div>
		<div class="v-describe" >
			<span class="v-time" >发布时间：</span><span >2012-06-05</span>
			<span class="v-owner" >发布者：</span><span >孙圣舒</span>
		</div>
		<div class="v-content">
			啊
		</div>
		<hr width="700" color="#AAAAAA" />
		<div class="v-reply">
					<p>还没有回复。</p>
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