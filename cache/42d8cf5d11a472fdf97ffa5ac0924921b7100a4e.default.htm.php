<?php /*%%SmartyHeaderCode:14307082844fce03717aa9e0-28675807%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '42d8cf5d11a472fdf97ffa5ac0924921b7100a4e' => 
    array (
      0 => './templates/default.htm',
      1 => 1338899593,
      2 => 'file',
    ),
    '392c227f1c93bb5c160057a309217e6bb3639f8c' => 
    array (
      0 => './templates/header.htm',
      1 => 1338731302,
      2 => 'file',
    ),
    '9b1f47c9c951427837eb500c7a8e6b411e31a13d' => 
    array (
      0 => './templates/footer.htm',
      1 => 1338731302,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '14307082844fce03717aa9e0-28675807',
  'version' => 'Smarty 3.1.4',
  'unifunc' => 'content_4fce11feec8de',
  'has_nocache_code' => false,
  'cache_lifetime' => 3600,
),true); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_4fce11feec8de')) {function content_4fce11feec8de($_smarty_tpl) {?><!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="Author" content="纸飞机技术部" />
		<title>首页 - 志愿服务认证管理系统</title>

				<link rel="stylesheet" type="text/css" href="./static/css/default.css" />
						<script type="text/javascript" src="./static/js/jquery-1.6.3.min.js" ></script>
				<script type="text/javascript" src="./static/js/func.lib.js" ></script>
			</head>
	<body>
		<div id="hd">
			<div id="web_name">
			</div>
			<div id="menu" class="menu" >
				<ul>
										<li class="over" ><a href="?a=homepage" ><span>首 页</span></a></li>
										<li  ><a href="?a=activities" ><span>志愿活动</span></a></li>
										<li  ><a href="?a=notice" ><span>公告</span></a></li>
										<li  ><a href="?a=advice" ><span>意见箱</span></a></li>
										<li  ><a href="?a=reconiz" target="_blank"><span>服务认证</span></a></li>
										<li  ><a href="?a=about" ><span>导 航</span></a></li>
									</ul>
								<span class="ext_menu">
					<span><a href='/member.php?mod=register'>注册</a></span> 
					<span><a href="index.php?a=login">登陆</a></span>	
				</span>
								<div class="cls"></div>
			</div>
		</div>
		<div id="ct_main" >
<style type="text/css">
.main-acts{
	 margin-top:10px;
	 float:right;
	 width:600px;
	 padding-left: 20px;
	 height:200px;
	 margin-left:10px;
 }
 .main-acts li{
	 height:22px;
	 line-height:22px;
 }
 .scroll{
	 overflow:hidden;
 	 height:200px;
 }
 .main-acts .hoster{
	 float:right;
	 width:120px;
	 display:inline;
	 text-align:center;
	 margin-right:10px;
 }
.main-advise, .main-notice{
	float:left;
	width:300px;
	height:120px;
	margin-top:12px;
	margin-left:5px;
	overflow:hidden;
}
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
.list-title{ color:black;font-size:16px; }
</style>
<div id="main" style="height:280px;" class="clear-after">
		<div class="main-left-panel">
			<div class="main-notice" class="clear-after">
				<p class="list-title" >公告</p>
				<ul class="n-list cls" id="n_li" >
											<li class="cls"><span class="title"><a href="./index.php?a=notice&nid=3">第二次验收</a></span><span class="time">2012-06-05</span></li>
											<li class="cls"><span class="title"><a href="./index.php?a=notice&nid=2">第一次验收</a></span><span class="time">2012-06-05</span></li>
											<li class="cls"><span class="title"><a href="./index.php?a=notice&nid=1">系统开放使用</a></span><span class="time">2012-06-03</span></li>
									</ul>
			</div>
			<div class="main-advise">
				<p class="list-title">意见箱</p>
				<ul class="n-list cls" id="n_li" >
											<li class="cls"><span class="title"><a href="./index.php?a=advice&vid=25">还是有问题</a></span><span class="time">2012-06-05</span></li>
											<li class="cls"><span class="title"><a href="./index.php?a=advice&vid=24">表情 看不到么？？？</a></span><span class="time">2012-06-05</span></li>
											<li class="cls"><span class="title"><a href="./index.php?a=advice&vid=23">也很好办啊！</a></span><span class="time">2012-06-03</span></li>
									</ul>
			</div>
		</div>
		<div class="main-acts" class="clear-after">
			<p class="list-title">最近活动</p>
			<ul class="act_li scroll" id="act_li">
								<li><span class="title"><a href="index.php?a=activities&aid=2" target="_blank" >江宁区志愿服务活动</a></span>
				<span class="time">2012-06-03</span>
					<span class="hoster" >青工部</span>
				</li>
								<li><span class="title"><a href="index.php?a=activities&aid=1" target="_blank" >双选会</a></span>
				<span class="time">2012-06-03</span>
					<span class="hoster" >青工部</span>
				</li>
							</ul>
		</div>
</div>
<script type="text/javascript" >
$('.input-text').focus(function(){
	$(this).css('background-position', '0 0');
});
$('.input-text').blur(function(){
	$(this).css('background-position', '0 51px');
	if($(this).val() != ""){
		$(this).prev('label').empty()
	}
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
scroll('act_li');
</script>
</div>
<div id="ft">
	<hr/>
	<div id="site_info" >
		<div class="row" style="font-weight:900;font-size:1.1em;" >共青团南京航空航天大学委员会</div>
		<div class="row">
			<span>
				Powered by:
					<span id="my_tech">
						<a	href="http://my.nuaa.edu.cn" target="_blank" >纸飞机南航青年网络社区</a>
					</span>
			</span>
		</div>
	</div>
</div>
<script type="text/javascript">
jQuery(function($){
	
});
</script>
</body></html><?php }} ?>