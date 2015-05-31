<?php /*%%SmartyHeaderCode:20812779614fce0339c072b2-29627540%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '868cb1699556b6dc738c16e2d1beba57a64348a5' => 
    array (
      0 => './templates/admin/userlist.htm',
      1 => 1338799489,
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
  'nocache_hash' => '20812779614fce0339c072b2-29627540',
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12268c1c0',
  'has_nocache_code' => false,
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12268c1c0')) {function content_4fce12268c1c0($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>用户管理 - 志愿服务认证管理系统</title>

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
										<li class="over" ><a href="?a=user" ><span>用户管理</span></a></li>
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
	.user-list{ margin:5px 0 0 5px;font-size:13px; }
	#ct{ float:left;width:810px; }
	.user-list td{ text-align:center; }
	a.reset-psw{ font-size:12px; }
</style>
<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=user&m=1">用户列表</a></span></li>
				<li><span  ><a href="?a=user&m=2">审核用户</a></span></li>
				<li><span  ><a href="?a=user&m=3">检索用户</a></span></li>
				<li><span  ><a href="?a=user&m=4">高级用户</a></span></li>
			</ul>
</div>
<div id="ct">
<div style="margin:0 auto;width:800px;">
	<table class="user-list" border=0 width="800" align="center" >
		<tbody>
			<tr height="35" style="font-size:14px;font-weight:bold;" ><td width="80">用户ID</td><td width="140">学号</td><td width="120">用户姓名</td><td width="80" >积分</td><td width="200" >学 院</td><td width="75">用户组</td><td width="80px" >操作</td></tr>
						<tr height="30" class="unusual"  ><td class="uid" width="80">153468</td><td width="140">011010912</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=153468">孙圣舒</a></td><td width="80" >0</td><td width="130" >航空宇航学院</td><td width="75">普通用户</td><td><a href="./index.php?a=user&uid=153468&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
						<tr height="30"   ><td class="uid" width="80">169847</td><td width="140">031120117</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=169847">吴岩</a></td><td width="80" >0</td><td width="130" >自动化学院</td><td width="75">普通用户</td><td><a href="./index.php?a=user&uid=169847&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
						<tr height="30" class="unusual"  ><td class="uid" width="80">177631</td><td width="140">111140101</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=177631">李艺辛</a></td><td width="80" >0</td><td width="130" >艺术学院</td><td width="75">普通用户</td><td><a href="./index.php?a=user&uid=177631&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
						<tr height="30"   ><td class="uid" width="80">206628</td><td width="140">011110818</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=206628">张涛</a></td><td width="80" >0</td><td width="130" >航空宇航学院</td><td width="75">普通用户</td><td><a href="./index.php?a=user&uid=206628&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
						<tr height="30" class="unusual"  ><td class="uid" width="80">222281</td><td width="140">qinggongbu</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=222281">青工部</a></td><td width="80" >500</td><td width="130" >材料科学与技术学院</td><td width="75">最高管理员</td><td><a href="./index.php?a=user&uid=222281&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
					</tbody>
		<tfoot>
			<tr>
				<td colspan="7">
				<p style="float:none;margin:20px auto;text-align:center;" >
					<span style="margin-left:100px;">
						<a style="color:gray;"  >上一页</a>
						<span style="margin:0 10px;">当前第 1 页  共 1 页</span>
						<a  style="color:gray;" >下一页</a>
					</span>
					<span style="display:none;" >
						<input id="baseUrl" type="text" hidden value="./index.php?a=user&p=" >
						<input id="totalPageNum" type="text" hidden value="1" >
					</span>
					<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
				</p>
				</td>
			<tr>
		</tfoot>
	</table>
	</div>
</div>
<script type="text/javascript">
	$('.reset-psw').click(function(){
		if( !confirm( '确认要重置该用户密码？\n 该用户密码将会被重置为:\nmynuaa')){
			return false;
		}
		var thisDOM = $(this);
		var uid = thisDOM.parent().prevAll('.uid').text();
		uid = parseInt( uid);
		if( isNaN( uid)){
			alert( '选择用户失败！请尝试刷新页面或更换浏览器！');
			return false;
		}

		var url = 'index.php?a=user&ajax=resetpsw';
		var data = { 'uid':uid };
		$.get( url,data,function( res){
			if( '1' == res){
				alert( '重置成功！');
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