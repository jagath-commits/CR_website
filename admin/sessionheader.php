<?php session_start();
include("../conn.php");

$CURRENTFILENAME = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);

if (isset($_SESSION['coderead_admin_session'])) {
	$uid = $_SESSION['coderead_admin_session'];
	$utype = "Admin";

	$STSCHK = $conn->query("SELECT `userid` FROM `users` WHERE active_status='Y' AND `userid`='$uid'");
	if($STSCHK->num_rows <= 0){
		unset($_SESSION['coderead_admin_session']);
		$uid = "0";
		header('location: index.php');
	}


} else {
	unset($_SESSION['coderead_admin_session']);
	$uid = "0";
	header('location: index.php');
}
