<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');?>
<div>
	<a href="<?php url();?>hesabim/siparislerim/"<?php if($sayfa=="siparislerim"){echo ' id="hesabimMenuSecili"';}?>><i class="fas fa-shopping-cart"></i> Siparişlerim</a>
	<a href="<?php url();?>hesabim/bilgilerim/"<?php if($sayfa=="bilgilerim"){echo ' id="hesabimMenuSecili"';}?>><i class="fas fa-user"></i> Kişisel Bilgilerim</a>
	<a href="<?php url();?>hesabim/favorilerim/"<?php if($sayfa=="favorilerim"){echo ' id="hesabimMenuSecili"';}?>><i class="fas fa-heart"></i> Favorilerim</a>
	<!--<a href="<?php url();?>hesabim/adreslerim/"<?php if($sayfa=="adreslerim"){echo ' id="hesabimMenuSecili"';}?>><i class="fas fa-address-card"></i> Adreslerim</a>-->
	<a href="<?php url();?>hesabim/sifremi-degistir/"<?php if($sayfa=="sifremi-degistir"){echo ' id="hesabimMenuSecili"';}?>><i class="fas fa-key"></i> Şifremi Değiştir</a>
	<a href="#" id="HesabimCikisYap"><i class="fas fa-sign-out-alt"></i> Çıkış Yap</a>
</div>