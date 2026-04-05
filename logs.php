<?php
require_once("a_Header.php");

$tablename = "Logs";
$targetpage = "";

require_once("includes/pagination.php");
?>
<div class="block">
<div class="navbar navbar-inner block-header">
<div class="muted pull-left">Logs</div>
<div class="pull-right"><span class="badge badge-warning">Total Logs: <?= $totallogs ?></span>

</div>
</div>

<div class="block-content collapse in">
<div class="span12">

	<table class="table table-bordered">
		<thead>
			<th><i class="icon-time"></i> Date</th>
			<th>Log</th>
		</thead>
<?php		
	if($_GET['page'] == "") { $page = 1; } 
	else { $page = $_GET['page']; }
	$limit = (($page * 20) - 20);
		
	$Query = mysql_query("SELECT * FROM `Logs` WHERE `ID` > '0' ORDER BY `ID` DESC LIMIT $limit, 20");
	while($row = mysql_fetch_array($Query))
	{
	?>
		<tr>
			<td><font size="-1"> <?= $row["Date"]; ?> at <?= $row["Time"]; ?></font></td>
			<td><font size="-1"><?= $row["Log"]; ?></font></td>
		</tr>
	<?php 
	} 
	?>
	</table>
	<hr>
	<?= $output ?>
</div>
</div>
</div>
<?php require_once("a_Footer.php"); ?>