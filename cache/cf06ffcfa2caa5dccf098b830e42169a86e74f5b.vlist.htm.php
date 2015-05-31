<?php /*%%SmartyHeaderCode:11893619204fce03383e1579-06748271%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cf06ffcfa2caa5dccf098b830e42169a86e74f5b' => 
    array (
      0 => './templates/admin/vlist.htm',
      1 => 1338798720,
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
  'nocache_hash' => '11893619204fce03383e1579-06748271',
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12203ffbd',
  'has_nocache_code' => false,
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12203ffbd')) {function content_4fce12203ffbd($_smarty_tpl) {?><!DOCTYPE html>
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
										<li  ><a href="?a=activities" ><span>活动管理</span></a></li>
										<li  ><a href="?a=notice" ><span>公告管理</span></a></li>
										<li class="over" ><a href="?a=advice" ><span>意见管理</span></a></li>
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
				<li><span class="over" ><a href="?a=advice&m=1">意见列表</a></span></li>
			</ul>
</div>
	<style type="text/css">
	#ct{ width:810px;float:left; }
	.v_li li{
	margin:5px 0;
	padding:5px 0 5px 13px; 
	height:22px;
	line-height:22px;
	}
	.v_li{
	margin:10px 10px;
	width:810px;
	font-size:14px;
	opacity: 0.75;
	filter: alpha(opacity=75);
	}
	.nt-list{
	}
	.v_li span{ 	display:inline-block; 	}
	.v_li .id{ 		width:40px;display:none; 	}
	.v_li .title{ 	float:left;display:inline;width:220px; 	}
	.v_li .time{ 	width:120px;display:inline;float:right; 	}
	.v_li .operate{ width:140px;float:right; }
	</style>
	<div id="ct">
		<p><span class="list-title" ></span></p>
		<ul class="v_li" id='v_li'>
				<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">意见列表</p>
								<li ><span class="id">1</span><span class="title"><a href="index.php?a=advice&vid=1" target="_blank" >有人收到没？</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=1&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">2</span><span class="title"><a href="index.php?a=advice&vid=2" target="_blank" >王企鹅</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=2&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">3</span><span class="title"><a href="index.php?a=advice&vid=3" target="_blank" >请问企鹅</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=3&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">4</span><span class="title"><a href="index.php?a=advice&vid=4" target="_blank" >请问企鹅为全文</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=4&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">5</span><span class="title"><a href="index.php?a=advice&vid=5" target="_blank" >请问请问企鹅王企鹅</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=5&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">6</span><span class="title"><a href="index.php?a=advice&vid=6" target="_blank" >请问请问请问企鹅企鹅温泉</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=6&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">7</span><span class="title"><a href="index.php?a=advice&vid=7" target="_blank" >额企鹅全文温泉</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=7&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">8</span><span class="title"><a href="index.php?a=advice&vid=8" target="_blank" >请问企鹅王企鹅全文啊</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=8&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">9</span><span class="title"><a href="index.php?a=advice&vid=9" target="_blank" >请问企鹅</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=9&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">10</span><span class="title"><a href="index.php?a=advice&vid=10" target="_blank" >正常的</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=10&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">11</span><span class="title"><a href="index.php?a=advice&vid=11" target="_blank" >正常</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=11&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">12</span><span class="title"><a href="index.php?a=advice&vid=12" target="_blank" >正常</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=12&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">13</span><span class="title"><a href="index.php?a=advice&vid=13" target="_blank" >正常</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=13&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">14</span><span class="title"><a href="index.php?a=advice&vid=14" target="_blank" >我</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=14&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">15</span><span class="title"><a href="index.php?a=advice&vid=15" target="_blank" >..</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=15&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">16</span><span class="title"><a href="index.php?a=advice&vid=16" target="_blank" >我</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=16&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">17</span><span class="title"><a href="index.php?a=advice&vid=17" target="_blank" >大圣</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=17&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">18</span><span class="title"><a href="index.php?a=advice&vid=18" target="_blank" >你</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=18&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li ><span class="id">19</span><span class="title"><a href="index.php?a=advice&vid=19" target="_blank" >那佳雨怎么办？</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=19&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
								<li class="unusual"><span class="id">20</span><span class="title"><a href="index.php?a=advice&vid=20" target="_blank" >那佳雨怎么办？</a></span>
				
				<span class="operate">
					<a href="./index.php?a=advice&m=1&vid=20&reply=1"  class="method" >回复/修改</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
				<span class="time">2012-06-03</span>
				</li>
						</ul>
		<p style="margin:20px auto;text-align:center;" >
			<span style="margin-left:100px;">
				<a style="color:gray;"  >上一页</a>
				<span style="margin:0 10px;">当前第 1 页  共 2 页</span>
				<a  style="color:gray;"  href="./index.php?a=advice&p=2" >下一页</a>
			</span>
			<span style="display:none;" >
				<input id="baseUrl" type="text" hidden value="./index.php?a=advice&p=" >
				<input id="totalPageNum" type="text" hidden value="2" >
			</span>
			<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
		</p>
	</div>
	<script type="text/javascript" >
		$('.delete').click(function(){
			if( !confirm('确认删除？\n操作不可恢复！')) return false;
			var thisDOM  = $(this);
			var id_str =  thisDOM.parent().prevAll('.id').text();
			id_num = parseInt( id_str);
			if( isNaN(id_num) ){
				alert( '获取意见ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=advice';
			var data = { ajax:1,vid:id_num,del:1 };
			$.get( url, data,function( res){
				res = parseInt( res);
					if( 1 == res){
						thisDOM.parent().parent().remove();
					}else{
						alert( res);
					}
			},'text');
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