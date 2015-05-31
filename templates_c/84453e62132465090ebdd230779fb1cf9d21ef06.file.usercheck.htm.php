<?php /* Smarty version Smarty 3.1.4, created on 2015-01-19 04:29:10
         compiled from "./templates/admin/usercheck.htm" */ ?>
<?php /*%%SmartyHeaderCode:14467571294fcf7938c388b7-87501783%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '84453e62132465090ebdd230779fb1cf9d21ef06' => 
    array (
      0 => './templates/admin/usercheck.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14467571294fcf7938c388b7-87501783',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf7938d669e',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'v' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf7938d669e')) {function content_4fcf7938d669e($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">
#ct{ width:800px;margin-top:10px;float:left; }
</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct">
	<table style="margin:10px 0 0 5px;width:800px;">
		<tr><p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">用户审核列表</p></tr>
		<tr><td width="80">用户UID</td><td width="80">学号</td><td width="180">用户姓名</td><td width="200">操作</td></tr>
			<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['v']->key;
?>
			<tr  <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual" <?php }?> ><td class='id' width="80"><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</td><td width="80"><?php echo $_smarty_tpl->tpl_vars['v']->value['stu_num'];?>
</td><td width="180"><a href="./index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</td>
			<td width="200">
					<a href="javascript:;" class="goThrough method" >通过</a>
					<a href="javascript:;" class="forbiden method" >拒绝</a>
					<a href="javascript:;" class="delete method"  >删除</a>
			</td>
			</tr>
			<?php }
if (!$_smarty_tpl->tpl_vars['v']->_loop) {
?>
			<tr>
				<td colspan="4" >
					<p style="float:none;margin:100px 0 0 180px;font-size:35px;">没有未审核的用户！</p>
				</td>
			</tr>
			<?php } ?>
	</table>
	<script type="text/javascript">
	function forbidenByReason( uid, reason , actionDOM){
			var url = './index.php?a=user&m=2&ajax=2';
			var data = { 'a_uid':uid, 'reason':reason };

			$.ajax({
				type: 'POST',
				url: url,
				data: data,
				success:function( res){
					if( '1' == res){
						actionDOM.parent().parent().parent().remove();
						return true;
					}else{
						alert( res);
						return false;
					}
				},
				dataType:'text'
			});
		}
	$('.goThrough').click(function(){
		var thisDOM = $(this);
		var uid = thisDOM.parent().prevAll('.id').text();
		uid = parseInt( uid);
		if( isNaN( uid))
		{
			alert( '操作失败！用户ID获取失败！');
			return false;
		}
		$.get(
		'./index.php?a=user&m=2',
		{ ajax:1,a_uid:uid },
		function( res){
			res = parseInt( res);
			if( 1==res)
			{
				thisDOM.parent().parent().remove();
			}else if( 0 == res){
				alert( '操作失败！');
			}else{
				alert( '意外的结果！');
			}
		}
	);
	});
	$('.forbiden').click(function(){
			var thisDOM  = $(this);
			var uid =  thisDOM.parent().prevAll('.id').text();
			uid = parseInt( uid);
			if( isNaN(uid) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var reason_input = '<div style="position:relative;background:white;padding:5px;z-index:1;">理由：<textarea onfocus="this.innerHTML=\'\';" onblur="if(this.innerHTML == \'\' ) this.innerHTML=\'格式不规范\';" class="reason">格式不规范</textarea><a href="javascript:;" style="text-decoration:none;" onclick="forbidenByReason( '+uid +',$(this).prev(\'textarea\').val(), $(this));" class="forbidenByReason btn">确定</a>&nbsp;&nbsp;&nbsp;<a href="javascript:;" style="text-decoration:none;" onclick="$(this).parent().remove();" class="btn">取消</a></div>';
			thisDOM.parent().append( reason_input);
		});

		$( '.delete').click(function(){
			if( !confirm('确认删除？\n操作不可恢复！'))return false;
			var thisDOM  = $(this);
			var uid =  thisDOM.parent().prevAll('.id').text();
			uid = parseInt( uid);
			if( isNaN(uid) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=user&m=2';
			var data = { ajax:3,a_uid:uid };
			$.get( url, data,function( res){
				res = parseInt( res);
					if( 1 == res){
						thisDOM.parent().parent().remove();
					}else{
						alert( res);
					}
			},'text');
		});
	</script>
</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>