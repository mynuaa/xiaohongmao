<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 20:41:21
         compiled from "./templates/vlist.htm" */ ?>
<?php /*%%SmartyHeaderCode:5119267134fce12cfb21481-97279619%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'da6cd02cd4b5f0bce6bc6acdf27a345000d65092' => 
    array (
      0 => './templates/vlist.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '5119267134fce12cfb21481-97279619',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12cfc0854',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'v' => 0,
    'pageno' => 0,
    'totalpage' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12cfc0854')) {function content_4fce12cfc0854($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{ width:810px;float:left; }
	.v_li li{
		margin:5px 0;
		padding:5px 0 5px 13px; 
		height:22px;
		line-height:22px;
		overflow:hidden;
	}
	.v_li{
		margin:10px 10px;
		width:810px;
		font-size:14px;
		opacity: 0.75;
		filter: alpha(opacity=75);
	}
	.nt-list{
	}
	.v_li span{ 	display:inline-block; 	}
	.v_li .id{ 		width:40px;display:none; 	}
	.v_li .title{ 	float:left;display:inline;width:550px; 	}
	.v_li .time{ 	width:120px;display:inline;float:right; 	}
	.v_li .operate{ width:140px;float:right; }
	</style>
	<div id="ct">
		<p><span class="list-title" ></span></p>
		<ul class="v_li" id='v_li'>
				<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">意见列表</p>
				<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['v']->key;
?>
				<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value+1)){?>class="unusual"<?php }?>><span class="id"><?php echo $_smarty_tpl->tpl_vars['v']->value['vid'];?>
</span>
					<span class="title"><a href="index.php?a=advice&vid=<?php echo $_smarty_tpl->tpl_vars['v']->value['vid'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</a></span>
					<span class="time"><?php echo date('Y-m-d',$_smarty_tpl->tpl_vars['v']->value['time']);?>
</span>
				</li>
				<?php }
if (!$_smarty_tpl->tpl_vars['v']->_loop) {
?>
					<div style="width:800px;font-size:20px;text-align:center;">暂时没有意见信息！</div>
				<?php } ?>
		</ul>
		<p style="margin:20px auto;text-align:center;" >
			<span style="margin-left:100px;">
				<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value>1){?> href="./index.php?a=advice&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value-1;?>
" <?php }?> >上一页</a>
				<span style="margin:0 10px;">当前第 <?php echo $_smarty_tpl->tpl_vars['pageno']->value;?>
 页  共 <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
 页</span>
				<a  style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value<$_smarty_tpl->tpl_vars['totalpage']->value){?> href="./index.php?a=advice&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value+1;?>
" <?php }?>>下一页</a>
			</span>
			<span style="display:none;" >
				<input id="baseUrl" type="text" hidden value="./index.php?a=advice&p=" >
				<input id="totalPageNum" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
" >
			</span>
			<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
		</p>
	</div>
	<script type="text/javascript" >
	</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>