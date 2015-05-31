<?php
class db {
	public $conn;
	public static $sql;
	public static $instance=null;
	function __construct( $dbset = null){
		if( null ==$dbset)
		{
			$dbset = array(
				'host'=>'localhost',
				'user'=>'root',
				'password'=>'root',
				'datebase'=>'test'
			);
		}
		$this->connect( $dbset);
		self::$instance = $this;
	}
	public function connect( $dbset)
	{
		$this->conn = mysql_connect($dbset['host'],$dbset['user'],$dbset['password']);
		if(!mysql_select_db($dbset['database'],$this->conn)){
			exit( 'DATABASE CONNECT FAILED !');
		}
		mysql_query('set names utf8',$this->conn);
	}
	public static function getInstance(){
		if(is_null(self::$instance)){
			self::$instance = new db;
		}
		return self::$instance;
	}
	/**
	 * 构造原生模式供使用
	 */
	public function query( $s)
	{
		self::$sql = $s;
		$result=mysql_query( self::$sql,$this->conn);
		return $result;
	}
	/**
	 * 查询数据库
	 */
	public function select($table,$condition=array(),$field = array(),$exten=''){
		$where='';
		if(!empty($condition)){
			
			foreach($condition as $k=>$v){
				$where.="`".$k."`='".$v."' and ";
			}
			$where='where '.$where .'1=1';
		}
		$fieldstr = '';
		if(!empty($field)){
			
			foreach($field as $k=>$v){
				$fieldstr.= '`'.$v.'`,';
			}
			 $fieldstr = rtrim($fieldstr,',');
		}else{
			$fieldstr = '*';
		}
		self::$sql = "select {$fieldstr} from `{$table}` {$where} {$exten}";
		$result=mysql_query(self::$sql,$this->conn);
		if( !$result)
			return false;
		$resuleRow = array();
		$i = 0;
		while($row=mysql_fetch_assoc($result)){
			foreach($row as $k=>$v){
				$resuleRow[$i][$k] = $v;
			}
			$i++;
		}
		return $resuleRow;
	}
	// 查询一条记录
	public function find( $table,$condition=array(),$field = array(),$exten=''){
		$result = $this->select( $table,$condition,$field,$exten);
		if( isset( $result[0]))
			return $result[0];
		else
			return $result;
	}
	/**
	 * 添加一条记录
	 */
	 public function insert($table,$data){
	 	$values = '';
	 	$datas = '';
	 	foreach($data as $k=>$v){
	 		$values.='`'.$k.'`,';
	 		$datas.="'$v'".',';
	 	}
	 	$values = rtrim($values,',');
	 	$datas  = rtrim($datas,',');
	 	self::$sql = "INSERT INTO  `{$table}` ({$values}) VALUES ({$datas})";
		return mysql_query(self::$sql);
	 }
	 /**
	  * 修改一条记录
	  */
	public function update($table,$data,$condition=array()){
		$where='';
		if(!empty($condition)){
			
			foreach($condition as $k=>$v){
				$where.="`".$k."`='".$v."' and ";
			}
			$where='where '.$where .'1=1';
		}
		$updatastr = '';
		if(!empty($data)){
			foreach($data as $k=>$v){
				$updatastr.= "`".$k."`='".$v."',";
			}
			$updatastr = 'set '.rtrim($updatastr,',');
		}
		self::$sql = "update `{$table}` {$updatastr} {$where}";
		return mysql_query(self::$sql);
	}
	/**
	 * 删除记录
	 */
	 public function delete($table,$condition){
	 	$where='';
		if(!empty($condition)){
			
			foreach($condition as $k=>$v){
				$where.=$k."='".$v."' and ";
			}
			$where='where '.$where .'1=1';
		}
		self::$sql = "delete from `{$table}` {$where}";
		return mysql_query(self::$sql);
		
	 }
	// 字符安全过滤方法
	public function escape( $s)
	{
		return mysql_real_escape_string( $s);
	}
	public static function getLastSql(){
		echo self::$sql;
	}
}
