<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
if (preg_match('/^..(14|15).....$/', $_GET['num'])) exit(255);
$check_stu_num = $db->select( 'fulldata', array( 'xh'=>$db->escape($_GET['num']), 'xm'=>$db->escape($_GET['name'])), array('xh'));
if( count($check_stu_num) > 0) exit(1);
else exit(0);
