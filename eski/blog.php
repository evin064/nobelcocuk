<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Blog</title>
<link href="css/style.css" rel="stylesheet" type="text/css" />
</head>

<body>

<!-- Breadcrumb -->
<div class="breadcrumb">
	<div class="breadcrumb-line">
		<a href="index.php?page=anasayfa"><div class="breadcrumb-home"><img src="img/site/home-icon.png" width="15" /></div></a>
		<a href="index.php?page=blog"><div class="breadcrumb-name">BLOG</div></a>
    </div>
</div>

<!-- Kategoriler -->
<div class="kategoriler">
    
    <div class="kategori-left" >
    	<div class="kategori-left-title">Son Yazılar</div>
		<?PHP
			$bloglar_query = mysql_query(" SELECT * FROM duyurular ORDER BY id DESC LIMIT 10 ");
			while($bloglar = mysql_fetch_array($bloglar_query))
			{
				echo('<div class="kategori-line2"><a href="index.php?page=blog&id='.$bloglar['id'].'"><div class="kategori-button2">'.$bloglar['baslik'].'</div></a></div>');
			}
		?>
    </div>
    
    <div class="blogdetay" >
		<?PHP
			$getid = round(mysql_real_escape_string($_GET['id']));
			if($getid == "")	$blogsorgu = mysql_fetch_array(mysql_query(" SELECT * FROM duyurular ORDER BY id DESC LIMIT 1 "));
			else	$blogsorgu = mysql_fetch_array(mysql_query(" SELECT * FROM duyurular WHERE id = '$getid' "));
			
			echo '<strong>'.$blogsorgu['baslik'].'</strong><br><br>';
			if($blogsorgu['gorsel']!="") echo '<img src="img/blog/'.$blogsorgu['gorsel'].'"><br><br>';
			echo $blogsorgu['icerik'].'<br><br>';
			echo '<font size="2"><strong>Tarih:</strong> '.$blogsorgu['tarih'].' <br> <strong>Etiketler: </strong>'.$blogsorgu['etiketler'].'</font><br><br>';

		?>
		<a href="#" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(location.href), 'facebook-share-dialog', 'width=626,height=436'); return false;"><i class="fa fa-facebook"> Facebookta Paylaş</i></a> | <a href="https://twitter.com/share" target="_blank" data-url="<?PHP echo "http://dummiestr.com/index.php?page=blog&id=".$blogsorgu['id']; ?>"  data-lang="tr" ><i class="fa fa-twitter"> Tweetle</i></a><br>
        <div class="edit2"></div>
    </div>
    
    
	<div class="edit2"></div>  
    
</div>

</body>
</html>