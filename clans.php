<?php require_once("a_Header.php"); ?>
<div class="block">
	<div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Clans</div>
    </div>
	<div class="block-content collapse in">
		<div class="span12">
<?php
	$cID = isset($_GET['clan']) ? $_GET['clan'] : '';
	$cID = mysql_real_escape_string($cID);
	
	function ShowClan($cID, $domainname="")
	{
		$cQuery = mysql_query("SELECT * FROM `Clans` WHERE `ID` = '$cID'");
		while($row = mysql_fetch_array($cQuery))
		{
		?>
		<table id='sample-table-1' class='table table-striped table-bordered table-hover'>
		<center>
			<h4><b>Pagina clan-ului <font color = "red"><?= $row["ClanName"]; ?></font></b></h4>
			<hr>
			<b>Statistici generale:</b>
			<br>
			<br>
			<b>Total Points: <font color = "red"><?= $row["ClanPoints"]; ?></font></b>
			<br>
			<b>Owner: <font color = "red"><?= $row["ClanOwner"]; ?></font></b>
			<br>
			<b>Total Members: <font color = "red"><?= $row["ClanMembers"] ?></font></b>
			<br>
			<hr>
			<b>Armele gang-ului:</b>
			<br>
			<img src="<?= $domainname ?>/images/guns/<?= $row["ClanWeapon1"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["ClanWeapon2"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["ClanWeapon3"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["ClanWeapon4"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["ClanWeapon5"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["ClanWeapon6"] ?>.png"/>
		</center>
		<hr>
		<center><b>Membrii clan-ului:</b></center>
		<center><b>Avem un total de <font color="red"><?= $row["ClanMembers"]; ?></font> membrii.</b></center>
		<?php
		}
		?>
		<br>
		<thead>
			<th>#</th>
			<th>Name</th>
			<th>Status</th>
			<th>Points</th>
			<th>Kills</th>
			<th>Deaths</th>
			<th>Rank</th>
		</thead>
		<?php
			$mQuery = mysql_query("SELECT * FROM `Accounts` WHERE `ClanID` = '$cID'"); $rank = 0;
			while($row = mysql_fetch_array($mQuery))
			{
				$rank++; include("includes/arrays.php");
			?>
			<tr>
				<td><span class='label label-important'><?= $rank ?></span></td>
				<td><a href="<?= $domainaname ?>/playerstats?player=<?= $row["Name"]; ?>"><b><?= $row["Name"]; ?></b></a></td>
				<td><?= $onoff_types[$row["LoggedIn"]]; ?></td>
				<td><span class='label label-warning'><?= $row["ClanPoints"] ?></span></td>
				<td><span class='label label-warning'><?= $row["ClanKills"] ?></span></td>
				<td><span class='label label-warning'><?= $row["ClanDeaths"] ?></span></td>
				<td><b>Rank: <?= $row["ClanRank"] ?> (<font color="red"><?= $ranks_types[$row["ClanRank"]]; ?></font>)</b></td>
			</tr>
			<?php
			}
			?>
		</table>
		<?php
	}	
	function ShowTop($domainname="")
	{
		?>
		<table id='sample-table-1' class='table table-striped table-bordered table-hover'>
		<thead>
			<th>Rank</th>
			<th>Name</th>
			<th>Points</th>
			<th>Members</th>
		</thead>
		<?php
		$tablename = "Clans"; $targetpage = "";	require_once("includes/pagination.php");
		
		if($_GET['page'] == "") $page = 1;			
		else $page = $_GET['page'];		
		$limit = (($page * 20) - 20);

		$tQuery = mysql_query("SELECT * FROM `Clans` ORDER BY `ClanPoints` DESC LIMIT $limit, 20"); $rank = 0;
		while($row = mysql_fetch_array($tQuery)) 
		{
			$rank ++;
			echo "<tr>
					<td><span class='label label-important'>$rank</span></td>
					<td><a href='$domainname/clans?clan=".$row["ID"]."'>".$row["ClanName"]."</a></td>
					<td><span class='label label-warning'>".$row["ClanPoints"]."</span></td>
					<td><b><font color='red'>".$row["ClanMembers"]."</font></td>
				  </tr>";
		}
		echo "</table><hr>$output";
	}

if(isset($cID) && $cID != "" && $cID != 0) ShowClan($cID);
else ShowTop(); 
?>
</div>
</div>
</div>
<?php require_once("a_Footer.php"); ?>