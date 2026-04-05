<?php require_once("a_Header.php"); ?>

<div class="block">
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Lotto List</div>	
		<div class="pull-right"><span class="badge badge-warning">Total Lotto Players: <?= $lottonumbers ?></span></div>
	</div>
	<div class="block-content collapse in">
		<div class="span12">		
	<?php
		$lottonumber = mysql_query("SELECT `LottoWinner` FROM `ServerCFG` WHERE 1");
		$lottonumberresult = mysql_result($lottonumber, 0, "LottoWinner");
		
		$lottoprize = mysql_query("SELECT * FROM `ServerCFG`");
		$lottoprizeresult = mysql_result($lottoprize, 0, "LottoPrize");	
	?>
	<center>
		<b>
			Lotto Winner(s): <font color="red"><?= $lottonumberresult ?></font>
			<br>
			Lotto Prize(s): <font color="red"><?=  $lottoprizeresult ?></font>
			<br>
			<br>
		</b>
	</center>

			<table class="table table-bordered">
					<thead>
						<th>Name</th>
						<th>Lotto Number</th>
						<th>Status</th>
						<th>Last Visit</th>
					</thead>

<?php
$Query = mysql_query("SELECT * FROM Accounts WHERE LottoNumber > 0");
while($row = mysql_fetch_array($Query))
{
	switch($row["LoggedIn"])
	{
		case 0: $status = "<span class='label label-important'>Offline</span>"; break;
		case 1: $status = "<span class='label label-success'>Online</span>"; break;
	}
	echo "<tr>
			<td><a href='$domainname/playerstats?player=".$row['Name']."'>".$row['Name']."</a></td>
			<td>".$row["LottoNumber"]."</td>
			<td>$status</td>
			<td>".$row["LastOn"]."</td>
		  </tr>";

}
?>
			</table>
		</div>
	</div>
</div>
<?php require_once("a_Footer.php"); ?>