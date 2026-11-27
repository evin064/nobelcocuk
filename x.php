<?php

$Baglan=mysqli_connect("localhost","ncyayinuser","x9m*p23B","ncyayinlari_") or die(mysqli_error());
mysqli_query($Baglan,"SET NAMES 'utf8'");
mysqli_query($Baglan,"SET CHARACTER SET 'utf8'");
mysqli_query($Baglan,"SET COLLATION_CONNECTION = 'utf8_turkish_ci'");
$Baglan->set_charset("utf8");

echo '<table>';
$DB=mysqli_query($Baglan,"select * from kitaplar order by id");
while($Rs=mysqli_fetch_assoc($DB)){
	echo '<tr><td>'.$Rs['baslik'].'</td><td>';
	if(file_exists('sesler/'.$Rs['dosya'].'.mp4'))
	echo 'var';
	else
	echo 'yok';
echo '</td></tr>';
}
echo '</table>';
die();

function kodUret($Deger=6,$Kod=null,$Baslangic=null){
	$karakterler = array();
	$sonuc="";
	if($Kod=="sayi")
		$karakterler = array_merge(range(0,9),range(0,9));
	elseif($Kod=="ozel"){
		$karakterler = array_merge(range(0,9),range('a','z'),range(0,9),range('A','Z'));
		array_push($karakterler, "_", "-");
	}
	else
		$karakterler = array_merge(range(0,9),range('a','z'),range(0,9),range('A','Z'));
	srand((float)microtime()*100000);
	shuffle($karakterler);
	for($i=0; $i<$Deger; $i++){
		$sonuc.=$karakterler[$i];
	}
	if($Kod=="sayi"){
		$bas=rand(1,9);
		if($Baslangic==null)
			$sonuc=$bas.substr($sonuc,1,$Deger);
		else
			$sonuc=$Baslangic.$sonuc;
	}
		return $sonuc;
	
}


function qrCode($s, $w = 200, $h = 200){
	$u = 'https://chart.googleapis.com/chart?chs=%dx%d&cht=qr&chl=%s';
	$url = sprintf($u, $w, $h, $s);
  	return $url;
}


if(isset($_GET['id'])){
    $id=round($_GET['id']);
    $DB=mysqli_query($Baglan,"SELECT * from kitaplar where id='".$id."'") or die(mysqli_error($Baglan));
    $Rs=mysqli_fetch_assoc($DB);
    $qr = qrCode('http://nobelcocukyayinlari.com/s/'.$Rs['seslendirme'], 500, 500); // 200x200


?>
<img src="<?=$qr?>">
<?php
}
else{
    $DB=mysqli_query($Baglan,"SELECT * from kitaplar order by id") or die(mysqli_error($Baglan));
    while($Rs=mysqli_fetch_assoc($DB)){
        echo'<a href="?id='.$Rs['id'].'" target="_blank">'.$Rs['baslik'].'</a><br>
        ';
    }
}
die();
$kod=kodUret(50);
$DB=mysqli_query($Baglan,"SELECT * from kitaplar where seslendirme='".$kod."' or dosya='".$kod."'") or die(mysqli_error($Baglan));
if(mysqli_num_rows($DB)==0)
echo $kod;
else
echo 'Kod Var';

?>