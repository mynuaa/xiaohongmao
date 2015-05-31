<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 20:41:17
         compiled from "./templates/joinsub.htm" */ ?>
<?php /*%%SmartyHeaderCode:18389400694fce175cb81459-24793580%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7a5da392a7e01d1d1a400321e6892dbde116e2d2' => 
    array (
      0 => './templates/joinsub.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '18389400694fce175cb81459-24793580',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce175cca3dc',
  'variables' => 
  array (
    'info_msg' => 0,
    'def_hoster' => 0,
    'HOSTER' => 0,
    'def_act' => 0,
    'INTENTION_NAMES' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce175cca3dc')) {function content_4fce175cca3dc($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{
		font-size:14px;
	}
	#ct div{
		float:none;
	}
	.sub-form{
		margin:30px auto;
		font-size:16px;
		line-height:30px;
		width:100%;
	}
	#info_msg{
		width:600px;
		text-align: center;
		color:red;
		font-size:28px;
		line-height:30px;
		margin:15px auto;
	}
	.cont-box{
		margin: 10px 0px;
		background: #EDF3F3;
		padding: 12px 15px;
		width:780px;
		min-height: 230px;
	}
	</style>
	<div id="ct">
		<p class="cont-title">申请认证：<p>
		<div class="cont-box">
			<?php if ($_smarty_tpl->tpl_vars['info_msg']->value){?>
			<div id="info_msg"><?php echo $_smarty_tpl->tpl_vars['info_msg']->value;?>
</div>
			<?php }?>
			<form action="" method="POST">
			<table class="sub-form" >
				<tr>
					<td width="200" align="right" ><label><input type="radio" name="sub_mod" id="inlist" value="inlist" />已发布活动</label></td>
					<td width="auto"><label><input type="radio" name="sub_mod" id="other" value="other" />未发布活动</label></td>
				</tr>
				<tr>
					<td align="right">活动承办方：</td>
					<td id="hoster_list"><?php echo smarty_function_html_options(array('name'=>'hoster','slected'=>$_smarty_tpl->tpl_vars['def_hoster']->value,'options'=>$_smarty_tpl->tpl_vars['HOSTER']->value),$_smarty_tpl);?>

				</tr>
				<tr style="display:none;" id="hname" >
					<td align="right">承办方名称：</td>
					<td><input type="text" name="hname" /></td>
				</tr>
				<tr class="inlist_title">
					<td align="right">活动标题：</td>
					<td id="atitle_list" ><?php echo smarty_function_html_options(array('name'=>'aid','options'=>$_smarty_tpl->tpl_vars['def_act']->value),$_smarty_tpl);?>
</td>
				</tr>
				<tr class="other_title" style="display:none;" >
					<td align="right">活动标题：</td>
					<td><input type="text" name="title" size="20" maxlength="30" /></td>
				</tr>
				<tr class="other_title" style="display:none;" >
					<td align="right">活动类型：</td>
					<td><?php echo smarty_function_html_options(array('name'=>'type','options'=>$_smarty_tpl->tpl_vars['INTENTION_NAMES']->value),$_smarty_tpl);?>
</td>
				</tr>
				<tr>
					<td align="right">活动时长：</td>
					<td><input type="text" name="time_last" size="5" maxlength="6" onkeyup="value=value.replace(/[^\d]/g,'');" />小时</td>
				</tr>
				<tr>
					<td  align="right" ><input type="submit" class="btn" value="提交" /></td>
					<td></td>
				</tr>
			</table></form>
		</div>
	</div>
	<script type="text/javascript">
		$('#inlist').click(function(){
			if( !$(this).attr('checked')){
				return false;
			}
			$('.other_title').hide();
			$('.inlist_title').show();
			var dom_str = $('#hoster_list select').children().last();
			if(dom_str.text() == '其他主办方')
			{
				dom_str.remove();
				$('#hname').hide();
			}
		});
		$('#other').click(function(){
			if( !$(this).attr('checked')){
				return false;
			}
			$('.inlist_title').hide();
			$('.other_title').show();
			$('#hoster_list select').append('<option value="-1">其他主办方</option>');
		});
		$('#hoster_list select').change(function(){
			if( -1 == parseInt( $(this).val()))
				$('#hname').show();
			else
				$('#hname').hide();
		});
		$('#hoster_list select').change(function(){
			var thisDOM = $(this);
			var h_id = thisDOM.children(':selected').val();
			h_id = parseInt( h_id);

			var url = './index.php?a=activities&m=3';
			var data = { ajax:1,h_id:h_id };
			var listDOM = $('#atitle_list select');
			$.get(url,data,function( act_data){
				if( '2' == act_data){
					alert( '没有选择有效的主办方。请尝试刷新或者更换浏览器。');
					return false;
				}

				listDOM.empty();
				for( i in act_data)
				{
					cont = '<option value='+ i +'>'+act_data[i]+'</option>'
					listDOM.append( cont);
				}
				return true;
			},'json');
		});
		// 调用一次
		$('#hoster_list select').change();
	</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>