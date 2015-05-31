<?php /* Smarty version Smarty 3.1.4, created on 2015-01-17 17:56:49
         compiled from "./templates/default.htm" */ ?>
<?php /*%%SmartyHeaderCode:1586752344fce12ea789b56-96283003%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '42d8cf5d11a472fdf97ffa5ac0924921b7100a4e' => 
    array (
      0 => './templates/default.htm',
      1 => 1421463176,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '1586752344fce12ea789b56-96283003',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce12ea90142',
  'variables' => 
  array (
    'nlist' => 0,
    'n' => 0,
    'rlist' => 0,
    'r' => 0,
    'vlist' => 0,
    'alist' => 0,
    'act' => 0,
    'HOSTER' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce12ea90142')) {function content_4fce12ea90142($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("header.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<style type="text/css">
.main-acts{
	 margin-top:10px;
	 float:right;
	 width:600px;
	 padding-left: 20px;
	 height:260px;
	 margin-left:10px;
 }
 .main-acts li{
	 height:22px;
	 line-height:22px;
	 padding:4px 0;
	 overflow:hidden;
 }
 .scroll{
	 overflow:hidden;
 	 height:240px;
 }
 .main-acts .hoster{
	 float:right;
	 width:120px;
	 display:inline;
	 text-align:center;
	 margin-right:10px;
	 overflow:hidden;
 }
.main-advise, .main-notice{
	float:left;
	width:300px;
	height:120px;
	margin-top:12px;
	margin-left:5px;
	overflow:hidden;
}
.main-notice{ height:180px; }
.main-notice .list-title{
	width:300px;
	background:url(./static/img/bar/2.png);
	background-repeat:no-repeat;
}
.main-advise .list-title{
	width:300px;
	background:url(./static/img/bar/3.png);
	background-repeat:no-repeat;
}
.main-acts .list-title{
	background:url(./static/img/bar/4.png);
	background-repeat:no-repeat;
}
.main-left-panel{ float:left;width:300px;overflow:hidden;margin:0; }
ul .time{
float:right;
display:inline;
margin-right:15px;
}
ul .title
{
float:left;
display:inline;
}
.n-list li
{
	width:100%;
	clear:both;
}
.f_r{ float:right; }
.list-title{ color:black;font-size:16px; }
.list-title a{ color:#222;font-size:16px;line-height:16px;decoration:none; }
.list-title a:hover{ color:#CC0000; }
</style>
<div id="main" style="height:280px;" class="clear-after">
		<div class="main-left-panel">
			<div class="main-notice" class="clear-after">
				<p class="list-title" ><a href="./index.php?a=notice" id="n_title">公告</a><a href="./index.php?a=notice" class="f_r">更多...</a></p>
				<ul class="n-list cls" id="n_li" >
					<?php  $_smarty_tpl->tpl_vars['n'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['n']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['nlist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['n']->key => $_smarty_tpl->tpl_vars['n']->value){
$_smarty_tpl->tpl_vars['n']->_loop = true;
?>
						<li class="cls"><span class="title"><a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['n']->value['nid'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
" ><?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
</a></span><span class="time"><?php echo $_smarty_tpl->tpl_vars['n']->value['time'];?>
</span></li>
					<?php } ?>
				</ul>
				<ul class="n-list cls" id="r_li" style="display:none;" >
					<?php  $_smarty_tpl->tpl_vars['r'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['r']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['rlist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['r']->key => $_smarty_tpl->tpl_vars['r']->value){
$_smarty_tpl->tpl_vars['r']->_loop = true;
?>
						<li class="cls"><span class="title"><a href="./index.php?a=notice&nid=<?php echo $_smarty_tpl->tpl_vars['r']->value['nid'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['r']->value['title'];?>
" ><?php echo $_smarty_tpl->tpl_vars['r']->value['title'];?>
</a></span><span class="time"><?php echo $_smarty_tpl->tpl_vars['r']->value['time'];?>
</span></li>
					<?php } ?>
				</ul>
			</div>
			<div class="main-advise">
				<p class="list-title"><a href="./index.php?a=advice">意见箱</a><a href="./index.php?a=advice" class="f_r">更多...</a></p>
				<ul class="a-list cls" id="a_li" >
					<?php  $_smarty_tpl->tpl_vars['n'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['n']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['vlist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['n']->key => $_smarty_tpl->tpl_vars['n']->value){
$_smarty_tpl->tpl_vars['n']->_loop = true;
?>
						<li class="cls"><span class="title"><a href="./index.php?a=advice&vid=<?php echo $_smarty_tpl->tpl_vars['n']->value['vid'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
" ><?php echo $_smarty_tpl->tpl_vars['n']->value['title'];?>
</a></span><span class="time"><?php echo $_smarty_tpl->tpl_vars['n']->value['time'];?>
</span></li>
					<?php } ?>
				</ul>
			</div>
		</div>
		<div class="main-acts" class="clear-after">
			<p class="list-title"><a href="./index.php?a=activities">最近活动</a><a href="./index.php?a=activities" class="f_r">更多...</a></p>
			<ul class="act_li scroll" id="act_li">
				<?php  $_smarty_tpl->tpl_vars['act'] = new Smarty_Variable; $_smarty_tpl->tpl_vars['act']->_loop = false;
 $_from = $_smarty_tpl->tpl_vars['alist']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
foreach ($_from as $_smarty_tpl->tpl_vars['act']->key => $_smarty_tpl->tpl_vars['act']->value){
$_smarty_tpl->tpl_vars['act']->_loop = true;
?>
				<li><span class="title"><a href="index.php?a=activities&aid=<?php echo $_smarty_tpl->tpl_vars['act']->value['aid'];?>
" target="_blank" title="<?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
" ><?php echo $_smarty_tpl->tpl_vars['act']->value['title'];?>
</a></span>
				<span class="time"><?php echo $_smarty_tpl->tpl_vars['act']->value['time'];?>
</span>
					<span class="hoster" title="<?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
" ><?php echo $_smarty_tpl->tpl_vars['HOSTER']->value[$_smarty_tpl->tpl_vars['act']->value['hoster']];?>
</span>
				</li>
				<?php }
if (!$_smarty_tpl->tpl_vars['act']->_loop) {
?>
					<div style="float:none;margin:100px 0 0 180px;font-size:35px;">暂时没有活动！</div>
				<?php } ?>
			</ul>
		</div>
</div>
<script type="text/javascript" >
var animate=1;
$('.input-text').focus(function(){
	$(this).css('background-position', '0 0');
});
$('.input-text').blur(function(){
	$(this).css('background-position', '0 51px');
	if($(this).val() != ""){
		$(this).prev('label').empty()
	}
});
function toggleNotice(){
	if(animate==1)
	if($("#n_li").css("display")=="none")
	{
		$("#n_li").show();
		$("#r_li").hide();
		$("#n_title").html("公告");
	}
	else
	{
		$("#n_li").hide();
		$("#r_li").show();
		$("#n_title").html("往期回顾");
	}
}
$(function(){
	$(".n-list").hover(function () {
		animate=0;},function(){
			animate=1;});
	setInterval("toggleNotice()",3000);
});
(function(A){
   function _ROLL(obj){
      this.ele = document.getElementById(obj);
   this.interval = false;
   this.currentNode = 0;
   this.passNode = 0;
   this.speed = 100;
   this.childs = _childs(this.ele);
   this.childHeight = parseInt(_style(this.childs[0])['height']);
       addEvent(this.ele,'mouseover',function(){
            window._loveYR.pause();
           });
    addEvent(this.ele,'mouseout',function(){
            window._loveYR.start(_loveYR.speed);
           });
   }
   function _style(obj){
     return obj.currentStyle || document.defaultView.getComputedStyle(obj,null);
   }
   function _childs(obj){
   var childs = [];
   for(var i=0;i<obj.childNodes.length;i++){
   var _this = obj.childNodes[i];
   if(_this.nodeType===1){
   childs.push(_this);
   }
   }   
   return childs;
   }
 function addEvent(elem,evt,func){
    if(-[1,]){
     elem.addEventListener(evt,func,false);   
    }else{
     elem.attachEvent('on'+evt,func);
    };
 }
 function innerest(elem){
      var c = elem;
   while(c.childNodes.item(0).nodeType==1){
       c = c.childNodes.item(0);
   }
   return c;
 }
   _ROLL.prototype = {
      start:function(s){
           var _this = this;
     _this.speed = s || 100;
        _this.interval = setInterval(function(){
          _this.ele.scrollTop += 1;
       _this.passNode++;
       if(_this.passNode%_this.childHeight==0){
          var o = _this.childs[_this.currentNode] || _this.childs[0];
          _this.currentNode<(_this.childs.length-1)?_this.currentNode++:_this.currentNode=0;
          _this.passNode = 0;
          _this.ele.scrollTop = 0;
          _this.ele.appendChild(o);
       }
        },_this.speed);
   },
   pause:function(){
   var _this = this;
      clearInterval(_this.interval);
   }
   }
    A.marqueen = function(obj){ A._loveYR = new _ROLL(obj); return A._loveYR; }
})(window);
function scroll( DOM_id)
{
	if($("#"+DOM_id+" li").length < 6){
		return false;
	}
	marqueen( DOM_id).start( 100);
}
//scroll('act_li');
</script>
<?php echo $_smarty_tpl->getSubTemplate ("footer.htm", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
<?php }} ?>