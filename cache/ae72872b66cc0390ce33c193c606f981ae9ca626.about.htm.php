<?php /*%%SmartyHeaderCode:14577033964fce0463366989-15892332%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ae72872b66cc0390ce33c193c606f981ae9ca626' => 
    array (
      0 => './templates/admin/about.htm',
      1 => 1338800710,
      2 => 'file',
    ),
    '392c227f1c93bb5c160057a309217e6bb3639f8c' => 
    array (
      0 => './templates/header.htm',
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
  'nocache_hash' => '14577033964fce0463366989-15892332',
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce046345233',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce046345233')) {function content_4fce046345233($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>帮  助 - 志愿服务认证管理系统</title>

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
										<li  ><a href="?a=notice" ><span>公告管理</span></a></li>
										<li  ><a href="?a=advice" ><span>意见管理</span></a></li>
										<li  ><a href="?a=user" ><span>用户管理</span></a></li>
										<li class="over" ><a href="?a=about" ><span>导 航</span></a></li>
									</ul>
								<div class="ext_menu">
					<span>欢迎您，<a href='index.php?a=selfinfo' title="现有积分 500 小时" >青工部 | 个人信息</a></span> 	
					<span><a href="index.php?a=logout" id="logout" onclick="return confirm('纸飞机帐号将一起退出？');"  title="单击后退出登录" >退出</a><span>
				</div>
								<div class="cls"></div>
			</div>
		</div>
		<div id="ct_main" >
<style type="text/css">
.down-pointer{ font-size:20px;line-height:20px;font-weight:bold;color:red;text-align:center;margin:0;padding:0;width:100%;overflow:hidden; }
.step-list{ list-style:none;height:240px;margin:20px 0;padding:0;font-size:14px;background:#FFF0F0;padding-top:10px; }
.step-list li{ width:100%;text-align:center;height:22px;line-height:22px;margin:0;padding:0; }
.panel1{ width:460px;float:left; }
.panel2{ width:460px;float:right; }
.panel2 .block{ background:#FDF5FD;height:240px;font-size:14px;margin-top:20px;text-align:center;padding-top:10px; }
</style>
<div id="main">
	<div class="panel1">
		<p class="cont-title" style="text-indent:40px;width:460px;padding:0;" >
				高级用户操作流程：
		</p>
		<ul class="step-list"  >
			<li>
				<a href="./index.php?a=activities&m=3">
				<span  >发布活动</span>
				</a>
			</li>
			<li class="down-pointer" >
				<span>
					▽
				</span>
			</li>
			<li>
				<a href="./index.php?a=activities&m=2">
				<span  >查看用户申请并审核</span>
				</a>
			</li>
			<li class="down-pointer" >
				<span>
					▽
				</span>
			</li>
			<li>
				<a href="javascript:alert('此部分为线下部分，不需在线操作。');">
				<span  >线下举办活动</span>
				</a>
			</li>
			<li class="down-pointer" >
				<span>
					▽
				</span>
			</li>
			<li>
				<a href="javascript:alert('此部分为线下部分，不需在线操作。');">
				<span  >通知用户提交参与信息</span>
				</a>
			</li>
			<li class="down-pointer" >
				<span>
					▽
				</span>
			</li>
			<li>
				<a href="./index.php?a=activities&m=4">
				<span  >核对用户提交参与信息并审核</span>
				</a>
			</li>
		</ul>
		<p>
			<br />
		</p>
	</div>
	<div class="panel2">
	<p>
		<p class="cont-title" style="text-indent:40px;width:460px;" >星级说明:</p>
		<div class="block">
			<table style="width:400px;margin:30px auto;" cellpadding="2" cellspacing="0" border="0" bordercolor="0" align="center">
			<tbody>
				<tr>
					<td align="right" >
						<span style="white-space:nowrap;"><span >30小时以上：</span><br>
	</span>
					</td>
					<td>
						<span style="white-space:nowrap;">一星志愿者</span><br>
					</td>
					<td align="left" >
						<img src="./static/img/stars/1.png" />
					</td>
				</tr>
				<tr>
					<td align="right" >
						<span style="white-space:nowrap;">60小时以上：</span><br>
	
					</td>
					<td>
						<span style="white-space:nowrap;">二星志愿者</span><br>
					</td>
					<td align="left" >
						<img src="./static/img/stars/2.png" />
					</td>
				</tr>
				<tr>
					<td align="right" >
						<span style="white-space:nowrap;">100小时以上：</span><br></span>
					</td>
					<td>
						<span style="white-space:nowrap;">三星志愿者</span>
					</td>
					<td align="left" >
						<img src="./static/img/stars/3.png" />
					</td>
				</tr>
				<tr>
					<td align="right" >
						<span style="white-space:nowrap;">200小时以上：</span><br>
					</td>
					<td>
						<span style="white-space:nowrap;">四星志愿者</span><br>
					</td>
					<td align="left" >
						<img src="./static/img/stars/4.png" />
					</td>
				</tr>
				<tr>
					<td align="right" >
						<span style="white-space:nowrap;">300小时以上：</span><br>
					</td>
					<td>
						<span style="white-space:nowrap;">五星志愿者</span><br>
					</td>
					<td align="left" >
						<img src="./static/img/stars/5.png" />
					</td>
				</tr>
			</tbody>
		</table>
		</div>
	</p>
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