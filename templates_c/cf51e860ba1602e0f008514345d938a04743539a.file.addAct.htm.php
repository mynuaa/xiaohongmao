<?php /* Smarty version Smarty 3.1.4, created on 2015-01-18 12:13:23
         compiled from "./templates/admin/addAct.htm" */ ?>
<?php /*%%SmartyHeaderCode:14055835734fcf6c931f5ad6-32547850%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cf51e860ba1602e0f008514345d938a04743539a' => 
    array (
      0 => './templates/admin/addAct.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14055835734fcf6c931f5ad6-32547850',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf6c9338de3',
  'variables' => 
  array (
    'info_msg' => 0,
    'HOSTER_LI' => 0,
    'INTENTION_NAMES' => 0,
    'ACTIVITE_GROUP' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf6c9338de3')) {function content_4fcf6c9338de3($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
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
#add_act{
width: 800px;
margin-left:12px;
}
#add_act div{
float:none;
font-size:14px;
}
.act-form p{
margin:10px auto;
}
.act-form{
margin-left:10px;
}
#ct{ width:810px;float:left;margin-top:10px; }
</style>
<script type="text/javascript" src="./static/js/My97DatePicker/WdatePicker.js" ></script>
<script type="text/javascript" src="./static/kindeditor/kindeditor-min.js"></script>
<script type="text/javascript" src="./static/kindeditor/lang/zh_CN.js"></script>
<script type="text/javascript" >
	var hasInput = false;
	$(function() {
		var editor = KindEditor.create('textarea[name="content"]',{
					width : '700px',
					height : '100px',
					items:EDITOR_ITEMS,
					afterFocus : function(){ if(!hasInput) editor.text('');hasInput=true; }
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
		<div id="add_act">
			<p style="background:#cbf3fb;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">添加活动</p>
			<form action="" method="POST">
			<div class="act-form" >
				<p>
					<span width="85" >活动承办方：</span>
					<span width="620" ><?php echo smarty_function_html_options(array('name'=>'hoster','options'=>$_smarty_tpl->tpl_vars['HOSTER_LI']->value),$_smarty_tpl);?>
</span>
					<span>活动类型：</span>
					<span><?php echo smarty_function_html_options(array('name'=>"type",'options'=>$_smarty_tpl->tpl_vars['INTENTION_NAMES']->value),$_smarty_tpl);?>
</span>
					<span>活动分组：</span>
					<span><?php echo smarty_function_html_options(array('name'=>"group",'id'=>"groupselect",'options'=>$_smarty_tpl->tpl_vars['ACTIVITE_GROUP']->value),$_smarty_tpl);?>
</span>
					<span><input type="text" id="newgroupinput" name="n_group_name" /></span>
				</p>
				<p>
					<span>活动标题：</span>
					<span><input type="text" name="title" size="25" maxlength="30" /></span>
					<span>活动地点：</span>
					<span><input type="text" name="place" size="25" maxlength="30" /></span>
					<span>活动时长：</span>
					<span><input type="text" name="time_last" size="3" maxlength="6" onkeyup="value=value.replace(/[^\d]/g,'');" /> 小时</span>
				</p>
				<p>
					<span>活动开始时间：</span>
					<span><input type="text" name="time_beg" size="10" onfocus="WdatePicker();" /></span>

					<span>活动结束时间：</span>
					<span><input type="text" name="time_end" size="10" onfocus="WdatePicker();" /></span>
					<span>活动报名截止时间：</span>
					<span><input type="text" name="apply_end" size="10" onfocus="WdatePicker();" /></span>
				</p>
				<p >
					<span>活动简介：</span>
					<div style="margin-top:15px;" >
						<textarea type="text" name="content"  style="width:700px;height:100px;"  /><span style="white-space:nowrap;font-size:16px;font-family:'Microsoft YaHei';"><strong>[请详细说明服务对象、内容、形式，活动负责人联系方式及其它注意事项。]</strong></span></textarea>
					</div>
				</p>
				<p style="margin-left:280px;">
					<span><input type="submit" value="提交" class="btn" /></span>
					<span><input type="reset"  value="重置" class="btn" /></span>
				</p>
			</p>
			</form>
		</div>
	</div>
	<script type="text/javascript">
		$('#groupselect').change(function(){
			if( $(this).val() == 'newgroup')
				$('#newgroupinput').show();
			else
				$('#newgroupinput').hide();
		});
	</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>