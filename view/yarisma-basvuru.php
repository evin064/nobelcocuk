<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>
<form action="http://basvuru.nobelcocuk.com/basvuru.php" method="post" enctype="multipart/form-data">


<input type="file" name="dosya" id="dosya">
<input type="hidden" value="gönder" id="1gonder">

</form>
<button id="gonder">Gönder</button>
<script type="text/javascript">

$("#gonder").click(function(){
    var data = new FormData();
	 	data.append("dosya",  $( '#dosya' ).files);
	
		$.ajax({
            type: "POST",
            enctype: 'multipart/form-data',
            url: 'http://basvuru.nobelcocuk.com/basvuru.php',
            data: data,
            processData: false,
            contentType: true,
            cache: true,
            timeout: 600000,
            success: function (sonuc) {
alert(sonuc);

            },
            error: function (jqXHR, exception) {
               // $("#result").text(e.responseText);
               Mesaj(jqXHR.status,"hata");
               Mesaj(exception,"hata");
            }
        });
            
})
</script>