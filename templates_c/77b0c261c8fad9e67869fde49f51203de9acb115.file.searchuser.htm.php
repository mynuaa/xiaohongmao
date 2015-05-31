<?php /* Smarty version Smarty 3.1.4, created on 2015-01-19 04:34:19
         compiled from "./templates/admin/searchuser.htm" */ ?>
<?php /*%%SmartyHeaderCode:11600607914fcf793a8102f9-91838101%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '77b0c261c8fad9e67869fde49f51203de9acb115' => 
    array (
      0 => './templates/admin/searchuser.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11600607914fcf793a8102f9-91838101',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf793a9c6c1',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'v' => 0,
    'COLLEGE_NAMES' => 0,
    'toNAME' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf793a9c6c1')) {function content_4fcf793a9c6c1($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_select_date')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_select_date.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">
	.user-list{ margin:10px 0 0 5px;font-size:13px; }
	#ct{ float:left;width:810px;padding-top:10px; }
	#ct td{ text-align:center;border:1px solid white; }
</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct" >
<?php if (!isset($_smarty_tpl->tpl_vars['list']->value)){?>
<table width="810" border="0" cellspacing="0" cellpadding="0" >
  <tbody><tr align="center" >
    <td width="99%" align="center" valign="top" >
	  <form name="regist_form" method="POST" action="" >
      <table width="99%" border="0" cellpadding="0" cellspacing="0" bgcolor="white">
        <tbody>
        <tr bgcolor="#EDEFFE" height="35" >
          <td rowspan="2" bgcolor="#e7f2fd">注册信息</td>
          <td bgcolor="#e7f2fd" class="required" >学&nbsp;&nbsp;&nbsp;&nbsp;号</td>
          <td style="text-align:left;;" ><input type="text" name="stu_num" style="height:24px;"  id="stu_num"  onkeyup="value=value.replace(/[^\w]/ig,'')"  maxlength="16" /><span id="stu_num_sta" style="color:red;" ></span></td>
          <td bgcolor="#e7f2fd" class="required">姓&nbsp;&nbsp;&nbsp;&nbsp;名</td> 
          <td style="text-align:left;height:30px;" ><input name="name" value=""  style="height:24px;" maxlength="32" type="text" /></td>
        </tr>
        <tr bgcolor="#EDEFFE" height="35" >
          <td bgcolor="#e7f2fd" class="required">性&nbsp;&nbsp;&nbsp;&nbsp;别</td>
          <td style="text-align:left;height:30px;" >&nbsp;&nbsp;<label><input type="radio" name="sex" value="1" />&nbsp;男&nbsp;</label>&nbsp;<label><input type="radio" name="sex" value="2" />&nbsp;女&nbsp;</label></td>
		  <td></td><td></td>
        </tr>
        <tr bgcolor="#EDEFFE" height="35" >
          <td rowspan="2" bgcolor="#e7f2fd">个人基本信息</td>
          <td bgcolor="#e7f2fd" class="required">民&nbsp;&nbsp;&nbsp;&nbsp;族</td>
          <td style="text-align:left;height:30px;" >
				<select  style="height:24px;" name="nation">
					<option value="">请选择</option>
					<option value="1">汉</option><option value="2">回</option>
					<option value="3">壮</option><option value="4">满</option>
					<option value="5">苗</option><option value="6">维吾尔</option>
					<option value="7">其它</option>
				</select>
			</td>
       
          <td bgcolor="#e7f2fd" class="required">年&nbsp;&nbsp;&nbsp;&nbsp;级</td>
          <td style="text-align:left" >
		<?php echo smarty_function_html_select_date(array('style'=>"height:24px;",'prefix'=>'in_','time'=>'-11','year_empty'=>"请选择",'start_year'=>'-10','display_months'=>false,'display_days'=>false),$_smarty_tpl);?>
</td>
		</tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">专&nbsp;&nbsp;&nbsp;&nbsp;业&nbsp;</td>
          <td style="text-align:left;height:30px;" ><input name="major" value=""  style="height:24px;" maxlength="40" size="20" type="text"></td>
          <td bgcolor="#e7f2fd" class="required" >学&nbsp&nbsp&nbsp&nbsp院&nbsp</td>
          <td style="text-align:left;height:30px;" >
			<select class="college"  style="height:24px;" name="college">
				<option value="" >请选择...</option>
				<option value="1">航空宇航学院</option>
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
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="4" bgcolor="#e7f2fd">志愿服务信息</td>
          <td bgcolor="#e7f2fd" class="required">志愿服务意向</td>
          <td style="text-align:left"  valign="top">
		   <span style="float:left;margin:10px 12px;">
           <label><input type="checkbox" name="intention[]" value="0001" >帮残助弱</label><br>
		   <label><input type="checkbox" name="intention[]" value="0002" >扶贫济困</label><br>
		   <label><input type="checkbox" name="intention[]" value="0003" >支教助学</label><br>
		   <label><input type="checkbox" name="intention[]" value="0004" >环境保护</label><br>
		   <label><input type="checkbox" name="intention[]" value="0005" >应急救援</label><br>
		   <label><input type="checkbox" name="intention[]" value="0006" >治安防范</label><br>
		   <label><input type="checkbox" name="intention[]" value="0007" >法律援助</label><br>
		   <label><input type="checkbox" name="intention[]" value="0008" >便民服务</label><br>
		   <label><input type="checkbox" name="intention[]" value="0009" >交通协勤</label><br>
		   </span>
		  <span style="float:left;margin:10px 12px;">
		   <label><input type="checkbox" name="intention[]" value="0010" >医疗卫生</label><br>
		   <label><input type="checkbox" name="intention[]" value="0011" >技能培训</label><br>
		   <label><input type="checkbox" name="intention[]" value="0012" >科普宣教</label><br>
		   <label><input type="checkbox" name="intention[]" value="0013" >心理咨询</label><br>
		   <label><input type="checkbox" name="intention[]" value="0014" >文明礼仪宣传</label><br>
		   <label><input type="checkbox" name="intention[]" value="0015" >大型社会活动</label><br>
		   <label><input type="checkbox" name="intention[]" value="0016" onclick="document.getElementById('intention_more').readOnly=!this.checked;" >其它</label>
		   </span>
          </td>
          <td bgcolor="#e7f2fd" class="required" >服务时间</td>
          <td style="text-align:left;"  valign="top">
            <table style="margin:5px 0 0 20px;" >
              <tbody><tr>
                <td valign="top" >
				<b>
					周一<br/>
					周二<br/>
					周三<br/>
					周四<br/>
					周五<br/>
					周六<br/>
					周日<br/>
				</b>
                </td>
                <td valign="top">
				<label><input type="checkbox" name="free_time[]" value="0001" >周一上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0002" >周一下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0003" >周一晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0004" >周二上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0005" >周二下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0006" >周二晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0007" >周三上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0008" >周三下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0009" >周三晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0010" >周四上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0011" >周四下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0012" >周四晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0013" >周五上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0014" >周五下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0015" >周五晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0016" >周六上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0017" >周六下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0018" >周六晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0019" >周日上午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0020" >周日下午</label>&nbsp;
				<label><input type="checkbox" name="free_time[]" value="0021" >周日晚上</label><br>
				<label><input type="checkbox" name="free_time[]" value="0022" onclick="document.getElementById('free_time_more').readOnly=!this.checked;" >其它</label>
				
				</td>
              </tr>
            </tbody>
		</table>
          </td>
        </tr>
      </tbody></table>
	  <p style="margin:10px 0 10px -50px;text-align:center;" >
		  <input type="submit" value="确定" class="" />
		    <input type="reset"  class="" />
	  </p>
	  </form>
    </td>
  </tr>
</tbody></table>
</div>
<?php }elseif('list'){?>
<div style="margin:0 auto;width:800px;">
	<p class="cont-title" >搜索到的结果 <sub><a href="#" onclick="location.reload();" >返回重新检索</a></sub></p>
	<table class="user-list" rules=rows width="95%" align="center" >
		<tbody>
			<tr height="35" ><td width="80">用户ID</td><td width="140">学号</td><td width="120">用户姓名</td><td width="80" >积分</td><td width="200" >学 院</td><td width="75">用户组</td><td width="80px" >操作</td></tr>
			<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['v']->key;
?>
			<tr height="30" <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual"<?php }?>  ><td class="uid" width="80"><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</td><td width="140"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td><td width="80" ><?php echo $_smarty_tpl->tpl_vars['v']->value['act_time'];?>
</td><td width="130" ><?php echo $_smarty_tpl->tpl_vars['COLLEGE_NAMES']->value[$_smarty_tpl->tpl_vars['v']->value['college']];?>
</td><td width="75"><?php echo $_smarty_tpl->tpl_vars['toNAME']->value[$_smarty_tpl->tpl_vars['v']->value['adminid']];?>
</td><td><a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
			<?php }
if (!$_smarty_tpl->tpl_vars['v']->_loop) {
?>
			<p class="mention">
				没有相应的结果。
			<p>
			<?php } ?>
		</tbody>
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
<?php }?>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>