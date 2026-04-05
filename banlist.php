<?php
require_once("a_Header.php");

$tablename  = "Bans"; $targetpage = ""; $mylevel = "";
require_once("includes/pagination.php");

$unban = isset($_GET['unban']) ? $_GET['unban'] : '';
$unban = mysql_real_escape_string($unban);

if (isset($_COOKIE['sessionID'])) 
{
	$GetLevel = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$userplayer'");
	while ($row = mysql_fetch_array($GetLevel))
	{
		$mylevel = $row["Level"];
	}
} 
else $action = '<a href="#none" data-toggle="modal" class="btn btn-mini">None</a>';

if(isset($unban)) 
{
	if ($mylevel > 9 && isset($_COOKIE['sessionID'])) mysql_query("DELETE FROM `Bans` WHERE `ID` = '$unban'");
}
?>
<div class="block">
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Ban List</div>
			<div class="pull-right"><span class="badge badge-warning">Total Bans: <?= $totalbans ?></span></div>
		</div>

		<div class="block-content collapse in">
			<div class="span12">
				<table class='table table-bordered'>
					<thead>
						<th>Name</th>
						<th>Admin</th>
						<th>IP</th>
						<th>Reason</th>
						<th>Ban Date</th>
						<th>Ban Time</th>
						<th>Ban Status</th>
						<th>Action</th>
					</thead>
<?php
if ($_GET['page'] == "") $page = 1;
else $page = $_GET['page'];
$Limit   = (($page * 20) - 20);

$BanList = mysql_query("SELECT * FROM `Bans` WHERE `ID` > '0' ORDER BY `ID` DESC LIMIT $Limit, 20");
while ($row = mysql_fetch_array($BanList)) 
{
				$timefromdb   = time();
				$timeleft     = $row["BanExpire"] - $timefromdb;
				$daysleft     = round((($timeleft / 24) / 60) / 60);
				$datetoexpire = date("d/M/Y", $row["BanExpire"]);

				if($mylevel >= 10) $action = "<a href='#unban-id-".$row["ID"]."' data-toggle='modal' class='btn btn-danger btn-mini'>UnBan</a>";
				else $action = "<a href='#none-id-".$row["ID"]."' data-toggle='modal' class='btn btn-mini'>None</a>";
				
				if($daysleft < 1 && $row["BanExpire"] != -1) $BanStats = "<font color='green'><b><font size='-1'>Expired</font></b></font>";
				else if($row["BanExpire"] == -1 && $daysleft <= 0) $BanStats = "<font color='red'><b><font size='-1'>Permanent</font></b></font>";
				else $BanStats = "<b>$daysleft Day(s) Left</b><br/><font size='-2'>Expire on: $datetoexpire</font>";
				
				echo "<tr>
						<td><a href='$domainname/playerstats?player=".$row["Name"]."'>".$row["Name"]."</a></td>
						<td><a href='$domainname/playerstats?player=".$row["Admin"]."'>".$row["Admin"]."</td>
						<td>".preg_replace('/([0-9]+\\.[0-9]+\\.[0-9]+)\\.[0-9]+/', '\\1.***', $row["IP"])."</td>
						<td>".$row["Reason"]."</td>
						<td>".$row["BanDate"]."</td>
						<td>".$row["BanTime"]."</td>
						<td>$BanStats</td>
						<td>$action</td>
					</tr>";
?>
	<div id="none-id-<?= $row["ID"] ?>" class="modal hide" aria-hidden="true" style="display: none;">
		<div class="modal-header">
			<button data-dismiss="modal" class="close" type="button">&times;</button>
			<h3>UnBan - <?= $row["Name"] ?></h3>
		</div>
		<div class="modal-body">
			<p>You are not LoggedIn! Please Login <a href="<?= $domainname ?>/profile/?page=login">Here</a>.</p>
		</div>
	</div>

	<div id="unban-id-<?=  $row["ID"] ?>" class="modal hide" aria-hidden="true" style="display: none;">
		<div class="modal-header">
			<button data-dismiss="modal" class="close" type="button">&times;</button>
			<h3>UnBan - <?= $row["Name"] ?></h3>
		</div>

		<?php
		if ($daysleft > 0 && $row["BanExpire"] != -1) 
		{
		?>
		<div class="modal-body">
			<p>You are sure to unban <?= $row["Name"] ?>? This player is banned for <font color="red"><?= $daysleft ?></font> days.</p>		
		</div>
		<div class="modal-footer">
			<a class="btn btn-primary" href="?unban=<?= $row["ID"] ?>">Confirm</a>
			<a data-dismiss="modal" class="btn" href="#">Cancel</a>
		</div>
		<?php		
		} 
		else if ($row["BanExpire"] == -1 && $daysleft < 1) 
		{
		?>
			<div class="modal-body">
				<p>This account ban has been expired or is banned permanently.</p>
			</div>
		<?php
		}
		?>
	</div>
	<?php
	}
		echo "</table><hr>$output
			</div>
		</div>
	</div>";

require_once("a_Footer.php");
?>