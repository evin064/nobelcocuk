<?php if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');?>
	<footer>
		<div class="top"></div>
		<div class="f-container">
			<div class="center">
				<div class="col first">
					<div class="col-wrapper">
						<span><?php echo _t('footer_contact'); ?></span>
							<ul>
								<li>
									<i class="fas fa-map-marker-alt"></i><a href="">Mithatpaşa Cad. No:74 Kocatepe Kültür Merkezi<br>
									Kızılırmak Sokak Girişi 06420 Çankaya / Ankara</a>
								</li>
								<li>
									<i class="fas fa-map-marker-alt"></i><a href="">Rasimpaşa Mah. Nemlizade Sok. 9 Kadıköy / İstanbul</a>
								</li>
								<li>
									<i class="fas fa-phone"></i><a href=""> 0 535 045 20 52</a> <a href="">0(216) 418 20 10</a>
								</li>
								<li>
									<i class="fas fa-envelope"></i><a href="">nobelkids@nobelcocuk.com</a>
								</li>
							</ul>
						<!--<div class="social">
							<ul>
								<li>
									<a class="facebook" href=""><img src="images/facebook.png"></a>
								</li>
								<li>
									<a class="instagram" href=""><img src="images/instagram.png"></a>
								</li>
								<li>
									<a class="twitter" href=""><img src="images/twitter.png"></a>
								</li>
								<li>
									<a class="google" href=""><img src="images/google.png"></a>
								</li>
							</ul>
						</div>-->
					</div>
				</div>
				<div class="col second" style="display:block;">
					<div class="col-wrapper">
						<span><?php echo _t('footer_corporate'); ?></span>
						<ul>
							<li>
								<a href="<?=$url;?>hakkimizda/"><i class="fas fa-chevron-right"></i><?php echo _t('footer_about'); ?></a>
							</li>
							<li>
								<a href="<?=$url;?>basvuru/"><i class="fas fa-chevron-right"></i><?php echo _t('footer_application'); ?></a>
							</li>
							<li>
								<a href="<?=$url;?>iletisim/"><i class="fas fa-chevron-right"></i><?php echo _t('footer_contact_link'); ?></a>
							</li>
						</ul>
					</div>
					<div class="sosyalMedyaFooter">
	<a href="https://www.facebook.com/nobelcocukyayinlari" target="_blank" class="fab fa-facebook-f"></a>
	<a href="https://twitter.com/nobelcocuk" target="_blank" class="fab fa-twitter"></a>
	<a href="https://www.instagram.com/nobelcocuk/" target="_blank" class="fab fa-instagram"></a>
	<a href="https://www.youtube.com/channel/UCr45J6rRKaiZXTzxAfucsuA" target="_blank" class="fab fa-youtube"></a>
</div>
				</div>
				<div class="col last">
					<div class="col-wrapper">
						<span>BLOG</span>
						<a class="all" href="<?=$url;?>blog/">Tümünü Gör</a>

						<?php _dbSorgu2($DB,"select * from blog_yazilar where durum='1' order by rand() LIMIT 2");
		while($Rs=mysqli_fetch_assoc($DB)){
			_dbSorgu2($DBGorsel,"select * from blog_resim where blogId='".$Rs['id']."'");
			$RsGorsel=mysqli_fetch_assoc($DBGorsel);
			$icerik=ara('<p>','</p>',$Rs['aciklama']);
		?>
			
			<div class="box">
							<div class="left">
								<a href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html"><img src="https://www.nobelcocuk.com/images/blog/standart/<?php echo $RsGorsel['kod'];?>.jpg" width="80px"></a>
							</div>
							<div class="right">
								<a class="title" href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html"><?php echo kisalt($Rs['baslik'],60);?></a>
								<a class="date" href="<?php url();?>blog/<?php echo $Rs['seoUrl'];?>.html">Yazıya Git</a>
							</div>
						</div>

			<?php
		}?>


							
					</div>
				</div>
			</div>
			<div class="bottom">
				<span>Nobel Çocuk bir Nobel Yayın Grubu Markasıdır. Tüm Hakları Saklıdır.</span>
			</div>
		</div>
	</footer>
	<script type="text/javascript">var website="<?=$url;?>";var tamWebSite="<?php echo str_replace('///','/',($url.'/'.$_SERVER['REQUEST_URI']));?>";</script>
	<script type="text/javascript" src="<?php url();?>js/java.js?v=009"></script>
<script type="text/javascript" src="<?php echo $url;?>js/sliders.js"></script>
<script type="text/javascript">
$(".mobilAramaAc").click(function(){
	$(".arama").show();
	
})
$(".aramaKapat").click(function(){
	$(".arama").fadeOut(200);
})
$(document).ready(function(){
   $('#sesVideo').bind('contextmenu',function() { return false; });
});
</script>
</body>
</html>