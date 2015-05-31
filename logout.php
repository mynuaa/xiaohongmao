<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
include './common/common.php';

setcookie( COOKIE_NAME, '', -86400);
$ucsynlogout = uc_user_synlogout();
mentionMsg( $_SERVER['PHP_SELF'],'成功退出登录。'.$ucsynlogout);
?>