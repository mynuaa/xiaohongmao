<?php
//  adminid说明：
//		0 =>  游客
//		1 =>  纸飞机用户
//		2 =>  补充过信息的用户
//  	3 =>  注册且审核通过用户
//  	6 =>  学院管理员
//  	9 =>  [最高管理员]
//  	其他 =>  预留
// ----------------------
class core
{
	var $init = false;
	var $user = array();
	var $menu = array();
	var $leftmenu = array();

	function __construct(){
		$this->init_config();
		$this->init_session();
		print_r($this->user);//exit();
		$this->init_user();
		$this->init_menu();
		$this->init = true;
	}
	function init_config(){
		global $config;
		$this->config = $config;
	}
	function init_session(){	
		if(!empty($_COOKIE[COOKIE_NAME])) {
			list($this->user['uid'], $this->user['username']) = explode("\t", uc_authcode($_COOKIE[COOKIE_NAME], 'DECODE'));
		} else {
			$this->user = array(
				'uid'=>0,
				'username'=>''
			);
		}
	}
	function init_user(){
		global $db;
		if($this->user['uid'] && is_numeric($this->user['uid']))
		{
			$uid = intval($this->user['uid']);
			$u_info = $db->find( 'user',
						array( 'uid'=>$uid),
						array( 'name','stu_num' ,'act_time','adminid')
					);
			if ( empty($u_info)){
				$this->user['name'] = '[未填写]';
				$this->user['stu_num'] = '0';
				$this->user['adminid'] = '0';
				$this->user['act_time'] = '0';
				
			}else{
				if($this->user['username'] == $u_info['name'])
				{
					$this->user['name'] = $u_info['name'];
					$this->user['stu_num'] = $u_info['stu_num'];
					$this->user['adminid'] = $u_info['adminid'];
					$this->user['act_time'] = $u_info['act_time'];
				}
				else
				{
					setcookie( COOKIE_NAME, '', -1);
				}
			}
		}else{
			$this->user = array(
							'uid' => '0',
							'name'=>'0',
							'stu_num' => '0',
							'adminid' => '0',
							'act_time'=> '0'
							);
		}
	}
	function init_menu(){
		if( $this->user['adminid'] <= 5)
		{
			$this->menu = $this->config['menu'];
			$this->leftmenu = $this->config['leftmenu'];
		}else if( $this->user['adminid'] <= 8)
		{
			$this->menu = $this->config['menuM'];
			$this->leftmenu = $this->config['leftmenuM'];
		}else if( 9 == $this->user['adminid'])
		{
			$this->menu = $this->config['M'];
			$this->leftmenu = $this->config['LM'];
		}
	}	
}
?>
