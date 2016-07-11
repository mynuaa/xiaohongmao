<?php
require_once '../config/config.inc.php';
require_once '../config/db.inc.php';
require_once '../class/Db.class.php';
$db = new db($dbset);
unset($dbset);

require_once '../config/config_ucenter.inc.php';
require_once '../uc_client/client.php';
require_once '../class/core.class.php';
include_once './common/common.php';
$core = new core() ;

require '../smarty/Smarty.class.php';
$smarty = new Smarty();
$smarty->setTemplateDir('../templates/');
$smarty->setCompileDir('../templates_c/');
$smarty->setConfigDir('../configs/');
$smarty->setCacheDir('../cache/');
$smarty->debugging = false;
$smarty->caching = false;

$action = 'homepage';
$filed = array( 'aid','hoster','type','time_beg', 'time_end','time_last','title');
			$sql_extend = "";
			if( $list = $db->select( 'activities', $condition, $filed, $sql_extend))
			{
				echo 1;
				for($i=0;$i<count($list);$i++)
				{
					$list[$i]['time_beg'] = date( 'Y-m-d' ,$list[$i]['time_beg']);
					$list[$i]['time_end'] = date( 'Y-m-d' ,$list[$i]['time_end']);
				}
			}
			else{
				echo 0;
			}
			