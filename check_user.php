<?php
if(!defined('VOLUNTEER')) {
	exit('Access Denied');
}
$check_stu_num = $db->select( 'fulldata', array( 'xh'=>$db->escape($_GET['num']), 'xm'=>$db->escape($_GET['name'])), array('xh'));
if( count($check_stu_num) > 0) echo '1';
else if (preg_match('/^..(14|15).....$/', $_GET['num'])) echo '255';
else echo '0';

exit();