<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 20:41:18
         compiled from "./templates/jlist.htm" */ ?>
<?php /*%%SmartyHeaderCode:9020723504fce29f2539ab5-12135859%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b96b9b6de1713ccfa9232533c9499c82cf5baf60' => 
    array (
      0 => './templates/jlist.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '9020723504fce29f2539ab5-12135859',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce29f26e234',
  'variables' => 
  array (
    'list' => 0,
    'act' => 0,
    'INTENTION_NAMES' => 0,
    'HOSTER' => 0,
    'STATUS' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce29f26e234')) {function content_4fce29f26e234($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{ width:800px;float:left; }
	.act_li{ 	font-size:14px; 	width:810px; 	padding:10px 0px; 	}
	.act_li li{ padding:5px 0;height:20px;line-height:20px;width:100%; }
	.act_li li span{ float:left;padding:5px 0;overflow:hidden; }
	ul.act_li .id{ 		width:40px;display:none; 	}
	ul.act_li .title{ 	width:320px; 	}
	ul.act_li .type{ 	width:120px; 	}
	ul.act_li .hoster{ 	width:140px; 	}
	ul.act_li .day{ 	width:90px;float:right; 	}
	ul.act_li .lasts{ 	width:60px; 	}
	.act_li .status{ float:right;width:60px;height:16px;margin-right:20px; }
	.list-title{
		font-size:16px;
	}
	</style>
	<div id="ct">
		<p class="cont-title" >我参与的活动列表</p>
		<ul class="act_li" id='act_li'>
				<?php  $_smarty_tpl->tpl_vars['act'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['act']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['act']->key => $_smarty_tpl->tpl_vars['act']->value){
$_smarty_tpl->tpl_vars['act']->_loop = true;
?>
				<li><span class="id"><?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
</span><span class="type">[<?php echo $_smarty_tpl->tpl_vars['INTENTION_NAMES']->value[$_smarty_tpl->tpl_vars['act']->value['type']];?>
]</span><span class="title"><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
</a></span><span class="hoster"><?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
</span><span class="lasts"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_last'];?>
小时</span><span class="status status<?php echo $_smarty_tpl->tpl_vars['act']->value['status'];?>
" ><?php if ($_smarty_tpl->tpl_vars['act']->value['status']==5){?><a href="javascript:;" class="forbiden_msg method" j_id="<?php echo $_smarty_tpl->tpl_vars['act']->value['join_id'];?>
" title="点击查看审核原因" >未通过</a><?php }else{ ?> <?php echo $_smarty_tpl->tpl_vars['STATUS']->value[$_smarty_tpl->tpl_vars['act']->value['status']];?>
 <?php }?></span><span class="day"><?php echo $_smarty_tpl->tpl_vars['act']->value['time'];?>
</span></li>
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
			var j_id = thisDOM.attr('j_id');
			j_id = parseInt( j_id);
			if( isNaN( j_id)){
				alert( 'ID获取失败！');q
				return false;
			}
			var url = './index.php?a=activities&m=4';
			var data = { ajax:1,j_id:j_id };
			$.get( url, data,function( res){
				if( 0 == res){
					alert( '没有相应的信息！');
				}else{
					alert( res);
				}
				return true;
			},'text');
		});
	});
	</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>