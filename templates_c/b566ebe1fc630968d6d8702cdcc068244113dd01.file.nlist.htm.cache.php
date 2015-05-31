<?php /* Smarty version Smarty 3.1.4, created on 2012-06-05 21:01:42
         compiled from "./templates/admin/nlist.htm" */ ?>
<?php /*%%SmartyHeaderCode:8075538544fce0336977291-51918669%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b566ebe1fc630968d6d8702cdcc068244113dd01' => 
    array (
      0 => './templates/admin/nlist.htm',
      1 => 1338686464,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '8075538544fce0336977291-51918669',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'nlist' => 0,
    'k' => 0,
    'n' => 0,
    'user' => 0,
    'N' => 0,
    'pageno' => 0,
    'totalpage' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce0336a81fa',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce0336a81fa')) {function content_4fce0336a81fa($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<div id='main'>
<style type="text/css">
.title{
	text-align:left;
	width:300px;
	float:left;
}
.title a{ color:black; }
.n-list li{ 
	margin:5px 0;
	padding:5px 0 5px 13px; 
	height:22px;
	line-height:22px;
}
.n-list li a{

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
	margin-right:10px;
}
</style>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

	<div id="ct">
		<div class="nt-list">
			<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">公告列表</p>
			<ul class="n-list clear-after" >
				<?php  $_smarty_tpl->tpl_vars['n'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['n']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['nlist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['n']->key => $_smarty_tpl->tpl_vars['n']->value){
$_smarty_tpl->tpl_vars['n']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['n']->key;
?>
					<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value+1)){?>class="unusual"<?php }?> >
					<span class="title"><a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
"><?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
</a></span><span class="time"><?php echo $_smarty_tpl->tpl_vars['n']->value['time'];?>
</span><?php if ($_smarty_tpl->tpl_vars['user']->value['adminid']==9){?>&nbsp;
						<a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['N']->value['nid'];?>
&del=1" onclick="return confirm('确认删除？\n此操作不可恢复！')" style="float:right;margin-right:20px;color:#4444EE;" >删除</a><?php }?></li>
				<?php }
if (!$_smarty_tpl->tpl_vars['n']->_loop) {
?>
					没有公告！
				<?php } ?>
			</ul>
			<p style="margin:20px auto;text-align:center;" >
				<span style="margin-left:100px;">
					<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value>1){?> href="./index.php?a=notice&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value-1;?>
" <?php }?> >上一页</a>
					<span style="margin:0 10px;">当前第 <?php echo $_smarty_tpl->tpl_vars['pageno']->value;?>
 页  共 <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
 页</span>
					<a  style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value<$_smarty_tpl->tpl_vars['totalpage']->value){?> href="./index.php?a=notice&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value+1;?>
" <?php }?>>下一页</a>
				</span>
				<span style="display:none;" >
					<input id="baseUrl" type="text" hidden value="./index.php?a=notice&p=" >
					<input id="totalPageNum" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
" >
				</span>
				<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
			</p>
		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>