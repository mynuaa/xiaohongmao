<?php /* Smarty version Smarty 3.1.4, created on 2015-01-18 12:13:50
         compiled from "./templates/admin/nlist.htm" */ ?>
<?php /*%%SmartyHeaderCode:16614274104fce14fa311354-94312481%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b566ebe1fc630968d6d8702cdcc068244113dd01' => 
    array (
      0 => './templates/admin/nlist.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16614274104fce14fa311354-94312481',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce14fa41345',
  'variables' => 
  array (
    'type' => 0,
    'nlist' => 0,
    'k' => 0,
    'n' => 0,
    'user' => 0,
    'pageno' => 0,
    'totalpage' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce14fa41345')) {function content_4fce14fa41345($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id='main'>
<style type="text/css">
.title{
	text-align:left;
	width:300px;
	float:left;
}
#ct{ width:800px; }
.title a{ color:black; }
.n-list li{ 
	margin:5px 0;
	padding:5px 0 5px 13px; 
	height:22px;
	clear:both;
	line-height:22px;
	overflow:hidden;
}
.n-list{
	font-size:14px;
	opacity: 0.75;
	filter: alpha(opacity=75);
}
.nt-list{
	margin:10px 10px;
	width:810px;
}
#ct{ width:810px;float:left; }
.time{
	float:right;
	height:22px;
	margin-right:10px;
}
</style>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<div id="ct">
		<div class="nt-list">
			<div style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">
				<span>公告&动态列表</span>
				<span>
					<select name='type' onchange='window.location="./index.php?a=notice&type="+this.value;'>
						<option value='0'>公告</option>
						<option value='1' <?php if ($_smarty_tpl->tpl_vars['type']->value==1){?>selected='selected'<?php }?>>往期回顾</option>		
					</select>
				</span>
			</div>
			<ul class="n-list clear-after" >
				<?php  $_smarty_tpl->tpl_vars['n'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['n']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nlist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['n']->key => $_smarty_tpl->tpl_vars['n']->value){
$_smarty_tpl->tpl_vars['n']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['n']->key;
?>
					<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value+1)){?>class="unusual"<?php }?> >
					<span class="title"><a title="<?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
" href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
"><?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
</a></span>
					<span class="time"><?php echo $_smarty_tpl->tpl_vars['n']->value['time'];?>
</span>
					<?php if ($_smarty_tpl->tpl_vars['user']->value['adminid']==9){?>
						<span style="float:right;margin-right:20px;" ><a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
&del=1" onclick="return confirm('确认删除？\n此操作不可恢复！')" style="color:#4444EE;">删除</a></span>
						<span style="float:right;margin-right:20px;" ><a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
&top=1" style="color:#4444EE;">置顶</a></span>
						<?php if ($_smarty_tpl->tpl_vars['n']->value['priority']!=0){?>
						<span style="float:right;margin-right:20px;" >+<?php echo $_smarty_tpl->tpl_vars['n']->value['priority'];?>
<a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
&notop=1" style="color:#4444EE;">取消置顶</a></span>
						<?php }?>
					<?php }?>
					</li>
				<?php }
if (!$_smarty_tpl->tpl_vars['n']->_loop) {
?>
					没有公告&动态！
				<?php } ?>
			</ul>
			<p style="margin:20px auto;text-align:center;" >
				<span style="margin-left:100px;">
					<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value>1){?> href="./index.php?a=notice&type=<?php echo $_smarty_tpl->tpl_vars['type']->value;?>
&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value-1;?>
" <?php }?> >上一页</a>
					<span style="margin:0 10px;">当前第 <?php echo $_smarty_tpl->tpl_vars['pageno']->value;?>
 页  共 <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
 页</span>
					<a  style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value<$_smarty_tpl->tpl_vars['totalpage']->value){?> href="./index.php?a=notice&type=<?php echo $_smarty_tpl->tpl_vars['type']->value;?>
&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value+1;?>
" <?php }?>>下一页</a>
				</span>
				<span style="display:none;" >
					<input id="baseUrl" type="text" hidden value="./index.php?a=notice&type=<?php echo $_smarty_tpl->tpl_vars['type']->value;?>
&p=" >
					<input id="totalPageNum" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
" >
				</span>
				<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
			</p>
		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>