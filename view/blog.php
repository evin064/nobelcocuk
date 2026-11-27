<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>

<div class="container" style="overflow:hidden;">
	<div class="sliders">
		<div class="slidersGorsel"></div>
		<ul>
		<?php _dbSorgu2($DB,"select * from blog_yazilar where durum='1' order by id desc LIMIT 4");
		while($Rs=mysqli_fetch_assoc($DB)){
			_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs['id']."'");
			$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			$icerik=ara('<p>','</p>',$Rs['aciklama']);
		?>
			<li gorsel="<?=$url?>images/blog/standart/<?php echo $RsGorsel['kod'];?>.jpg"><a href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html"><div class="blogBaslik"><?php echo kisalt($Rs['baslik'],60);?></div><div><p><?php echo kisalt($icerik[0],100);?></p><font class="devaminiOku"><?php echo _t('blog_read_more'); ?> <i class="fas fa-arrow-right"></i></font></div></a></li>


			<?php
		}?>
		</ul>
	</div>
	<h3 class="icerikBaslik"><span>Editörün Seçtikleri</span></h3>
	<ul class="anaSayfaIcerikler">
		<?php _dbSorgu2($DB,"select * from blog_yazilar where durum='1' order by id desc");
		while($Rs=mysqli_fetch_assoc($DB)){
			_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs['id']."'");
			$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			$icerik=ara('<p>','</p>',$Rs['aciklama']);
		?>		<li><a href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html"><div style="background-image: url('<?=$url?>images/blog/small/<?php echo $RsGorsel['kod'];?>.jpg');"></div><div><strong class="blogBaslik"><?php echo $Rs['baslik'];?></strong><p><?php echo kisalt($icerik[0],200);?></p>
		<font class="devaminiOku"><?php echo _t('blog_read_more'); ?> <i class="fas fa-arrow-right"></i></font></div></a></li>
			<?php
		}
		?>
	</ul>
	

	</div>
<script type="text/javascript">
	function sliderGorsel(Id){
		$(".sliders li > a > div:last-child").css("display","none");
		$(".sliders li > a > div:first-child").css("color","#333");
		$(".sliders li").eq(Id).find("a > div:first-child").css("color","#073E72");
		$(".sliders li").eq(Id).find("a > div:last-child").css("display","block");
		$(".slidersGorsel").css("background-image","url('"+$(".sliders li").eq(Id).attr("gorsel")+"')");
	}
	$(".sliders li").hover(function(){
		sliderGorsel($(this).index());
	})
	sliderGorsel(0);
</script>