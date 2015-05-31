<?php /* Smarty version Smarty 3.1.4, created on 2015-03-04 19:48:48
         compiled from "./templates/admin/extend.htm" */ ?>
<?php /*%%SmartyHeaderCode:20949784015097488c5f7282-38625202%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '71ac722e6e96295557a75e6be6911b700e451aea' => 
    array (
      0 => './templates/admin/extend.htm',
      1 => 1421463175,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '20949784015097488c5f7282-38625202',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_5097488c72cd4',
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5097488c72cd4')) {function content_5097488c72cd4($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
<style type="text/css">
	.list{ margin:5px 0 0 5px;font-size:14px; }
	#ct{ float:left;width:810px; }
	.list li{ font-weight:bold;text-align:center; }
	li span{ float:left;}
	.list li .ti{ width:200px; }
	.list li .action{ width:100px; }
	.list li .status{ width:400px; }
	.status{ font-weight:bold;font-size:14px; }
	.step,.total{ color:red;float:none; }
	.percent{ font-size:2em;float:none; }
</style>
<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="ct">
<div style="margin:0 auto;width:800px;">
	<ul class="list">
		<li class="checkCredits clear" >
			<span class="ti"> 重新核对所有用户积分： </span>
			<span class="action"> <a href="javascript:;" id="checkUserCredits" class="method">开始核对</a> </span>
			<span class="status">  </span>
		</li>
	</ul>
</div>
</div>
<script type="text/javascript">
	var btnLock = false;
	jQuery(function($){
		$('#checkUserCredits').click(function(){
			if(btnLock){
				alert('正在执行中，请不要多次点击！');
				return false;
			}
			btnLock = true;
			_doCheck('new');
		});
		function _doCheck( status,total){
			if(status == 'new')
				total = 0;
			else{
				var tInt = parseInt(total);
				if( isNaN(tInt))
					total = 0;
				else
					total = tInt;
			}
		
			var data = { status:status,total:total,token:(new Date()).getTime() }; 
			_doCheckQuery(data);
		}
		function _doCheckQuery( data){
			url = './index.php?a=user&m=5&ajax=1';
			$.get(url, data,function(r){
				if(r.sta=='done'){
					// 操作完成
					updateStep(r.total,r.total);
					btnLock = false;
				}
				else if(r.sta=='continue'){
					// 继续操作
					updateStep(r.total-r.rest,r.total);
					_doCheck('continue',r.total);
				}
				else if(r.sta=='error'){
					updateStep('error');
				}
			},'json');
		}
		function updateStep(step,total){
			var str = '';
			if('error'==step){
				str = '抱歉，数据库出错！';
			}
			else if(step == total){
				str = '<span class="red">完成！！！</span>';
			}else{
				str = '<img src="./static/img/loading.gif" title="进行中..." />&nbsp;&nbsp;已完成 <span class="step">'+step+'</span> 条，共 <span class="total">' + total + '</span> 条. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="percent">'+Math.floor(100*step/total)+'%</span>';
			}
			$("#checkUserCredits").parent('.action').next('.status').html(str);
		}
	});
</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>