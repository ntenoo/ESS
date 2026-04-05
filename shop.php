<?php 
require_once("a_Header.php");

$userplayer = isset($_COOKIE['sessionID']) ? $_COOKIE['sessionID'] : '';

showHeader2();

function showHeader2($domainname2 = "")
{
	print("
	<div class='block'>
		<div class='navbar navbar-inner block-header'>
			<div class='muted pull-left'>Shopping</div>
		</div>
	
			<div class='block-content collapse in'>
				<div class='span12'>
	
	<center><img src='$domainname2/images/cart.png'></center>
	<hr>");
}
	function showFooter()
	{
		print('</table>
				<br>');
	}
	function showHeader($image, $domainname2 = 'http://ucp.etrion.ro')
	{
		print("
		<table id='sample-table-1' class='table table-striped table-bordered table-hover'>
					<center><img src='$domainname2/images/$image.png'></center>
		<thead>
				<tr>
					<th>Nume Produs</th>        
					<th>Preț</th>
					<th>Acțiuni</th>
				</tr>				
		</thead>");
	}
	function ShowShop($ProdID, $ProdValue, $ProdSQL, $Prod, $Price, $Message, $userplayer)
	{	
		
		if($ProdValue == 0) $ProdValue = ""; $domainname2 = "";
		print("
			<tr>
				<td><span class='label label-success'>$Prod $ProdValue</span></td>				
				<td><span class='label label-important'>$Price Credits</span></td>
				<td><a href='$domainname2/shop?prod=$ProdID'><button class='btn btn-mini btn-success'><i class='icon-shopping-cart'></i> Cumpără</button></a> $Message</td>		
			</tr>");
			/*if(isset($ID))
			{
				$getcredits = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$userplayer'");
				$row = mysql_fetch_array($getcredits);
				
				if($row['Credits'] >= $Price)
				{
					mysql_query("UPDATE `Accounts` SET $SQLProd = '$ProdValue' WHERE `Name` = '$userplayer'");
					mysql_query("UPDATE `Accounts` SET Credits = Credits-$Price WHERE `Name` = '$userplayer'");
					
					Success2("Now you have $Prod $ProdValue for $Price Credits. Check your <a href='$domainname2/account?action=my'>Account Page</a>.");
				}
				else if($row['Credits'] < $Price) 
				{
					Error("Sorry, you can't buy this Level because you don't have enought Credits.");
				}
			}*/
	}
					
		showHeader("Admin");
		ShowShop(1, 3, "Level", "Admin Level", "40", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(2, 4, "Level", "Admin Level", "50", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(3, 5, "Level", "Admin Level", "60", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(4, 6, "Level", "Admin Level", "70", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(5, 7, "Level", "Admin Level", "80", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(6, 8, "Level", "Admin Level", "90", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(7, 9, "Level", "Admin Level", "100", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(8, 10, "Level", "Admin Level", "110", "<i class='icon-ok-sign'></i>", $userplayer);
		showFooter();
						
		showHeader("VIP");
		ShowShop(9, 3, "pVIP", "VIP Level", "10", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(10, 4, "pVIP", "VIP Level", "20", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(11, 5, "pVIP", "VIP Level", "30", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(12, 6, "pVIP", "VIP Level", "40", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(13, 7, "pVIP", "VIP Level", "50", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(14, 8, "pVIP", "VIP Level", "60", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(15, 9, "pVIP", "VIP Level", "70", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(16, 10, "pVIP", "VIP Level", "80", "<i class='icon-ok-sign'></i>", $userplayer);
		showFooter();
						
		showHeader("Gang");
		ShowShop(17, 0, "", "Gang + Bază făcută de voi", "50", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(18, 0, "", "Gang + Bază făcută de noi", "100", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(19, 0, "", "Gang + Bază făcută de voi + 2 Gate", "120", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(20, 0, "", "Gang + Bază făcută de noi + 2 Gate", "150", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(21, 0, "", "Gang + Bază făcută de voi + Vehicles", "200", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(22, 0, "", "Gang + Bază făcută de noi + Vehicles", "250", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(23, 0, "", "Mutarea sau adăugarea unei noi baze", "20", "<i class='icon-info-sign'></i>", $userplayer);
		showFooter();

		showHeader("Others");
		ShowShop(24, 10000, "StuntScore", "Stunt Points", "30", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(25, 10000, "DriftScore", "Drift Points", "30", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(26, 10000, "RaceScore", "Race Points", "30", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(27, 50000, "Coins", "Coins", "20", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(28, 500, "Positive", "Respect Points", "70", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(29, 1000, "Positive", "Respect Points", "90", "<i class='icon-ok-sign'></i>", $userplayer);
		ShowShop(30, 0, "", "Casă pe insulă + Accesori", "40", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(31, 0, "", "Casă simplă + Accesori", "30", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(32, 0, "", "Propietate oriunde pe hartă", "40", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(33, 0, "", "Mașină personală", "60", "<i class='icon-info-sign'></i>", $userplayer);
		ShowShop(34, 0, "", "UnBan", "10", "<i class='icon-info-sign'></i>", $userplayer);
		showFooter();

	Error2("<i class='icon-info-sign'></i> - Trebuie să contactezi un owner după plată pentru a finaliza comanda.<br>
			<i class='icon-ok-sign'></i> - Produs care poate fi cumpărat online fără aprobarea unui Owner.<br>
			<i class='icon-briefcase'></i> - Poate fi cumpărat și bancar.");
	Success2("Prețurile sunt afișate în credite iar creditele se cumpără de pe pagina <a href='$domainname/addcredits' target='_blank'>$domainname/addcredits</a>. Dacă ai intrebări în legatură cu creditele, poți întreba pe forumul nostru!"); 
	Info("Aceste donații ajută ca serverul să fie online 24/7 și să aibă performanțe cât mai bune!");
	?>
	<center>
					<font size='2'>
						<b>
						Pentru aprobarea comenzii contactați-ne la adresele de mai jos. Nu suntem responsabili dacă ați dat banii la altă adresă!
						<br>
						<?= $author ?> Address #1 - <font color='red'><?= $contact_address1 ?></font><br>
						<?= $author ?> Address #2 - <font color='red'><?= $contact_address2 ?></font>
						</b>
					</font>
			</center>
			<br>
	<?php	
echo "
			</div>
		</div>
	</div>";

require_once("a_Footer.php"); 
?>