<?PHP
	session_start();
	ob_start();
	include('dist/connect/connect.php');
	date_default_timezone_set('Europe/Istanbul');
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
?>

<!--
	Geliştirici: Etki Ajans
	Site: www.etkiajans.com
	E-Posta: iletisim@etkiajans.com
-->

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Nobel Yaşam - Yönetim Paneli</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="plugins/iCheck/flat/blue.css">
  <link rel="stylesheet" href="plugins/morris/morris.css">
  <link rel="stylesheet" href="plugins/jvectormap/jquery-jvectormap-1.2.2.css">
  <link rel="stylesheet" href="plugins/datepicker/datepicker3.css">
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="dashboard.php" class="logo">
      <span class="logo-mini"><b>N</b>Y</span>
      <span class="logo-lg"><b>Nobel</b> Yaşam</span>
    </a>
	
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Navigasyon Menü</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          
          <!-- Oturum Seçenekleri -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="dist/img/site/admin.png" class="user-image" alt="User Image">
              <span class="hidden-xs">Oturum Seçenekleri</span>
            </a>
            <ul class="dropdown-menu">
              <!-- Admin Görseli -->
              <li class="user-header">
                <img src="dist/img/site/admin.png" class="img-circle" alt="User Image">
				<p>Admin<small>SİTE YETKİLİSİ</small></p>
              </li>
              
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left"><a href="dashboard.php?p=adminayar" class="btn btn-default btn-flat">Ayarlar</a></div>
                <div class="pull-right"><a href="oturumukapat.php" class="btn btn-default btn-flat">Oturumu Kapat</a></div>
              </li>
            </ul>
          </li>
          
        </ul>
      </div>
    </nav>
  </header>
  
  <!-- Sol Alan -->
  <aside class="main-sidebar">

    <section class="sidebar">
      <!-- Admin Bilgisi -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/site/admin.png" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Admin</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Oturum Açık</a>
        </div>
      </div>
	  
      <!-- İşlem Menüsü -->
      <ul class="sidebar-menu">
        <li class="header">İşlem Menüsü</li>
		<li <?PHP if($_GET['p']=='genelayarlar' || $_GET['p']=='' ) echo 'class="active"'; ?>><a href="dashboard.php?p=genelayarlar"><i class="fa fa-book"></i> <span>Genel Ayarlar</span></a></li>
		<li <?PHP if($_GET['p']=='mansetler') echo 'class="active"'; ?>><a href="dashboard.php?p=mansetler"><i class="fa fa-book"></i> <span>Manşetler</span></a></li>
		<li <?PHP if($_GET['p']=='bannerduzenle') echo 'class="active"'; ?>><a href="dashboard.php?p=bannerduzenle"><i class="fa fa-book"></i> <span>Banner Alanı</span></a></li>
		<li <?PHP if($_GET['p']=='urunler') echo 'class="active"'; ?>><a href="dashboard.php?p=urunler"><i class="fa fa-dashboard"></i> <span>Ürünler</span></a></li>
		<li <?PHP if($_GET['p']=='kategoriler') echo 'class="active"'; ?>><a href="dashboard.php?p=kategoriler"><i class="fa fa-dashboard"></i> <span>Kategoriler</span></a></li>
		<li <?PHP if($_GET['p']=='hakkimizda') echo 'class="active"'; ?>><a href="dashboard.php?p=hakkimizda"><i class="fa fa-book"></i> <span>Hakkımızda</span></a></li>
		<li <?PHP if($_GET['p']=='bulten') echo 'class="active"'; ?>><a href="dashboard.php?p=bulten"><i class="fa fa-book"></i> <span>Bülten</span></a></li>
		<li <?PHP if($_GET['p']=='footer') echo 'class="active"'; ?>><a href="dashboard.php?p=footer"><i class="fa fa-dashboard"></i> <span>Footer</span></a></li>
      </ul>
    </section>
    <!-- İşlem Menüsü Final -->
  </aside>

	
	<!----------------------->
	<!-- PHP Content Field --> 
	<!----------------------->
	<div class="content-wrapper">
	<?PHP
		if(isset($_GET['p']))	$p = $_GET['p'];	else	$p = 'genelayarlar';
		
		switch($p)
		{
			case 'genelayarlar':	include('genelayarlar.php');	break;
			case 'mansetler':		include('mansetler.php');		break;
			case 'yenimanset':		include('yenimanset.php');		break;
			case 'mansetduzenle':	include('mansetduzenle.php');	break;
			case 'urunler':			include('urunler.php');			break;
			case 'yeniurun':		include('yeniurun.php');		break;
			case 'urunduzenle':		include('urunduzenle.php');		break;
			case 'kategoriler':		include('kategoriler.php');		break;
			case 'yenikategori':	include('yenikategori.php');	break;
			case 'kategoriduzenle':	include('kategoriduzenle.php');	break;
			case 'yazarlar':		include('yazarlar.php');		break;
			case 'yeniyazar':		include('yeniyazar.php');		break;
			case 'yazarduzenle':	include('yazarduzenle.php');	break;
			case 'duyurular':		include('duyurular.php');		break;
			case 'yeniduyuru':		include('yeniduyuru.php');		break;
			case 'duyuruduzenle':	include('duyuruduzenle.php');	break;
			case 'hakkimizda':		include('hakkimizda.php');		break;
			case 'yonetimkurulu':	include('yonetimkurulu.php');	break;
			case 'siteler':			include('siteler.php');			break;
			case 'yenisite':		include('yenisite.php');		break;
			case 'siteduzenle':		include('siteduzenle.php');		break;
			case 'bulten':			include('bulten.php');			break;
			case 'footer':			include('footer.php');			break;
			case 'adminayar':		include('adminayar.php');		break;
			case 'fiyatguncelle':	include('fiyatguncelle.php');	break;
			
			case 'mansetsil':		include('dist/functions/mansetsil.php');		break;
			case 'urunsil':			include('dist/functions/urunsil.php');			break;
			case 'kategorisil':		include('dist/functions/kategorisil.php');		break;
			case 'yazarsil':		include('dist/functions/yazarsil.php');			break;
			case 'duyurusil':		include('dist/functions/duyurusil.php');		break;
			case 'sitesil':			include('dist/functions/sitesil.php');			break;
			case 'yorumonayla':		include('dist/functions/yorumonayla.php');		break;
			case 'yorumsil':		include('dist/functions/yorumsil.php');			break;
			
			case 'bannerduzenle':	include('bannerduzenle.php');	break;
			case 'bultenOlustur':	include('bultenOlustur.php');	break;	
		}
		
	?>
	</div>	
	<!----------------------------->
	<!-- PHP Content Field Final -->
	<!----------------------------->
	

  <!-- Footer -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">Nobel Yaşam: 2015 - <?PHP echo date('Y'); ?></div>
    Geliştirici: <strong>Metehan Yaşar</strong> &nbsp; İletişim: <strong>info@metehanyasar.com</strong>
  </footer>
  
<!-- JavaScript Import -->
<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
<script>$.widget.bridge('uibutton', $.ui.button);</script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="plugins/morris/morris.min.js"></script>
<script src="plugins/sparkline/jquery.sparkline.min.js"></script>
<script src="plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="plugins/knob/jquery.knob.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.11.2/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<script src="plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>
<script src="plugins/fastclick/fastclick.js"></script>
<script src="dist/js/app.min.js"></script>
<script src="dist/js/pages/dashboard.js"></script>
<script src="dist/js/demo.js"></script>

</body>
</html>
