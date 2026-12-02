<?PHP
	session_start();
	ob_start();
	include('dist/connect/connect.php');
  if($_SESSION['durum']=="online")	echo "<meta http-equiv=refresh content=0;URL=index.php>";
  $ipAdres=$_SERVER['REMOTE_ADDR'];
  $IpKontrol=mysql_query("select * from ipban where ip = '".$ipAdres."'") or die(mysql_error());
  if(mysql_num_rows($IpKontrol)>0){
    $RsIp=mysql_fetch_assoc($IpKontrol);
    if($RsIp['durum']>10){
      die('Yönetici Girişiniz Durdurulmuştur');
    }
  }
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Nobel Yaşam - Giriş</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">
</head>

<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="giris.php"><b>Yönetim</b> Paneli</a>
  </div>

  <div class="login-box-body">
    <p class="login-box-msg">Yönetim için lütfen giriş yapın.</p>
	
	<?
	if(isset($_POST['oturumac']))
	{
		$username = $_POST['username'];
		$password = md5($_POST['password']);
			
		$sorgu = mysql_fetch_array(mysql_query("SELECT * FROM users WHERE username = '$username'")); 
		if (($username!=""||$password!="")&&($username==$sorgu['username']&&$password==$sorgu['password']))
		{ 
			echo ('<div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Giriş Yapılıyor. Lütfen Bekleyin...</div>');
								
			$_SESSION['durum']="online";
			$_SESSION['username']=$username;

			echo ('<meta http-equiv=refresh content=1;URL=dashboard.php>');
		}
		else
		{		
      $IpKontrol=mysql_query("select * from ipban where ip = '".$ipAdres."'") or die(mysql_error());
      if(mysql_num_rows($IpKontrol)>0){
        $RsIp=mysql_fetch_assoc($IpKontrol);
        $ipDurum=$RsIp['durum'];
        $ipDurum++;
        $IpGuncelle=mysql_query("update ipban set durum='".$ipDurum."' where ip = '".$ipAdres."'") or die(mysql_error());
      }else{
          $IpKaydet=mysql_query("insert into ipban (ip,durum) VALUES ('".$ipAdres."','1')");
      }
			echo ('<div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Geçersiz kullanıcı adı ya da parola!
                    </div>');
		}
	}
	?>

    <form action="" method="POST">
      <div class="form-group has-feedback">
        <input type="text" name="username" class="form-control" placeholder="Kullanıcı Adı">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" name="password" class="form-control" placeholder="Parola">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-8">
          <div class="checkbox icheck">

          </div>
        </div>

        <div class="col-xs-4">
          <button type="submit" name="oturumac" class="btn btn-primary btn-block btn-flat">Oturum Aç</button>
        </div>

      </div>
    </form>

    <a href="#">Parolamı Unuttum</a><br>

  </div>
  Bağlantı kimliği <strong><?PHP echo $_SERVER['REMOTE_ADDR']; ?></strong> olarak kaydedildi.	
</div>


<!-- JavaScript Import -->
<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>

</body>
</html>
