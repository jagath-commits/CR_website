<?php	session_start();

		if(isset($_SESSION['coderead_admin_session']))
		{
		  unset($_SESSION['coderead_admin_session']);
		}
		
		header("Location: index.php");
		exit();
?>