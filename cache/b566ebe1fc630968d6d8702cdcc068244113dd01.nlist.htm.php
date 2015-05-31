<?php /*%%SmartyHeaderCode:8075538544fce0336977291-51918669%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b566ebe1fc630968d6d8702cdcc068244113dd01' => 
    array (
      0 => './templates/admin/nlist.htm',
      1 => 1338686464,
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
  'nocache_hash' => '8075538544fce0336977291-51918669',
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12231f5ef',
  'has_nocache_code' => false,
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12231f5ef')) {function content_4fce12231f5ef($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>公告管理 - 志愿服务认证管理系统</title>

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
										<li  ><a href="?a=activities" ><span>活动管理</span></a></li>
										<li class="over" ><a href="?a=notice" ><span>公告管理</span></a></li>
										<li  ><a href="?a=advice" ><span>意见管理</span></a></li>
										<li  ><a href="?a=user" ><span>用户管理</span></a></li>
										<li  ><a href="?a=about" ><span>导 航</span></a></li>
									</ul>
								<div class="ext_menu">
					<span>欢迎您，<a href='index.php?a=selfinfo' title="现有积分 500 小时" >青工部 | 个人信息</a></span> 	
					<span><a href="index.php?a=logout" id="logout" onclick="return confirm('纸飞机帐号将一起退出？');"  title="单击后退出登录" >退出</a><span>
				</div>
								<div class="cls"></div>
			</div>
		</div>
		<div id="ct_main" >
<div id='main'>
<style type="text/css">
.title{
	text-align:left;
	width:300px;
	float:left;
}
.title a{ color:black; }
.n-list li{ 
	margin:5px 0;
	padding:5px 0 5px 13px; 
	height:22px;
	line-height:22px;
}
.n-list li a{

}
.n-list{
	font-size:14px;
	opacity: 0.75;
	filter: alpha(opacity=75);
}
.nt-list{
	margin:10px 10px;
	width:810px;
}
#ct{ width:810px;float:left; }
.time{
	float:right;
	margin-right:10px;
}
</style>
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=notice&m=1">公告列表</a></span></li>
				<li><span  ><a href="?a=notice&m=2">发布公告</a></span></li>
				<li><span  ><a href="?a=notice&m=3">审核公告</a></span></li>
			</ul>
</div>
	<div id="ct">
		<div class="nt-list">
			<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">公告列表</p>
			<ul class="n-list clear-after" >
									<li  >
					<span class="title"><a href="./index.php?a=notice&nid=3">第二次验收</a></span><span class="time">2012-06-05</span>&nbsp;
						<a href="./index.php?a=notice&nid=&del=1" onclick="return confirm('确认删除？\n此操作不可恢复！')" style="float:right;margin-right:20px;color:#4444EE;" >删除</a></li>
									<li class="unusual" >
					<span class="title"><a href="./index.php?a=notice&nid=2">第一次验收</a></span><span class="time">2012-06-05</span>&nbsp;
						<a href="./index.php?a=notice&nid=&del=1" onclick="return confirm('确认删除？\n此操作不可恢复！')" style="float:right;margin-right:20px;color:#4444EE;" >删除</a></li>
									<li  >
					<span class="title"><a href="./index.php?a=notice&nid=1">系统开放使用</a></span><span class="time">2012-06-03</span>&nbsp;
						<a href="./index.php?a=notice&nid=&del=1" onclick="return confirm('确认删除？\n此操作不可恢复！')" style="float:right;margin-right:20px;color:#4444EE;" >删除</a></li>
							</ul>
			<p style="margin:20px auto;text-align:center;" >
				<span style="margin-left:100px;">
					<a style="color:gray;"  >上一页</a>
					<span style="margin:0 10px;">当前第 1 页  共 1 页</span>
					<a  style="color:gray;" >下一页</a>
				</span>
				<span style="display:none;" >
					<input id="baseUrl" type="text" hidden value="./index.php?a=notice&p=" >
					<input id="totalPageNum" type="text" hidden value="1" >
				</span>
				<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
			</p>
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