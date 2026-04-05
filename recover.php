<?php require_once("a_Header.php"); ?>

<div class="block">
		<div class="navbar navbar-inner block-header">
            <div class="muted pull-left">Recover</div>
        </div>

<div class="block-content collapse in">
	<div class="span12">
<?php
if(!isset($_POST["nick"]))
{ 
?>
		<form action= "" method = "POST">
			<center>
				<b>Input your SA:MP Account <font color="red">Name</font> if you want to reset the password:</b>
				<br>
				<br>
				<input type="text" name="nick" placeholder="Your Nickname">
				<br>
				<br>
				<button type = "submit" class="btn btn-warning"><i class="icon-edit"></i> Send Mail</button>
			</center>
		</form>	

<?php
}
if(isset($_POST["nick"]))
{
	error_reporting(2);
	$nick = mysql_real_escape_string($_POST["nick"]);
	
	$getpass = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$nick'");
	while($row = mysql_fetch_array($getpass))
	{
		$password = $row["Password"];
		$name = $row["Name"];
		$email = $row["E-Mail"];
	}
	
	$getrows = mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$nick'"));
	if($getrows != 0)
	{
		$site = $_SERVER['HTTP_HOST'];
		$ipaddress = $_SERVER['REMOTE_ADDR'];
		$now = date("j/n/Y H:i");
		
		$to = $email;
		$subject = "New password request.";
		$message = "You have sent a request for a new password, as the computer say, the request has been sent from the IP ".$ipaddress." at ".$now.".\n\nYour current password is: ".$password." .\n\nIf you think this is a mistake, please ignore this message. \n\nRegards, ".$server_name." team.";			
		$headers = "From: noreply@$site";
		
		mail($to, $subject, $message, $headers);
		
		echo "<center><b>A link to reset your password has been sent at $email. Check your inbox soon.</b></center>";
	}
	if($email == "changeme@etrion.ro")
	{
		Error("You current e-mail address is changeme@etrion.ro, change your e-mail on account setting page.");
	}
}

?>
		
</div>
</div>
</div>
	
<?php require_once("a_Footer.php"); ?>