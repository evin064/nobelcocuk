<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');

_dbSorgu($DB,"SELECT * from yarisma_basvurulari where yarisma_basvurulari_mailDurum is NULL");
while($Rs=mysqli_fetch_assoc($DB)){


$mailMesaj='Merhaba '.$Rs['yarisma_basvurulari_isim'].',<br><br>
<b>Başvurunuz alınmıştır.</b><br><br>

Saygılarımızla<br>
Nobel Çocuk';
    mailGonder($Rs['yarisma_basvurulari_mail'],'Yarışma Başvurunuz Alınmıştır',$mailMesaj);

    _dbSorgu($DBG,"UPDATE yarisma_basvurulari set yarisma_basvurulari_mailDurum='1' where yarisma_basvurulari_id='".$Rs['yarisma_basvurulari_id']."'");
}
?>