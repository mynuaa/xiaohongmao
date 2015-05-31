<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 17:49:23
         compiled from "./templates/ndetail.htm" */ ?>
<?php /*%%SmartyHeaderCode:16646321674fd30950b78a49-53008492%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '77659a232201c1468d822775665aeb7b77903f83' => 
    array (
      0 => './templates/ndetail.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '16646321674fd30950b78a49-53008492',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fd30950ce2db',
  'variables' => 
  array (
    'N' => 0,
    'user' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fd30950ce2db')) {function content_4fd30950ce2db($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id='main'>
<style type="text/css">
.title{
font-size:18px;
margin:10px auto 10px 12px;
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
.n-detail{
padding:0px 12px;
margin-top:-20px;
text-align:center;
}
.n-content{
margin:10px 0px ;
background:#EDF3F3;
padding:12px 15px;
min-height:300px;
}
.delete{
	font-size:12px;
	float:right;
	margin-right:120px;
	margin-top:-40px;
	color:red;
}
#ct{
float:left;
width:800px;
margin-left:10px;
}
</style>
	<?php echo $_smarty_tpl->getSubTemplate ("leftmenu.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

	<div id="ct">
		<div class="title-cont" >
			<span class="title"><?php echo $_smarty_tpl->tpl_vars['N']->value['title'];?>
</span>
		</div>
		<?php if ($_smarty_tpl->tpl_vars['user']->value['adminid']==9){?>&nbsp;&nbsp;&nbsp;<a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['N']->value['nid'];?>
&del=1" onclick="return confirm('确认删除？\n此操作不可恢复！')" class="delete" >删除</a><?php }?>
		<div class="n-detail">
			<span >发布时间：</span><span ><?php echo $_smarty_tpl->tpl_vars['N']->value['time'];?>
</span>
			<span >发布者：</span><span ><?php echo $_smarty_tpl->tpl_vars['N']->value['hoster_name'];?>
</span>
		</div>
		<div class="n-content">
			<?php echo $_smarty_tpl->tpl_vars['N']->value['content'];?>

		</div>
	</div>
</div>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>