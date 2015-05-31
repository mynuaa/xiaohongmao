<?php /* Smarty version Smarty 3.1.4, created on 2012-06-05 21:01:45
         compiled from "./templates/admin/userlist.htm" */ ?>
<?php /*%%SmartyHeaderCode:20812779614fce0339c072b2-29627540%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '868cb1699556b6dc738c16e2d1beba57a64348a5' => 
    array (
      0 => './templates/admin/userlist.htm',
      1 => 1338799489,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20812779614fce0339c072b2-29627540',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'v' => 0,
    'COLLEGE_NAMES' => 0,
    'toNAME' => 0,
    'pageno' => 0,
    'totalpage' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce0339d1bff',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce0339d1bff')) {function content_4fce0339d1bff($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<div id="main">
<style type="text/css">
	.user-list{ margin:5px 0 0 5px;font-size:13px; }
	#ct{ float:left;width:810px; }
	.user-list td{ text-align:center; }
	a.reset-psw{ font-size:12px; }
</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<div id="ct">
<div style="margin:0 auto;width:800px;">
	<table class="user-list" border=0 width="800" align="center" >
		<tbody>
			<tr height="35" style="font-size:14px;font-weight:bold;" ><td width="80">用户ID</td><td width="140">学号</td><td width="120">用户姓名</td><td width="80" >积分</td><td width="200" >学 院</td><td width="75">用户组</td><td width="80px" >操作</td></tr>
			<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['v']->key;
?>
			<tr height="30" <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual"<?php }?>  ><td class="uid" width="80"><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</td><td width="140"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</td><td width="120"><a target="_blank" href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td><td width="80" ><?php echo $_smarty_tpl->tpl_vars['v']->value['act_time'];?>
</td><td width="130" ><?php echo $_smarty_tpl->tpl_vars['COLLEGE_NAMES']->value[$_smarty_tpl->tpl_vars['v']->value['college']];?>
</td><td width="75"><?php echo $_smarty_tpl->tpl_vars['toNAME']->value[$_smarty_tpl->tpl_vars['v']->value['adminid']];?>
</td><td><a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
&del=1" onclick="return confirm( '确认删除此用户？\n操作不可恢复！');" class="method delete-user" >删除此用户</a></td></tr>
			<?php }
if (!$_smarty_tpl->tpl_vars['v']->_loop) {
?>
				没有内容！
			<?php } ?>
		</tbody>
		<tfoot>
			<tr>
				<td colspan="7">
				<p style="float:none;margin:20px auto;text-align:center;" >
					<span style="margin-left:100px;">
						<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value>1){?> href="./index.php?a=notice&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value-1;?>
" <?php }?> >上一页</a>
						<span style="margin:0 10px;">当前第 <?php echo $_smarty_tpl->tpl_vars['pageno']->value;?>
 页  共 <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
 页</span>
						<a  style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value<$_smarty_tpl->tpl_vars['totalpage']->value){?> href="./index.php?a=user&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value+1;?>
" <?php }?>>下一页</a>
					</span>
					<span style="display:none;" >
						<input id="baseUrl" type="text" hidden value="./index.php?a=user&p=" >
						<input id="totalPageNum" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
" >
					</span>
					<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
				</p>
				</td>
			<tr>
		</tfoot>
	</table>
	</div>
</div>
<script type="text/javascript">
	$('.reset-psw').click(function(){
		if( !confirm( '确认要重置该用户密码？\n 该用户密码将会被重置为:\nmynuaa')){
			return false;
		}
		var thisDOM = $(this);
		var uid = thisDOM.parent().prevAll('.uid').text();
		uid = parseInt( uid);
		if( isNaN( uid)){
			alert( '选择用户失败！请尝试刷新页面或更换浏览器！');
			return false;
		}

		var url = 'index.php?a=user&ajax=resetpsw';
		var data = { 'uid':uid };
		$.get( url,data,function( res){
			if( '1' == res){
				alert( '重置成功！');
			}else{
				alert( res);
			}
		},'text');
	});
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>