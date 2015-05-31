<?php /*%%SmartyHeaderCode:15181333374fce0205f03ce6-38025479%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cf51e860ba1602e0f008514345d938a04743539a' => 
    array (
      0 => './templates/admin/addAct.htm',
      1 => 1338686463,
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
  'nocache_hash' => '15181333374fce0205f03ce6-38025479',
  'variables' => 
  array (
    'info_msg' => 0,
    'HOSTER_LI' => 0,
    'INTENTION_NAMES' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce020622b8a',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce020622b8a')) {function content_4fce020622b8a($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>活动管理 - 志愿服务认证管理系统</title>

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
										<li class="over" ><a href="?a=activities" ><span>活动管理</span></a></li>
										<li  ><a href="?a=notice" ><span>公告管理</span></a></li>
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
<style type="text/css">
#info_msg{
width: 100%;
text-align: center;
color:red;
font-size:28px;
line-height:30px;
margin:15px auto;
}
#add_act{
width: 800px;
margin-left:12px;
}
#add_act div{
float:none;
font-size:14px;
}
.act-form p{
margin:10px auto;
}
.act-form{
margin-left:10px;
}
#ct{ width:810px;float:left;margin-top:10px; }
</style>
<script type="text/javascript" src="./static/js/My97DatePicker/WdatePicker.js" ></script>
<script type="text/javascript" src="./static/kindeditor/kindeditor-min.js"></script>
<script type="text/javascript" src="./static/kindeditor/lang/zh_CN.js"></script>
<script type="text/javascript" >
	var hasInput = false;
	$(function() {
		var editor = KindEditor.create('textarea[name="content"]',{
					width : '700px',
					height : '100px',
					items:EDITOR_ITEMS,
					afterFocus : function(){ if(!hasInput) editor.text('');hasInput=true; }
				});
	});
</script>
<div id="main">
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span  ><a href="?a=activities&m=1">活动列表</a></span></li>
				<li><span  ><a href="?a=activities&m=2">用户申请</a></span></li>
				<li><span class="over" ><a href="?a=activities&m=3">活动发布</a></span></li>
				<li><span  ><a href="?a=activities&m=4">活动认证</a></span></li>
				<li><span  ><a href="?a=activities&m=5">活动审核</a></span></li>
			</ul>
</div>
	<div id="ct">
				<div id="add_act">
			<p style="background:#cbf3fb;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">添加活动</p>
			<form action="" method="POST">
			<div class="act-form" >
				<p>
					<span width="85" >活动承办方：</span>
					<span width="620" ><select name="hoster">
<option value="1">青工部</option>
</select>
</span>
					<span>活动类型：</span>
					<span><select name="type">
<option value="1">帮残助弱</option>
<option value="2">扶贫济困</option>
<option value="3">支教助学</option>
<option value="4">环境保护</option>
<option value="5">应急救援</option>
<option value="6">治安防范</option>
<option value="7">法律援助</option>
<option value="8">便民服务</option>
<option value="9">交通协勤</option>
<option value="10">医疗卫生</option>
<option value="11">技能培训</option>
<option value="12">科普宣教</option>
<option value="13">心理咨询</option>
<option value="14">文明礼仪宣传</option>
<option value="15">大型社会活动</option>
<option value="16">服务校园</option>
</select>
</span>
				</p>
				<p>
					<span>活动标题：</span>
					<span><input type="text" name="title" size="25" maxlength="30" /></span>
					<span>活动地点：</span>
					<span><input type="text" name="place" size="25" maxlength="30" /></span>
				</p>
				<p>
					<span>活动开始时间：</span>
					<span><input type="text" name="time_beg" size="10" onfocus="WdatePicker();" /></span>

					<span>活动结束时间：</span>
					<span><input type="text" name="time_end" size="10" onfocus="WdatePicker();" /></span>
					<span>活动时长：</span>
					<span><input type="text" name="time_last" size="3" maxlength="6" onkeyup="value=value.replace(/[^\d]/g,'');" /> 小时</span>
				</p>
				<p >
					<span>活动简介：</span>
					<div style="margin-top:15px;" >
						<textarea type="text" name="content"  style="width:700px;height:100px;"  /><span style="white-space:nowrap;font-size:16px;font-family:'Microsoft YaHei';"><strong>[请详细说明服务对象、内容、形式，活动负责人联系方式及其它注意事项。]</strong></span></textarea>
					</div>
				</p>
				<p style="margin-left:280px;">
					<span><input type="submit" value="提交" class="btn" /></span>
					<span><input type="reset"  value="重置" class="btn" /></span>
				</p>
			</p>
			</form>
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