<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 18:26:03
         compiled from "./templates/alist.htm" */ ?>
<?php /*%%SmartyHeaderCode:17786192264fce12cd66e430-93515445%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '42c8febfb5772a8dad1eceb0668e9e4c9e8d1e53' => 
    array (
      0 => './templates/alist.htm',
      1 => 1421463175,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17786192264fce12cd66e430-93515445',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12cd81a00',
  'variables' => 
  array (
    'DEF' => 0,
    'HOSTER' => 0,
    'list' => 0,
    'k' => 0,
    'act' => 0,
    'INTENTION_NAMES' => 0,
    'pageno' => 0,
    'curr_url_base' => 0,
    'totalpage' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12cd81a00')) {function content_4fce12cd81a00($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	.act_li{ 	font-size:14px; width:800px; padding:10px 0px; 	}
	.act_li li{ padding:5px 0px 5px 20px;height:22px;line-height:22px;width:790px;overflow:hidden; }
	.act_li li span{ 	float:left;overflow:none; 	}
	ul.act_li .id{ 		float:left;width:40px;display:none; 	}
	ul.act_li .title{ 	float:left;width:310px; 	}
	ul.act_li .type{ 	width:120px;float:left; 	}
	ul.act_li .hoster{ 	float:left;width:160px; 	}
	ul.act_li .day{ 	width:100px;float:right; 	}
	ul.act_li .lasts{ 	width:40;float:left; 	}
	.unusual{ background:#E7F2FD; }
	.hoster-li{ float:none;display:block;width:810px;font-size:14px; }
	.select-hoster{ background:#CBF3FB;width:810px;height:30px;line-height:26px;padding:0;text-indent:20px;font-size:16px;vertical-align:middle; }
	.list-title{ font-size:16px; }
	</style>
	<div id="ct" style="float:left;width:800px;margin-left:10px;margin-top:10px;" >
		<div class="hoster-li">
			<div class="select-hoster" ><?php $_smarty_tpl->createLocalArrayVariable('HOSTER', null, 0);
$_smarty_tpl->tpl_vars['HOSTER']->value['all'] = "所有";?>筛选主办方：<?php echo smarty_function_html_options(array('name'=>"ho",'style'=>"padding:;font-size:14px;line-height:30px;height:24px;width:200px;",'selected'=>$_smarty_tpl->tpl_vars['DEF']->value,'options'=>$_smarty_tpl->tpl_vars['HOSTER']->value),$_smarty_tpl);?>
</div>
		</div>
		<ul class="act_li clear-after" id='act_li'>
				<li style="font-weight:bold;"><span class="id"></span><span class="type">活动类型</span><span class="title">活动标题</span><span class="hoster">主办方</span><span class="lasts">活动时长</span><span class="day">活动开始时间</span></li>
				<?php  $_smarty_tpl->tpl_vars['act'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['act']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['act']->key => $_smarty_tpl->tpl_vars['act']->value){
$_smarty_tpl->tpl_vars['act']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['act']->key;
?>
				<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual" <?php }?> >
					<span class="id"><?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
</span>
					<span class="type">[<?php echo $_smarty_tpl->tpl_vars['INTENTION_NAMES']->value[$_smarty_tpl->tpl_vars['act']->value['type']];?>
]</span>
					<span class="title"><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
</a></span>
					<span class="hoster"><?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
</span>
					<span class="lasts"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_last'];?>
 小时</span>
					<span class="day"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_beg'];?>
</span>
				</li>
				<?php }
if (!$_smarty_tpl->tpl_vars['act']->_loop) {
?>
					<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有活动！</div>
				<?php } ?>
		</ul>
			<p style="margin:20px auto;text-align:center;" >
				<span style="margin-left:100px;">
					<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value>1){?> href="<?php echo $_smarty_tpl->tpl_vars['curr_url_base']->value;?>
<?php echo $_smarty_tpl->tpl_vars['pageno']->value-1;?>
" <?php }?> >上一页</a>
					<span style="margin:0 10px;">当前第 <?php echo $_smarty_tpl->tpl_vars['pageno']->value;?>
 页  共 <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
 页</span>
					<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value<$_smarty_tpl->tpl_vars['totalpage']->value){?> href="<?php echo $_smarty_tpl->tpl_vars['curr_url_base']->value;?>
<?php echo $_smarty_tpl->tpl_vars['pageno']->value+1;?>
" <?php }?>>下一页</a>
				</span>
				<span style="display:none;" >
					<input id="baseUrl" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['curr_url_base']->value;?>
" >
					<input id="totalPageNum" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
" >
				</span>
				<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
			</p>
	</div>
<script type="text/javascript" >
var totalPage = <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
;
$('.select-hoster select').change(function(){
	var h_id = $(this).val();
	window.location.href="index.php?a=activities&h_id="+h_id;
});

</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>