<?php /* Smarty version Smarty 3.1.4, created on 2015-01-20 12:56:23
         compiled from "./templates/selfinfo.htm" */ ?>
<?php /*%%SmartyHeaderCode:6522067914fce4703180b87-72442483%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0a20f2f5c95e4b9949610108e7e4be85824232b8' => 
    array (
      0 => './templates/selfinfo.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '6522067914fce4703180b87-72442483',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce47033edd7',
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
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce47033edd7')) {function content_4fce47033edd7($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
if (!is_callable('smarty_function_html_checkboxes')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_checkboxes.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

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
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="rm">
	  <form name="regist_form" method="POST" action="?a=selfinfo&m=3" onsubmit="check();" >
      <table width="840" border="0" cellpadding="2" cellspacing="1" bgcolor="white">
        <tbody>
		<tr bgcolor="#CBF3FB" width="100%">
          <td colspan="5" style="font-weight:bold;height:40px;">用户组：<?php echo $_smarty_tpl->tpl_vars['ADMIN_NAMES']->value[$_smarty_tpl->tpl_vars['_user']->value['adminid']];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="3"  width="120"  bgcolor="#e7f2fd">注册信息</td>
          <td bgcolor="#e7f2fd" width="120" class="required" >学&nbsp;&nbsp;&nbsp;&nbsp;号<span style="color:red;">*</span></td>
          <td style="text-align:left;" width="210" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['stu_num'];?>
</td>
          <td bgcolor="#e7f2fd" width="120" class="required">姓&nbsp;&nbsp;&nbsp;&nbsp;名<span style="color:red;">*</span></td> 
          <td style="text-align:left;" width="210" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['name'];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE" height="20">
          <td bgcolor="#e7f2fd" >用户等级</td>
          <td style="text-align:left;" id="star_bar_area" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['act_time'];?>
</td>
          <td bgcolor="#e7f2fd" >用户积分</td>
          <td style="text-align:left;" align="center" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['act_time'];?>
 小时</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">性&nbsp;&nbsp;&nbsp;&nbsp;别<span style="color:red;">*</span></td>
          <td style="text-align:left;">&nbsp;&nbsp;<?php if ($_smarty_tpl->tpl_vars['_user']->value['sex']==1){?>男<?php }else{ ?>女<?php }?></td>
          <td bgcolor="#e7f2fd" class="required">出生日期<span style="color:red;">*</span></td>
          <td style="text-align:left;"><input name="birthday" type="text" size="10" value="<?php echo $_smarty_tpl->tpl_vars['_user']->value['birthday'];?>
" onfocus="WdatePicker();" /></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="3" bgcolor="#e7f2fd">个人基本信息</td>
          <td bgcolor="#e7f2fd" class="required">联系电话<span style="color:red;">*</span></td>
		  <td style="text-align:left;"><input name="phone_num" value="<?php echo $_smarty_tpl->tpl_vars['_user']->value['phone_num'];?>
" maxlength="24" size="20" type="text" /></td>
          <td bgcolor="#e7f2fd" class="required">民&nbsp;&nbsp;&nbsp;&nbsp;族<span style="color:red;">*</span></td>
          <td style="text-align:left;">
				<select name="nation" selected="0004">
					<?php echo smarty_function_html_options(array('options'=>$_smarty_tpl->tpl_vars['nation_option']->value,'selected'=>$_smarty_tpl->tpl_vars['_user']->value['nation']),$_smarty_tpl);?>

				</select>
			</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">年&nbsp;&nbsp;&nbsp;&nbsp;级<span style="color:red;">*</span></td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['grade'];?>
</td>
          <td bgcolor="#e7f2fd">身&nbsp;&nbsp;&nbsp;&nbsp;高&nbsp;</td>
          <td style="text-align:left;"><input name="height" value="<?php echo $_smarty_tpl->tpl_vars['_user']->value['height'];?>
" maxlength="3" size="5"onkeyup="value=value.replace(/[^\d]/g,'')" type="text">&nbsp;cm</td></tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required" >学&nbsp&nbsp&nbsp&nbsp院<span style="color:red;">*</span>&nbsp</td>
          <td style="text-align:left;">
			<select class="college" name="college">
				<?php echo smarty_function_html_options(array('options'=>$_smarty_tpl->tpl_vars['college_option']->value,'selected'=>$_smarty_tpl->tpl_vars['college_selected']->value),$_smarty_tpl);?>

			</select>
		  </td>
		  <td bgcolor="#e7f2fd">专&nbsp;&nbsp;&nbsp;&nbsp;业&nbsp;</td>
          <td style="text-align:left;"><input name="major" value="<?php echo $_smarty_tpl->tpl_vars['_user']->value['major'];?>
" maxlength="40" size="20" type="text"></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="4" bgcolor="#e7f2fd">志愿服务信息</td>
          <td bgcolor="#e7f2fd" class="required">志愿服务意向<span style="color:red;">*</span></td>
          <td style="text-align:left;" valign="top">
		  <?php echo smarty_function_html_checkboxes(array('name'=>'intention','checked'=>$_smarty_tpl->tpl_vars['intention_checked']->value,'options'=>$_smarty_tpl->tpl_vars['intention_option']->value,'separator'=>"<br />"),$_smarty_tpl);?>

		   <label><input type="checkbox" <?php if (in_array(17,$_smarty_tpl->tpl_vars['free_time_selected']->value)){?> checked <?php }?>  name="intention[]" value="17" onclick="document.getElementById('intention_more').readOnly=!this.checked;" >其它</label><br/>
		   <textarea id="intention_more" name="intention_more" cols="38" style="width:200px;height:50px;resize:none;margin:0 auto;" readOnly ><?php echo $_smarty_tpl->tpl_vars['_user']->value['intention_more'];?>
</textarea>
          </td>
          <td bgcolor="#e7f2fd" class="required" >服务时间<span style="color:red;">*</span></td>
          <td style="text-align:left;" valign="top">
				<?php echo smarty_function_html_checkboxes(array('name'=>'free_time','checked'=>$_smarty_tpl->tpl_vars['free_time_checked']->value,'options'=>$_smarty_tpl->tpl_vars['free_time_option']->value,'separator'=>"<br />"),$_smarty_tpl);?>

				<label><input type="checkbox"  <?php if (in_array(22,$_smarty_tpl->tpl_vars['free_time_selected']->value)){?> checked <?php }?>  name="free_time[]" value="22" onclick="document.getElementById('free_time_more').readOnly=!this.checked;" />其它</label><br/>
				<textarea name="free_time_more" id="free_time_more" style="width:200px;height:50px;resize:none;margin:0 auto;" cols="38" readOnly ><?php echo $_smarty_tpl->tpl_vars['_user']->value['free_time_more'];?>
</textarea>
          </td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">爱好、特长<span style="color:red;">*</span></td>
          <td colspan="3" style="text-align:left;"><textarea name="hobby" cols="90" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['hobby'];?>
</textarea></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">主要志愿服务<br>经历</td>
          <td colspan="3" style="text-align:left;"><textarea name="experience" cols="90" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['experience'];?>
</textarea></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">受表彰情况</td>
          <td colspan="3" style="text-align:left;"><textarea name="award" cols="90"><?php echo $_smarty_tpl->tpl_vars['_user']->value['award'];?>
</textarea></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">其它信息</td>
          <td bgcolor="#e7f2fd">宿&nbsp&nbsp&nbsp&nbsp舍</td>
          <td style="text-align:left;" colspan="3"><input name="address" value="<?php echo $_smarty_tpl->tpl_vars['_user']->value['address'];?>
" maxlength="128" size="100" type="text"></td>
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
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>