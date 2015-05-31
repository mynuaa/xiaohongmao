<?php /*%%SmartyHeaderCode:13931312904fce0734d208c7-34458961%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f495967099ab98a646aa31dda66794e632cf17c2' => 
    array (
      0 => './templates/vadd.htm',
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
  'nocache_hash' => '13931312904fce0734d208c7-34458961',
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce0734e6796',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce0734e6796')) {function content_4fce0734e6796($_smarty_tpl) {?><!DOCTYPE html>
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
div#ct div{ float:none; }
</style>
<div id='main'>
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span  ><a href="?a=advice&m=1">意见列表</a></span></li>
				<li><span class="over" ><a href="?a=advice&m=2">发表意见</a></span></li>
			</ul>
</div>
	<div id="ct">
		<div>
			<form method="POST" action="" >
			<table width="100%">
				<tr><td class="" >标  题：</td><td><input type="text" size="30" name="title" /></td></tr>
				<tr><td>内  容：</td><td><textarea name="content"  style="width:700px;height:100px;" > </textarea></td></tr>
				<tr><td> </td><td><input type="submit" class="btn" /></td></tr>
			</table>
			</form>
		</div>
	</div>
	
<script type="text/javascript" src="./static/kindeditor/kindeditor-min.js"></script>
<script type="text/javascript" src="./static/kindeditor/lang/zh_CN.js"></script>
<script type="text/javascript" >
	$(function() {
		var editor = KindEditor.create('textarea[name="content"]',{
					width : '700px',
					height: '100px',
					items:EDITOR_ITEMS
				});
	});
</script>
<script type="text/javascript" >
	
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