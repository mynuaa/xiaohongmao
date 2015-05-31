<?php /* Smarty version Smarty 3.1.4, created on 2015-01-19 04:34:38
         compiled from "./templates/admin/userinfo.htm" */ ?>
<?php /*%%SmartyHeaderCode:13349137924fcf7907ace7b5-27114050%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '00c64974c34bb2d6a657831429a93b0884ad9b34' => 
    array (
      0 => './templates/admin/userinfo.htm',
      1 => 1421463175,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13349137924fcf7907ace7b5-27114050',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf7907d64ee',
  'variables' => 
  array (
    '_user' => 0,
    'ap_list' => 0,
    'k' => 0,
    'act' => 0,
    'INTENTION_NAMES' => 0,
    'HOSTER' => 0,
    'STATUS' => 0,
    'SEX' => 0,
    'NATION_NAMES' => 0,
    'COLLEGE_NAMES' => 0,
    'intention_selected' => 0,
    'intention_option' => 0,
    'free_time_selected' => 0,
    'free_time_option' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf7907d64ee')) {function content_4fcf7907d64ee($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_checkboxes')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_checkboxes.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">

#lm{
display:inline-block;
*display:inline;*zoom:1;
}
.delete-user{ background:none;color:red;font-size:16px; }
#rm td{ height:30px;text-align:center;padding:0 10px;border:1px solid white; }
#rm{ float:left;width:800px;margin-left:20px;margin-bottom:20px; }
.noshow{ display:none; }
</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="rm">
      <table width="790" border="0" cellpadding="2" cellspacing="0" bgcolor="white">
        <tbody>
		<tr bgcolor="#CBF3FB">
          <td colspan="5" style="font-size:16px;font-weight:bold;color:red;height:40px;" ><strong>
			<a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['_user']->value['uid'];?>
&reconize=1">查看认证信息</a></strong>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['_user']->value['uid'];?>
&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a>
			</td>
        </tr>
		<tr>
		
			<ul class="act_li" id='act_li'>
				<p><span class="cont-title" >近期申请过的活动</span></p>
				<?php  $_smarty_tpl->tpl_vars['act'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['act']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['ap_list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['act']->key => $_smarty_tpl->tpl_vars['act']->value){
$_smarty_tpl->tpl_vars['act']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['act']->key;
?>
				<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value+1)){?>class="unusual"<?php }?> >
					<span class="id noshow"><?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
</span>
					<span class="type">[<?php echo $_smarty_tpl->tpl_vars['INTENTION_NAMES']->value[$_smarty_tpl->tpl_vars['act']->value['type']];?>
]</span>
					<span class="title"><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
" target="_blank" title="<?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
" ><?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
</a></span>
					<span class="hoster"><?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
</span><span class="lasts"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_last'];?>
 小时</span>
					<span class="ap_id" style="display:none;"><?php echo $_smarty_tpl->tpl_vars['act']->value['apply_id'];?>
</span>
					<span class="status status<?php echo $_smarty_tpl->tpl_vars['act']->value['status'];?>
" >
					<?php if ($_smarty_tpl->tpl_vars['act']->value['status']==5){?>
						<a href="javascript:;" class="forbiden_msg" title="点击查看审核原因" >未通过</a>
					<?php }else{ ?>
						<?php echo $_smarty_tpl->tpl_vars['STATUS']->value[$_smarty_tpl->tpl_vars['act']->value['status']];?>

					<?php }?>
					</span>
					<span class="day"><?php echo $_smarty_tpl->tpl_vars['act']->value['time'];?>
</span>
				</li>
				<?php }
if (!$_smarty_tpl->tpl_vars['act']->_loop) {
?>
					<div style="float:none;margin:20px;font-size:20px;">暂时没有申请！</div>
				<?php } ?>
			</ul>
		</tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="3" width="120" bgcolor="#e7f2fd">注册信息</td>
          <td bgcolor="#e7f2fd" width="120" class="required" >学&nbsp;&nbsp;&nbsp;&nbsp;号*</td>
          <td style="text-align:left;"  width="220" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['stu_num'];?>
</td>
          <td bgcolor="#e7f2fd" width="120" class="required">姓&nbsp;&nbsp;&nbsp;&nbsp;名*</td> 
          <td style="text-align:left;" width="320" ><?php echo $_smarty_tpl->tpl_vars['_user']->value['name'];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">用户等级</td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['act_time'];?>
</td>
          <td bgcolor="#e7f2fd" class="required">性&nbsp;&nbsp;&nbsp;&nbsp;别*</td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['SEX']->value[$_smarty_tpl->tpl_vars['_user']->value['sex']];?>
</label></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd" class="required">出生日期*</td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['birthday'];?>
</td>
		  <td bgcolor="#e7f2fd" ></td>
          <td style="text-align:left;"></td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="3" bgcolor="#e7f2fd">个人基本信息</td>
          <td bgcolor="#e7f2fd" class="required">联系电话*</td>
		  <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['phone_num'];?>
</td>
          <td bgcolor="#e7f2fd" class="required">民&nbsp;&nbsp;&nbsp;&nbsp;族*</td>
          <td style="text-align:left;">
				<?php echo $_smarty_tpl->tpl_vars['NATION_NAMES']->value[$_smarty_tpl->tpl_vars['_user']->value['nation']];?>

			</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">身&nbsp;&nbsp;&nbsp;&nbsp;高&nbsp;</td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['height'];?>
&nbsp;cm</td>
          <td bgcolor="#e7f2fd" class="required">年&nbsp;&nbsp;&nbsp;&nbsp;级*</td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['grade'];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">专&nbsp;&nbsp;&nbsp;&nbsp;业&nbsp;</td>
          <td style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['major'];?>
</td>
          <td bgcolor="#e7f2fd" class="required" >学&nbsp&nbsp&nbsp&nbsp院*&nbsp</td>
          <td style="text-align:left;">
				<?php echo $_smarty_tpl->tpl_vars['COLLEGE_NAMES']->value[$_smarty_tpl->tpl_vars['_user']->value['college']];?>

		  </td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td rowspan="4" bgcolor="#e7f2fd">志愿服务信息</td>
          <td bgcolor="#e7f2fd" class="required">志愿服务意向*</td>
          <td style="text-align:left;" valign="top">
		  <?php echo smarty_function_html_checkboxes(array('name'=>'intention','selected'=>$_smarty_tpl->tpl_vars['intention_selected']->value,'options'=>$_smarty_tpl->tpl_vars['intention_option']->value,'separator'=>"<br />"),$_smarty_tpl);?>

		   <label><input type="checkbox" name="intention[]" value="17" <?php if (in_array(17,$_smarty_tpl->tpl_vars['free_time_selected']->value)){?> checked <?php }?>  onclick="document.getElementById('intention_more').readOnly=!this.checked;" >其它</label><br>
		   <?php if (in_array(17,$_smarty_tpl->tpl_vars['free_time_selected']->value)){?> <?php echo $_smarty_tpl->tpl_vars['_user']->value['intention_more'];?>
 <?php }?>
          </td>
          <td bgcolor="#e7f2fd" class="required" >服务时间*</td>
          <td style="text-align:left;" valign="top">
            <table>
              <tbody><tr>
                <td valign="top">
				<?php echo smarty_function_html_checkboxes(array('name'=>'free_time','selected'=>$_smarty_tpl->tpl_vars['free_time_selected']->value,'options'=>$_smarty_tpl->tpl_vars['free_time_option']->value,'separator'=>"<br />"),$_smarty_tpl);?>

				<label><input type="checkbox" name="free_time[]" <?php if (in_array(22,$_smarty_tpl->tpl_vars['free_time_selected']->value)){?> checked <?php }?> value="22" >其它</label></td>
              </tr>
            </tbody></table>
			<?php if (in_array(22,$_smarty_tpl->tpl_vars['free_time_selected']->value)){?>
			<?php echo $_smarty_tpl->tpl_vars['_user']->value['free_time_more'];?>

			<?php }?>
          </td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="ddd#e7f2fd" class="required">爱好、特长*</td>
          <td colspan="3" style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['hobby'];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">主要志愿服务<br>经历</td>
          <td colspan="3" style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['experience'];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td bgcolor="#e7f2fd">受表彰情况</td>
          <td colspan="3" style="text-align:left;"><?php echo $_smarty_tpl->tpl_vars['_user']->value['award'];?>
</td>
        </tr>
        <tr bgcolor="#EDEFFE">
          <td width="120" bgcolor="#e7f2fd">其它信息</td>
          <td bgcolor="#e7f2fd">宿&nbsp&nbsp&nbsp&nbsp舍</td>
          <td style="text-align:left;" colspan="3"><?php echo $_smarty_tpl->tpl_vars['_user']->value['address'];?>
</td>
        </tr>
       </tbody></table>
</div>

<script type="text/javascript" >
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>