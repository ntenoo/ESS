<?php
require_once("a_Header.php");

$now                   			= date('d/m/Y');
$PlayersOnline          		= mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `LoggedIn` = 1"));
$TotalPlayers           		= mysql_num_rows(mysql_query("SELECT * FROM `Accounts`"));
$TotalHouses            		= mysql_num_rows(mysql_query("SELECT * FROM `Houses`"));
$TotalProps                 	= mysql_num_rows(mysql_query("SELECT * FROM `Properties`"));
$TotalPlayerRegistredToday  	= mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `RegisterDate` = '$now'"));

$RoundRegistredPlayers 			= floor(($TotalPlayers / 20000) * 100);
$RoundPlayersOnline         	= floor(($PlayersOnline / $maxserverslots) * 100);
$RoundTotalHouses           	= floor(($TotalHouses / 1180) * 100);
$RoundTotalProps            	= floor(($TotalProps / 100) * 100);
$RoundTotalPlayerRegistredToday = floor(($TotalPlayerRegistredToday / 500) * 50);

$Q = mysql_query("SELECT * FROM `ServerCFG`");
$Record = mysql_result($Q, 0, "RecordP");	

require_once("includes/SampQueryAPI.php"); 

$serverIP = "93.119.26.23"; $serverPort = 7777; $Players = "";

try
{
    $rQuery = new QueryServer( $serverIP, $serverPort );
    $aInformation = $rQuery->GetInfo( );
    $aServerRules = $rQuery->GetRules( );
    $aBasicPlayer = $rQuery->GetPlayers( );
    $aTotalPlayers = $rQuery->GetDetailedPlayers( );
    $rQuery->Close( );
}
catch (QueryServerException $pError)
{
    $Players = 0;
}
if(isset($aInformation) && is_array($aInformation))
{
	$Players = $aInformation['Players'];
}

if($Record < $Players) mysql_query("UPDATE `ServerCFG` SET `RecordP` = '$Record' WHERE 1");
else if($Record >= $Players) { };

$RoundPlayersRecord = floor(($Record / 50) * 100);
?>
<div class="row-fluid">
<!-- block -->                        
<div class="block">
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Statistics</div>
	</div>
	<div class="block-content collapse in">
		<div class="span2">
            <div class="chart easyPieChart" data-percent="<?= $RoundPlayersOnline ?>" style="width: 110px; height: 110px; line-height: 110px;">
				<?= $PlayersOnline ?>
				<canvas width="110" height="110"></canvas>
            </div>
            <div class="chart-bottom-heading"><span class="label label-info">Players Online</span></div>
		</div>
		
		<div class="span2">
            <div class="chart easyPieChart" data-percent="<?= $RoundRegistredPlayers ?>" style="width: 110px; height: 110px; line-height: 110px;">
				<?= $TotalPlayers ?>
				<canvas width="110" height="110"></canvas>
            </div>
            <div class="chart-bottom-heading"><span class="label label-info">Accounts</span></div>
		</div>
		
		<div class="span2">
            <div class="chart easyPieChart" data-percent="<?= $RoundTotalPlayerRegistredToday ?>" style="width: 110px; height: 110px; line-height: 110px;">
				<?= $TotalPlayerRegistredToday ?>
				<canvas width="110" height="110"></canvas>
            </div>
            <div class="chart-bottom-heading"><span class="label label-info">Registered Today</span></div>
		</div>
		
		<div class="span2">
            <div class="chart easyPieChart" data-percent="<?= $RoundPlayersRecord ?>" style="width: 110px; height: 110px; line-height: 110px;">
				<?= $Record ?>
				<canvas width="110" height="110"></canvas>
            </div>
            <div class="chart-bottom-heading"><span class="label label-info">Most Players Online Today</span></div>
		</div>
		
		<div class="span2">
            <div class="chart easyPieChart" data-percent="<?= $RoundTotalHouses ?>" style="width: 110px; height: 110px; line-height: 110px;">
				<?= $TotalHouses ?>
				<canvas width="110" height="110"></canvas>
            </div>
            <div class="chart-bottom-heading"><span class="label label-info">Houses</span></div>
		</div>
		
		<div class="span2">
            <div class="chart easyPieChart" data-percent="<?= $RoundTotalProps ?>" style="width: 110px; height: 110px; line-height: 110px;">
				<?= $TotalProps ?>
				<canvas width="110" height="110"></canvas>
            </div>
            <div class="chart-bottom-heading"><span class="label label-info">Bussines</span></div>
		</div>
		
	</div>
</div>
<div class="block">
	<div class="navbar navbar-inner block-header">
		<div class="muted pull-left">Server Statistics</div>
	</div>
	<br>                            
	<center><img src="<?= $domainname ?>/includes/serverinfo.php"></center>
	<br>                        
</div>
</div>
<div class="row-fluid">
<div class="span9">
<div class="block">
<div class="navbar navbar-inner block-header">
   <div class="muted pull-left">Last 20 server actions</div>
</div>
<div class="block-content collapse in">
<div class="span12">
<div class="dialogs">
<table class="table table-bordered table-hover">
<thead>
   <tr>
      <th><strong>Time</strong></th>
      <th><strong>Log</strong></th>
   </tr>
</thead>
<?php
$Logs = mysql_query("SELECT * FROM `Logs` ORDER BY `ID` DESC LIMIT 20");
while($data = mysql_fetch_array($Logs))
{
	echo "<tr>
			<td>".$data["Date"]." at ".$data["Time"]."</td>
			<td>".$data["Log"]."</td>
		  </td>";
}
?>	
</table>																		
<br>							
</div>									
</div>								
</div>                            
</div>						
</div>										
<div class="span3">
	<div class="block">
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">Follow us</div>
		</div>
		<div class="block-content collapse in">
			<script>(function(d, s, id) { var js, fjs = d.getElementsByTagName(s)[0]; if (d.getElementById(id)) return;	js = d.createElement(s); js.id = id; js.src = "//connect.facebook.net/ro_RO/all.js#xfbml=1"; fjs.parentNode.insertBefore(js, fjs);	}(document, 'script', 'facebook-jssdk'));</script>									
			<div class="span12">
				<div class="fb-like" data-href="https://www.facebook.com/xssserver" data-layout="button_count" data-action="like" data-show-faces="true" data-share="true"></div>
			</div>
		</div>
	</div>
</div>
</div>

<?php
require_once("a_Footer.php");
?>