<?php /* Smarty version Smarty 3.1.4, created on 2015-01-24 15:25:04
         compiled from "./templates/admin/ncheck.htm" */ ?>
<?php /*%%SmartyHeaderCode:13964951124fcf6cf02282b6-77801551%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '769782021d33cb270b066b815b9d834643426baf' => 
    array (
      0 => './templates/admin/ncheck.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '13964951124fcf6cf02282b6-77801551',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf6cf034a02',
  'variables' => 
  array (
    'type' => 0,
    'nlist' => 0,
    'n' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf6cf034a02')) {function content_4fcf6cf034a02($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{ float:left; }
	.n_li{ 	float:left;width:780px;line-height:26px;padding:0px 5px;margin:10px 0 0 10px; 	}
	.n_li span{ 	float:left; 	}
	ul.n_li{}
	ul.n_li .id{ 		width:40px;display:none; 	}
	ul.n_li .title{ 	width:220px; 	}
	ul.n_li .type{ 	width:80px; 	}
	ul.n_li .hoster{ 	width:140px; 	}
	ul.n_li .day{ 	width:120px; 	}
	ul.n_li .lasts{ 	width:40px; 	}
	.operate{ 	width:180px; 	}
	.t-header span{ text-align:center; }
	</style>
	<div id="ct">
		<ul class="n_li">
			<div class="cont-title" >
				<span>公告&动态审核</span>
				<span>
					<select name='type' onchange='window.location="./index.php?a=notice&m=3&type="+this.value;'>
						<option value='0'>公告</option>
						<option value='1' <?php if ($_smarty_tpl->tpl_vars['type']->value==1){?>selected='selected'<?php }?>>往期回顾</option>		
					</select>
				</span>
			</div>
			<li style="font-weight:bold;width:100%;" class="t-header">
				<span class="id">序号</span><span class="title">标题</span><span class="hoster">发布者</span><span class="day">发布日期</span><span class="operate"> 操作 </span>
			</li>
			<?php  $_smarty_tpl->tpl_vars['n'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['n']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['nlist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['n']->key => $_smarty_tpl->tpl_vars['n']->value){
$_smarty_tpl->tpl_vars['n']->_loop = true;
?>
			<li class="n-li" >
				<span class="id"><?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
</span><span class="title"><a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
</a></span><span class="hoster"><?php echo $_smarty_tpl->tpl_vars['n']->value['hoster_name'];?>
</span><span class="day"><?php echo $_smarty_tpl->tpl_vars['n']->value['time'];?>
</span>
				<span class="operate">
					<a href="javascript:;" class="goThrough method" >通过</a>
					<a href="javascript:;" class="forbiden method" >拒绝</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
			</li>
			<?php }
if (!$_smarty_tpl->tpl_vars['n']->_loop) {
?>
				<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有未审核公告&动态！</div>
			<?php } ?>
		</ul>
	</div>
</div>
<script type="text/javascript">
		function forbidenByReason( n_id, reason , actionDOM){
			var url = './index.php?a=notice&m=3&ajax=2';
			var data = { 'n_id':n_id, 'reason':reason };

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
			alert( '公告ID读取失败！不是期望的值！');
			return false;
		}
		var url='index.php?a=notice&m=3';
		var data={ 'ajax':'1','n_id':id_num };
		$.get( url, data, function( res){
				res = parseInt( res);
				if( 1 == res){
					// alert( '公告ID为:'+id_num+' 的活动通过审核！');
					thisDOM.parent().parent().remove();
				}else{
					alert( '操作失败！');
				}
			},'text'
		);
	});

	$('.forbiden').click(function(){
			var thisDOM  = $(this);
			var n_id =  thisDOM.parent().prevAll('.id').text();
			a_id = parseInt( n_id);
			if( isNaN(n_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var reason_input = '<div style="position:relative;background:white;padding:5px;z-index:1;">理由：<textarea onfocus="this.innerHTML=\'\';" onblur="if(this.innerHTML == \'\' ) this.innerHTML=\'格式不规范\';" class="reason">格式不规范</textarea><a href="javascript:;" style="text-decoration:none;" onclick="forbidenByReason( '+n_id +',$(this).prev(\'textarea\').val(), $(this));" class="forbidenByReason btn">确定</a>&nbsp;&nbsp;&nbsp;<a href="javascript:;" style="text-decoration:none;" onclick="$(this).parent().remove();" class="btn">取消</a></div>';
			thisDOM.parent().append( reason_input);
		});

	$( '.delete').click(function(){
			if( !confirm('确认删除？\n操作不可恢复！'))return false;
			var thisDOM  = $(this);
			var n_id =  thisDOM.parent().prevAll('.id').text();
			n_id = parseInt( n_id);
			if( isNaN(n_id) ){
				alert( '获取公告ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=notice&m=3';
			var data = { ajax:3,n_id:n_id };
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