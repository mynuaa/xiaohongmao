<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 20:41:16
         compiled from "./templates/aplist.htm" */ ?>
<?php /*%%SmartyHeaderCode:189827164fce175aaddd95-15460730%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2ff34cdf1a6399b71c09165eff19c62703015105' => 
    array (
      0 => './templates/aplist.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '189827164fce175aaddd95-15460730',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce175abd3f8',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'act' => 0,
    'INTENTION_NAMES' => 0,
    'HOSTER' => 0,
    'STATUS' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce175abd3f8')) {function content_4fce175abd3f8($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{ width:800px;margin-left:10px; }
	.act_li{ 	font-size:14px; width:800px;padding:10px 0px; 	}
	.act_li li{ padding:5px 15px;margin-left:0;height:22px;line-height:22px;overflow:hidden; }
	.act_li li span{ float:left;padding: 0; }
	.act_li span{ 	display:inline-block; 	}
	ul.act_li .id{ 		width:40px;display:none; 	}
	ul.act_li .title{ 	width:240px; 	}
	ul.act_li .type{ 	width:90px; 	}
	ul.act_li .hoster{ 	width:180px; 	}
	ul.act_li .day{ 	width:80px;float:right; 	}
	ul.act_li .lasts{ 	width:40; 	}
	.ap_id{ display:none; }
	.act_li .status{ float:right;width:60px;height:16px;margin-right:10px;margin-left:5px;font-weight:bold; }
	.forbiden_msg{ color:blue; }
	.list-title{ font-size:16px;}
	.noshow{ display:none; }
	</style>
	<div id="ct">
		<ul class="act_li" id='act_li'>
				<p><span class="cont-title" style="text-indent:20px;width:800px;" >申请过的活动列表</span></p>
				<?php  $_smarty_tpl->tpl_vars['act'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['act']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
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
					<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有活动！</div>
				<?php } ?>
		</ul>
	</div>
	<script type="text/javascript">
	jQuery(function($){
		$('.forbiden_msg').click(function(){
			var thisDOM = $(this);
			var ap_id = thisDOM.parent().prev('.ap_id').text();
			ap_id = parseInt( ap_id);
			if( isNaN( ap_id)){
				alert( '申请ID获取失败！');
				return false;
			}
			var url = './index.php?a=activities&m=2';
			var data = { ajax:1,ap_id:ap_id };
			$.get( url, data,function( res){
				if( 0 == res){
					alert( '没有相应的信息！');
				}else{
					alert('原因：\n' + res);
				}
				return true;
			},'text');
		});
	});
	</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>