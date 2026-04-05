<?php require_once("a_Header.php"); ?>
<div class="block">
	<div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Gangs</div>
    </div>
	<div class="block-content collapse in">
		<div class="span12">
<?php
	$gID = isset($_GET['gang']) ? $_GET['gang'] : '';
	$gID = mysql_real_escape_string($gID);
	
	function ShowGang($gID, $domainname="")
	{
		$gQuery = mysql_query("SELECT * FROM `Gangs` WHERE `ID` = '$gID'");
		while($row = mysql_fetch_array($gQuery))
		{
		?>
		<table id='sample-table-1' class='table table-striped table-bordered table-hover'>
		<center>
			<h4><b>Pagina Gang-ului <font color = "red"><?= $row["GangName"]; ?></font></b></h4>
			<hr>
			<b>Statistici generale:</b>
			<br>
			<br>
			<b>Total Points: <font color = "red"><?= $row["GangPoints"]; ?></font></b>
			<br>
			<b>Total Kills: <font color = "red"><?= $row["GangKills"]; ?></font></b>
			<br>
			<b>Total Deaths: <font color = "red"><?= $row["GangDeaths"]; ?></font></b>
			<br>
			<b>Total Captures: <font color = "red"><?= $row["GangCaptures"]; ?></font></b>
			<br>
			<b>Total Members: <font color = "red"><?= $row["GangMembers"] ?></font>/<font color = "red"><?= $row["GangMaxMembers"] ?></font></b>
			<br>
			<hr>
			<b>Armele gang-ului:</b>
			<br>
			<img src="<?= $domainname ?>/images/guns/<?= $row["GangWeapon1"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["GangWeapon2"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["GangWeapon3"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["GangWeapon4"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["GangWeapon5"] ?>.png"/>
			<img src="<?= $domainname ?>/images/guns/<?= $row["GangWeapon6"] ?>.png"/>
		</center>
		<hr>
		<center><b>Membrii gang-ului:</b></center>
		<center><b>Avem un total de <font color="red"><?= $row["GangMembers"]; ?></font> membrii.</b></center>
		<?php
		}
		?>
		<br>
		<thead>
			<th>#</th>
			<th>Name</th>
			<th>Status</th>
			<th>Points</th>
			<th>Captures</th>
			<th>Kills</th>
			<th>Deaths</th>
			<th>Rank</th>
		</thead>
		<?php
			$mQuery = mysql_query("SELECT * FROM `Accounts` WHERE `GangID` = '$gID'"); $rank = 0;
			while($row = mysql_fetch_array($mQuery))
			{
				$rank++; include("includes/arrays.php");
			?>
			<tr>
				<td><span class='label label-important'><?= $rank ?></span></td>
				<td><a href="<?= $domainaname ?>/playerstats?player=<?= $row["Name"]; ?>"><b><?= $row["Name"]; ?></b></a></td>
				<td><?= $onoff_types[$row["LoggedIn"]]; ?></td>
				<td><span class='label label-warning'><?= $row["GangPoints"] ?></span></td>
				<td><span class='label label-warning'><?= $row["GangCaptures"] ?></span></td>
				<td><span class='label label-warning'><?= $row["GangKills"] ?></span></td>
				<td><span class='label label-warning'><?= $row["GangDeaths"] ?></span></td>
				<td><b>Rank: <?= $row["GangRank"] ?> (<font color="red"><?= $ranks_types[$row["GangRank"]]; ?></font>)</b></td>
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
		$tablename = "Gangs"; $targetpage = "";	require_once("includes/pagination.php");
		
		if($_GET['page'] == "") $page = 1;			
		else $page = $_GET['page'];		
		$limit = (($page * 20) - 20);

		$tQuery = mysql_query("SELECT * FROM `Gangs` ORDER BY `GangPoints` DESC LIMIT $limit, 20"); $rank = 0;
		while($row = mysql_fetch_array($tQuery)) 
		{
			$rank ++;
			echo "<tr>
					<td><span class='label label-important'>$rank</span></td>
					<td><a href='$domainname/gangs?gang=".$row["ID"]."'>".$row["GangName"]."</a></td>
					<td><span class='label label-warning'>".$row["GangPoints"]."</span></td>
					<td><b><font color='red'>".$row["GangMembers"]."</font></td>
				  </tr>";
		}
		echo "</table><hr>$output";
	}

if(isset($gID) && $gID != "" && $gID != 0) ShowGang($gID);
else ShowTop(); 
?>
</div>
</div>
</div>
<?php require_once("a_Footer.php"); ?>