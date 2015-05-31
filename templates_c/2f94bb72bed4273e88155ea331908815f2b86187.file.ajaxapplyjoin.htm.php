<?php /* Smarty version Smarty 3.1.4, created on 2012-12-03 21:29:25
         compiled from "./templates/admin/ajaxapplyjoin.htm" */ ?>
<?php /*%%SmartyHeaderCode:207222245950bca935ecbf48-45185036%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2f94bb72bed4273e88155ea331908815f2b86187' => 
    array (
      0 => './templates/admin/ajaxapplyjoin.htm',
      1 => 1354445149,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '207222245950bca935ecbf48-45185036',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'join_list' => 0,
    'k' => 0,
    'ap' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_50bca936101d4',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_50bca936101d4')) {function content_50bca936101d4($_smarty_tpl) {?><?php  $_smarty_tpl->tpl_vars['ap'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['ap']->_loop = false;
 $_smarty_tpl->tpl_vars['k'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['join_list']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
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
	<li style="float:none;margin:20px;font-size:20px;">没有检索到相关结果。</li>
<?php } ?><?php }} ?>