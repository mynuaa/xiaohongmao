<?php /* Smarty version Smarty 3.1.4, created on 2015-01-19 04:29:16
         compiled from "./templates/admin/vdetail.htm" */ ?>
<?php /*%%SmartyHeaderCode:3919101944fd46bdbdd9858-22370265%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '89eb5383ef2bfe3b308c82933913296e1eb73d63' => 
    array (
      0 => './templates/admin/vdetail.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '3919101944fd46bdbdd9858-22370265',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fd46bdc0524c',
  'variables' => 
  array (
    'V' => 0,
    'R' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fd46bdc0524c')) {function content_4fd46bdc0524c($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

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
padding:20px 15px;
width:780px;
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
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<div id="ct">
		<div class="title-cont" >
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
		<?php if ($_smarty_tpl->tpl_vars['R']->value){?><p><a href="./index.php?a=advice&vid=<?php echo $_smarty_tpl->tpl_vars['V']->value['vid'];?>
&reply=1">修改回复</a></p><?php }?>
			<div>
				发布时间：<?php echo $_smarty_tpl->tpl_vars['V']->value['rtime'];?>

			</div>
			<div class="v-content" style="min-height:0;">
				<?php echo $_smarty_tpl->tpl_vars['V']->value['reply'];?>

			</div>
		<?php }else{ ?>
			<?php if ($_smarty_tpl->tpl_vars['R']->value){?><p><a href="./index.php?a=advice&vid=<?php echo $_smarty_tpl->tpl_vars['V']->value['vid'];?>
&reply=1">回复</a></p><?php }?>
			<p>还没有回复。</p>
		<?php }?>
		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>