<?php /*%%SmartyHeaderCode:11239374954fce0784593c00-84304756%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7a5da392a7e01d1d1a400321e6892dbde116e2d2' => 
    array (
      0 => './templates/joinsub.htm',
      1 => 1338731521,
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
  'nocache_hash' => '11239374954fce0784593c00-84304756',
  'variables' => 
  array (
    'info_msg' => 0,
    'def_hoster' => 0,
    'HOSTER' => 0,
    'def_act' => 0,
    'INTENTION_NAMES' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce078470a79',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce078470a79')) {function content_4fce078470a79($_smarty_tpl) {?><!DOCTYPE html>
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
				<li><span  ><a href="?a=activities&m=2">我申请的活动</a></span></li>
				<li><span class="over" ><a href="?a=activities&m=3">申请认证</a></span></li>
				<li><span  ><a href="?a=activities&m=4">我参与的活动</a></span></li>
			</ul>
</div>
	<style type="text/css">
	#ct{
		font-size:14px;
	}
	#ct div{
		float:none;
	}
	.sub-form{
		margin:30px auto;
		font-size:16px;
		line-height:30px;
		width:100%;
	}
	#info_msg{
		width:600px;
		text-align: center;
		color:red;
		font-size:28px;
		line-height:30px;
		margin:15px auto;
	}
	.cont-box{
		margin: 10px 0px;
		background: #EDF3F3;
		padding: 12px 15px;
		width:780px;
		min-height: 230px;
	}
	</style>
	<div id="ct">
		<p class="cont-title">申请认证：<p>
		<div class="cont-box">
						<form action="" method="POST">
			<table class="sub-form" >
				<tr>
					<td width="200" align="right" ><label><input type="radio" name="sub_mod" id="inlist" value="inlist" />已发布活动</label></td>
					<td width="auto"><label><input type="radio" name="sub_mod" id="other" value="other" />未发布活动</label></td>
				</tr>
				<tr>
					<td align="right">活动承办方：</td>
					<td id="hoster_list"><select name="hoster" slected="1">
<option value="1">青工部</option>
</select>

				</tr>
				<tr style="display:none;" id="hname" >
					<td align="right">承办方名称：</td>
					<td><input type="text" name="hname" /></td>
				</tr>
				<tr class="inlist_title">
					<td align="right">活动标题：</td>
					<td id="atitle_list" ><select name="aid">
<option value="">2</option>
</select>
</td>
				</tr>
				<tr class="other_title" style="display:none;" >
					<td align="right">活动标题：</td>
					<td><input type="text" name="title" size="20" maxlength="30" /></td>
				</tr>
				<tr class="other_title" style="display:none;" >
					<td align="right">活动类型：</td>
					<td><select name="type">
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
</td>
				</tr>
				<tr>
					<td align="right">活动时长：</td>
					<td><input type="text" name="time_last" size="5" maxlength="6" onkeyup="value=value.replace(/[^\d]/g,'');" />小时</td>
				</tr>
				<tr>
					<td  align="right" ><input type="submit" class="btn" value="提交" /></td>
					<td></td>
				</tr>
			</table></form>
		</div>
	</div>
	<script type="text/javascript">
		$('#inlist').click(function(){
			if( !$(this).attr('checked')){
				return false;
			}
			$('.other_title').hide();
			$('.inlist_title').show();
			var dom_str = $('#hoster_list select').children().last();
			if(dom_str.text() == '其他主办方')
				dom_str.remove();
		});
		$('#other').click(function(){
			if( !$(this).attr('checked')){
				return false;
			}
			$('.inlist_title').hide();
			$('.other_title').show();
			$('#hoster_list select').append('<option value="-1">其他主办方</option>');
		});
		$('#hoster_list select').change(function(){
			if( -1 == parseInt( $(this).val()))
				$('#hname').show();
			else
				$('#hname').hide();
		});
		$('#hoster_list select').change(function(){
			var thisDOM = $(this);
			var h_id = thisDOM.children(':selected').val();
			h_id = parseInt( h_id);

			var url = './index.php?a=activities&m=3';
			var data = { ajax:1,h_id:h_id };
			var listDOM = $('#atitle_list select');
			$.get(url,data,function( act_data){
				if( '2' == act_data){
					alert( '没有选择有效的主办方。请尝试刷新或者更换浏览器。');
					return false;
				}

				listDOM.empty();
				for( i in act_data)
				{
					cont = '<option value='+ i +'>'+act_data[i]+'</option>'
					listDOM.append( cont);
				}
				return true;
			},'json');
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