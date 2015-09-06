<?php
/*
登陆页
*/
//登陆验证
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
header('Location: /sso/?page=login&redirect_uri=' . base64_encode('/xiaohongmao/index.php'));
die();
include_once( './common/common.php');
	if ($core->user['uid'] != 0){
		if( 0==$core->user['adminid'])
		{
			header('location:./index.php?a=register');
		}
		errorOut( '您已经登录，不能重复登录！');
	}else if (isset($_POST['username']) && isset($_POST['password'])){
		if($_POST['username'] == 'test')
		{
			errorOut('用户不存在！');
		}
		list($uid, $username, $password, $email) = uc_user_login($_POST['username'], $_POST['password']);
		setcookie(COOKIE_NAME, '', -86400);
		if ($uid > 0)
		{//登陆成功
			// if( !$db->find("user", array('uid'=>$uid)))
			// {
				
			// }
			setcookie( COOKIE_NAME, uc_authcode( $uid."\t".$username, 'ENCODE') , time() + 86400);
			$ucsynlogin = uc_user_synlogin($uid);

			mentionMsg('./index.php?a=activities', $ucsynlogin.'即将进入活动列表');
		}elseif( $uid == -1){
			//登陆失败，密码错误
			errorOut('用户不存在，或者被删除');
		}elseif($uid == -2) {
			errorOut('密码错了');
		} else {
			errorOut('未定义');
		}
	}else{//登陆页面
		$method = 'login.htm';
	}
	

	$smarty->assign('title','登  陆 - '.SYSTEM_NAME);
	$smarty->display($method);
?>