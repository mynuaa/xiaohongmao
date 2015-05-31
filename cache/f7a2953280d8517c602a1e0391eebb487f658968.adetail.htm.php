<?php /*%%SmartyHeaderCode:186432044fce0342543de9-85277032%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f7a2953280d8517c602a1e0391eebb487f658968' => 
    array (
      0 => './templates/adetail.htm',
      1 => 1338794230,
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
  'nocache_hash' => '186432044fce0342543de9-85277032',
  'variables' => 
  array (
    'info_msg' => 0,
    'act' => 0,
    'HOSTER' => 0,
    'INTENTION_NAMES' => 0,
    'modify' => 0,
    'apply' => 0,
    'v' => 0,
    'STATUS_DE' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce034276a67',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce034276a67')) {function content_4fce034276a67($_smarty_tpl) {?><!DOCTYPE html>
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
<style type="text/css">
#info_msg{
width: 100%;
text-align: center;
color:red;
font-size:28px;
line-height:30px;
margin:15px auto;
}
#ct{
float:left;
width:800px;
margin-left:10px;
}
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
#add_act{
width: 100%;
}
.apply_user{
float:left;text-align:center;margin:3px 8px;width:100px;
}
.apply_list_l{ width:100%;padding:10px 0;margin:0;clear:both; }
.ap-list{ width:755px;border:3px solid #ceffbb;min-height:30px;margin-top:20px;padding:5px 10px; }
.ap-list-title{ 
background:#ceffbb;height:30px;line-height:30px;text-indent:20px;font-weight:bold; }
.ap-list-box{ width:100%; }
.ap-list-tag{ float:left;width:100px;height:100%;line-height:30px; }
.ap-list-cont{ float:left;width:650px; }
</style>
<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=activities&m=1">活动列表</a></span></li>
				<li><span  ><a href="?a=activities&m=2">用户申请</a></span></li>
				<li><span  ><a href="?a=activities&m=3">活动发布</a></span></li>
				<li><span  ><a href="?a=activities&m=4">活动认证</a></span></li>
				<li><span  ><a href="?a=activities&m=5">活动审核</a></span></li>
			</ul>
</div>
<div id="ct">
		<div >
		<div class="title-cont" >
			<span class="title">江宁区志愿服务活动</span>
		</div>
	<div style="text-align:center;margin:10px auto;" >
		<span  width="600" style="font-size:14px;" ><a href="./index.php?a=activities&h_id=1" class="">青工部</a>
		<span class="little-label" >[医疗卫生]</span>
		&nbsp;&nbsp; 时长：<span class="red">50</span>小时 &nbsp;&nbsp;&nbsp;日期：2012-06-14 - 2012-06-27</span>
	</div>
	<div style="width:810px;text-align:center;">
			<span style="font-size:14px;color:gray;" >【上次修改: <span style="color:gray;">2012-06-03 10:01:04</span>】</span>
					<span>
				<a href="./index.php?a=activities&aid=2&edit=1" class="red" >修改</a>
			</span>
			</div>
	<div>
		<p style="background:#ceffbb;height:30px;line-height:30px;text-indent:20px;font-weight:bold;" >活动地点：
		</p>
		<p style="text-indent:85px;height:30px;line-height:30px;" >
			婷婷幼儿园
		</p>
	</div>
	<div style="margin-bottom:10px;">
		<p 
style="background:#ceffbb;height:30px;line-height:30px;text-indent:20px;font-weight:bold;"
		 >活动简介：</p>
		<div class="clear-after" style="width:755px;border:3px solid #ceffbb;min-height:200px;margin-top:20px;padding:15px 20px;" > <p>
	<span style="font-family:'Microsoft YaHei';white-space:nowrap;font-size:16px;"><strong>服务队</strong></span> 
</p> 
		</div>
	</div>
		<div 
	="apply_list_l clear-after">
		<p class="ap-list-title" >申请列表：</p>
		 		<div class="ap-list clear-after" >
			<div class="ap-list-box clear-after">
				<div class="ap-list-tag">
					已通过 [2 人]:
				</div>
				<ul class="ap-list-cont ">
										<li class="apply_user status1" title="张涛-[已通过]" >
						<span class="apply_id" style="display:none;" >3</span>
						<span style="display:none;" >206628</span>
						<span><a href="./index.php?a=user&uid=206628" target="_blank">011110818</a>
							<a href="javascript:;" class="cancel red" >X</a>
						</span>
					</li>
										<li class="apply_user status1" title="孙圣舒-[已通过]" >
						<span class="apply_id" style="display:none;" >4</span>
						<span style="display:none;" >153468</span>
						<span><a href="./index.php?a=user&uid=153468" target="_blank">011010912</a>
							<a href="javascript:;" class="cancel red" >X</a>
						</span>
					</li>
									</ul>
			</div>
			<div class="ap-list-box clear-after">
				<div class="ap-list-tag">
					已拒绝 [0 人]:
				</div>
				<ul class="ap-list-cont">
									</ul>
			</div>
			<div class="ap-list-box clear-after">			
				<div class="ap-list-tag">
					未处理 [0 人]:
				</div>
				<ul class="ap-list-cont">
									</ul>
			</div>
			<script type="text/javascript">
				$('.cancel').click(function(){
					if(!confirm('操作不可恢复，确认取消此条申请？'))
						return false;
					var thisDOM = $(this);
					var apply_id_str = thisDOM.parent().prevAll('.apply_id').text();
					var apply_id_int = parseInt(apply_id_str);
					if(isNaN(apply_id_int))
					{
						alert('申请记录ID获取失败。');
						return false;
					}
					var url = "./index.php?a=activities&aid=2&ajax=1" ;
					var data = { ap_id:apply_id_int };
					$.get(url,data,function(r){
						if('1'==r)
						{
							thisDOM.parent().parent().remove();
						}
						else
						{
							alert(r);
						}
					},'text');
				});
			</script>
		</div>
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