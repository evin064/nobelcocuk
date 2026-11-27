<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>
<style type="text/css">
    .govde{
        width:100%;
        max-width:1200px;
        height:auto;
        margin:auto;
        overflow:hidden;
    }
    .yarismaAciklama{
        margin-top:40px;
        color:#000;
    }
    .yarismaAciklama li{
        margin-top:10px;
    }
    .yarismaAciklama p{
      /*  font-weight:bold;
        font-size:16pt;
        color: #002972;*/
    }
    .yarismaAciklama a{
        color:#cd0000;
    }
    #yarismaSartlari > li{
        list-style:auto !important;
        list-style-type: auto !important;
    }
</style>
<div class="govde">

<?php

if(!isset($_GET['detay'])){?>

<div class="yarismaGorsel">
    <img src="<?=$url?>images/yarisma-banner_.jpg" alt="" width="100%" height="auto">
</div>
<div class="yarismaAciklama">


<p>Bu yıl ilki gerçekleştirilen ve sahiplerini 2022 yılında  bulacak olan <strong>Nobel Çocuk Yayınları  Hikâye Yarışması</strong>, çocuk edebiyatımıza özgün ve nitelikli eserler  kazandırmayı amaçlamaktadır. <br>
  Yazarları yeni eserler üretmeye teşvik eden yarışma; aynı  zamanda farklı disiplinlerden oluşan, söz konusu alanda yetkin ve tarafsız  duruşa sahip seçici kurulu ile de çocuk edebiyatına katkı sunmaktadır. Yarışmanın<strong> </strong>seçici kurulunu <strong>Prof. Dr. Belma Tuğrul</strong>, <strong>Psk.  Prof. Dr. A. Şebnem Soysal</strong>,<strong> Dr.  Gökçe Karaman Benli</strong>, <strong>Dr. Nihan Feyman Gök</strong>, <strong>Dr.  Emine Akyüz, Murat Moroğlu, Eğt. Uzm. Sema Ateş </strong>oluşmaktadır. <br>
  Ödül alacak yazarlara eserlerini yayınlama imkânı sunan  yarışmada bunun yanı sıra birinciye 7000 TL, ikinciye 4000 TL ve üçüncüye 2000  TL para ödülü verilecektir.  Ayrıca  yarışmada iki yazara mansiyon ödülü verilecek olup bu ödülü kazanacak olan  yazarlara ise 500 TL&rsquo;lik para ödülü verilecektir.  <br>
  Tarafsızlık ilkesi temelinde gelecek yıllarda da çocuk  edebiyatına nitelikli eserler kazandırmayı hedefleyen <strong>Nobel Çocuk Yayınları Hikâye Yarışması, Nobel Yayın Grubu</strong>nun 35  yılı aşkın deneyimi çatısında çalışmalarına devam edecektir.  <br>
  <strong>Seçici Kurul: </strong><strong>Prof.  Dr. Belma Tuğrul</strong> (İstanbul  Aydın Üniversitesi, Eğitim Fakültesi, Temel Eğitim Bölümü Okul Öncesi Anabilim  Dalı, Okul Öncesi Ana Bilim Dalı)<br>
  <strong>Psk. Prof. Dr. A. Şebnem Soysal</strong> (Gazi  Üniversitesi, Tıp Fakültesi, Çocuk Sağlığı ve Hastalıkları Ana Bilim Dalı)<br>
  <strong>Dr.  Gökçe Karaman Benli </strong>(Ankara Üniversitesi, Eğitim Bilimleri  Fakültesi, Temel Eğitim Bölümü Okul Öncesi Eğitimi Anabilim Dalı)<br>
  <strong>Dr. Nihan Feyman Gök</strong> (Çankırı Karatekin Üniversitesi Sağlık  Bilimleri Fakültesi Çocuk Gelişimi Bölümü)<br>
  <strong>Dr. Emine Akyüz </strong>(Ankara Üniversitesi, Eğitim Bilimleri Fakültesi,  Türkçe Eğitimi Anabilim Dalı)<br>
  <strong>Murat Moroğlu </strong>(Eskişehir Osmangazi Üniversitesi, Fen-Edebiyat  Fakültesi, Türk Dili ve Edebiyatı)<br>
  <strong>Eğt. Uzm. Sema Ateş </strong>(Nobel Çocuk Yayınları Editörü)</p>
  <p><strong><a href="<?=$url;?>?sayfa=yarisma&detay">Katılım koşulları  için tıklayınız.</a></strong></p>
  <p><strong><a href="<?=$url;?>?islem=indir">Müracaat formunu  indirmek için tıklayınız.</a></strong></p>

  <p><strong><a href="<?=$url;?>?sayfa=degerlendirme">Yarışma değerlendirme aşamaları için tıklayınız. </a></strong></p>
  <p><strong><a href="<?=$url;?>?sayfa=yarisma-sonuclari">Yarısma sonuçları için tıklayın.</a></strong></p>

  



  </div>
  <?php
}else{


?>
<div class="yarismaAciklama">
  <p>NOBEL ÇOCUK YAYINLARI HİKÂYE YARIŞMASI<br>
  YARIŞMA ÖDÜLÜ:</p>
<ul>
  <li>Birinciye : 7.000 ₺</li>
  <li>İkinciye : 4.000 ₺</li>
  <li>Üçüncüye : 2.000 ₺</li>
  <li>Mansiyon Ödülü : 500 ₺</li>
  <li>Mansiyon Ödülü : 500 ₺</li>
</ul>
<p>BAŞVURU TARİHLERİ: <strong>5 KASIM  2021 – 31 MART 2022</strong><br>
  YARIŞMANIN KONUSU: <strong>SERBEST </strong><br>
  YARIŞMANIN KATILIM ŞEKLİ: <strong>E-POSTA</strong><br>
  YARIŞMA ŞARTLARI:</p>
<ul id="yarismaSartlari">
  <li>Yarışma 18  yaşının üzerindeki tüm yazarlara açıktır.</li>
  <li>Başvuracak eserler için konu kısıtlaması olmamakla birlikte “<strong>çocuk hikâyesi</strong>” özelliklerini taşımasına bakılacaktır. Eser 3-6 yaş grubuna hitap etmelidir. Başvuracak eserin teması; <strong>serbesttir.</strong></li>
  <li>Her  katılımcı bir hikâye ile yarışmaya katılabilecektir. </li>
  <li>Katılacak  eser daha önce bir yarışmaya katılmamış, basılı veya dijital ortamda  yayımlanmamış olmalıdır.</li>
  <li>Her katılımcı, kendisinin yazmış olduğu bir eser  ile değerlendirmeye katılacak olup, alıntı veya kopya olduğu tespit edilen  eserler iptal edilecektir. </li>
  <li>Eser  dijital ortamda e-postaya ekli bir dosya olarak gönderilmelidir. </li>
  <li>Eserin gönderilen dosyası üzerinde yazar ile  ilgili herhangi bir bilgi bulunmayacak, eserde sadece ilk sayfasının sol üst  köşesinde rumuz belirtilecektir.</li>
  <li>Katılımcıların eser dosyalarının yanında ikinci  bir Word dosyası olarak kısa öz geçmişlerini de göndermeleri gerekmektedir.  Özgeçmiş dosyasında isimlerinin yanı sıra rumuzlarını da belirtmeleri  gerekmektedir. Bu dosyaya yazarın adı  verilmelidir.</li>
  <li>Eser; Word  dosyasında, 12 punto büyüklüğünde ve Times New Roman yazı karakteri ile  yazılmalıdır. Belirtilen format dışında yazılmış ve resmedilmiş olarak  gönderilen hikâyeler değerlendirmeye alınmayacaktır. </li>
  <li>Eser 200 ile 1.000 kelime aralığında ve Türkçe olmalıdır.</li>
  <li>Hazırlanacak  eserlerde milli menfaatlerimize uymayan söz ve düşüncelere yer verilmesi, milli  bütünlüğümüzün zedelenmesi, hakaret, iftira içerikli sözler olması,  şiddet(sözlü, fiziksel), istismar içeren ifadeler bulunması durumunda  yarışmadan men edilecektir. </li>
  <li>Yarışmaya  katılmak isteyen kişiler <a href="http://www.nobelcocukyayinlari.com">www.nobelcocukyayinlari.com</a> adresindeki müracaat formunu indirip doldurarak, eserleriyle birlikte  e-posta yoluyla göndermek zorundadır, aksi halde gönderilecek hikâye metni  değerlendirmeye alınmayacaktır. </li>
  <li>Müracaat  formunu doldurarak katılım sağlayan tüm katılımcılar yazılı şartların tamamını  kabul etmiş sayılırlar.</li>
  <li>Eser dosyaları&nbsp;<a href="mailto:yarisma@nobelcocukyayinlari.com" target="_blank"><strong>yarisma@nobelcocukyayinlari.com</strong></a> mail adresine gönderilecektir. </li>
  <li>Yarışmaya  katılan eserler Nobel Çocuk Yayınları Yayın Kurulu tarafından ön elemeye tabii  tutulacaktır.</li>
  <li>Ön elemeyi  geçen eserler seçici kurul tarafından değerlendirilecektir. </li>
  <li>Seçici  Kurulu;<br>
    <strong>Prof. Dr. Belma Tuğrul</strong> (İstanbul  Aydın Üniversitesi, Eğitim Fakültesi, Temel Eğitim Bölümü Okul Öncesi Anabilim  Dalı, Okul Öncesi Ana Bilim Dalı)<br>
    <strong>Psk. Prof. Dr. A. Şebnem Soysal</strong> (Gazi  Üniversitesi, Tıp Fakültesi, Çocuk Sağlığı ve Hastalıkları Ana Bilim Dalı)<br>
    <strong> Dr. Gökçe  Karaman Benli </strong>(Ankara Üniversitesi, Eğitim Bilimleri  Fakültesi, Temel Eğitim Bölümü Okul Öncesi Eğitimi Anabilim Dalı)<br>
    <strong>Dr. Nihan Feyman Gök</strong> (Çankırı Karatekin Üniversitesi, Sağlık  Bilimleri Fakültesi, Çocuk Gelişimi Bölümü)<br>
    <strong>Dr. Emine Akyüz </strong>(Ankara Üniversitesi, Eğitim Bilimleri Fakültesi,  Türkçe Eğitimi Anabilim Dalı)<br>
    <strong>Murat Moroğlu </strong>(Eskişehir Osmangazi Üniversitesi, Fen-Edebiyat Fakültesi,  Türk Dili ve Edebiyatı)<br>
    <strong>Eğt. Uzm. Sema Ateş </strong>(Nobel Çocuk Yayınları Editörü) oluşturmaktadır.</li>

  <li>Seçici Kurulda  görev alan kişilerin birinci derece yakınlarına bu yarışmaya katılım hakkı  sağlanmayacaktır.</li>
  <li>Nobel  Yayın Grubu bünyesinde çalışan kişiler yarışmaya katılamaz.</li>
  <li>Son başvuru tarihi <strong>31 Mart 2022'dir</strong>. Bu tarihten sonra gönderilen eserler yarışmaya dâhil  edilmeyecektir. </li>
  <li>İlk üç ve iki mansiyon ödüllerini kazanan ve  eserlerin basım, yayın ve telif hakları ve web sitemiz veya tüm sosyal medyalarımızda yayınlayarak basınla paylaşma  hakkı yayınevimize aittir. Yarışmaya katılan tüm katılımcılar bu şartı kabul  etmiş sayılırlar. </li>
  <li>Ödül  kazanan eserler, yarışmamızın ikinci ayağı olarak düzenlenecek olan hikâye  resimleme yarışmasında yarışmaya konu olacaktır. Bu yarışma aracılığıyla  kitabın resimlemesi yapılabilecektir. Yarışmaya katılan tüm katılımcılar bu  şartı kabul etmiş sayılırlar. </li>
  <li>Yarışma ödülü sonuçları <strong>20 Mayıs 2022</strong> tarihinde basın ve sosyal medya aracılığı ile  açıklanacak ve ödüller sahiplerine verilecektir.</li>
  <li>Ülkemizde  yaşanan Covid-19 salgın hastalığı nedeniyle bu yarışma dijital ortam üzerinden  gerçekleştirilecektir. Ödül töreni ile ilgili açıklama daha sonra yapılacaktır. </li>
</ul>



</div>

<?php
}
?>






</div>
	