<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
header('Location: /sso/?action=logout&redirect_uri=L3hpYW9ob25nbWFvL2luZGV4LnBocA==');
die();
include './common/common.php';

setcookie( COOKIE_NAME, '', -86400);
$ucsynlogout = uc_user_synlogout();
mentionMsg( $_SERVER['PHP_SELF'],'成功退出登录。'.$ucsynlogout);
?>