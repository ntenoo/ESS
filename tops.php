<?php require_once("a_Header.php"); $by = isset($_GET['by']) ? $_GET['by'] : ''; ?>

<div class="block">
<div class="navbar navbar-inner block-header">
<div class="muted pull-left">Tops</div>

</div>

<div class="block-content collapse in">
<div class="span12">
		
<?php
function Show1Top($nametop, $tname, $link, $orderby, $resultname, $resultpts, $with, $domainname = "")
{
	$Qq = mysql_query("SELECT * FROM $tname ORDER BY $orderby DESC");
	$R1 = mysql_result($Qq, 0, $resultname);
	$R2 = mysql_result($Qq, 0, $resultpts);
	
	if($tname != "Gangs")
	{
	?>
	<tr>	
			<td><a href="<?= $domainname ?>/playerstats?player=<?= $R1 ?>"><?= $R1 ?></a></td> 			
			<td><span class="label label-important"><?= $R2 ?> <?= $with ?></span></td> 			
			<td><a href="<?= $domainname ?>/tops<?= $link ?>">Click</a> <font color="#FF0000">(Top 50 Players by <?= $with ?>)</font></td>
	</tr>
	<?php
	}
	else 
	{
		?>
		<tr>	
			<td><a href="<?= $domainname ?>/gangs?gang=<?= mysql_result($Qq, 0, "ID"); ?>"><?= $R1 ?></a></td> 			
			<td><span class="label label-important"><?= $R2 ?> <?= $with ?></span></td> 			
			<td><a href="<?= $domainname ?>/tops<?= $link ?>">Click</a> <font color="#FF0000">(Top Gangs by <?= $with ?>)</font></td>
		</tr>
	<?php
	}	
}		
function ShowTop($tablename, $top, $usr, $limit, $what = "Points", $domainname = "")
{
	echo "<thead>
			<th>Rank</thd>
			<th>Name</th>
			<th>$what</th>
		  </thead>";
		  
	$Query = mysql_query("SELECT * FROM $tablename ORDER BY $top DESC LIMIT $limit"); $rank = 0;
	while($row = mysql_fetch_array($Query)) 
	{
		$rank ++;
		if($tablename != "Gangs")
		{
			print("<tr>
						<td><span class='label label-important'>$rank</span></td>
						<td><a href='$domainname/playerstats?player=".$row["$usr"]."'>".$row["$usr"]."</a></td>
						<td><span class='label label-warning'>".$row["$top"]."</span></td>
				  </tr>");
		}
		else
		{
			print("<tr>
			<td><span class='label label-important'>$rank</span></td>
			<td><a href='$domainname/gangs?gang=".$row["ID"]."'>".$row["$usr"]."</a></td>
			<td><span class='label label-warning'>".$row["$top"]."</span></td>
			</tr>");
		}
	}
}

echo "<center><img src='$domainname/images/Top.png'></center>
		<hr><table id='sample-table-1' class='table table-striped table-bordered table-hover'>";
 
if($by == "stunt") ShowTop("Accounts", "StuntScore", "Name", 50);
else if($by == "drift") ShowTop("Accounts", "DriftScore", "Name", 50);
else if($by == "race") ShowTop("Accounts", "RaceScore", "Name", 50);
else if($by == "hours") ShowTop("Accounts", "Hours", "Name", 50, "Hours");
else if($by == "respect") ShowTop("Accounts", "Positive", "Name", 50, "Respect");
else if($by == "kills") ShowTop("Accounts", "Kills", "Name", 50, "Kills");
else if($by == "clans") ShowTop("Clans", "ClanPoints", "ClanName", 50);
else if($by == "gangs") ShowTop("Gangs", "GangPoints", "GangName", 10);
else if($by == "gpoints") ShowTop("Accounts", "GangPoints", "Name", 50);
else
{
?>
			<thead>
					<tr>
						<th>Name</th>	
						<th>Record</th>	
						<th>More</th>
					</tr>
			</thead>
<?php

		Show1Top("Top Gangs", "Gangs", "?by=gangs", "GangPoints", "GangName", "GangPoints", "Gang Points");	
		Show1Top("Top Activity", "Accounts", "?by=hours", "Hours", "Name", "Hours", "Hours Played");
		Show1Top("Top Killers", "Accounts", "?by=kills", "Kills", "Name", "Kills", "Kills");
		Show1Top("Top Clans", "Clans", "?by=clans", "ClanPoints", "ClanName", "ClanPoints", "Clan Points");
		Show1Top("Top Respect", "Accounts", "?by=respect", "Positive", "Name", "Positive", "Respect Points");
		Show1Top("Top Drifters", "Accounts", "?by=drift", "DriftScore", "Name", "DriftScore", "Drift Points");
		Show1Top("Top Racers", "Accounts", "?by=race", "RaceScore", "Name", "RaceScore", "Race Points");
		Show1Top("Top Stunters", "Accounts", "?by=stunt", "StuntScore", "Name", "StuntScore", "Stunt Points");
		Show1Top("Top Gang Points", "Accounts", "?by=gpoints", "GangPoints", "Name", "GangPoints", "Gang Points");
}
?>
</table>
	<br>
	<div class="alert alert-error">
	<button type="button" class="close" data-dismiss="alert">&times;</button>
	<b>Atenție!</b> Aceste topuri se actualizează de fiecare dată când un jucător se deconectează de pe server.</div>

</div></div></div>
<?php require_once("a_Footer.php"); ?>