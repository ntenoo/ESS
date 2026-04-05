<?php 
require_once("a_Header.php");

$action = isset($_GET['action']) ? $_GET['action'] : '';
$domain = $_SERVER['HTTP_HOST'];

if(!isset($action) || $action == "") CheckLoggedIn();

if($action == "banned") 
{
	print("<div class='block'>
			<div class='navbar navbar-inner block-header'>
				<div class='muted pull-left'>Error. You are banned.</div>
				</div>
			<div class='block-content collapse in'>
			<div class='span12'>");
			
	if(isset($_COOKIE['sessionID'])) 
	{
		$bandetails = mysql_query("SELECT * FROM `Bans` WHERE `Name` = '$userplayer'");
		while($row = mysql_fetch_array($bandetails)) 
		{
			$timefromdb = time();
			$timeleft   = $row['BanExpire'] - $timefromdb;
			$daysleft   = round((($timeleft / 24) / 60) / 60);
			
			if($row['BanExpire'] == -1 && $daysleft < 1) $banstatus = "Status: Permanent ban."; else $banstatus = "Status: $daysleft Day(s) left.";

			Error2("Name: $userplayer (".CheckLocation($row["IP"]).")<br>
						Banned by: ".$row["Reason"]."<br>
						Ban Time: ".$row["BanDate"]." / ".$row["BanTime"]."<br>
						Ban Reason: ".$row["Reason"]."<br>
						Banned IP: ".$row["IP"]." (Current IP: ".$_SERVER["REMOTE_ADDR"].")<br>
						$banstatus");
			Success("<i class='icon-flag'></i> If you want UnBan, visit the <a href='$forum_address'>forum</a>.");
		}
	}
	print("</div>
			</div>
			</div>");
}
if($action == "login") 
{
	$lUser = ""; $lPass = "";

	if(isset($_POST['seets2'])) 
	{
		$lUser 				= mysql_real_escape_string(stripslashes($_POST['Nickname2']));
		$lPass 				= mysql_real_escape_string(stripslashes($_POST['Password2']));
		
		$Query				= mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$lUser' AND `Password` = '$lPass'");
		$Rows				= mysql_num_rows($Query);
		
		if($Rows == 0) 
		{
			Error("<i class='icon-remove-sign'></i> Invalid credentials.");
		}
		else if($Rows != 0)
		{
			$row = mysql_fetch_array($Query);
			if(isset($_POST['rememberme2'])) 
			{
				$sesidx=uniqid(rand());
				$sesid=substr($sesidx, 0, 44);
				mysql_query("INSERT INTO `Sessions` VALUES (0, '$sesid', '".$row['Name']."', '".$row['Password']."')");					
				setcookie('sessionID', $sesid, 0, '/', "$domain");
			} 
			else 
			{
				$sesidx=uniqid(rand());
				$sesid=substr($sesidx, 0, 44);
				mysql_query("INSERT INTO `Sessions` VALUES (0, '$sesid', '".$row['Name']."', '".$row['Password']."')");					
				setcookie('sessionID', $sesid, time()+60*60*24*365, '/', "$domain");
			}
			Header("Location: ?action=my");
		}
		if(isset($_COOKIE['sessionID'])) Header('Location: ?action=my');
	}
	if(isset($_COOKIE['sessionID'])) Header('Location: ?action=my');
	?>
	<div class="block">
			<div class="navbar navbar-inner block-header">
				<div class="muted pull-left">Login</div>	
			</div>
			<div class="block-content collapse in">
			<div class="span12">
			<form action= "" method = "POST">
				<center>
					<b>Username:</b>
					<br>
					<input type="text" name="Nickname2" placeholder="Username">
					<br>
					<b>Password:</b>
					<br>
					<input type="password" name="Password2" placeholder="Password">			
					<br>
					<font size="2">Remember me: </font><input type='checkbox' name='rememberme2' value='1'><br><br>
					<button type = "submit" class="btn btn-success" name = "seets2"><i class="icon-lock"></i> Login</button>
					<button type = "reset" class="btn btn-warning"><i class="icon-remove"></i> Reset</button>
				</center>
			</form>	
		</div>
		</div>
		</div>
	<?php
}
if($action == "settings") 
{
	if(!isset($_COOKIE['sessionID'])) 
	{
		Header('Location: ?action=login');
	}
	$form_password = '<form action="" method="POST">		  
						<div class="control-group">
							<div class="controls">
								<div class="input-prepend">
									<span class="add-on"><i class="icon-edit"></i></span>
									<input class="span" id="inputIcon" type="password" name="currentpass" placeholder="Current Password"/>
								</div>
							</div>
						</div>
						<div class="control-group">
							<div class="controls">
								<div class="input-prepend">
									<span class="add-on"><i class="icon-edit"></i></span>
									<input class="span" id="inputIcon" type="password" name="newpass" placeholder="New Password"/>
								</div>
							</div>
						</div>
						<button type="submit" class="btn" name = "password"><i class="icon-edit"></i> Change</button>
					</form>';
					
		$form_email = '<form action="" method="POST">		  
						<div class="control-group">
							<div class="controls">
								<div class="input-prepend">
									<span class="add-on"><i class="icon-edit"></i></span>
									<input class="span" id="inputIcon" type="text" name="email" placeholder="Input your E-Mail"/>
								</div>
							</div>
						</div>
						<button type="submit" class="btn" name = "email2"><i class="icon-edit"></i> Change</button>
					</form>';
					
	$form_desc = '<form action="" method="POST">
							<div class="control-group">
								<div class="controls">
									<div class="input-prepend">
										<span class="add-on"><i class="icon-edit"></i></span>
										<input class="span" id="inputIcon" type="text" name="d1" placeholder="Description Line #1"/>
									</div>
								</div>
							</div>
						
							<div class="control-group">
								<div class="controls">
									<div class="input-prepend">
										<span class="add-on"><i class="icon-edit"></i></span>
										<input class="span" id="inputIcon" type="text" name="d2" placeholder="Description Line #2"/>
									</div>
								</div>
							</div>
							
							<div class="control-group">
								<div class="controls">
									<div class="input-prepend">
										<span class="add-on"><i class="icon-edit"></i></span>
										<input class="span" id="inputIcon" type="text" name="d3" placeholder="Description Line #3"/>
									</div>
								</div>
							</div>
							
							<button type="submit" class="btn" name = "description"><i class="icon-edit"></i> Submit</button>
						</form>';
	?>
	<div align='right'><a href='<?= $domainname ?>/account?action=my'>
		<button type="profile" class="btn"><i class="icon-user"></i> Profile</button></a></div>
	
	<div class="block">
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">Set Your Password</div>
		</div>
		<div class="block-content collapse in">
			<div class="span12">
	<?php
	if(isset($_POST['currentpass']) && isset($_POST['newpass'])) 
	{
		$currentpass = mysql_real_escape_string($_POST['currentpass']);
		$newpass = mysql_real_escape_string($_POST['newpass']);
		$getpass = mysql_query("SELECT * FROM `Accounts` WHERE Name = '$userplayer'");
		while($row = mysql_fetch_array($getpass)) 
		{
			$passworddb = $row["Password"];
		}
		if(empty($newpass) || empty($currentpass)) 
		{
			Error("Toate campurile trebuie completate!");
			echo $form_password;
		} 
		else if(strlen($newpass)<6 || strlen($newpass)>24) 
		{
			Error("Parola noua trebuie sa aiba intre 6 si 24 de caractere");
			echo $form_password;
		} 
		else if($currentpass != $passworddb) 
		{
			Error("Parola nu corespunde cu cea din baza de date!");
			echo $form_password;
		} 
		else if($currentpass == $passworddb || !empty($newpass) || !empty($currentpass) || strlen($newpass)>6 || strlen($newpass)<24) 
		{
			mysql_query("UPDATE `Sessions` SET `Password` = '$newpass' WHERE `SessID` = '$sesid'");
			mysql_query("UPDATE `Accounts` SET `Password` = '$newpass' WHERE `Name` = '$userplayer'");
			Success("Parola ta a fost actualizata!");
			echo $form_password;
		}
	} 
	else 
	{
		$q = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$userplayer'");
		while($row = mysql_fetch_array($q)) 
		{
			$password = $row["Password"];
		}
		echo $form_password;
	}
	?>
		</div>
		</div>
		</div>
		<div class="block">
		<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Set Your E-Mail</div>
		</div>
		<div class="block-content collapse in">
		<div class="span12">
		<?php
		if(isset($_POST['email'])) 
		{
			$email = mysql_real_escape_string($_POST['email']);
			$q2 = mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `E-Mail` = '$email'"));
			$q3 = mysql_query("SELECT * FROM `Accounts` WHERE `E-Mail` = '$email'");
			$row2 = mysql_fetch_array($q3);
			
			if($q2 && $userplayer != $row2["Name"]) 
			{
				Error("Alt user are setat acelas E-Mail!");
				echo $form_email;
			}
			if(empty($email)) 
			{
				Error("Toate campurile trebuie completate!");
				echo $form_email;
			} 
			else if(strlen($email)<3 || strlen($email)>24) 
			{
				Error("E-Mail-ul trebuie sa aiba intre 3 si 24 de caractere");
				echo $form_email;
			} 
			else if(!empty($email) || !empty($email) && $userplayer == $row2["Name"]) 
			{
				Success("E-Mail-ul tau a fost schimbat!");
				mysql_query("UPDATE `Accounts` SET `E-Mail` = LOWER('$email') WHERE `Name` = '$userplayer'");
				echo $form_email;
			}
		} 
		else 
		{
			echo $form_email;
		}
	?>
		</div>
		</div>
		</div>
		
	<div class="block">
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">Set Your Description</div>
		</div>
			<div class="block-content collapse in">
				<div class="span12">
	<?php
	if(isset($_POST['description'])) 
	{
		$d1 = mysql_real_escape_string($_POST['d1']);
		$d2 = mysql_real_escape_string($_POST['d2']);
		$d3 = mysql_real_escape_string($_POST['d3']);
		
		mysql_query("UPDATE `Accounts` SET `Description1` = '$d1', `Description2`= '$d2', `Description3` = '$d3' WHERE `Name` = '$userplayer'");

		Success("Your description has been updated: <br>
				<br>Description Line #1: $d1
				<br>Description Line #2: $d2
				<br>Description Line #3: $d3");
				
		echo $form_desc;
	} 
	else echo $form_desc;	
	echo "</div>
		  </div>
		  </div>";
}
if($action == "my")
{
	if(!isset($_COOKIE['sessionID'])) Header("Location: ?action=login");
	else
	{		
	?>
		<div class="block">
			<div class="navbar navbar-inner block-header">
				<div class="muted pull-left"><?= $userplayer ?> - Profile</div>	
			</div>
			<div class="block-content collapse in">
				<div class="span12">
			<div align="right">
			<a href="<?= $domainname ?>/account?action=logout">
			<button class="btn btn-danger"><i class="icon-remove"></i> Log Out</button></a>
			<a href="<?= $domainname ?>/account?action=settings">
			<button class="btn btn-success"><i class="icon-edit"></i> Settings</button></a>
			</div>
			<br>
		<?php 
		$PropName = ""; $Name = "";
		
		Success("You are now Logged In! Now you can set you password, description and a lot of many things from 'Settings' button."); 
		
		$QResult = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$userplayer'");
		$row = mysql_fetch_array($QResult);
		
		if($row["GangID"] != 0) $Skin = $row["GangSkin"];
		else $Skin = $row["FavSkin"];

		switch($row["Property"])
		{
			case 0: $HProp = "No"; break;
			default: 
			{
				$HProp = "Yes"; 
				$QPN = mysql_query("SELECT `PropName` FROM `Properties` WHERE `ID` = '".$row["Property"]."'");
				$RPName = mysql_result($QPN, 0, "PropName");
				$PropName = "(<font color='#007700'>$RPName</font>)";
				break;
			}
		}
		switch($row["House"])
		{
			case 0: $House = "No"; break;
			default: $House = "Yes"; break;
		}	
		if($row["GangID"] == 0) $Gang = "None";
		else 
		{
			$QGName = mysql_query("SELECT `GangName` FROM `Gangs` WHERE `ID` = '".$row["GangID"]."'");
			$Gang = mysql_result($QGName, 0, "GangName");
		}	
		?>							
			<div class="navbar navbar-inner block-header">
				<ul class="nav nav-pills">
					<li class="active"><a href="#status" data-toggle="tab"><i class="icon-home"></i> Status</a></li>
					<li class=""><a href="#userbar" data-toggle="tab"><i class="icon-user"></i> Userbar</a></li>
				</ul>
			</div>
			
			<div class="tab-content">
                    <div class="tab-pane active" id="status">
							<div class="block-content collapse in">
							<div class="span3">
							<center><span class="label"><?= $userplayer ?></span>
							<hr>
							<img src="<?= $domainname ?>/images/bigskins/<?= $Skin ?>.png" style="height:200px;">
							<hr>
								<?= $onoff_types[$row["LoggedIn"]] ?></center>
							</div>
							<div class="span9"><?php CheckIfBanned($Name); ?></div>
							<div class="span9">
							<table class="table table-bordered">
												
								<tr><td>Admin Level:</td>				<td><b><?= $row["Level"]; ?></b></td></tr>
								<tr><td>VIP Level:</td>					<td><b><?= $row["VIP"]; ?></b></td></tr>
								<tr><td>E-Mail:</td>					<td><b><?= $row["E-Mail"]; ?></b></td></tr>
								<tr><td>Location:</td>					<td><b><?= CheckLocation($row["IP"]); ?></b></td></tr>
								<tr><td>Hours:</td>						<td><b><?= $row["Hours"]; ?></b></td></tr>
								<tr><td>Minutes:</td>					<td><b><?= $row["Minutes"]; ?></b></td></tr>
								<tr><td>Respect:</td>					<td><b>+ <?= $row["Positive"]; ?><font color="red"> / </font>- <?= $row["Negative"]; ?></b></td></tr>
								<tr><td>Best Killing Spree:</td>		<td><b><?= $row["BestKillings"]; ?></b></td></tr>
								<tr><td>Kills:</td>						<td><b><?= $row["Kills"]; ?> (<font color="red"><?= CheckRank($row["Kills"], "Kills"); ?></font>)</b></td></tr>
								<tr><td>Deaths:</td>					<td><b><?= $row["Deaths"]; ?></b></td></tr>
								<tr><td>Score:</td>						<td><b><?= $row["Score"]; ?></b></td></tr>
								<tr><td>Coins:</td>						<td><b><?= $row["Coins"]; ?></b></td></tr>
								<tr><td>Credits:</td>					<td><b><?= $row['Credits']; ?></b></td></tr>
								<tr><td>Money:</td>						<td><b><font color="#007700"><?= $row["Cash"]; ?></font>$</b></td></tr>
								<tr><td>Property:</td>					<td><b><?= $HProp ?> <?= $PropName ?></b></td></tr>
								<tr><td>House:</td>						<td><b><?= $House ?></b></td></tr>
								<tr><td>Stunt Points:</td>				<td><b><?= $row["StuntScore"]; ?> (<font color="red"><?= CheckRank($row["StuntScore"], "StuntRank"); ?></font>)</b></td></tr>
								<tr><td>Drift Points:</td>				<td><b><?= $row["DriftScore"]; ?> (<font color="red"><?= CheckRank($row["DriftScore"], "DriftRank"); ?></font>)</b></td></tr>
								<tr><td>Race Points:</td>				<td><b><?= $row["RaceScore"]; ?> (<font color="red"><?= CheckRank($row["RaceScore"], "RaceRank"); ?></font>)</b></td></tr>
								<tr><td>Gang:</td>						<td><b><font color="#0077CC"><?= $Gang ?></font> | Rank: <?= $row["GangRank"];?> (<font color="red"><?= $ranks_types[$row["GangRank"]] ?></font>)</b></td></tr>
								<tr><td>Clan:</td>						<td><b><font color="#0077CC"><?= $row["ClanID"]; ?></font> | Rank: <?= $row["ClanRank"]; ?> (<font color="red"><?= $ranks_types[$row["ClanRank"]] ?></font>)</b></td></tr>
								<tr><td>Last Time Online:</td>			<td><b><?= $row["LastOn"]; ?></b></td></tr>
						
							
						  </table>
						  </div>
						  </div>
							
                    </div>
                                            
					<div class="tab-pane" id="userbar">
                         <br>        
						<center><img src="<?= $domainname ?>/includes/createsig?name=<?= $userplayer ?>&style=1"><br>
						<br>
							<b>Code: </b><input type="text" value="<?= $domainname ?>/includes/createsig?name=<?= $userplayer ?>&style=1" disabled/>
							
						</center>						
						<br>        
						<center><img src="<?= $domainname ?>/includes/createsig?name=<?= $userplayer ?>&style=2"><br>
						<br>
							<b>Code: </b><input type="text" value="<?= $domainname ?>/includes/createsig?name=<?= $userplayer ?>&style=2" disabled/>
										 
                    </div>
					</div>
					</div>
					</div>
					</div>
	<?php
	}	
}
if($action == "logout")
{
	$sessid = $_COOKIE['sessionID']; $page = "";
	$delete = mysql_query("DELETE FROM `Sessions` WHERE SessID='$sessid'");
	setcookie('sessionID', $sessid, time()-60*60*24*365, '/', ".$domain");
	header("Location: home");
}
require_once("a_Footer.php");
?>