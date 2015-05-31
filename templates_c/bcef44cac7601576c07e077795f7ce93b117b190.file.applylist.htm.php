<?php /* Smarty version Smarty 3.1.4, created on 2015-01-21 09:39:57
         compiled from "./templates/admin/applylist.htm" */ ?>
<?php /*%%SmartyHeaderCode:12878793214fcf6c9518ba05-68675014%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bcef44cac7601576c07e077795f7ce93b117b190' => 
    array (
      0 => './templates/admin/applylist.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '12878793214fcf6c9518ba05-68675014',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fcf6c953137c',
  'variables' => 
  array (
    'ap_count' => 0,
    'DEF' => 0,
    'ACT_LIST' => 0,
    'list' => 0,
    'k' => 0,
    'ap' => 0,
    'pageno' => 0,
    'BaseUrl' => 0,
    'totalpage' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fcf6c953137c')) {function content_4fcf6c953137c($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
#ct{ width:810px;float:left; }
.act_li{ font-size:14px; line-height:20px; width:800px; padding:10px 0px;margin-left:10px; }
.act_li span{ float:left;text-align:center;overflow:hidden;height:22px; } 
ul.act_li li{  padding:5px 0px 5px 20px;margin:0;width:100%;height:22px;line-height:22px; }
ul.act_li .id{ width:40px;display:none; }
.id{ display:none; }
ul.act_li .title{ width:200px;text-align:left; } ul.act_li .time{ width:90px; } ul.act_li .name{ width:120px; }
ul.act_li .stu-num{ width:100px; } .act-time{ width:40px; } ul.act_li .sex{ width:30px; } ul.act_li .operate{ width:140px; }
	</style>
	<div id="ct">
		<p>
			<span>目前已有【<?php echo $_smarty_tpl->tpl_vars['ap_count']->value;?>
】条</span>
			<span style="margin-left:20px;background:#CDCDCD;" >我只看这个活动的：</span>
			<?php echo smarty_function_html_options(array('name'=>"ionlychk",'id'=>"selectact",'style'=>"padding:;font-size:14px;line-height:30px;height:24px;width:200px;",'selected'=>$_smarty_tpl->tpl_vars['DEF']->value,'options'=>$_smarty_tpl->tpl_vars['ACT_LIST']->value),$_smarty_tpl);?>

			<a href="javascript:;" onclick="window.location.reload();" >刷新</a>
		</p>
		<ul class="act_li">
		
		<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">用户申请列表</p>
			<li style="font-weight:bold;text-align:center;">
				<span class="id"> 序号 </span>
				<span class="title"> 活动标题 </span>
				<span class="time"> 活动时间 </span>
				<span class="name"> 姓名 </span>
				<span class="stu-num"> 学号 </span>
				<span class="act-time"> 积分 </span>
				<span class="sex">性别</span>
				<span class="operate"> 操 作 </span>
			</li>
			<?php  $_smarty_tpl->tpl_vars['ap'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ap']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['ap']->key => $_smarty_tpl->tpl_vars['ap']->value){
$_smarty_tpl->tpl_vars['ap']->_loop = true;
 $_smarty_tpl->tpl_vars['k']->value = $_smarty_tpl->tpl_vars['ap']->key;
?>
			<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual" <?php }?>  >
				<span class="id"><?php echo $_smarty_tpl->tpl_vars['ap']->value['apply_id'];?>
</span>
				<span class="title" title="<?php echo $_smarty_tpl->tpl_vars['ap']->value['title'];?>
" ><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['ap']->value['aid'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['ap']->value['title'];?>
</a></span>
				<span class="time"><?php echo $_smarty_tpl->tpl_vars['ap']->value['time_beg'];?>
</span>
				<span class="name"><a href="index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['ap']->value['uid'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['ap']->value['name'];?>
</a></span>
				<span class="stu-num"><?php echo $_smarty_tpl->tpl_vars['ap']->value['stu_num'];?>
</span>
				<span class="act-time"><?php echo $_smarty_tpl->tpl_vars['ap']->value['act_time'];?>
</span>
				<span class="sex"><?php if ($_smarty_tpl->tpl_vars['ap']->value['sex']==1){?>男<?php }else{ ?>女<?php }?></span>
				<span class="operate">
					<a href="javascript:;" class="goThrough method" >通过</a>
					<a href="javascript:;" class="forbiden method" >拒绝</a>
					<a href="javascript:;" class="delete method"  >删除</a>
				</span>
			</li>
			<?php }
if (!$_smarty_tpl->tpl_vars['ap']->_loop) {
?>
				<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有申请信息！</div>
			<?php } ?>
		</ul>
		<p style="margin:20px auto;text-align:center;" >
			<span style="margin-left:100px;">
				<a style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value>1){?> href="<?php echo $_smarty_tpl->tpl_vars['BaseUrl']->value;?>
&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value-1;?>
" <?php }?> >上一页</a>
				<span style="margin:0 10px;">当前第 <?php echo $_smarty_tpl->tpl_vars['pageno']->value;?>
 页  共 <?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
 页</span>
				<a  style="color:gray;" <?php if ($_smarty_tpl->tpl_vars['pageno']->value<$_smarty_tpl->tpl_vars['totalpage']->value){?> href="<?php echo $_smarty_tpl->tpl_vars['BaseUrl']->value;?>
&p=<?php echo $_smarty_tpl->tpl_vars['pageno']->value+1;?>
" <?php }?>>下一页</a>
			</span>
			<span style="display:none;" >
				<input id="baseUrl" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['BaseUrl']->value;?>
&p=" >
				<input id="totalPageNum" type="text" hidden value="<?php echo $_smarty_tpl->tpl_vars['totalpage']->value;?>
" >
			</span>
			<span style="float:right;margin:0 10px 0 0;">跳到第<input type="text" id="gotoPage" name="p" style="width:30px;" />页<input type="submit" value="确定" onclick="gotoPage();" /></span>
		</p>
	</div>
	<script type="text/javascript" >
		function forbidenByReason( ap_id, reason , actionDOM){
			var url = './index.php?a=activities&m=2&ajax=2';
			var data = { 'ap_id':ap_id, 'reason':reason };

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
		$('#selectact').change(function(){
			var a_id = $(this).val();
			if( 0==a_id)
				window.location.href="index.php?a=activities&m=2";
			else
				window.location.href="index.php?a=activities&m=2&ionlychk="+a_id;
		});
		$('.goThrough').click(function(){
			var thisDOM  = $(this);
			var apply_id =  thisDOM.parent().prevAll('.id').text();
			apply_id = parseInt( apply_id);
			if( isNaN(apply_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=activities&m=2';
			var data = { ajax:1,ap_id:apply_id };
			$.get( url, data,function( res){
				res = parseInt( res);
					if( 1 == res){
						thisDOM.parent().parent().remove();
					}else if( 2 == res){
						alert( '申请处理失败！数据操作异常。');
					}else{
						alert( '意外的返回结果。');
					}
			},'text');
		});
		$('.forbiden').click(function(){
			var thisDOM  = $(this);
			var apply_id =  thisDOM.parent().prevAll('.id').text();
			apply_id = parseInt( apply_id);
			if( isNaN(apply_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var reason_input = '<div style="position:absolute;width:160px;background:white;padding:5px;z-index:1;">理由：<textarea onfocus="this.innerHTML=\'\';" onblur="if(this.innerHTML == \'\' ) this.innerHTML=\'格式不规范\';" class="reason">格式不规范</textarea><a href="javascript:;" style="text-decoration:none;" onclick="forbidenByReason( '+apply_id +',$(this).prev(\'textarea\').val(), $(this));" class="forbidenByReason btn">确定</a>&nbsp;&nbsp;&nbsp;<a href="javascript:;" style="text-decoration:none;" onclick="$(this).parent().remove();" class="btn">取消</a></div>';
			thisDOM.parent().append( reason_input);
		});

		$( '.delete').click(function(){
			if( !confirm('确认删除？\n操作不可恢复！'))return false;
			var thisDOM  = $(this);
			var apply_id =  thisDOM.parent().prevAll('.id').text();
			apply_id = parseInt( apply_id);
			if( isNaN(apply_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=activities&m=2';
			var data = { ajax:3,ap_id:apply_id };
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
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>