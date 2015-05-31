<?php /* Smarty version Smarty 3.1.4, created on 2015-03-05 07:27:59
         compiled from "./templates/admin/hoster.htm" */ ?>
<?php /*%%SmartyHeaderCode:20517295314fcf793bec5100-45085517%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6d1b6f839bb94d5dfd25cf2e4c60f8370e9eae22' => 
    array (
      0 => './templates/admin/hoster.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20517295314fcf793bec5100-45085517',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf793c0ac75',
  'variables' => 
  array (
    'info' => 0,
    'list' => 0,
    'k' => 0,
    'v' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf793c0ac75')) {function content_4fcf793c0ac75($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct">
<style type="text/css">
	#ct{ float:left;width:800px;padding-left:10px;margin-left:10px;margin-top:10px; }
	.add-user{ margin:40px 0 0 30px;font-size:14px;line-height:16px;display:none; }
	.info{ font-size:0.9em;color:red; }
	.on{ background:none; }
	ul.hoster-list{ display:block;}
	.hoster-list li{ padding-left:10px;width:790px;height:22px;padding:5px 0; }
	ul.hoster-list span{ display:inline-block;margin:5px 10px;font-size:14px;text-align:center;line-height:16px; }
	.mod-btn{ width:100%;margin-bottom:15px; }
	span.hoster_id{ width:120px; }
	span.hoster_name{ width:160px; }
	span.manage_uid{ width:120px; }
	span.manage_name{ width:140px; }
	.operate { width:80px; }
</style>
	<div class="mod-btn cont-title">
		<a id="show_list" class="method" style="font-size:14px;" >显示列表</a>
		<span style="padding:0 40px;" >
		<span><a id="add_new" class="method on" style="font-size:14px;" >添加新组织者	</a></span>
	</div>
		<p class="info" ><?php if ($_smarty_tpl->tpl_vars['info']->value){?> <?php echo $_smarty_tpl->tpl_vars['info']->value;?>
 <?php }?></p>
	<div class="user-manage">
		<ul class="hoster-list">
			<li><span class="hoster_id" >组织者ID</span><span class="hoster_name" >组织者名字</span><span class="manage_uid" >管理者UID</span><span class="manage_name" >管理帐号</span><span class="operate" >操作</span></li>
			<?php  $_smarty_tpl->tpl_vars['v'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['v']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['v']->key => $_smarty_tpl->tpl_vars['v']->value){
$_smarty_tpl->tpl_vars['v']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['v']->key;
?>
			<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual"<?php }?> ><span class="hoster_id" ><?php echo $_smarty_tpl->tpl_vars['v']->value['hoster_id'];?>
</span><span class="hoster_name" ><?php echo $_smarty_tpl->tpl_vars['v']->value['hoster_name'];?>
</span><span class="manage_uid" ><?php echo $_smarty_tpl->tpl_vars['v']->value['uid'];?>
</span><span class="manage_name" ><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</span><span class="operate" ><a href="./index.php?a=user&h_id=<?php echo $_smarty_tpl->tpl_vars['v']->value['hoster_id'];?>
" target="_blank">查看详细</a></span><a class="delete method" style="font-size:14px;" >删除</a></li>
			<?php }
if (!$_smarty_tpl->tpl_vars['v']->_loop) {
?>
			<p class="info">目前没有组织者！<p>
			<?php } ?>
		</ul>
	</div>
	<div class="add-user">
		<table>
	<form method="POST" action="" >
		<tr height="30">
			<td style="width:140px;" >  组织名称：</td><td><input type="text" name="host_name" /></td>
			<td>(该组织在实际中的名称，如：青工部)</td>
		</tr>
		<tr height="30" >
			<td>管理纸飞机UID：</td>
			<td><input type="text" id="manage_uid" name="manage_uid" /></td>
			<td>(如果是已有用户，请输入该用户的UID。请确定是已有纸飞机用户)</td>
		</tr>
		<tr height="30">
			<td></td><td><input type="submit" class="btn" /></td>
		</tr>
	</form>
	</table>
	</div>
</div>
<script type="text/javascript">

	jQuery(function($){
	$(".delete").click(
	function(){
		if( !confirm('是否确认删除？操作不可恢复！\n关联用户的信息将同时被删除。')) return false;
		var thisDOM = $(this);
		var id_str =  thisDOM.prevAll('.hoster_id').text();
		var id_num = parseInt( id_str);
		if( isNaN( id_num)){
			alert( 'ID读取失败！不是期望的值！');
			return false;
		}
		var del_user = 1;
		//if( !confirm( '是否同时删除该高级用户的关联账户？\n选否将至将该用户修改为普通用户。')) del_user = 0;
		var url='index.php?a=user&m=4';
		var data={ 'ajax':'1','d_h_id':id_num, 'user': del_user};

		$.get( url, data, function( res){
				if( 1 == res){
					thisDOM.parent().remove();
				}else{
					alert( res);
				}
			},'text'
		);
	});	
	$("#show_list").click(function(){
		$('div.add-user').hide();
		$(this).removeClass('on');
		$("#add_new").addClass("on");
		$('div.user-manage').show();
	});
	$("#add_new").click(function(){
		$('div.user-manage').hide();
		$(this).removeClass('on');
		$("#show_list").addClass("on");
		$('div.add-user').show();
	});
	$('.manage_mod').click(function(){
		$('.manage_mod').each(function(){
			var t = $(this).children('input').attr( 'checked');
			t = !t;
			$(this).parent().next().children('input').attr( 'readOnly', t);
		});
	});
	});
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>