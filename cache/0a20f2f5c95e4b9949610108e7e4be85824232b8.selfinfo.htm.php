<?php /*%%SmartyHeaderCode:4093793604fce04694a5976-02124615%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0a20f2f5c95e4b9949610108e7e4be85824232b8' => 
    array (
      0 => './templates/selfinfo.htm',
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
  'nocache_hash' => '4093793604fce04694a5976-02124615',
  'variables' => 
  array (
    '_user' => 0,
    'ADMIN_NAMES' => 0,
    'nation_option' => 0,
    'college_option' => 0,
    'college_selected' => 0,
    'intention_checked' => 0,
    'intention_option' => 0,
    'free_time_selected' => 0,
    'free_time_checked' => 0,
    'free_time_option' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce04696c118',
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce04696c118')) {function content_4fce04696c118($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>个人信息 - 志愿服务认证管理系统</title>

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
<style type="text/css">
.Wdate{
	border:#999 1px solid;
	height:20px;
	background:#fff url(datePicker.gif) no-repeat right;
}

.WdateFmtErr{
	font-weight:bold;
	color:red;
}
#lm{
display:inline-block;
*display:inline;*zoom:1;
}
#rm table{
margin:0 auto;
}
#rm td{ text-align:center;border:1px solid white; }
#rm { width:780px;float:left;margin-left:10px;padding-left:10px; }

</style>
<script type="text/javascript" src="./static/js/My97DatePicker/WdatePicker.js" ></script>
<div id="lm" class="clear-after">
	<ul class=".clear-after">
				<li><span class="over" ><a href="?a=selfinfo&m=1">查看信息</a></span></li>
				<li><span  ><a href="?a=selfinfo&m=2">修改密码</a></span></li>
			</ul>
</div>
<div id="rm">
	  <form name="regist_form" method="POST" action="?a=selfinfo&m=3" onsubmit="check();" >
      <table width="840" border="0" cellpadding="2" cellspacing="1" bgcolor="white">
        <tbody>
		<tr bgcolor="#CBF3FB" width="100%">
          <td colspan="5" style="font-weight:bold;height:40px;">用户组：普通用户</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="3"  width="120"  bgcolor="#e7f2fd">注册信息</td>
          <td bgcolor="#e7f2fd" width="120" class="required" >学&nbsp;&nbsp;&nbsp;&nbsp;号<span style="color:red;">*</span></td>
          <td style="text-align:left;" width="210" >011010912</td>
          <td bgcolor="#e7f2fd" width="120" class="required">姓&nbsp;&nbsp;&nbsp;&nbsp;名<span style="color:red;">*</span></td> 
          <td style="text-align:left;" width="210" >孙圣舒</td>
        </tr>
        <tr bgcolor="#EDEFFE" height="20">
          <td bgcolor="#e7f2fd" >用户等级</td>
          <td style="text-align:left;" id="star_bar_area" >0</td>
          <td bgcolor="#e7f2fd" >用户积分</td>
          <td style="text-align:left;" align="center" >0 小时</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">性&nbsp;&nbsp;&nbsp;&nbsp;别<span style="color:red;">*</span></td>
          <td style="text-align:left;">&nbsp;&nbsp;男</td>
          <td bgcolor="#e7f2fd" class="required">出生日期<span style="color:red;">*</span></td>
          <td style="text-align:left;"><input name="birthday" type="text" size="10" value="1993-07-22" onfocus="WdatePicker();" /></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="3" bgcolor="#e7f2fd">个人基本信息</td>
          <td bgcolor="#e7f2fd" class="required">联系电话<span style="color:red;">*</span></td>
		  <td style="text-align:left;"><input name="phone_num" value="15251763221" maxlength="24" size="20" type="text" /></td>
          <td bgcolor="#e7f2fd" class="required">民&nbsp;&nbsp;&nbsp;&nbsp;族<span style="color:red;">*</span></td>
          <td style="text-align:left;">
				<select name="nation" selected="0004">
					<option value="">请选择</option>
<option value="1" selected="selected">汉</option>
<option value="2">回</option>
<option value="3">壮</option>
<option value="4">满</option>
<option value="5">苗</option>
<option value="6">维吾尔</option>
<option value="7">其他</option>

				</select>
			</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">年&nbsp;&nbsp;&nbsp;&nbsp;级<span style="color:red;">*</span></td>
          <td style="text-align:left;">2010</td>
          <td bgcolor="#e7f2fd">身&nbsp;&nbsp;&nbsp;&nbsp;高&nbsp;</td>
          <td style="text-align:left;"><input name="height" value="175" maxlength="3" size="5"onkeyup="value=value.replace(/[^\d]/g,'')" type="text">&nbsp;cm</td></tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required" >学&nbsp&nbsp&nbsp&nbsp院<span style="color:red;">*</span>&nbsp</td>
          <td style="text-align:left;">
			<select class="college" name="college">
				<option value="">请选择</option>
<option value="0">NULL</option>
<option value="1" selected="selected">航空宇航学院</option>
<option value="2">能源与动力学院</option>
<option value="3">自动化学院</option>
<option value="4">电子信息工程学院</option>
<option value="5">机电学院</option>
<option value="6">材料科学与技术学院</option>
<option value="7">民航飞行学院</option>
<option value="8">理学院</option>
<option value="9">经济与管理学院</option>
<option value="10">人文与社会科学学院</option>
<option value="11">艺术学院</option>
<option value="12">外国语学院</option>
<option value="13">航天学院</option>
<option value="14">国际教育学院</option>
<option value="15">继续教育学院</option>
<option value="16">计算机科学与技术学院</option>

			</select>
		  </td>
		  <td bgcolor="#e7f2fd">专&nbsp;&nbsp;&nbsp;&nbsp;业&nbsp;</td>
          <td style="text-align:left;"><input name="major" value="飞行器设计与工程" maxlength="40" size="20" type="text"></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="4" bgcolor="#e7f2fd">志愿服务信息</td>
          <td bgcolor="#e7f2fd" class="required">志愿服务意向<span style="color:red;">*</span></td>
          <td style="text-align:left;" valign="top">
		  <label><input type="checkbox" name="intention[]" value="1" />帮残助弱</label><br />
<label><input type="checkbox" name="intention[]" value="2" />扶贫济困</label><br />
<label><input type="checkbox" name="intention[]" value="3" />支教助学</label><br />
<label><input type="checkbox" name="intention[]" value="4" />环境保护</label><br />
<label><input type="checkbox" name="intention[]" value="5" />应急救援</label><br />
<label><input type="checkbox" name="intention[]" value="6" />治安防范</label><br />
<label><input type="checkbox" name="intention[]" value="7" />法律援助</label><br />
<label><input type="checkbox" name="intention[]" value="8" />便民服务</label><br />
<label><input type="checkbox" name="intention[]" value="9" />交通协勤</label><br />
<label><input type="checkbox" name="intention[]" value="10" />医疗卫生</label><br />
<label><input type="checkbox" name="intention[]" value="11" />技能培训</label><br />
<label><input type="checkbox" name="intention[]" value="12" />科普宣教</label><br />
<label><input type="checkbox" name="intention[]" value="13" />心理咨询</label><br />
<label><input type="checkbox" name="intention[]" value="14" />文明礼仪宣传</label><br />
<label><input type="checkbox" name="intention[]" value="15" checked="checked" />大型社会活动</label><br />
<label><input type="checkbox" name="intention[]" value="16" />服务校园</label><br />
		   <label><input type="checkbox"   name="intention[]" value="17" onclick="document.getElementById('intention_more').readOnly=!this.checked;" >其它</label><br/>
		   <textarea id="intention_more" name="intention_more" cols="38" style="width:200px;height:50px;resize:none;margin:0 auto;" readOnly ></textarea>
          </td>
          <td bgcolor="#e7f2fd" class="required" >服务时间<span style="color:red;">*</span></td>
          <td style="text-align:left;" valign="top">
				<label><input type="checkbox" name="free_time[]" value="1" />周一上午</label><br />
<label><input type="checkbox" name="free_time[]" value="2" />周一下午</label><br />
<label><input type="checkbox" name="free_time[]" value="3" />周一晚上</label><br />
<label><input type="checkbox" name="free_time[]" value="4" />周二上午</label><br />
<label><input type="checkbox" name="free_time[]" value="5" />周二下午</label><br />
<label><input type="checkbox" name="free_time[]" value="6" />周二晚上</label><br />
<label><input type="checkbox" name="free_time[]" value="7" />周三上午</label><br />
<label><input type="checkbox" name="free_time[]" value="8" />周三下午</label><br />
<label><input type="checkbox" name="free_time[]" value="9" />周三晚上</label><br />
<label><input type="checkbox" name="free_time[]" value="10" />周四上午</label><br />
<label><input type="checkbox" name="free_time[]" value="11" />周四下午</label><br />
<label><input type="checkbox" name="free_time[]" value="12" />周四晚上</label><br />
<label><input type="checkbox" name="free_time[]" value="13" />周五上午</label><br />
<label><input type="checkbox" name="free_time[]" value="14" />周五下午</label><br />
<label><input type="checkbox" name="free_time[]" value="15" />周五晚上</label><br />
<label><input type="checkbox" name="free_time[]" value="16" checked="checked" />周六上午</label><br />
<label><input type="checkbox" name="free_time[]" value="17" />周六下午</label><br />
<label><input type="checkbox" name="free_time[]" value="18" />周六晚上</label><br />
<label><input type="checkbox" name="free_time[]" value="19" />周日上午</label><br />
<label><input type="checkbox" name="free_time[]" value="20" />周日下午</label><br />
<label><input type="checkbox" name="free_time[]" value="21" />周日晚上</label><br />
				<label><input type="checkbox"    name="free_time[]" value="22" onclick="document.getElementById('free_time_more').readOnly=!this.checked;" />其它</label><br/>
				<textarea name="free_time_more" id="free_time_more" style="width:200px;height:50px;resize:none;margin:0 auto;" cols="38" readOnly ></textarea>
          </td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">爱好、特长<span style="color:red;">*</span></td>
          <td colspan="3" style="text-align:left;"><textarea name="hobby" cols="90" >运动</textarea></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">主要志愿服务<br>经历</td>
          <td colspan="3" style="text-align:left;"><textarea name="experience" cols="90" ></textarea></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">受表彰情况</td>
          <td colspan="3" style="text-align:left;"><textarea name="award" cols="90"></textarea></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">其它信息</td>
          <td bgcolor="#e7f2fd">宿&nbsp&nbsp&nbsp&nbsp舍</td>
          <td style="text-align:left;" colspan="3"><input name="address" value="东区28栋30401" maxlength="128" size="100" type="text"></td>
        </tr>
              </tbody></table>
      <table width="98%" border="0" cellspacing="0" cellpadding="5">
        <tbody><tr>
          <td align="center">
		    <input type="submit" class="btn" value="保存" />
		  </td>
        </tr>
      </tbody></table>
	  </form>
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