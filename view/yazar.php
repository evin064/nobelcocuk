<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
get('id');
_dbSorgu($DB,"select * from yazarlar where seo='".$id."' and durum='1'");
if(mysqli_num_rows($DB)==0){
    echo '<div class="bos">Sonuç Bulunamadı</div>';
}else{
    $RsY=mysqli_fetch_assoc($DB);

}
?>
<div class="icerikDis kategoriler">
<?php ncCizimler(array(array('bahce.jpg', 'sol', '50px'), array('ressam.jpg', 'sag', '90px'))); ?>

<div class="kitaplarımız" id="yazar">
        <div class="container">
        	<div class="row">
            <div class="col yazar">
				<div class="yazarBio">
                <div class="yazarFoto" style="background-image:url('<?=$url?>images/yazarlar/<?=$RsY['gorsel']?>')"></div>
                <div class="yazarIsim"><?=$RsY['isim']?></div>
                <div class="yazarBiyografi"><?=$RsY['aciklama']?></div>
                </div>
        		</div>
        		<div class="col">
        			<div class="k-kitaplar">
					<div class="yazar-kitapları">
						<div class="yazarın-kitapları">
							<div class="baslik kitaplar">
								<strong style="text-align:left;">Eserleri</strong>
							</div>
                            <?php
                            		//$SorguLimit=" LIMIT ".$SayfaSonuc*($SayfaSayisi-1).",".$SayfaSonuc;
                                    _dbSorgu($DB,"select * from urunler where durum='1' and (yazarlar LIKE '%,".$RsY['id'].",%' or cizerler LIKE '%,".$RsY['id'].",%')".$sirala.$SorguLimit);
                                    if(mysqli_num_rows($DB)==0)
                                    echo '<div class="bos">Sonuç Bulunamadı</div>';
                                    else{

                                    
                                    while($Rs=mysqli_fetch_assoc($DB)){
                                        $urunId=$Rs['id'];
                                    _dbSorgu($DBGorsel,"select * from urun_resimler where urun='$urunId'");
                                        $RsGorsel=mysqli_fetch_assoc($DBGorsel);
                                    ?>
                                        <div class="row yazar-kitap" style="height:245px;">
                                                        <div class="col">
                                                            <div class="yazar-kitap-resim">
                                                                <?php $kapakResim = htmlspecialchars(urunResim($Rs['seoUrl'],$Rs['id'],true,'default'), ENT_QUOTES, 'UTF-8'); ?>
                                                                <?php echo kitapYoutubeIkon($Rs['video']); ?>
                                                                <a class="nc-kapak-link" href="<?php echo $url;?><?php echo $Rs['seoUrl'].'_'.$Rs['id'];?>.html">
                                                                <img src="<?php echo $kapakResim; ?>">
                                                                </a>
                                                            </div>
                                                            <div class="yazar-kitap-aciklama">
                                                          <!--      <b><a href="<?php echo $url;?><?php echo $Rs['seoUrl'].'_'.$Rs['id'];?>.html"><?php echo $Rs['baslik'];?></a></b>
                                                                <span><?php echo number_format($Rs['satisFiyati'],2,',','0');?>₺</span>-->
                                                            </div>
                                                        </div>
                                    </div>
                        
                        
                                    
                        <?php	}}	?>

                        </div>
					</div>
				</div>
        			</div>
        		</div>
        	</div>
        </div>
    </div>
