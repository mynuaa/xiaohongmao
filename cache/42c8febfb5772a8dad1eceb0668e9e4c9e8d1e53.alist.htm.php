<?php /*%%SmartyHeaderCode:11733481404fce0322d764e7-28120785%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '42c8febfb5772a8dad1eceb0668e9e4c9e8d1e53' => 
    array (
      0 => './templates/alist.htm',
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
  'nocache_hash' => '11733481404fce0322d764e7-28120785',
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce121e50d19',
  'has_nocache_code' => false,
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce121e50d19')) {function content_4fce121e50d19($_smarty_tpl) {?><!DOCTYPE html>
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
<div id="main">
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=activities&m=1">活动列表</a></span></li>
				<li><span  ><a href="?a=activities&m=2">用户申请</a></span></li>
				<li><span  ><a href="?a=activities&m=3">活动发布</a></span></li>
				<li><span  ><a href="?a=activities&m=4">活动认证</a></span></li>
				<li><span  ><a href="?a=activities&m=5">活动审核</a></span></li>
			</ul>
</div>
	<style type="text/css">
	.act_li{ 	font-size:14px; width:800px; padding:10px 0px; 	}
	.act_li li{ padding:5px 0px 5px 20px;height:22px;line-height:22px;width:790px; }
	.act_li li span{ 	float:left;overflow:none; 	}
	ul.act_li .id{ 		float:left;width:40px;display:none; 	}
	ul.act_li .title{ 	float:left;width:310px; 	}
	ul.act_li .type{ 	width:120px;float:left; 	}
	ul.act_li .hoster{ 	float:left;width:160px; 	}
	ul.act_li .day{ 	width:100px;float:right; 	}
	ul.act_li .lasts{ 	width:40;float:left; 	}
	.unusual{ background:#E7F2FD; }
	.hoster-li{ float:none;display:block;width:810px;font-size:14px; }
	.select-hoster{ background:#CBF3FB;width:810px;height:30px;line-height:26px;padding:0;text-indent:20px;font-size:16px;vertical-align:middle; }
	.list-title{ font-size:16px; }
	</style>
	<div id="ct" style="float:left;width:800px;margin-left:10px;margin-top:10px;" >
		<div class="hoster-li">
			<div class="select-hoster" >筛选主办方：<select name="ho" style="padding:;font-size:14px;line-height:30px;height:24px;width:200px;">
<option value="1">青工部</option>
<option value="all" selected="selected">所有</option>
</select>
</div>
		</div>
		<ul class="act_li clear-after" id='act_li'>
				<li style="font-weight:bold;"><span class="id"></span><span class="type">活动类型</span><span class="title">活动标题</span><span class="hoster">主办方</span><span class="lasts">活动时长</span><span class="day">活动开始时间</span></li>
								<li class="unusual"  >
					<span class="id">2</span>
					<span class="type">[医疗卫生]</span>
					<span class="title"><a href="index.php?a=activities&aid=2" target="_blank" >江宁区志愿服务活动</a></span>
					<span class="hoster">青工部</span>
					<span class="lasts">50 小时</span>
					<span class="day">2012-06-14</span>
				</li>
								<li  >
					<span class="id">1</span>
					<span class="type">[帮残助弱]</span>
					<span class="title"><a href="index.php?a=activities&aid=1" target="_blank" >双选会</a></span>
					<span class="hoster">青工部</span>
					<span class="lasts">90 小时</span>
					<span class="day">2012-06-02</span>
				</li>
						</ul>
			<p style="margin:20px auto;text-align:center;" >
				<span style="margin-left:100px;">
					<a style="color:gray;"  >上一页</a>
					<span style="margin:0 10px;">当前第 1 页  共 1 页</span>
					<a style="color:gray;" >下一页</a>
				</span>
				<span style="display:none;" >
					<input id="baseUrl" type="text" hidden value="./index.php?a=activities&p=" >
					<input id="totalPageNum" type="text" hidden value="1" >
				</span>
				<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
			</p>
	</div>
<script type="text/javascript" >
var totalPage = 1;
$('.select-hoster select').change(function(){
	var h_id = $(this).val();
	window.location.href="index.php?a=activities&h_id="+h_id;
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