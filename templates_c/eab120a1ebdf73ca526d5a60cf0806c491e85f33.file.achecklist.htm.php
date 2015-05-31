<?php /* Smarty version Smarty 3.1.4, created on 2015-01-19 04:29:29
         compiled from "./templates/admin/achecklist.htm" */ ?>
<?php /*%%SmartyHeaderCode:11579428064fce17b2d7ae87-15294857%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'eab120a1ebdf73ca526d5a60cf0806c491e85f33' => 
    array (
      0 => './templates/admin/achecklist.htm',
      1 => 1421463175,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11579428064fce17b2d7ae87-15294857',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce17b2e9cc8',
  'variables' => 
  array (
    'list' => 0,
    'k' => 0,
    'act' => 0,
    'INTENTION_NAMES' => 0,
    'HOSTER' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce17b2e9cc8')) {function content_4fce17b2e9cc8($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{ width:810px;float:left; }
	.act_li{ font-size:14px; line-height:20px; width:800px; padding:10px 0px;margin-left:10px; }
	.act_li span{ float:left;text-align:center; } 
	ul.act_li li{  padding:5px 0px 5px 20px;margin:0;width:100%;height:22px;line-height:22px; }
	ul.act_li .id{ width:40px;display:none; }
	.id{ display:none; }
	ul.act_li .title{ width:260px;text-align:left; } ul.act_li .time{ width:90px; } ul.act_li .hoster{ width:120px; }
	ul.act_li .type{ width:120px; } .day{ width:80px; } ul.act_li .lasts{ width:50px; } ul.act_li .operate{ width:140px; }
	</style>
	<div id="ct">
		<ul class="act_li">
		<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">活动审核列表</p>
			<li style="font-weight:bold;">
				<span class="id">序号</span>
				<span class="title">活动标题</span>
				<span class="type">类型</span>
				<span class="hoster">主办方</span>
				<span class="day">日期</span>
				<span class="lasts">时长</span>
				<span class="operate"> 操作 </span>
			</li>
			<?php  $_smarty_tpl->tpl_vars['act'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['act']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['act']->key => $_smarty_tpl->tpl_vars['act']->value){
$_smarty_tpl->tpl_vars['act']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['act']->key;
?>
			<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual" <?php }?>>
				<span class="id"><?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
</span><span class="title"><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
</a></span><span class="type"><?php echo $_smarty_tpl->tpl_vars['INTENTION_NAMES']->value[$_smarty_tpl->tpl_vars['act']->value['type']];?>
</span><span class="hoster" title="<?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
" ><?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
</span><span class="day"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_beg'];?>
</span><span class="lasts"><?php echo $_smarty_tpl->tpl_vars['act']->value['time_last'];?>
</span>
				<span class="operate">
					<a href="javascript:;" class="goThrough method" >通过</a>
					<a href="javascript:;" class="forbiden method" >拒绝</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
			</li>
			<?php }
if (!$_smarty_tpl->tpl_vars['act']->_loop) {
?>
				<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有未审核活动！</div>
			<?php } ?>
		</ul>
	</div>
</div>
<script type="text/javascript">
		function forbidenByReason( ac_id, reason , actionDOM){
			var url = './index.php?a=activities&m=5&ajax=2';
			var data = { 'ac_id':ac_id, 'reason':reason };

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
jQuery(function($){
	$(".goThrough").click(
	function(){
		var thisDOM = $(this);
		var id_str =  thisDOM.parent().prevAll('.id').text();
		var id_num = parseInt( id_str);
		if( isNaN( id_num)){
			alert( '活动ID读取失败！不是期望的值！');
			return false;
		}
		var url='index.php?a=activities&m=5';
		var data={ 'ajax':'1','ac_id':id_num };
		$.get( url, data, function( res){
				res = parseInt( res);
				if( 1 == res){
					alert( '活动ID为:'+id_num+' 的活动通过审核！');
					thisDOM.parent().parent().remove();
				}else{
					alert( '操作失败！');
				}
			},'text'
		);
	});

	$('.forbiden').click(function(){
			var thisDOM  = $(this);
			var a_id =  thisDOM.parent().prevAll('.id').text();
			a_id = parseInt( a_id);
			if( isNaN(a_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var reason_input = '<div style="position:absolute;width:160px;background:white;padding:5px;z-index:1;">理由：<textarea onfocus="this.innerHTML=\'\';" onblur="if(this.innerHTML == \'\' ) this.innerHTML=\'格式不规范\';" class="reason">格式不规范</textarea><a href="javascript:;" style="text-decoration:none;" onclick="forbidenByReason( '+a_id +',$(this).prev(\'textarea\').val(), $(this));" class="forbidenByReason btn">确定</a>&nbsp;&nbsp;&nbsp;<a href="javascript:;" style="text-decoration:none;" onclick="$(this).parent().remove();" class="btn">取消</a></div>';
			thisDOM.parent().append( reason_input);
		});

	$( '.delete').click(function(){
			if( !confirm('确认删除？\n操作不可恢复！'))return false;
			var thisDOM  = $(this);
			var ac_id =  thisDOM.parent().prevAll('.id').text();
			ac_id = parseInt( ac_id);
			if( isNaN(ac_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=activities&m=5';
			var data = { ajax:3,ac_id:ac_id };
			$.get( url, data,function( res){
				res = parseInt( res);
					if( 1 == res){
						thisDOM.parent().parent().remove();
					}else{
						alert( res);
					}
			},'text');
		});
});
</script>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>