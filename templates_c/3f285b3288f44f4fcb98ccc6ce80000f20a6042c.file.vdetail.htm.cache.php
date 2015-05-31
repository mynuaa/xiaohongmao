<?php /* Smarty version Smarty 3.1.4, created on 2012-06-05 21:19:06
         compiled from "./templates/vdetail.htm" */ ?>
<?php /*%%SmartyHeaderCode:10289783954fce074a5763d5-66399527%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3f285b3288f44f4fcb98ccc6ce80000f20a6042c' => 
    array (
      0 => './templates/vdetail.htm',
      1 => 1338731303,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '10289783954fce074a5763d5-66399527',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'V' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce074a66b1d',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce074a66b1d')) {function content_4fce074a66b1d($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

<style type="text/css">
#ct div{
	float:none;
}
.title-cont{
background:#CBF3FB;
font-size:1.2em;
font-weight:bold;
height:22px;
text-align:center;
margin-top:10px;
margin-bottom:10px;
padding:10px 0;
}
.v-content{
margin:10px 0px ;
background:#EDF3F3;
padding:12px 15px;
min-height:300px;
}
.v-describe{
	padding:5px 0;
	text-align:center;
}
.v-reply{
	margin:8px 0;
	padding:12px 10px;
	width:950px;
	background:#FFFFFF;
}
</style>
<div id='main'>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>

	<div id="ct">
		<div  class="title-cont" >
			<span class="title"><?php echo $_smarty_tpl->tpl_vars['V']->value['title'];?>
</span>
		</div>
		<div class="v-describe" >
			<span class="v-time" >发布时间：</span><span ><?php echo $_smarty_tpl->tpl_vars['V']->value['time'];?>
</span>
			<span class="v-owner" >发布者：</span><span ><?php echo $_smarty_tpl->tpl_vars['V']->value['name'];?>
</span>
		</div>
		<div class="v-content">
			<?php echo $_smarty_tpl->tpl_vars['V']->value['content'];?>

		</div>
		<hr width="700" color="#AAAAAA" />
		<div class="v-reply">
		<?php if ($_smarty_tpl->tpl_vars['V']->value['reply']){?>
			<div>
				发布时间：<?php echo $_smarty_tpl->tpl_vars['V']->value['time'];?>

			</div>
			<div class="v-content" style="min-height:0;">
				<?php echo $_smarty_tpl->tpl_vars['V']->value['reply'];?>

			</div>
		<?php }else{ ?>
			<p>还没有回复。</p>
		<?php }?>
		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, null, array(), 0);?>
<?php }} ?>