<?php /* Smarty version Smarty 3.1.4, created on 2015-03-04 08:19:20
         compiled from "./templates/admin/actedit.htm" */ ?>
<?php /*%%SmartyHeaderCode:397333114fd473bbad1876-43841661%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '841e5fa21eca05bbbf7776fffe993385aa1c6877' => 
    array (
      0 => './templates/admin/actedit.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '397333114fd473bbad1876-43841661',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fd473bbc7643',
  'variables' => 
  array (
    'info_msg' => 0,
    'act' => 0,
    'HOSTER' => 0,
    'INTENTION_NAMES' => 0,
    'ACTIVITE_GROUP' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fd473bbc7643')) {function content_4fd473bbc7643($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<style type="text/css">
#info_msg{
width: 100%;
text-align: center;
color:red;
font-size:28px;
line-height:30px;
margin:15px auto;
}

#ct div{
float:none;
}
</style>
<script type="text/javascript" src="./static/js/My97DatePicker/WdatePicker.js" ></script>
<script type="text/javascript" src="./static/kindeditor/kindeditor-min.js"></script>
<script type="text/javascript" src="./static/kindeditor/lang/zh_CN.js"></script>
<script type="text/javascript" >
	$(function() {
		var editor = KindEditor.create('textarea[name="content"]',{
					width : '600px',
					height: '100px',
					items:EDITOR_ITEMS
				});
	});
</script>
<div id="main">
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct">
		<?php if ($_smarty_tpl->tpl_vars['info_msg']->value){?>
		<div id="info_msg"><?php echo $_smarty_tpl->tpl_vars['info_msg']->value;?>
</div>
		<?php }?>
		<?php if (!empty($_smarty_tpl->tpl_vars['act']->value)){?>
<p>上次修改: <span style="color:#282828;"><?php echo $_smarty_tpl->tpl_vars['act']->value['update'];?>
</span></p>

<form action="" method="POST">
<table>	
	<tbody>
	<tr>
		<td width="120" >活动主办方：</td>
		<td width="600"><?php echo smarty_function_html_options(array('name'=>'hoster','selected'=>$_smarty_tpl->tpl_vars['act']->value['hoster'],'options'=>$_smarty_tpl->tpl_vars['HOSTER']->value),$_smarty_tpl);?>
</td>
	</tr>
	<tr>
		<td>活动标题：</td>
		<td><input type="text" name="title" value="<?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
" size="20" maxlength="30" /></td>
	</tr>
	<tr>
		<td>活动类型：</td>
		<td><?php echo smarty_function_html_options(array('name'=>"type",'selected'=>$_smarty_tpl->tpl_vars['act']->value['type'],'options'=>$_smarty_tpl->tpl_vars['INTENTION_NAMES']->value),$_smarty_tpl);?>
</td>
	</tr>
	<tr>
		<td>活动分组：</td>
		<td><?php echo smarty_function_html_options(array('name'=>"group",'id'=>"groupselect",'selected'=>$_smarty_tpl->tpl_vars['act']->value['act_group_id'],'options'=>$_smarty_tpl->tpl_vars['ACTIVITE_GROUP']->value),$_smarty_tpl);?>

		    <input type="text" id="newgroupinput" name="n_group_name" style="display:none" />
		</td>
	</tr>
	<tr>
		<td>活动地点：</td>
		<td><input type="text" name="place"  value="<?php echo $_smarty_tpl->tpl_vars['act']->value['place'];?>
" size="25" maxlength="30" /></td>
	</tr>
	<tr>
		<td>活动开始时间：</td>
		<td><input type="text" name="time_beg" size="10"  onfocus="WdatePicker();"   value="<?php echo $_smarty_tpl->tpl_vars['act']->value['time_beg'];?>
" /></td>
	</tr>
	<tr>
		<td>活动结束时间：</td>
		<td><input type="text" name="time_end" size="10"  onfocus="WdatePicker();"   value="<?php echo $_smarty_tpl->tpl_vars['act']->value['time_end'];?>
" /></td>
	</tr>
	<tr>
		<td>活动报名截止时间：</td>
		<td><input type="text" name="apply_end" size="10"  onfocus="WdatePicker();"   value="<?php echo $_smarty_tpl->tpl_vars['act']->value['time_apply_end_str'];?>
" /></td>
	</tr>
	<tr>
		<td>活动时长：</td>
		<td><input type="text" name="time_last" value="<?php echo $_smarty_tpl->tpl_vars['act']->value['time_last'];?>
" size="5" maxlength="6" onkeyup="value=value.replace(/[^\d]/g,'');" />小时</td>
	</tr>
	<tr>
		<td>活动简介：</td>
		<td><textarea type="text" name="content" style="width:600px;height:100px;" /><?php echo $_smarty_tpl->tpl_vars['act']->value['content'];?>
</textarea></td>
	</tr>
	<tr>
		<td colspan="2" ><input type="submit" class="btn" value="保存" /></td>
	</tr>
	</tbody>
</table></form>
	<script type="text/javascript">
		$('#groupselect').change(function(){
			if( $(this).val() == 'newgroup')
				$('#newgroupinput').show();
			else
				$('#newgroupinput').hide();
		});
	</script>
<?php }?>
</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>