<?php /* Smarty version Smarty 3.1.4, created on 2015-01-18 12:13:28
         compiled from "./templates/admin/applyjoin.htm" */ ?>
<?php /*%%SmartyHeaderCode:17663154114fce17b5e9fa12-71737142%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f15b279714bc32b7b57e400d2390c2b06b416743' => 
    array (
      0 => './templates/admin/applyjoin.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '17663154114fce17b5e9fa12-71737142',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce17b6092d2',
  'variables' => 
  array (
    'join_count' => 0,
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
<?php if ($_valid && !is_callable('content_4fce17b6092d2')) {function content_4fce17b6092d2($_smarty_tpl) {?><?php if (!is_callable('smarty_function_html_options')) include '/data/httpd/xiaohongmao/smarty/plugins/function.html_options.php';
?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="main">
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<style type="text/css">
	#ct{ width:810px;float:left; }
	.act_li{ font-size:14px; line-height:20px; width:800px; padding:10px 0px;margin-left:10px; }
	.act_li span{ float:left;text-align:center;overflow:hidden;height:22px; } 
	ul.act_li li{  padding:5px 0px 5px 20px;margin:0;width:100%;height:22px;line-height:22px;overflow:hidden; }
	ul.act_li .id{ width:40px;display:none; }
	.id{ display:none; }
	ul.act_li .title{ width:220px;text-align:left; } ul.act_li .time{ width:90px; } ul.act_li .name{ width:120px; }
	ul.act_li .stu-num{ width:110px; } .act-time{ width:80px; } ul.act_li .sex{ width:30px; } ul.act_li .operate{ width:140px; }
	.act-time .tvalue{ float:left;width:50px; }
	.modify-time{ visibility:hidden;color:blue; }
	.modify-time:hover{ visibility:visible; }
	.action_bar label{ cursor:pointer;float:left;width:80px;height:21px;line-height:21px;text-align:right;background:#EDEDED;margin-left:10px;border:2px solid #B9B9B9; }
	</style>
	<div id="ct">
		<p>
			<span>目前已有【<?php echo $_smarty_tpl->tpl_vars['join_count']->value;?>
】条</span>
			<span style="margin-left:20px;background:#CDCDCD;" >我只看这个活动的：</span>
			<?php echo smarty_function_html_options(array('name'=>"ionlychk",'id'=>"selectact",'style'=>"padding:;font-size:14px;line-height:30px;height:24px;width:200px;",'selected'=>$_smarty_tpl->tpl_vars['DEF']->value,'options'=>$_smarty_tpl->tpl_vars['ACT_LIST']->value),$_smarty_tpl);?>

			<a href="javascript:;" onclick="window.location.reload();" >刷新</a>
			&nbsp;&nbsp;&nbsp;&nbsp;
			<a href="javascript:;" onclick="$('.act_li').slideToggle('slow');$('.pagebar').toggle();" >按用户查看</a>
		</p>
		<ul class="act_li normal">
		<p style="background:#cbf3fb;width:810px;height:30px;line-height:30px;text-indent:10px;font-famaliy:微软雅黑;font-size:16px;">活动认证列表</p>
			<li style="font-weight:bold;">
				<span class="id"> 序号 </span>
				<span class="title"> 活动标题 </span>
				<span class="time"> 活动时间 </span>
				<span class="act-time"> 时长 </span>
				<span class="name"> 姓名 </span>
				<span class="stu-num"> 学号 </span>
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
			<li <?php if (!(1 & $_smarty_tpl->tpl_vars['k']->value)){?>class="unusual"<?php }?>>
				<span class="id jid<?php echo $_smarty_tpl->tpl_vars['ap']->value['join_id'];?>
"><?php echo $_smarty_tpl->tpl_vars['ap']->value['join_id'];?>
</span>
				<span class="title" title="<?php echo $_smarty_tpl->tpl_vars['ap']->value['title'];?>
" ><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['ap']->value['aid'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['ap']->value['title'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['ap']->value['title'];?>
</a></span>
				<span class="time"><?php echo $_smarty_tpl->tpl_vars['ap']->value['sub_time'];?>
</span>
				<span class="act-time">
					<span class="tvalue"><?php echo $_smarty_tpl->tpl_vars['ap']->value['time_last'];?>
</span>
					<span class="modify-time">修改</span>
				</span>
				<span class="name"><a href="index.php?a=user&uid=<?php echo $_smarty_tpl->tpl_vars['ap']->value['uid'];?>
" target="_blank" ><?php echo $_smarty_tpl->tpl_vars['ap']->value['name'];?>
</a></span>
				<span class="stu-num"><?php echo $_smarty_tpl->tpl_vars['ap']->value['stu_num'];?>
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
		<ul class="act_li signl" style="display:none;">
			<p class="action_bar" >
				<label>UID:<input type="radio" class="scondition" name="scondition" value="suid" /></label>
				<label>学号:<input type="radio" class="scondition" checked name="scondition" value="snum" /></label>
				<label>姓名:<input type="radio" class="scondition" name="scondition" value="snam" /></label>
				&nbsp;&nbsp;&nbsp;
				<input type="text" id="sconditionT" />
				&nbsp;&nbsp;&nbsp;	
				<a href="javascript:;" class="query_it method"  >查询</a>
				<span id="sconditionI" class="red" style="float:none;"></span>
			</p>
			
		</ul>
		<p class="pagebar" style="margin:20px auto;text-align:center;" >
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
	<script type="text/javascript">
		function forbidenByReason( j_id, reason , actionDOM){
			var url = './index.php?a=activities&m=4&ajax=2';
			var data = { 'j_id':j_id, 'reason':reason };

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

		$('.operate .goThrough').live('click',function(){
			var thisDOM = $(this);
			var join_id = thisDOM.parent().prevAll( '.id').text();
			var join_id = parseInt( join_id);
			if( isNaN( join_id)){
				alert( '用户选择失败！');
				return false;
			}
			var url = './index.php?a=activities&m=4&ajax=1';
			var data = { j_id:join_id };
			$.get( url, data,function( res){
				if( '1' == res){
					thisDOM.parent().parent().remove();
				}else{
					alert( res);
				}
			},'text');
		});
		$('.forbiden').live('click',function(){
			var thisDOM  = $(this);
			var join_id =  thisDOM.parent().prevAll('.id').text();
			join_id = parseInt( join_id);
			if( isNaN(join_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var reason_input = '<div style="position:absolute;width:160px;background:white;padding:5px;z-index:1;">理由：<textarea onfocus="this.innerHTML=\'\';" onblur="if(this.innerHTML == \'\' ) this.innerHTML=\'格式不规范\';" class="reason">格式不规范</textarea><a href="javascript:;" style="text-decoration:none;" onclick="forbidenByReason( '+join_id +',$(this).prev(\'textarea\').val(), $(this));" class="forbidenByReason btn">确定</a>&nbsp;&nbsp;&nbsp;<a href="javascript:;" style="text-decoration:none;" onclick="$(this).parent().remove();" class="btn">取消</a></div>';
			thisDOM.parent().append( reason_input);
		});
		$( '.delete').live('click',function(){
			if( !confirm('确认删除？\n操作不可恢复！'))return false;
			var thisDOM  = $(this);
			var join_id =  thisDOM.parent().prevAll('.id').text();
			join_id = parseInt( join_id);
			if( isNaN(join_id) ){
				alert( '获取申请ID失败！可能是浏览器不兼容。');
				return false;
			}
			var url  = './index.php?a=activities&m=4';
			var data = { ajax:3,j_id:join_id };
			$.get( url, data,function( res){
				res = parseInt( res);
					if( 1 == res){
						thisDOM.parent().parent().remove();
					}else{
						alert( res);
					}
			},'text');
		});
		
		$('#selectact').change(function(){
			var a_id = $(this).val();
			if( 0==a_id)
				window.location.href="index.php?a=activities&m=4";
			else
				window.location.href="index.php?a=activities&m=4&ionlychk="+a_id;
		});
		
		// 修改活动时间
		$('.act-time').live('mouseover',function(){
			$(this).children('.modify-time').css('visibility','visible');
		}).live('mouseout',function(){
			$(this).children('.modify-time').css('visibility','hidden');
		});;
		$('.act-time .modify-time').live('click',function(){
			var jid = $(this).parent('.act-time').prevAll('.id').text();
			var act_o = $(this).prev('.tvalue').text();
			var int_jid = parseInt(jid);
			if(isNaN(int_jid)){
				alert('操作失败，关键ID获得失败！');
				return false;
			}
			$(this).prev('.tvalue').empty().html('<input type="txt" size="3" maxsize="4" onblur="modifyTime( ' + int_jid + ', this.value)" value="'+act_o	+'" />');
			$(this).prev('.tvalue').focus()
		});
		
		function modifyTime( jid, v){
			var int_jid = parseInt(jid);
			if(isNaN(int_jid)){
				alert('操作失败，关键ID获得失败！');
				return false;
			}
			var int_v = parseInt(v);
			if(isNaN(int_v)){
				alert('应该输入一个数字。');
				return false;
			}
			
			var url = 'index.php?a=activities&m=4';
			var data = { ajax:4,mjid:int_jid,mto:int_v };
			$.get(url,data,function(res){
				if(res == 1){
					$('.jid'+int_jid).nextAll('.act-time').children('.tvalue').empty().text(int_v);
				}else
					alert(res);
			},'text');
		}
		
		/**查看某用户**/
		$('.query_it').click(function(){
			var mod = $('.scondition:checked').val();
			var qcondition = $('#sconditionT').val();
			if(undefined == mod ){
				$('#sconditionI').html('请选择要查询的形式。');
				return;
			}else if(undefined == qcondition || '' == qcondition){
				$('#sconditionI').html('请填写要查询的关键词。');
				return ;
			}
			
			var data = { ajax:5};
			if('snum'==mod)
				data.snum = qcondition;
			else if('snam' == mod)
				data.snam = qcondition;
			else if('suid' == mod)
				data.uid = qcondition;
			else{
				$('#sconditionI').html('请选择要查询的形式。');
				return;
			}
			var url = 'index.php?a=activities&m=4';
			
			$('#sconditionI').html('<img src="static/img/loading.gif" />正在进行查询。。。');
			$.get(url,data,function(res){
				$('.signl li').remove();
				$('.signl').append(res);
				$('#sconditionI').html('查询完毕！');
			},'html');
		});
	</script>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>