<?php if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');?>
	<footer class="nc-footer">
		<div class="nc-footer__tepeler<?=empty($ncSadeAlt) ? ' nc-footer__tepeler--kosu' : '';?>" aria-hidden="true">
			<?php if(empty($ncSadeAlt)){ ?><img class="nc-footer__kosu" src="<?=$url;?>templates/images/tema/cizim/top.png" alt="" loading="lazy"><?php } ?>
			<svg viewBox="0 0 1440 140" preserveAspectRatio="none">
				<path d="M0 72c150-40 300-52 470-28s300 44 470 14 330-56 500-30v112H0z" fill="#d3dfc3"/>
				<path d="M0 90c120-50 260-70 400-40s260 60 420 20 300-70 420-40 160 40 200 40v70H0z" fill="#9db99b"/>
				<path d="M0 110c160-40 300-40 460-10s300 30 460 0 320-40 520 0v40H0z" fill="#47775f"/>
			</svg>
			<div class="nc-tabela nc-tabela--footer"><span><?php echo _t('home_badge'); ?></span></div>
			<?php for ($c = 1; $c <= 8; $c++) { ?>
			<span class="nc-cicek nc-cicek--<?php echo $c; ?>"><svg viewBox="0 0 30 50"><path d="M15 20v30" stroke="#4f9a3a" stroke-width="2.5"/><path d="M15 38c-6-6-10-4-11 0 4 2 8 2 11 0z" fill="#4f9a3a"/><g fill="currentColor"><circle cx="15" cy="7" r="6"/><circle cx="22" cy="12.5" r="6"/><circle cx="19.5" cy="20.5" r="6"/><circle cx="10.5" cy="20.5" r="6"/><circle cx="8" cy="12.5" r="6"/></g><circle cx="15" cy="15" r="4.5" fill="#ffd45e"/></svg></span>
			<?php } ?>
		</div>
		<div class="nc-footer__govde">
			<div class="nc-kap nc-footer__ic">
				<div class="nc-footer__marka">
					<a href="<?=$url;?>" class="nc-footer__logo"><img src="<?=$url;?>templates/images/logo-tema.png" alt="<?php echo htmlspecialchars($site, ENT_QUOTES, 'UTF-8'); ?>" width="92" height="100" loading="lazy"></a>
					<div>
						<p><?php echo _t('footer_slogan'); ?></p>
						<?php echo nobelKitapDugme('', false); ?>
					</div>
				</div>
				<div class="nc-footer__sutun">
					<span class="nc-footer__baslik"><?php echo _t('footer_explore'); ?></span>
					<ul>
						<li><a href="<?=$url;?>kitaplar/"><?php echo _t('menu_books'); ?></a></li>
						<li><a href="<?=$url;?>blog/"><?php echo _t('menu_blog'); ?></a></li>
						<li><a href="<?=$url;?>rights/"><?php echo _t('menu_rights'); ?></a></li>
					</ul>
				</div>
				<div class="nc-footer__sutun">
					<span class="nc-footer__baslik"><?php echo _t('footer_corporate'); ?></span>
					<ul>
						<li><a href="<?=$url;?>hakkimizda/"><?php echo _t('footer_about'); ?></a></li>
						<li><a href="<?=$url;?>basvuru/"><?php echo _t('footer_application'); ?></a></li>
						<li><a href="<?=$url;?>iletisim/"><?php echo _t('footer_contact_link'); ?></a></li>
					</ul>
				</div>
				<div class="nc-footer__sutun nc-footer__iletisim">
					<span class="nc-footer__baslik"><?php echo _t('footer_contact'); ?></span>
					<ul>
						<li><i class="fas fa-phone"></i><span><a href="tel:+905350452052">0 535 045 20 52</a></span></li>
						<li><i class="fas fa-envelope"></i><a href="mailto:nobelkids@nobelcocuk.com">nobelkids@nobelcocuk.com</a></li>
					</ul>
					<div class="nc-sosyal nc-sosyal--footer">
						<a href="https://www.facebook.com/nobelcocukyayinlari" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
						<a href="https://twitter.com/nobelcocuk" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
						<a href="https://www.instagram.com/nobelcocuk/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
						<a href="https://www.youtube.com/channel/UCr45J6rRKaiZXTzxAfucsuA" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
					</div>
				</div>
			</div>
			<div class="nc-kap nc-footer__son">
				<span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(_t('footer_rights'), ENT_QUOTES, 'UTF-8'); ?></span>
				<a href="<?=$url;?>gizlilik-politikasi/"><?php echo _t('footer_privacy'); ?></a>
			</div>
		</div>
	</footer>
	<script type="text/javascript">var website="<?=$url;?>";var tamWebSite="<?php echo str_replace('///','/',($url.'/'.$_SERVER['REQUEST_URI']));?>";var aramaHataMetni=<?php echo json_encode(_t('search_error'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;</script>
	<script type="text/javascript" src="<?php url();?>js/java.js?v=011"></script>
<script type="text/javascript" src="<?php echo $url;?>js/sliders.js?v=2"></script>
<script type="text/javascript" src="<?php echo $url;?>templates/js/tema.js?v=010"></script>
<script type="text/javascript">
$(document).ready(function(){
   $('#sesVideo').bind('contextmenu',function() { return false; });
});
</script>
</body>
</html>
