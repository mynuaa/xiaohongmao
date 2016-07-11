<?php
header('Content-type: application/json;charset=utf-8');
(!isset($_POST['action']) || !isset($_POST['xhmid']) || !isset($_POST['access_token'])) && die('请求信息不完整');
require_once '../config/config.inc.php';
require_once '../config/db.inc.php';
require_once '../class/Db.class.php';
$db = new db($dbset);
unset($dbset);
$access_token = $_POST['access_token'];
$uid = $_POST['xhmid'];
$action = $_POST['action'];
$common_str = 'zfjxhm';
/*$verify = md5($uid . $common_str . $action);
if($access_token != $verify) {
	die('认证失败');
}*/
$action = $_POST['action'];
/*$filed = array( 'aid','hoster','type','time_beg', 'time_end','time_last','title');
			$sql_extend = " ORDER BY `time_end` DESC LIMIT {$pageBegin},{$pagesize};";
			if( $list = $db->select( 'activities', $condition, $filed, $sql_extend))
			{
				for($i=0;$i<count($list);$i++)
				{
					$list[$i]['time_beg'] = date( 'Y-m-d' ,$list[$i]['time_beg']);
					$list[$i]['time_end'] = date( 'Y-m-d' ,$list[$i]['time_end']);
				}
			}*/
switch ($action) {
	case 'search_info':
		$condition = array( 'uid'=>$uid);
		$filed = array( 'stu_num','name','sex','adminid','act_time');
		$info = $db->find( 'user', $condition, $filed);
		if(count( $info) > 0) {
			$return = json_encode($info);
			echo $return;
		}
		else {
			$return  = array( 'errcode'=>'9',
				'errmsg'=>'没有找到该用户');
			echo json_encode($return);
		}
		break;
	case 'search_sug':
		$condition = array( 'uid'=>$uid);
		$filed = array( 'stu_num','name','sex','adminid','act_time');
		$info = $db->find( 'user', $condition, $filed);
		if(count( $info) > 0) {
			$condition = array();
			$filed = array( 'vid','uid','title','content','reply','time','rtime');
			$info = $db->select( 'advises',$condition, $filed);
			if(count( $info) > 0) {
				echo json_encode($info);
			}
			else {
				$return  = array( 'errcode'=>'2',
					'errmsg'=>'没有任何意见');
				echo json_encode($return);
			}
		}
		else {
			$return  = array( 'errcode'=>$uid,
				'errmsg'=>'没有进入小红帽的权限');
			echo json_encode($return);
		}
		break;
	case 'reply_sug':
		$condition = array( 'uid'=>$uid);
		$filed = array( 'stu_num','name','sex','adminid','act_time');
		$time = time();
		$info = $db->find( 'user', $condition, $filed);
		if(count( $info) > 0) {
			(!isset($_POST['reply']) || !isset($_POST['vid'])) && die('请求信息不完整');
			$reply = $_POST['reply'];
			$vid = $_POST['vid'];
			if($info['adminid'] == 9){
				$data = array('reply'=>$reply,'rtime'=>$time);
				$condition = array('vid'=>$vid);
				$info = $db->update('advises',$data,$condition);
				if($info) {
					$return  = array( 'errcode'=>'0',
					'errmsg'=>'回复成功');
					echo json_encode($return);
				}
				else {
					$return  = array( 'errcode'=>'3',
					'errmsg'=>'回复失败');
					echo json_encode($return);
				}
			}
			else {
				$return  = array( 'errcode'=>'2',
				'errmsg'=>'你没有进入回复意见的权限');
				echo json_encode($return);
			}
		}
		else {
			$return  = array( 'errcode'=>$uid,
				'errmsg'=>'你没有进入小红帽的权限');
			echo json_encode($return);
		}
		break;
	case 'add_sug':
		$condition = array( 'uid'=>$uid);
		$filed = array( 'stu_num','name','sex','adminid','act_time');
		$info = $db->find( 'user', $condition, $filed);
		$time = time();
		if(count( $info) > 0) {
			(!isset($_POST['title']) || !isset($_POST['content'])) && die('请求信息不完整');
			$title = $_POST['title'];
			$content = $_POST['content'];
			$data = array('uid'=>$uid,'title'=>$title,'content'=>$content,'time'=>$time);
			$info = $db->insert('advises',$data);
			if($info) {
				$return  = array( 'errcode'=>'0',
				'errmsg'=>'发送成功');
				echo json_encode($return);
			}
			else {
				$return  = array( 'errcode'=>'3',
				'errmsg'=>'回复失败');
				echo json_encode($return);
			}
		}
		else {
			$return  = array( 'errcode'=>$uid,
				'errmsg'=>'没有进入小红帽的权限');
			echo json_encode($return);
		}
		break;
	/*case 'reconiz':
		$info = $db->find('user', ['uid' => '2'], ['name', 'stu_num', 'act_time', 'adminid']);
		if(count($info) > 0) {
			$return = json_encode($info);
			echo $return;
		}
		break;*/
	case 'search_notice':
		$condition = array( 'uid'=>$uid);
		$filed = array( 'stu_num','name','sex','adminid','act_time');
		$info = $db->find( 'user', $condition, $filed);
		if(count( $info) > 0) {
			$condition = array();
			$filed = array( 'nid','priority','title','content','status','type');
			$info = $db->select( 'notice',$condition, $filed);
			if(count( $info) > 0) {
				echo json_encode($info);
			}
			else {
				$return  = array( 'errcode'=>'2',
					'errmsg'=>'没有任何意见');
				echo json_encode($return);
			}
		}
		else {
			$return  = array( 'errcode'=>$uid,
				'errmsg'=>'没有进入小红帽的权限');
			echo json_encode($return);
		}
		break;
	case 'add_notice':
		$condition = array( 'uid'=>$uid);
		$filed = array( 'stu_num','name','sex','adminid','act_time');
		$time = time();
		$info = $db->find( 'user', $condition, $filed);
		if(count( $info) > 0) {
			if($info['adminid'] > 5){
				if($info['adminid'] == 9) {
					$status = 1;
				}
				else {
					$status = 0;
				}
				$time = time();
				(!isset($_POST['title']) || !isset($_POST['content']) || !isset($_POST['type'])) && die('请求信息不完整');
				$title = $_POST['title'];
				$content = $_POST['content'];
				$type = $_POST['type'];
				$data = array('uid'=>$uid,'title'=>$title,'content'=>$content,'time'=>$time,'status'=>$status,'type'=>$type);
				$info = $db->insert('notice',$data);
				if($info) {
					$return  = array( 'errcode'=>'0',
					'errmsg'=>'发布成功');
					echo json_encode($return);
				}
				else {
					$return  = array( 'errcode'=>'3',
					'errmsg'=>'发布失败');
					echo json_encode($return);
				}
			}
			else {
				$return  = array( 'errcode'=>'5',
				'errmsg'=>'你没有发布动态的权限');
				echo json_encode($return);
			}
		}
		else {
			$return  = array( 'errcode'=>$uid,
				'errmsg'=>'你没有进入小红帽的权限');
			echo json_encode($return);
		}
		break;
	default:
		# code...
		break;
}