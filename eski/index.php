<?PHP
	date_default_timezone_set('Europe/Istanbul');
	include('manager/dist/connect/connect.php');
	include("dynamictags.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="Shortcut Icon"  href="img/site/icon.png"  type="image/x-icon">
<title><? echo $meta['title']; ?></title>
<meta name="description" content="<? echo $meta['description']; ?>">
<meta name="keywords" content="<? echo $meta['keywords']; ?>">
<meta name="google-site-verification" content="CBXD7faiqSSuvxfD1a0wtu93eTgkIq2L6okaVnn2Uz4" />
<link href="css/style.css" rel="stylesheet" type="text/css" />
<link href="css/superslides.css" rel="stylesheet">
<link href="css/font-awesome.min.css" rel="stylesheet">
<?PHP
	if($page=="kitap")
	{
		$getid = round(mysql_real_escape_string($_GET['id']));
		$ogx = mysql_fetch_array(mysql_query(" SELECT * FROM urunler WHERE id = '$getid' "));
		echo('
			<meta property="og:title" content="'.$ogx['urunadi'].'" />
			<meta property="og:type" content="website" />
			<meta property="og:url" content="http://nobelyasam.com/index.php?page=kitap&id='.$ogx['id'].'" />
			<meta property="og:image" content="http://nobelyasam.com/img/urunler/'.$ogx['gorsel'].'" />
		');
	}
?>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-110477108-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-110477108-1');
</script>

</head>

<body>

<!-- Header -->
<div class="header">
	<div class="header-top">
    	<div class="header-top-center">
			
			<i class="icon-windows"></i>
			<?PHP
				$sm = mysql_fetch_array(mysql_query(" SELECT * FROM sosyalmedya WHERE id = 1 "));
				if($sm['googleplus']!="")  echo '<div class="social-icon"><a href="'.$sm['googleplus'].'" target="_blank"><img src="img/social-icon/google-plus-icon.png" width="32" /></a></div>';
				if($sm['youtube']!="")  echo '<div class="social-icon"><a href="'.$sm['youtube'].'" target="_blank"><img src="img/social-icon/youtube-icon.png" width="32" /></a></div>';
				if($sm['instagram']!="")  echo '<div class="social-icon"><a href="'.$sm['instagram'].'" target="_blank"><img src="img/social-icon/instagram-icon.png" width="32" /></a></div>';
				if($sm['twitter']!="")  echo '<div class="social-icon"><a href="'.$sm['twitter'].'" target="_blank"><img src="img/social-icon/twitter-icon.png" width="32" /></a></div>';
				if($sm['facebook']!="")  echo '<div class="social-icon"><a href="'.$sm['facebook'].'" target="_blank"><img src="img/social-icon/facebook-icon.png" width="32" /></a></div>';
			?>
	        
	    </div>
    </div>
    <div class="header-bottom">
	    <a href="index.php?page=anasayfa"><div class="logo" alt="dummies türkiye" title="dummies türkiye"></div></a>
        <div class="menu">
        	<ul>
        		<li class="altmenu">
					<a href="index.php?page=kategori">KİTAPLAR</a>
					<ul class="gizlimenu">
                    	<div class="gizlimenu-center">
                        
                        <div class="gizlimenu-left">
						<?PHP
						$gizlikat_query = mysql_query(" SELECT * FROM kategoriler ORDER BY kategori_sira ASC ");
						while($gizlikat = mysql_fetch_array($gizlikat_query))
						{
							echo '<a href="index.php?page=kategori&id='.$gizlikat['kategori_id'].'">'.$gizlikat['kategori_adi'].'</a>';
						}
						?>
                        
                        </div>
                        
						<div class="gizlimenu-right"></div>
                        
                        </div>
					</ul>
				</li>
				<li><a href="https://www.nobelcocuk.com" target="_blank">NOBEL ÇOCUK</a></li>
        		<li><a href="index.php?page=kurumsal">KURUMSAL</a></li>
        		<li><a href="index.php?page=iletisim">İLETİŞİM</a></li>
        	</ul>
        </div>
        
        <div class="searchbox">
        <form class="defaultform" method="POST">
           	<input class="searchbox-button" type="submit" value=" " />
          	<input class="searchbox-textarea" type="text" name="kelime" value="ara..."  onclick="if(this.value=='ara...') this.value='';" onblur="if(this.value=='') this.value='ara...';" />
        </form>
		<?PHP
			if(isset($_POST['kelime']))
			{
				$kelime = mysql_real_escape_string($_POST['kelime']);
				$kelime = str_replace(" ","%",$kelime);
				echo('<meta http-equiv=refresh content=0;URL=index.php?page=kategori&ara='.$kelime.' ";');
			}										
		?>
        </div>
        
    </div>
</div>

<div class="edit"></div>


<!-- Changing Field -->
<?PHP
	$page =	mysql_real_escape_string($_GET['page']);
	if($page == "")	$page="anasayfa";
	
	switch($page)
	{
		case 'anasayfa': 
		include('anasayfa.php');	
		break;
		
		case 'kategori': 
		include('kategori.php');	
		break;
		
		case 'kitap': 
		include('kitap.php');	
		break;
		
		case 'kurumsal': 
		include('kurumsal.php');	
		break;
		
		case 'iletisim': 
		include('iletisim.php');	
		break;
	}
?>


<!-- Footer -->
<div class="footer">
	<div class="footer-center">
	
		<?PHP
		$footer = mysql_fetch_array(mysql_query(" SELECT * FROM footer WHERE id = '1' "));
		?>



	
    	<div class="footer-column">


        	<img src="img/site/logo.png" width="120" />

				
            <!--
			<br /><br />
            Sosyal Medya Hesaplarımız:
            <br />
            <img src="img/social-icon/facebook-icon.png" width="25" /> &nbsp;
            <img src="img/social-icon/google-plus-icon.png" width="25" /> &nbsp;
            <img src="img/social-icon/instagram-icon.png" width="25" /> &nbsp;
            <img src="img/social-icon/twitter-icon.png" width="25" /> &nbsp;
            <img src="img/social-icon/youtube-icon.png" width="25" /> &nbsp;
			-->
        </div>
	    <div class="footer-column">
        	<div class="footer-column-title"><?PHP echo $footer['s1']; ?></div>
            <hr color="#ffa500" />
            <a href="<?PHP echo $footer['s1u1']; ?>"><?PHP echo $footer['s1b1']; ?></a><br />
            <a href="<?PHP echo $footer['s1u2']; ?>"><?PHP echo $footer['s1b2']; ?></a><br />
            <a href="<?PHP echo $footer['s1u3']; ?>"><?PHP echo $footer['s1b3']; ?></a><br />
            <a href="<?PHP echo $footer['s1u4']; ?>"><?PHP echo $footer['s1b4']; ?></a><br />
            
        </div>
	    <div class="footer-column">
			<div class="footer-column-title"><?PHP echo $footer['s2']; ?></div>
            <hr color="#ffa500" />
            <a href="<?PHP echo $footer['s2u1']; ?>"><?PHP echo $footer['s2b1']; ?></a><br />
            <a href="<?PHP echo $footer['s2u2']; ?>"><?PHP echo $footer['s2b2']; ?></a><br />
            <a href="<?PHP echo $footer['s2u3']; ?>"><?PHP echo $footer['s2b3']; ?></a><br />
            <a href="<?PHP echo $footer['s2u4']; ?>"><?PHP echo $footer['s2b4']; ?></a><br />
            <div class="payment">
				<div class="nobelnw_table_rw">
					<div class="nobelnw_table_cl" data-text="center" data-vertical="middle">
						<div class="nobelnw_a_group">
							<span class="nobelnw_footer_security" id="ss_img_wrapper_115-55_image_en"><a href="https://www.alphassl.com/ssl-certificates/wildcard-ssl.html" rel="external" title="SSL Certificates"><img alt="Wildcard SSL Certificates" style="border:0;" id="ss_img" width="115" height="55" src="//seal.alphassl.com/SiteSeal/images/alpha_noscript_115-55_en.gif" title="SSL Certificate"/></a></span><script type="text/javascript" src="//seal.alphassl.com/SiteSeal/alpha_image_115-55_en.js"></script>
							<a href="javascript:void(0);" class="nobelnw_footer_serit"></a>
						</div>
					</div>
				</div>
			</div>
		</div>
        </div>


   	</div>



</div>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-33953556-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-33953556-2');
</script>

<!-- Javascript Include -->
<script src="js/jquery.min.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/jquery.animate-enhanced.min.js"></script>
<script src="js/jquery.superslides.js" type="text/javascript" charset="utf-8"></script>
<script>
    $(function() {
		
		
		$('.altmenu').on('mouseover',function(){
			$('.gizlimenu').hide();
			$(this).find('.gizlimenu').show();
		}
		)
		
		$('.altmenu').on('mouseout',function(){
			$('.gizlimenu').hide();
		}
		)
		
      $('#slides').superslides({
		 inherit_width_from: '.wide-container',
        inherit_height_from: '.wide-container',
        play: 5000
      });

      $('#slides').on('mouseenter', function() {
        $(this).superslides('stop');
      });
      $('#slides').on('mouseleave', function() {
        $(this).superslides('start');
      });
    });
</script>

</body>
</html>