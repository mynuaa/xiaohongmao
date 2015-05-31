<?php /* Smarty version Smarty 3.1.4, created on 2015-01-23 10:59:16
         compiled from "./templates/reverify.htm" */ ?>
<?php /*%%SmartyHeaderCode:1770782923506fa2b77c0f59-27309018%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '087a699b2e4342ecb3cf74b82dc02d1e58eb6443' => 
    array (
      0 => './templates/reverify.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1770782923506fa2b77c0f59-27309018',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_506fa2b795081',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_506fa2b795081')) {function content_506fa2b795081($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">
#lm{
display:inline-block;
*display:inline;*zoom:1;
}
#rm table{
margin:50px auto;
}
#rm td{ text-align:center;border:1px solid white; }
#rm { width:780px;float:left;margin-left:10px;padding-left:10px; }

</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="rm">
	  <form name="reverify_form" method="POST" action="" onsubmit="return false;" >
		<table>
			<tr><td>学号：</td><td><input type="text" id="stu_num" onkeyup="value=value.replace(/[^\w]/ig,'')"  maxlength="16" size="12" name="old_psw"  /></td><td width="200" rowspan="2" id="real_name" class="red" ></td></tr>
			<tr><td>姓名：</td><td><input type="text" id="stu_name" size="12"  name="new_psw"  /></td></tr>
			<tr><td> </td><td><input type="button" class= "btn" id="doverify" value="认证" /></td><td id="verifying" class="red" ></td></tr>
		</table>
	  </form>
</div>
</div>
<script type="text/javascript">

jQuery(function($){
function check_real_name(){
	var stu_num = $('#stu_num').val();
	var stu_name = $('#stu_name').val();
	if( '' != stu_num  && ''!= stu_name){
		var url = './index.php?a=check_user';
		var data = { num:stu_num,name:stu_name};
		$('#real_name').text( '正在验证. . . ');
		$.get( url, data, function( res){
			if( '1' == res )
			{
				REAL_NAME = true;
				$('#real_name').text( '实名信息有效。');
			}else{
				REAL_NAME = false;
				$('#real_name').text( '对不起，你的学号或者姓名输入有误，或系统没有相应的实名信息。');
			}
		},'text');
	}
}
$('#stu_num').change(check_real_name);
$('#stu_name').change(check_real_name);

$('#doverify').click(function(){
	var stu_num = $('#stu_num').val();
	var stu_name = $('#stu_name').val();
	if( '' != stu_num  && ''!= stu_name){
		var url = './index.php?a=selfinfo&m=4&ajax=1&verifying=1';
		var data = { num:stu_num,name:stu_name};
		$('#verifying').text( '正在认证. . . ');
		$.get( url, data, function( res){
			if( '1' == res )
			{
				REAL_NAME = true;
				$('#verifying').text( '认证成功。');
			}else{
				REAL_NAME = false;
				$('#verifying').text( res);
			}
		},'text');
	}
});
});
</script>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>