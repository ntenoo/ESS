				<?php
				$request = $_SERVER['REQUEST_URI']; $URL = "";

				if ($request == "") {
					$request = "/home/";
				}
				if (preg_match("/home/", $request)) {
					$URL = "Home";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/home"><i class="icon-globe"></i> Home</a>
					</li>
				<?php  
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/home"><i class="icon-globe"></i> Home</a>
					</li>
				<?php  
				}
				?>
					<li>
						<a href="<?= $forum_address ?>"><i class="icon-comment"></i> Forum</a>
					</li>
				<?php
				if (preg_match("/playerstats/", $request)) {
					$URL = "Player Stats";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/playerstats"><i class="icon-search"></i> Player Stats</a>
					</li>
				<?php  
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/playerstats"><i class="icon-search"></i> Player Stats</a>
					</li>
					<?php
				}
				if (preg_match("/tops/", $request)) {
					$URL = "Tops";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/tops"><i class="icon-signal"></i> Tops</a>
					</li>
				<?php 
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/tops"><i class="icon-signal"></i> Tops</a>
					</li>
					<?php
				}
				if (preg_match("/shop/", $request)) {
					$URL = "Shopping";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/shop"><i class="icon-shopping-cart"></i> Shop</a>
					</li>
				<?php 
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/shop"><i class="icon-shopping-cart"></i> Shop</a>
					</li>
					<?php
				}
				if (preg_match("/account/", $request)) {
					$URL = "Account";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/account"><i class="icon-user"></i> Account</a>
					</li>
				<?php 
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/account"><i class="icon-user"></i> Account</a>
					</li>
					<?php
				}
				if (preg_match("/clans/", $request)) {
					$URL = "Clans";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/clans"><i class="icon-th-large"></i> Clans</a>
					</li>
				<?php
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/clans"><i class="icon-th-large"></i> Clans</a>
					</li>
					<?php
				}
				if (preg_match("/gangs/", $request)) {
					$URL = "Gangs";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/gangs"><i class="icon-flag"></i> Gangs</a>
					</li>
				<?php
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/gangs"><i class="icon-flag"></i> Gangs</a>
					</li>
					<?php
				}
				if (preg_match("/admins/", $request)) {
					$URL = "Admins";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/admins"><i class="icon-th-list"></i> Admins 
							<span class="badge badge-inverse pull-right"><?= $totaladmins ?></span>
						</a>
					</li>
				<?php  
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/admins"><i class="icon-th-list"></i> Admins 
							<span class="badge badge-inverse pull-right"><?= $totaladmins ?></span>
						</a>
					</li>
					<?php
				}
				if (preg_match("/lotto/", $request)) {
					$URL = "Lotto";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/lotto"><i class="icon-glass"></i> Lotto
							<span class="badge badge-info pull-right"><?= $lottonumbers ?></span>
						</a>
					</li>
				<?php
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/lotto"><i class="icon-glass"></i> Lotto
							<span class="badge badge-info pull-right"><?= $lottonumbers ?></span>
						</a>
					</li>
					<?php
				}
				if (preg_match("/online/", $request)) {
					$URL = "Online Players";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/online"><i class="icon-eye-open"></i> Online Players
							<span class="badge badge-success pull-right"><?= $totalplayers ?>/<?= $maxserverslots ?></span>
						</a>
					</li>
				<?php 
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/online"><i class="icon-eye-open"></i> Online Players
							<span class="badge badge-success pull-right"><?= $totalplayers ?>/<?= $maxserverslots ?></span>
						</a>
					</li>
					<?php
				}
				if (preg_match("/banlist/", $request)) {
					$URL = "Ban List";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/banlist"><i class="icon-warning-sign"></i> Ban List
							<span class="badge badge-important pull-right"><?= $totalbans ?></span>
						</a>
					</li>
				<?php 
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/banlist"><i class="icon-warning-sign"></i> Ban List
							<span class="badge badge-important pull-right"><?= $totalbans ?></span>
						</a>
					</li>
					<?php
				}
				if (preg_match("/logs/", $request)) {
					$URL = "Logs";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/logs"><i class="icon-retweet"></i> Logs
							<span class="badge badge-warning pull-right"><?= $totallogs ?></span>
						</a>
					</li>
				<?php
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/logs"><i class="icon-retweet"></i> Logs
							<span class="badge badge-warning pull-right"><?= $totallogs ?></span>
						</a>
					</li>
					<?php
				}
				//
				if (preg_match("/terms/", $request)) {
					$URL = "Terms and Conditions";
					?>
					<li class="active">
						<a href="<?= $domainname ?>/logs"><i class="icon-exclamation-sign"></i> Terms and Conditions</a>
					</li>
				<?php
				} 
				else {
					?>
					<li>
						<a href="<?= $domainname ?>/logs"><i class="icon-exclamation-sign"></i> Terms and Conditions</a>
					</li>
					<?php
				}
				?>