<?php require_once("a_Header.php"); ?>

<div class="block">
	
<?php
if(!isset($_GET["player"]))
{
?>
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">View player statistics</div>
	</div>
		<center>
			<form action = "playerstats" method = "GET">		
				<img src="<?= $domainname ?>/images/Stats.png">				
				<hr>
				<b>Vrei să vizualizezi statisticile unui jucător direct de pe această pagină?<br>
				   Dacă da, atunci introdu numele jucătorului respectiv în căsuța de mai jos!<br><br>
				   Ține minte totuși că aceste statistici nu sunt în timp real!<br>
				   Ele se reactualizează de fiecare dată când jucătorul respectiv părăsește server-ul.
				   <br>
				   <br>
				   <font color="red">Nume Jucător:</font></b>
				   <br>
				   <br>
					
				   <input type = "text" placeholder="Username" name = "player"><br>
				   <button type = "submit" class="btn" >Vezi Statistici</button>
						
				   <hr>
				   <br>
			</form>
		</center>
<?php
}
if(isset($_GET["player"]))
{	
	$PropName = ""; 
	
	$Name = mysql_real_escape_string(stripslashes($_GET["player"]));
	$QResult = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$Name'");

	if(mysql_num_rows($QResult) == 0)
	{
	?>
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">View player statistics</div>
		</div>
			<br>
			<center>
				<b>
				Cont-ul jucătorului <font color="red"><?= $Name ?></font> nu poate fi găsit baza de date a server-ului!<br>
				Reîncearcă din nou asigurându-te că numele jucătorului este scris corect, sau introdu numele altui jucător!<br>
				
				<form action= "playerstats" method = "GET">
					<br>
						<font color="red">Nume Jucător:</font>
						</b>
						<br>
						<br>
						
						<input type = "text" placeholder="Username" name = "player"><br>
						<button type = "submit" class="btn" >Vezi Statistici</button>
					
						<hr>
						<br>
				</form>
			</center>
		</div>
	<?php
	}
	else 
	{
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
					<li class=""><a href="#feeds" data-toggle="tab"><i class="icon-flag"></i> Feed</a></li>
				</ul>
			</div>
				
			<div class="tab-content">
					<div class="tab-pane active" id="status">
						<div class="block-content collapse in">
							<div class="span3">
								<center>
									<span class="label"><?= $Name ?></span>
									<hr>
									<img src="<?= $domainname ?>/images/bigskins/<?= $Skin ?>.png" style="height:200px;">
									<hr>
									<?= $onoff_types[$row["LoggedIn"]] ?>
								</center>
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
							<center>
								<img src="<?= $domainname ?>/includes/createsig?name=<?= $Name ?>&style=1"><br>
							<br>
								<b>Code: </b><input type="text" value="<?= $domainname ?>/includes/createsig?name=<?= $Name ?>&style=1" disabled/>	
							</center>						
							
							<br>   
								
							<center><img src="<?= $domainname ?>/includes/createsig?name=<?= $Name ?>&style=2"><br>
							<br>
								<b>Code: </b><input type="text" value="<?= $domainname ?>/includes/createsig?name=<?= $Name ?>&style=2" disabled/>										 
					</div>
						
					<div class="tab-pane" id="feeds">
						<div class="block-content collapse in">
							<div class="span12">
							<?php
								$feeds = mysql_query("SELECT * FROM `Logs` WHERE `Log` LIKE '%$Name%' ORDER BY `ID` DESC");
								if(mysql_num_rows($feeds) == 0) Error2("No Feeds or Logs.");
								else
								{
									echo '<table class="table table-bordered">';
									while($info = mysql_fetch_array($feeds))
									{
									?>
										<tr>
											<td>
												<img alt="<?= $Name; ?>'s Avatar" src="<?= $domainname ?>/images/bigskins/<?= $Skin ?>.png" style="height:60px;">
												<?= $info["Log"]; ?>
												<div class="muted pull-right"><i class="icon-time"></i><span class="green"><?= $info["Date"]; ?> at <?= $info["Time"]; ?></span></div>
											</td>
										</tr>
									<?php
									}
									echo "</table>"; 
								}
								?>
							</div>
						</div>
					</div>
				</div>
<?php
	}
} ?>
</div>
<?php require_once("a_Footer.php"); ?>