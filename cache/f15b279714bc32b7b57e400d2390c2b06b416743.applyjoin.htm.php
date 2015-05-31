<?php /*%%SmartyHeaderCode:9134406964fce035b5dd479-99725267%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f15b279714bc32b7b57e400d2390c2b06b416743' => 
    array (
      0 => './templates/admin/applyjoin.htm',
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
  'nocache_hash' => '9134406964fce035b5dd479-99725267',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'ap' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce035b70f78',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce035b70f78')) {function content_4fce035b70f78($_smarty_tpl) {?><!DOCTYPE html>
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
				<li><span  ><a href="?a=activities&m=1">活动列表</a></span></li>
				<li><span  ><a href="?a=activities&m=2">用户申请</a></span></li>
				<li><span  ><a href="?a=activities&m=3">活动发布</a></span></li>
				<li><span class="over" ><a href="?a=activities&m=4">活动认证</a></span></li>
				<li><span  ><a href="?a=activities&m=5">活动审核</a></span></li>
			</ul>
</div>
	<style type="text/css">
	#ct{ width:810px;float:left; }
	.act_li{ font-size:14px; line-height:20px; width:800px; padding:10px 0px;margin-left:10px; }
	.act_li span{ float:left;text-align:center; } 
	ul.act_li li{  padding:5px 0px 5px 20px;margin:0;width:100%;height:22px;line-height:22px; }
	ul.act_li .id{ width:40px;display:none; }
	.id{ display:none; }
	ul.act_li .title{ width:220px;text-align:left; } ul.act_li .time{ width:90px; } ul.act_li .name{ width:120px; }
	ul.act_li .stu-num{ width:110px; } .act-time{ width:60px; } ul.act_li .sex{ width:30px; } ul.act_li .operate{ width:140px; }
	</style>
	<div id="ct">
		<ul class="act_li">
	<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">活动认证列表</p>
			<li style="font-weight:bold;">
				<span class="id"> 序号 </span>
				<span class="title"> 活动标题 </span>
				<span class="time"> 活动时间 </span>
				<span class="act-time"> 时长 </span>
				<span class="name"> 姓名 </span>
				<span class="stu-num"> 学号 </span>
				<span class="sex">性别</span>
				<span class="operate"> 操 作 </span>
			</li>
							<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有申请信息！</div>
					</ul>
	</div>
	<script type="text/javascript">
		function forbidenByReason( j_id, reason , actionDOM){
			var url = './index.php?a=activities&m=4&ajax=2';
			var data = { 'j_id':j_id, 'reason':reason };

			$.ajax({
				type: 'POST',
				url: url,
				data: data,
				success:function( res){
					if( '1' == res){
						actionDOM.parent().parent().parent().remove();
						return true;
					}else{
						alert( res);
						return false;
					}
				},
				dataType:'text'
			});
		}

		$('.operate .goThrough').click(function(){
			var thisDOM = $(this);
			var join_id = thisDOM.parent().prevAll( '.id').text();
			var join_id = parseInt( join_id);
			if( isNaN( join_id)){
				alert( '用户选择失败！');
				return false;
			}
			var url = './index.php?a=activities&m=4&ajax=1';
			var data = { j_id:join_id };
			$.get( url, data,function( res){
				if( '1' == res){
					thisDOM.parent().parent().remove();
				}else{
					alert( res);
				}
			},'text');
		});
		$('.forbiden').click(function(){
			var thisDOM  = $(this);
			var join_id =  thisDOM.parent().prevAll('.id').text();
			join_id = parseInt( join_id);
			if( isNaN(join_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var reason_input = '<div style="position:relative;background:white;padding:5px;z-index:1;">理由：<textarea onfocus="this.innerHTML=\'\';" onblur="if(this.innerHTML == \'\' ) this.innerHTML=\'格式不规范\';" class="reason">格式不规范</textarea><a href="javascript:;" style="text-decoration:none;" onclick="forbidenByReason( '+join_id +',$(this).prev(\'textarea\').val(), $(this));" class="forbidenByReason btn">确定</a>&nbsp;&nbsp;&nbsp;<a href="javascript:;" style="text-decoration:none;" onclick="$(this).parent().remove();" class="btn">取消</a></div>';
			thisDOM.parent().append( reason_input);
		});
		$( '.delete').click(function(){
			if( !confirm('确认删除？\n操作不可恢复！'))return false;
			var thisDOM  = $(this);
			var join_id =  thisDOM.parent().prevAll('.id').text();
			join_id = parseInt( join_id);
			if( isNaN(join_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=activities&m=4';
			var data = { ajax:3,j_id:join_id };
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