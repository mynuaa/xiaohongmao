<?php /*%%SmartyHeaderCode:19188388554fce0791dda891-94946377%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2ff34cdf1a6399b71c09165eff19c62703015105' => 
    array (
      0 => './templates/aplist.htm',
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
  'nocache_hash' => '19188388554fce0791dda891-94946377',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'act' => 0,
    'INTENTION_NAMES' => 0,
    'HOSTER' => 0,
    'STATUS' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce0791efce3',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce0791efce3')) {function content_4fce0791efce3($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>志愿活动 - 志愿服务认证管理系统</title>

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
										<li class="over" ><a href="?a=activities" ><span>志愿活动</span></a></li>
										<li  ><a href="?a=notice" ><span>公告</span></a></li>
										<li  ><a href="?a=advice" ><span>意见箱</span></a></li>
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
<div id="main">
	<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span  ><a href="?a=activities&m=1">活动列表</a></span></li>
				<li><span class="over" ><a href="?a=activities&m=2">我申请的活动</a></span></li>
				<li><span  ><a href="?a=activities&m=3">申请认证</a></span></li>
				<li><span  ><a href="?a=activities&m=4">我参与的活动</a></span></li>
			</ul>
</div>
	<style type="text/css">
	#ct{ width:800px;margin-left:10px; }
	.act_li{ 	font-size:14px; width:800px;padding:10px 0px; 	}
	.act_li li{ padding:5px 15px;margin-left:0;height:22px;line-height:22px; }
	.act_li li span{ float:left;padding: 0; }
	.act_li span{ 	display:inline-block; 	}
	ul.act_li .id{ 		width:40px;display:none; 	}
	ul.act_li .title{ 	width:240px; 	}
	ul.act_li .type{ 	width:80px; 	}
	ul.act_li .hoster{ 	width:180px; 	}
	ul.act_li .day{ 	width:80px;float:right; 	}
	ul.act_li .lasts{ 	width:40; 	}
	.ap_id{ display:none; }
	.act_li .status{ float:right;width:60px;height:16px;margin-right:10px;margin-left:5px;font-weight:bold; }
	.forbiden_msg{ color:blue; }
	.list-title{
		font-size:16px;
	}
	</style>
	<div id="ct">
		<ul class="act_li" id='act_li'>
				<p><span class="cont-title" style="text-indent:20px;width:800px;" >申请过的活动列表</span></p>
									<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有活动！</div>
						</ul>
	</div>
	<script type="text/javascript">
	jQuery(function($){
		$('.forbiden_msg').click(function(){
			var thisDOM = $(this);
			var ap_id = thisDOM.parent().prev('.ap_id').text();
			ap_id = parseInt( ap_id);
			if( isNaN( ap_id)){
				alert( '申请ID获取失败！');
				return false;
			}
			var url = './index.php?a=activities&m=2';
			var data = { ajax:1,ap_id:ap_id };
			$.get( url, data,function( res){
				if( 0 == res){
					alert( '没有相应的信息！');
				}else{
					alert('原因：\n' + res);
				}
				return true;
			},'text');
		});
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