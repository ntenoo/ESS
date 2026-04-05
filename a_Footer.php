</div>
</div>
<br>
<footer>
<div class="navbar">
<div class="navbar-inner">
<div id="Copyright">
	<div class="Some1">
		<b><font color="black">Copyright &copy; 2014 - <?= date('Y'); ?> by</font> <?= $ucp_name_copy ?>.</b>
		<br>
		<b><font color="black">Design and coded by <font color="FF5500"><?= $author ?></font> - All Rights Reserved.</font> 
			<a href="<?= $domainname ?>/home">Home</a> | <a href="<?= $domainname ?>/account">My Account</a> | <a href="<?= $domainname ?>/terms">Terms and Conditions</a>
		</b>
	</div>
</div>
<div id="gTop">
	<div class="Some2">
		
		<!-- T5 Badge -->
		<span id="t5_zone_standard-ga"></span>
		<!-- T5 Badge -->
		
		<!-- T5 JS -->
		<script type="text/javascript">
			var t5_wid='99156943';
			var t5_badge='standard-ga';
			(function() {
				var t5r = document.createElement('script'); t5r.type = 'text/javascript'; t5r.async = true;
				t5r.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 's.t5.ro/static/t5-stats.js';
				var t5s = document.getElementsByTagName('script')[0]; t5s.parentNode.insertBefore(t5r, t5s);
			})();
		</script>
		<!-- T5 JS -->
		
		<!--/ GTop.ro - (begin) v2.1/-->
		<script type="text/javascript" language="javascript">
			var site_id = 76294;
			var gtopSiteIcon = 79;
			var _gtUrl = (("https:" == document.location.protocol) ? "https://secure." : "http://fx.");
			document.write(unescape("%3Cscript src='" + _gtUrl + "gtop.ro/js/gTOP.js' type='text/javascript'%3E%3C/script%3E"));
		</script>
		<!--/ GTop.ro - (end) v2.1/-->
		
	</div>
</div>
</div>
</div>
</footer>
</div>
<!--/.fluid-container-->
<!--<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>-->
<script src="<?= $domainname ?>/assets/jquery-1.9.1.min.js"></script>
<script src="<?= $domainname ?>/assets/js/bootstrap.min.js"></script>
<script src="<?= $domainname ?>/assets/easypiechart/jquery.easy-pie-chart.js"></script>
<script src="<?= $domainname ?>/assets/jGrowl/jquery.jgrowl.js"></script>
<script src="<?= $domainname ?>/assets/scripts.js"></script>
<script language="javascript">
$("#login_form").submit(function()
	{
        $("#msgbox").removeClass().addClass('messagebox').text('Validating....').fadeIn(2000);
        $.post("includes/checklogin.php",{ user_name:$('#username').val(),password:$('#password').val(),rememberme:$('#rememberme').val(),rand:Math.random() } ,function(data)
        {
			if(data=='true')
			{
                $("#msgbox").fadeTo(200,0.1,function()
                {
					$(this).html('Loading...').addClass('messageboxok').fadeTo(900,1,
					function()
					{
						document.location='account?action=my';
					});
                });
			}
			else
			{
                $("#msgbox").fadeTo(200,0.1,function()
                {
					$(this).html('Invalid credentials.').addClass('messageboxerror').fadeTo(900,1);
                });
			}
		});
		return false;
	});
</script>
<script>			
	$(function(){
		$('.chart').easyPieChart({ animate: 1000 });
		$('.tooltip').tooltip();	
		$('.tooltip-left').tooltip({ placement: 'left' });	
		$('.tooltip-right').tooltip({ placement: 'right' });	
		$('.tooltip-top').tooltip({ placement: 'top' });	
		$('.tooltip-bottom').tooltip({ placement: 'bottom' });
			
		$('.popover-left').popover({placement: 'left', trigger: 'hover'});
		$('.popover-right').popover({placement: 'right', trigger: 'hover'});
		$('.popover-top').popover({placement: 'top', trigger: 'hover'});
		$('.popover-bottom').popover({placement: 'bottom', trigger: 'hover'});
	});
</script>    
</body>
</html>