<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 19:14:19
         compiled from "./templates/adetail.htm" */ ?>
<?php /*%%SmartyHeaderCode:16273311064fce29d54b8180-97850214%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f7a2953280d8517c602a1e0391eebb487f658968' => 
    array (
      0 => './templates/adetail.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16273311064fce29d54b8180-97850214',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce29d580bdf',
  'variables' => 
  array (
    'info_msg' => 0,
    'act' => 0,
    'HOSTER' => 0,
    'INTENTION_NAMES' => 0,
    'modify' => 0,
    'master' => 0,
    'apply' => 0,
    'v' => 0,
    'STATUS_DE' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce29d580bdf')) {function content_4fce29d580bdf($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">
#info_msg{
width: 100%;
text-align: center;
color:red;
font-size:20px;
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
.ap-list-box{ width:100%;overflow:auto; }
.ap-list-tag{ float:left;width:100px;height:100%;line-height:30px; }
.ap-list-cont{ float:left;width:620px;max-height:200px;_height:200px; }

</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct">
		<?php if ($_smarty_tpl->tpl_vars['info_msg']->value){?>
		<div id="info_msg"><?php echo $_smarty_tpl->tpl_vars['info_msg']->value;?>
</div>
		<?php }?>
<?php if (!empty($_smarty_tpl->tpl_vars['act']->value)){?>
<div style="margin-bottom:100px;">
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
		<?php if ($_smarty_tpl->tpl_vars['master']->value){?>
			<span>
				<a href="./index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
&delete=1" class="red" >删除</a>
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
	<div style="width:50%;float:left;margin:10px auto 20px 0;height:30px;">
		<p style="color:red;font-size:22px;font-weight:bold;line-height:30px;">报名截至日期：<?php echo $_smarty_tpl->tpl_vars['act']->value['time_apply_end_str'];?>
</p>
	</div>
	<?php if ($_smarty_tpl->tpl_vars['modify']->value){?>
	<div class="apply_list_l clear-after">
		<p class="ap-list-title" >申请列表：</p>
		 <?php if (count($_smarty_tpl->tpl_vars['apply']->value)>0){?>
		<div class="ap-list clear-after" >
			<div class="ap-list-box clear-after">
				<div class="ap-list-tag">
					<p>已通过 [<?php echo count($_smarty_tpl->tpl_vars['apply']->value['pass']);?>
 人]:</p>
					<p>
						<a href="javascript:;" onclick="showmsgsender(<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
);" class="method" >发消息</a>
						<a href="./index.php?a=export2excel&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
" target="_blank" class="method" >导 出</a>
					</p>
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
							<a title="取消" href="javascript:;" class="cancel red" >X</a>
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
							<a title="取消" href="javascript:;" class="cancel red" >X</a>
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
						<span>
							<a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</a>
							<a title="取消" href="javascript:;" class="cancel red" >X</a>
						</span>
					</li>
					<?php } ?>
				</ul>
			</div>
			<script type="text/javascript">			
				function showmsgsender(aid)
				{
					var top = $(window).scrollTop() + 80;
					var left = Math.abs($(window).width()/2-200);
					var is_exist = $('#msgsendform');
					if( undefined == is_exist[0])
					{
						var aid_int = parseInt(aid);
						if(isNaN(aid_int))
						{
							alert('活动选择出错！');
							return false;
						}
						var url = 'index.php?a=pm2usermod';
						var data = { ajax:1,aid:aid_int };
						$.get(url,data,function(res){
							$('body').append(res);
							$('#msgsendform').css('top',top).css('left',left).hide().fadeIn('fast');
						},'text');
					}
					else
					{
						$('#msgsendform').css('top',top).css('left',left).fadeIn('fast');
					}
				}
				function msg_send()
				{
					var touser = $('#msg_touser').val();
					var title = $('#msg_title').val();
					var content = $('#msg_cont').val();
					if( touser=="")
					{
						alert('没有接受用户。');
						return false;
					}
					else if(title=="")
					{
						alert('请输入标题。');
						return false;	
					}
					else if(content=="")
					{
						alert('请输入内容。');
						return false;
					}
					
					var url = 'index.php?a=pm2usermod';
					var data = { touser:touser,msgtitle:title,msgcont:content };
					$.post(url,data,function(res){
						if('1'==res)
						{
							alert('发送成功。');
							msg_formhide();
						}
						else
						{
							alert(res);
						}
					},'text');
				}
				function msg_formhide()
				{
					$('#msgsendform').fadeOut('fast');
				}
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
		<a  style="margin:10px;float:left;font-size:16px;background:#CBF3FB;line-height:22px;padding:5px;" onclick="if(confirm('确认申请活动？')){ }else{ return false; }"		href="./index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
&apply=1" class="method" >
			申请参与
		</a>
	<?php }?>
<?php }?>
</div>
</div>

<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>