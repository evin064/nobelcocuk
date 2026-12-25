<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>
<style type="text/css">
.kurumsal label{
    display:block;
    margin-top:25px;
}
.kurumsal .form-zorunlu{
    color:#c45a5a;
    font-weight:bold;
}
.kurumsal textarea, .kurumsal input[type="text"], .kurumsal input[type="file"]{
    width:100%;
    border:2px dashed #b9e0ea;
    padding:10px 5px;
    border-radius:10px;
    box-sizing:border-box;
}
.kurumsal input[type="file"]{
    position:absolute;
    width:0.1px;
    height:0.1px;
    opacity:0;
    overflow:hidden;
    z-index:-1;
}
.dosyaYukleAlani{
    margin-top:5px;
}
.dosyaYukleKutu{
    display:flex;
    align-items:center;
    gap:12px;
    width:100%;
    min-height:44px;
    padding:10px 15px;
    border:2px dashed #b9e0ea;
    border-radius:10px;
    box-sizing:border-box;
    background:#fff;
    cursor:pointer;
}
.dosyaYukleKutu:hover{
    background-color:#f5fbfd;
}
.dosyaSecMetin{
    font-weight:bold;
    color:#333;
    flex-shrink:0;
}
.eserDosyaAdi{
    flex:1;
    font-size:14px;
    color:#333;
    word-break:break-all;
}
.eserDosyaAdi:empty{
    display:none;
}
.eserDosyaAdi:not(:empty)::before{
    content:"";
    display:inline-block;
    width:1px;
    height:18px;
    background:#b9e0ea;
    margin-right:12px;
    vertical-align:middle;
}
input[type="submit"]{
	cursor:pointer;
}
input[type="submit"]:hover{
	background-color: #97c6d6;
	color:#FFF;
}
.Yukleniyor {
    position: fixed;
    width: 100%;
    height: 100%;
    z-index: 110;
    background-image: url(../images/yukleniyor.gif);
    background-position: center;
    background-repeat: no-repeat;
    background-size: 60
px
;
    background-color: rgba(0,0,0,0.75);
    display: none;
}
</style>
<?php ncUst(_t('menu_application'), 'Hikâyenizi ya da çizimlerinizi bizimle paylaşın', 'bulut-hayvanlar.jpg', 'gok', 'kesik'); ?>
<div class="kurumsal">
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="kurumsalMenu">
<?php include('include/kurumsalMenu.php');?>
				</div>
			</div>
			<div class="col">
				<div class="kurumsal-aciklama">
				<strong class="baslik">Nobel Çocuk Yayınları Dosya Başvurusu</strong>
<form action="<?=$url?>basvuru-tamamla/" method="post" id="basvuruYap" enctype="multipart/form-data">
<label for="adsoyad">Ad Soyad <span class="form-zorunlu">*</span></label>
<input type="text" name="adsoyad" id="adsoyad" required minlength="5" autocomplete="name">

<label for="adres">Adres <span class="form-zorunlu">*</span></label>
<input type="text" name="adres" id="adres" required minlength="11" autocomplete="street-address">

<label for="telefon">Telefon <span class="form-zorunlu">*</span></label>
<input type="text" name="telefon" id="telefon" required minlength="10" maxlength="15" autocomplete="tel">

<label for="mail">E-Posta <span class="form-zorunlu">*</span></label>
<input type="email" name="mail" id="mail" required autocomplete="email">

<label for="yayinDurumu">Dosyanız daha önce herhangi bir mecrada yayımlandı mı? <span class="form-zorunlu">*</span></label>
<input type="text" name="yayinDurumu" id="yayinDurumu" required minlength="2">

<label for="ozet">Dosyanın Özeti <span class="form-zorunlu">*</span></label>
<textarea name="ozet" id="ozet" cols="30" rows="10" required minlength="50"></textarea>

<label for="fikir">Çalışmanızın Temel Fikri <span class="form-zorunlu">*</span></label>
<textarea name="fikir" id="fikir" cols="30" rows="10" required minlength="30"></textarea>

<label for="yasGrubu">Çalışmanın hitap ettiği yaş grubu <span class="form-zorunlu">*</span></label>
<input type="text" name="yasGrubu" id="yasGrubu" required minlength="2" placeholder="Örn: 3–6 yaş, 7–10 yaş">

<label for="tema">Dosyanız öykülerden oluşuyorsa, öykü listesi ve her öykünün teması <span class="form-zorunlu">*</span></label>
<textarea name="tema" id="tema" cols="30" rows="10" required minlength="10"></textarea>

<label for="diger">Dosyanızın belirtmek istediğiniz diğer özellikleri <span class="form-zorunlu">*</span></label>
<textarea name="diger" id="diger" cols="30" rows="10" required minlength="5"></textarea>

<label for="oyku">Kısa yaşam öyküsü: <span class="form-zorunlu">*</span></label>
<textarea name="oyku" id="oyku" cols="30" rows="10" required minlength="30"></textarea>

<label for="eser">Eseriniz (Word, PDF veya TXT dosyası yükleyiniz) <span class="form-zorunlu">*</span></label>
<div class="dosyaYukleAlani">
<input type="file" name="eser" id="eser" accept=".doc,.docx,.pdf,.txt,.rtf" required>
<label for="eser" class="dosyaYukleKutu">
<span class="dosyaSecMetin">Dosya Seçiniz</span>
<span id="eserDosyaAdi" class="eserDosyaAdi"></span>
</label>
</div>
<script type="text/javascript">
document.getElementById('eser').addEventListener('change', function(){
    var ad = this.files.length ? this.files[0].name : '';
    document.getElementById('eserDosyaAdi').textContent = ad;
});
</script>

<label for="gkod">Güvenlik Kodu <span class="form-zorunlu">*</span></label>
<div id="guvenlikKodu" style="background-image:url(<?=$url?>guvenlikKodu.jpg?kod=<?=time();?>);border-radius:10px;width:200px;height:65px;"></div>
<p></p>
<input type="text" name="gkod" id="gkod" required minlength="6" maxlength="6" placeholder="Resimdeki Kodu Girin" autocomplete="off">
<p></p>
<div><input type="submit" name="gonder" value="Başvuru Yap"></div>
</form>
				</div>
			</div>
		</div>
	</div>
</div>