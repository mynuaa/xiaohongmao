<?php /* Smarty version Smarty 3.1.4, created on 2012-06-05 21:01:54
         compiled from "./templates/adetail.htm" */ ?>
<?php /*%%SmartyHeaderCode:186432044fce0342543de9-85277032%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f7a2953280d8517c602a1e0391eebb487f658968' => 
    array (
      0 => './templates/adetail.htm',
      1 => 1338794230,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '186432044fce0342543de9-85277032',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'info_msg' => 0,
    'act' => 0,
    'HOSTER' => 0,
    'INTENTION_NAMES' => 0,
    'modify' => 0,
    'apply' => 0,
    'v' => 0,
    'STATUS_DE' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce034275cbe',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce034275cbe')) {function content_4fce034275cbe($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<div id="main">
<style type="text/css">
#info_msg{
width: 100%;
text-align: center;
color:red;
font-size:28px;
line-height:30px;
margin:15px auto;
}
#ct{
float:left;
width:800px;
margin-left:10px;
}
.title{
font-size:18px;
margin:10px auto 10px 12px;
}
.title-cont{
background:#CBF3FB;
font-size:1.2em;
font-weight:bold;
height:22px;
text-align:center;
margin-top:10px;
margin-bottom:10px;
padding:10px 0;
}
#add_act{
width: 100%;
}
.apply_user{
float:left;text-align:center;margin:3px 8px;width:100px;
}
.apply_list_l{ width:100%;padding:10px 0;margin:0;clear:both; }
.ap-list{ width:755px;border:3px solid #ceffbb;min-height:30px;margin-top:20px;padding:5px 10px; }
.ap-list-title{ 
background:#ceffbb;height:30px;line-height:30px;text-indent:20px;font-weight:bold; }
.ap-list-box{ width:100%; }
.ap-list-tag{ float:left;width:100px;height:100%;line-height:30px; }
.ap-list-cont{ float:left;width:650px; }
</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<div id="ct">
		<?php if ($_smarty_tpl->tpl_vars['info_msg']->value){?>
		<div id="info_msg"><?php echo $_smarty_tpl->tpl_vars['info_msg']->value;?>
</div>
		<?php }?>
<?php if (!empty($_smarty_tpl->tpl_vars['act']->value)){?>
<div >
		<div class="title-cont" >
			<span class="title"><?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
</span>
		</div>
	<div style="text-align:center;margin:10px auto;" >
		<span  width="600" style="font-size:14px;" ><a href="./index.php?a=activities&h_id=<?php echo $_smarty_tpl->tpl_vars['act']->value['hoster'];?>
" class=""><?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
</a>
		<span class="little-label" >[<?php echo $_smarty_tpl->tpl_vars['INTENTION_NAMES']->value[$_smarty_tpl->tpl_vars['act']->value['type']];?>
]</span>
		&nbsp;&nbsp; 时长：<span class="red"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_last'];?>
</span>小时 &nbsp;&nbsp;&nbsp;日期：<?php echo $_smarty_tpl->tpl_vars['act']->value['time_beg'];?>
 - <?php echo $_smarty_tpl->tpl_vars['act']->value['time_end'];?>
</span>
	</div>
	<div style="width:810px;text-align:center;">
			<span style="font-size:14px;color:gray;" >【上次修改: <span style="color:gray;"><?php echo $_smarty_tpl->tpl_vars['act']->value['update'];?>
</span>】</span>
		<?php if ($_smarty_tpl->tpl_vars['modify']->value){?>
			<span>
				<a href="./index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
&edit=1" class="red" >修改</a>
			</span>
		<?php }?>
	</div>
	<div>
		<p style="background:#ceffbb;height:30px;line-height:30px;text-indent:20px;font-weight:bold;" >活动地点：
		</p>
		<p style="text-indent:85px;height:30px;line-height:30px;" >
			<?php echo $_smarty_tpl->tpl_vars['act']->value['place'];?>

		</p>
	</div>
	<div style="margin-bottom:10px;">
		<p 
style="background:#ceffbb;height:30px;line-height:30px;text-indent:20px;font-weight:bold;"
		 >活动简介：</p>
		<div class="clear-after" style="width:755px;border:3px solid #ceffbb;min-height:200px;margin-top:20px;padding:15px 20px;" > <?php echo $_smarty_tpl->tpl_vars['act']->value['content'];?>
 
		</div>
	</div>
	<?php if ($_smarty_tpl->tpl_vars['modify']->value){?>
	<div 
	="apply_list_l clear-after">
		<p class="ap-list-title" >申请列表：</p>
		 <?php if (count($_smarty_tpl->tpl_vars['apply']->value)>0){?>
		<div class="ap-list clear-after" >
			<div class="ap-list-box clear-after">
				<div class="ap-list-tag">
					已通过 [<?php echo count($_smarty_tpl->tpl_vars['apply']->value['pass']);?>
 人]:
				</div>
				<ul class="ap-list-cont ">
					<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['apply']->value['pass']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
?>
					<li class="apply_user status<?php echo $_smarty_tpl->tpl_vars['v']->value['status'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
-[<?php echo $_smarty_tpl->tpl_vars['STATUS_DE']->value[$_smarty_tpl->tpl_vars['v']->value['status']];?>
]" >
						<span class="apply_id" style="display:none;" ><?php echo $_smarty_tpl->tpl_vars['v']->value['apply_id'];?>
</span>
						<span style="display:none;" ><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</span>
						<span><a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</a>
							<a href="javascript:;" class="cancel red" >X</a>
						</span>
					</li>
					<?php } ?>
				</ul>
			</div>
			<div class="ap-list-box clear-after">
				<div class="ap-list-tag">
					已拒绝 [<?php echo count($_smarty_tpl->tpl_vars['apply']->value['reject']);?>
 人]:
				</div>
				<ul class="ap-list-cont">
					<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['apply']->value['reject']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
?>
					<li class="apply_user status<?php echo $_smarty_tpl->tpl_vars['v']->value['status'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
-[<?php echo $_smarty_tpl->tpl_vars['STATUS_DE']->value[$_smarty_tpl->tpl_vars['v']->value['status']];?>
]" >
						<span class="apply_id" style="display:none;" ><?php echo $_smarty_tpl->tpl_vars['v']->value['apply_id'];?>
</span>
						<span style="display:none;" ><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</span>
						<span><a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</a>
							<a href="javascript:;" class="cancel red" >X</a>
						</span>
					</li>
					<?php } ?>
				</ul>
			</div>
			<div class="ap-list-box clear-after">			
				<div class="ap-list-tag">
					未处理 [<?php echo count($_smarty_tpl->tpl_vars['apply']->value['none']);?>
 人]:
				</div>
				<ul class="ap-list-cont">
					<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['apply']->value['none']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
?>
					<li class="apply_user status<?php echo $_smarty_tpl->tpl_vars['v']->value['status'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
-[<?php echo $_smarty_tpl->tpl_vars['STATUS_DE']->value[$_smarty_tpl->tpl_vars['v']->value['status']];?>
]" >
						<span class="apply_id" style="display:none;" ><?php echo $_smarty_tpl->tpl_vars['v']->value['apply_id'];?>
</span>
						<span style="display:none;" ><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</span>
						<span><a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</a></span>
					</li>
					<?php } ?>
				</ul>
			</div>
			<script type="text/javascript">
				$('.cancel').click(function(){
					if(!confirm('操作不可恢复，确认取消此条申请？'))
						return false;
					var thisDOM = $(this);
					var apply_id_str = thisDOM.parent().prevAll('.apply_id').text();
					var apply_id_int = parseInt(apply_id_str);
					if(isNaN(apply_id_int))
					{
						alert('申请记录ID获取失败。');
						return false;
					}
					var url = "./index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
&ajax=1" ;
					var data = { ap_id:apply_id_int };
					$.get(url,data,function(r){
						if('1'==r)
						{
							thisDOM.parent().parent().remove();
						}
						else
						{
							alert(r);
						}
					},'text');
				});
			</script>
		</div>
		<?php }?>
	</div>
	<?php }else{ ?>
		<div style="width:100%;margin:10px auto 20px auto;height:40px;">
			<a  style="margin:0 auto;font-size:16px;background:#CBF3FB;line-height:22px;margin-left:340px;padding:5px;" onclick="if(confirm('确认申请活动？')){ }else{ return false; }"		href="./index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
&apply=1" class="method" >
				申请参与
			</a>
		</div>
	<?php }?>
<?php }?>
</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>