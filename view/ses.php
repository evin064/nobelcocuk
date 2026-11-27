<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
get('s');
_dbSorgu($DB,"select * from kitaplar where seslendirme='".$s."'");
if(mysqli_num_rows($DB)==0){

ipIsle();
echo '<div class="bos">Sayfa Bulunamadı</a>';
}
else{
    $Rs=mysqli_fetch_assoc($DB);
    $sesDosya = null;
    $sesUzanti = null;
    foreach (array('mp4', 'mp3') as $uzanti) {
        if (file_exists('sesler/'.$Rs['dosya'].'.'.$uzanti)) {
            $sesDosya = $Rs['dosya'].'.'.$uzanti;
            $sesUzanti = $uzanti;
            break;
        }
    }
?>
<div class="sesBaslik"><?=$Rs['baslik'];?></div>

<?php if($sesDosya !== null){ ?>
<div class="sesVideo" style="">
<div class="dururBaslat"></div>
<?php if($sesUzanti === 'mp4'){ ?>
<video autoplay="true" id="sesVideo">
  <source src="<?=$url?>sesler/<?=$sesDosya?>" type="video/mp4">
</video>
<?php } else { ?>
<audio autoplay="true" id="sesVideo" controls style="width:100%;max-width:600px;margin:20px auto;display:block;">
  <source src="<?=$url?>sesler/<?=$sesDosya?>" type="audio/mpeg">
</audio>
<?php } ?>

<script type="text/javascript">
var video=document.getElementById("sesVideo");
dururBaslat=false;

$(".dururBaslat").click(function(){
    if(dururBaslat==false){
        dururBaslat=true;
        $(this).css("opacity","0");
        video.play();
    }
    else{
        dururBaslat=false;
        $(this).css("opacity","1");
        video.pause();
    }
})
window.addEventListener('load', function(){
    $(".dururBaslat").css("background-image","url('<?=$url;?>templates/images/sesBaslat.png')");
});
</script>
</div>
<?php
}
else{
    echo '<div class="bos">Seslendirme Hazırlanıyor...</a>';
}
}
?>
