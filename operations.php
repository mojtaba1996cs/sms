<?php
require_once('DBcon.php');
ob_start();
session_start();
session_regenerate_id(true);
Class Students extends DBConnection {
	public function __construct() {
		parent::__construct();
	}
public function save_student(){
    $username = $_POST['username'];
	$age = $_POST['age'];
	$class = $_POST['class'];
if(empty($username)|| empty($age) || empty($class)){
				return 3;
			} 
 $check = $this->conn->prepare("SELECT * FROM `students` where username = ?  " );
 $check->bind_param("s", $username);
 $check->execute();
 $check = $check->get_result()->num_rows;
		if($check > 0){
			return 2 ;
		}
$qry = $this->conn->prepare("INSERT INTO students (username, age, class) VALUES (?, ?, ?) ");
$qry->bind_param("sis", $username, $age, $class);
$qry2 = $qry->execute();
			if($qry2){
				$id=$qry->insert_id;
				$msg="تمت اضافة الطالب بنجاح";
				$_SESSION['msg'] = $msg;
                return 1;
    }else{
                return 3;
    }
}
public function delete_student(){
	    $id = $_POST['id'];
		$qry = $this->conn->prepare("DELETE  FROM students where id = ?");
		$qry->bind_param("i", $id);
		$qry->execute();
		if($qry){
            $msg="تم حذف الطالب بنجاح";
			$_SESSION['msg'] = $msg;
			return 1;
		}else{
			return 2;
		}
	}
public function edit_student(){
	$id = $_POST['id'];
    $username = $_POST['username'];
	$age = $_POST['age'];
	$class = $_POST['class'];
if(empty($username)|| empty($age) || empty($class)){
				return 3;
			}
$qry = $this->conn->prepare("UPDATE students SET username = ?, age = ?, class = ? WHERE id = ?");
$qry->bind_param("sisi", $username, $age, $class, $id);
		$qry2=	$qry->execute();
			if($qry2){
				$msg="تم تحديث بيانات الطالب بنجاح";
				$_SESSION['msg'] = $msg;
                return 1;
    }else{
                return 3;
    }
}

}
$students = new Students();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
switch ($action) {
	case 'save_student':
		echo $students->save_student();
	break;
	case 'delete_student':
		echo $students->delete_student();
	break;
	case 'edit_student':
		echo $students->edit_student();
	break;

}