<?php

define('UC_CONNECT', 'mysql');				// 连接 UCenter 的方式: mysql/NULL, 默认为空时为 fscoketopen()
							// mysql 是直接连接的数据库, 为了效率, 建议采用 mysql

//数据库相关 (mysql 连接时, 并且没有设置 UC_DBLINK 时, 需要配置以下变量)
define('UC_DBHOST', 'localhost');
// define('UC_DBUSER', 'rexskz');
// define('UC_DBPW', '2147483647');
define('UC_DBUSER', 'ucenter');
define('UC_DBPW', '875cede5244a6d');
define('UC_DBNAME', 'ucenter');
define('UC_DBCHARSET', 'utf8');
define('UC_DBTABLEPRE', '`ucenter`.');// UCenter 数据库表前缀
define('UC_DBCONNECT', '0');

//通信相关
define('UC_KEY', 'a1cf7be76b18ecdd7397a6c67265d078');// 与 UCenter 的通信密钥, 要与 UCenter 保持一致
// I am just a volunteer. =(MD5)=> KEY .关乎系统安全。不要轻易泄露

define('UC_API', 'http://my.nuaa.edu.cn/ucenter');	// UCenter 的 URL 地址, 在调用头像时依赖此常量
define('UC_CHARSET', 'utf-8');				// UCenter 的字符集
define('UC_IP', '');					// UCenter 的 IP, 当 UC_CONNECT 为非 mysql 方式时, 并且当前应用服务器解析域名有问题时, 请设置此值
define('UC_APPID', '3');					// 当前应用的 ID
define('UC_PPP', '20');

define('COOKIE_NAME', '736919225');
