<?php
	session_start();
	require_once("dbconnect.php");
	$uname=mysql_real_escape_string($_REQUEST['un']);
	$upass=mysql_real_escape_string($_REQUEST['ps']);
	$vCnt=mysql_result(mysql_query("select count(*) from user where username='$uname' and password='$upass'"),0,0);
	if($vCnt!=0)
	{
		
		
		$_SESSION['user']=$uname;
		
?>
<script>
	window.location.href="main-page.php";
</script>
<?php		
	}
	else
	{
?>
<script>
	window.location.href="index.php?Invalid Username or Password !!!";
</script>
<?php			
	}
?>