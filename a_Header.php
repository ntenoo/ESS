<?php 
ob_start(); require_once("includes/config.php"); CheckMaintenance($under_maintenance);
?>
<!DOCTYPE html>
<html class="no-js">
	<head>
		<title><?= $ucp_title ?></title>
		<?php 
			$totallogs = number_format(mysql_num_rows(mysql_query("SELECT * FROM `Logs`")));
			$totalbans = number_format(mysql_num_rows(mysql_query("SELECT * FROM `Bans`")));
			$totalplayers = mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `LoggedIn` = 1")); 
			$totaladmins = mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `Level` > 2")); 
			$lottonumbers = number_format(mysql_num_rows(mysql_query("SELECT * FROM `Accounts` WHERE `LottoNumber` != 0"))); 
		?>
		
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<meta name="description" content="<?= $ucp_meta_description ?>">
		<meta name="author" content="<?= $author ?>">
		<meta name="robots" content="index, follow">
		
		<style type="text/css">
			.messagebox{
			position:auto;
			width:auto;
			margin-left:30px;
			border:1px solid #c93;
			background:#ffc;
			padding:3px;
			}
			.messageboxok{
			position:auto;
			width:auto;
			margin-left:30px;
			border:1px solid #349534;
			background:#C9FFCA;
			padding:3px;
			color:#008000;
			
			}
			.messageboxerror{
			position:auto;
			width:auto;
			margin-left:30px;
			border:1px solid #CC0000;
			background:#F7CBCA;
			padding:3px;
			color:#CC0000;
			}
			
		</style>
		<link href="<?= $domainname ?>/assets/css/bootstrap.min.css" rel="stylesheet" media="screen">
		<link href="<?= $domainname ?>/assets/css/bootstrap-responsive.min.css" rel="stylesheet" media="screen">
		<link href="<?= $domainname ?>/assets/easypiechart/jquery.easy-pie-chart.css" rel="stylesheet" media="screen">
		<link href="<?= $domainname ?>/assets/styles.css" rel="stylesheet" media="screen">	
		<link href="<?= $domainname ?>/assets/jGrowl/jquery.jgrowl.css" rel="stylesheet" media="screen">
		<script>
			(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
				(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
				m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
			})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
			
			ga('create', 'UA-60512324-2', 'auto');
			ga('send', 'pageview');
		</script>
		<!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
		<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
		<![endif]-->	
		<script src="<?= $domainname ?>/assets/modernizr-2.6.2-respond-1.1.0.min.js"></script>
	</head>
	<body>
		<div class="navbar navbar-fixed-top">
			<div class="navbar-inner">
				<div class="container-fluid">
					<a class="brand" href="<?= $domainname ?>"><?= $server_name ?></a>
					<div class="nav-collapse collapse">
						<ul class="nav pull-right">
							<li class="dropdown">
								<?php 
									if(isset($_COOKIE['sessionID'])) {					
				
									CheckBanned($userplayer);									
									$getskin = mysql_query("SELECT * FROM `Accounts` WHERE `Name` = '$userplayer'");								
									while($row = mysql_fetch_array($getskin))
									{
										$gang = $row["GangID"];
										if($gang != 0) $skin = $row["GangSkin"];
										else $skin = $row["FavSkin"];
									}
									?>								
								<a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"><img src="<?= $domainname ?>/images/avatars/<?= $skin ?>.png" style="height:25px;"> Welcome <?= $userplayer ?><i class="caret"></i></a>
								<ul class="dropdown-menu pull-right" >
									<li><a href="<?= $domainname ?>/account?action=my"><i class="icon-eye-open"></i> Profile</a></li>
									<li><a href="<?= $domainname ?>/account?action=settings"><i class="icon-wrench"></i> Settings</a></li>
									<li class="divider"></li>
									<li><a href="<?= $domainname ?>/account?action=logout"><i class="icon-time"></i> Logout</a></li>
								</ul>
								<?php
								}
								else 
								{ ?>
									<a href="#takelogin" data-toggle="modal"><i class="icon-user"></i> Login</a>
								<?php } ?>
							</li>
						</ul>
					</div>
					<!--/.nav-collapse -->
				</div>
			</div>
		</div>

		<form method="post" action="" id="login_form"/>
		
			<div id="takelogin" class="modal" aria-hidden="true" style="display: none;">
			
				<div class="modal-header">
					<button data-dismiss="modal" class="close" type="button">&times;</button>
					<h3>Login Account</h3>
				</div>
				
				<div class="modal-body">
					<div>
						<center>
							<b>Username:</b>
							<br>
							<input type="text" name="username" id="username" value="" placeholder="Username">
							<br>
							<b>Password:</b>
							<br>
							<input type="password" name="password" id="password" value="" placeholder="Password">			
							<br>
							Remember me: </font><input type="checkbox" id="rememberme" name="rememberme" value=""><br>
							<br>
							<button class = "btn btn-success" name="Submit" type="submit" id="submit">Login</button> <button data-dismiss="modal" class="btn btn-important" href="#"><i class="icon-remove"></i> Cancel</button> <span id="msgbox" style="display:none"></span></center>
					</div>
				</div>
				
			</div>
		</form>
	
		<div class="container-fluid">
		<div class="row-fluid">
		<div class="span3" id="sidebar">
			<ul class="nav nav-list bs-docs-sidenav nav-collapse collapse">
			<?php require_once("a_Sidebar.php"); ?>
			</ul>
		</div>
		<!--/span-->
		<div class="span9" id="content">
		<div class="row-fluid">
			<?php Success("<h4>".$ucp_name."</h4> 
							User Control Panel V".$ucp_version."<br>
							Current SA:MP Release: ".$samp_version.""); 
			?>
			<div class="navbar">
				<div class="navbar-inner">
					<ul class="breadcrumb">
						<li>
							<a href="<?= $domainname ?>">Dashboard</a> <span class="divider"><i class="icon-chevron-right"></i></span>	
						</li>
						<li class="active"><?= $URL ?></li>
					</ul>
				</div>
			</div>
		</div>
		<center>
			<font size="0">Anunțuri prin Google AdSense:</font>
			<br/>
			<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
			<!-- ETrion Stunt Server -->
			<ins class="adsbygoogle"
			style="display:inline-block;width:728px;height:90px"
			data-ad-client="ca-pub-9937595947537531"
			data-ad-slot="9607436801"></ins>
			<script>
				(adsbygoogle = window.adsbygoogle || []).push({});
			</script>
		</center>