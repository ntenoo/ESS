<?php require_once("a_Header.php"); ?>

<div class="block">
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Admins</div>
			<div class="pull-right"><span class="badge badge-warning">Total Admins: <?= $totaladmins ?></span></div>
		</div>

		<div class="block-content collapse in">
			<div class="span12">
				<table class="table table-bordered"> 
					<thead>
						<th>Name</th>
						<th>E-Mail</th>
						<th>Status</th>
						<th>VIP</th>
						<th>Admin</th>
						<th>Last Visit</th>
					</thead>


<?php
$Query = mysql_query("SELECT * FROM `Accounts` WHERE `Level` > 2 ORDER BY `Level` DESC");
while($row = mysql_fetch_array($Query))
{
	switch($row["LoggedIn"])
	{
		case 0: $status = "<span class='label label-important'>Offline</span>"; break;
		case 1: $status = "<span class='label label-success'>Online</span>"; break;
	}
	echo "<tr>
			<td><a href='$domainname/playerstats?player=".$row["Name"]."'>".$row["Name"]."</a></td>
			<td>".$row["E-Mail"]."</td>
			<td>$status</td>
			<td>Level <font color='red'>".$row["VIP"]."</font> (<font color='red'>".$row["VIPWarns"]."</font> <font color='#08b'>VIP Warnings</font>)</td>
			<td>Level <font color='red'>".$row["Level"]."</font> (<font color='red'>".$row["AdmWarns"]."</font> <font color='#08b'>Admin Warnings</font>)</td>
			<td>".$row["LastOn"]."</td>
		</tr>";
}
?>		
			</table>
		</div>
	</div>
</div>
<?php require_once("a_Footer.php"); ?>