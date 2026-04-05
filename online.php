<?php require_once("a_Header.php"); ?>

<div class="block">
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Admins</div>
			<div class="pull-right"><span class="badge badge-warning">Total Players: <?= $totalplayers ?></span></div>
		</div>

		<div class="block-content collapse in">
			<div class="span12">
				<table class="table table-bordered"> 
					<thead>
						<th>Name</th>
						<th>E-Mail</th>
						<th>VIP</th>
						<th>Admin</th>
						<th>Last Visit</th>
					</thead>


<?php
$Query = mysql_query("SELECT * FROM `Accounts` WHERE `LoggedIn` != 0 ORDER BY `ID` DESC");
while($row = mysql_fetch_array($Query))
{
	echo "<tr>
			<td><a href='$domainname/playerstats?player=".$row["Name"]."'>".$row["Name"]."</a></td>
			<td>".$row["E-Mail"]."</td>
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