<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>

<style type="text/css">

	.Yukleniyor{
			position: absolute;
			width: 100%;
			height: 100%;
			z-index: 110;
		padding-top: 100px;
			background-image: url("dist/img/yukleniyor_.gif");
			background-position: center;
			background-repeat: no-repeat;
			background-size:60px;
			background-color: rgba(0,0,0,0.75);
			display: none;
		}
	.YukleniyorIkon{
		display: block;
		float:left;
		width: 30px;
		height: 30px;
		background-image: url("dist/img/yukleniyor.gif");
		background-position: center;
		background-repeat: no-repeat;
		background-size: contain;
		margin-top: -4px;
		margin-right: 10px;
	}
</style>




	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Bülten Oluştur</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li><a href="dashboard.php?p=bulten">Bülten</a></li>
		<li class="active">Bülten Oluştur</li>
      </ol>
    </section>

    <section class="content">
	<form method="POST" enctype="multipart/form-data"> 
	
      <div class="box box-default">


        <div class="box-body">
		
          <div class="row">
			  
			              <div class="col-md-12">
              <div class="form-group">
                <label for="exampleInputEmail1">Başlık</label>
                  <input type="text" name="baslik" class="form-control" placeholder="Başlık...">
              </div>
							  
							  
          </div>
			 <div class="col-md-12">
              <div class="form-group">
<?php
				  
				  if(isset($_GET['urunId'])){

		$getid = $_GET['urunId'];
	$kitap = mysql_fetch_array(mysql_query(" SELECT * FROM urunler WHERE id = '$getid' "));
	
?>


<div class="UrunDiv">
	<div style="text-align: right;width: 1060px; padding:5px; overflow: hidden;">
	<a style="box-shadow: 0px 0px 5px #888; width:28px; height:28px; border-radius: 5px; background-size: contain; background-position: center; background-image: url('https://www.nobelyasam.com/img/icon/instagram.png'); margin-right: 10px; float:right;text-decoration: none;" href="https://www.instagram.com/nobelyasam/" target="_blank"></a>
	<a style="box-shadow: 0px 0px 5px #888; width:28px; height:28px; border-radius: 5px; background-size: contain; background-position: center; background-image: url('https://www.nobelyasam.com/img/icon/twitter.png'); margin-right: 10px; float:right;text-decoration: none;" href="https://twitter.com/nobelyasam" target="_blank"></a>
		<a style="box-shadow: 0px 0px 5px #888; width:28px; height:28px; border-radius: 5px; background-size: contain; background-position: center; background-image: url('https://www.nobelyasam.com/img/icon/facebook.png'); margin-right: 10px; float:right;text-decoration: none;" href="https://www.facebook.com/nobelyasam/" target="_blank"></a>
		
		</div>
		
<div  style="width: 1060px;margin-right:auto;margin-left:auto;color:rgb(0,0,0);font-family:&quot;Times New Roman&quot;;font-size:medium;"><div  style="width:340px;float:left; margin:auto;"><div  style="width:340px; margin:auto;">
	
	<img src="https://www.nobelyasam.com/img/urunler/<?PHP echo $kitap['gorsel']; ?>" width="340" alt="<?PHP echo $kitap['urunadi'] ?>"  tabindex="0">
	
	<div  dir="ltr" style="opacity: 0.01;"><div id=":wd"  title="İndirin" role="button" tabindex="0" aria-label=" adlı eki indir" data-tooltip-><div ></div></div></div></div><div  style="height:250px;width:340px">
	<div  style="font-family:arial;font-size:16px;margin-top:25px;padding-bottom:7px;border-bottom:1px solid rgb(204,204,204);background-image:url('https://www.nobelyasam.com/img/icon/bilgi.png');background-repeat:no-repeat; background-size: 23px; padding-left:30px;margin-bottom:10px;font-weight:bold;">BİLGİLENDİRME</div>
	
	
					<?PHP
			if($kitap['editor']!="")
			{
			$editor = $kitap['editor'];
				echo('
				<div style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px">
					<div style="width:160px;float:left">Editör</div>
					<div style="float:right" align="right"><b>'.$editor.'</b></div>
				</div>
				');
			}
			?>
	

	
	<div  style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px"><div  style="width:160px;float:left">Çeviri Editörü</div><div  align="right" style="float:right"><b><?PHP echo $kitap['ceviren']; ?></b></div></div>
	<div  style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px"><div  style="width:160px;float:left">Yayın Tarihi</div><div  align="right" style="float:right"><b><?PHP echo $kitap['basimyili']; ?></b></div></div>
	<div  style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px"><div  style="width:160px;float:left">Sayfa Sayısı</div><div  align="right" style="float:right"><b><?PHP echo $kitap['sayfasayisi']; ?></b></div></div>
	<div  style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px"><div  style="width:160px;float:left">Baskı Sayısı</div><div  align="right" style="float:right"><b><?PHP echo $kitap['baskisayisi']; ?></b></div></div>
	<div  style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px"><div  style="width:160px;float:left">Ebatı</div><div  align="right" style="float:right"><b><?PHP echo $kitap['ebat']; ?></b></div></div>
	<div  style="font-family:arial;font-size:13px;margin-top:5px;width:340px;height:20px"><div  style="width:160px;float:left">ISBN</div><div  align="right" style="float:right"><b><?PHP echo $kitap['isbn']; ?></b></div></div>
	<div  style="margin-top:10px;padding-bottom:7px;border-bottom:1px solid rgb(204,204,204)"></div></div>
	
	</div>
	
	
	
	<div  style="width:550px;padding-left:65px;float:left"><div  style="font-family:arial;font-size:24px;font-weight: bold;margin-bottom:10px;"><?PHP echo $kitap['urunadi']; ?></div>
	<div  style="width:100%;font-family:arial;font-size:16px">
		<?PHP echo $kitap['aciklama']; ?>
		</div>
	<div  style="width:100%;font-family:arial;font-size:16px"></div>
	<div  style="font-family:arial;font-size:28px;margin-top:20px;height:80px"><div  align="center" style="width:249.5px;float:left;border-right:1px solid rgb(204,204,204);height:80px"><del><?PHP echo $kitap['listefiyati']; ?> TL</del></div><div  align="center" style="width:230.5px;float:right;height:80px"><?PHP echo $kitap['fiyat']; ?> TL&nbsp;<br><a href="<?php echo $kitap['url'];?>" target="_blank" style="text-decoration: none;text-shadow: 0px 0px 3px #333;"><div style="padding:10px;background-color:rgb(234,93,39);color:#FFF;font-weight: bold;padding-right:20px;padding-left:20px;font-size:14px;padding-top:10px;margin-top:8px;border-radius:20px;margin-right:20px;margin-left:20px;box-shadow: 0px 0px 7px #555;text-shadow: 0px 0px 3px #333;">İNDİRİMLİ SATIN AL</div></a></div></div></div>
	
	<div  style="clear:both"></div></div>
<div class="BenzerUrunler">
<div  style="width: 1060px;margin-right:auto;margin-left:auto;padding-top:70px;padding-bottom:70px;color:rgb(0,0,0);font-family:&quot;Times New Roman&quot;;font-size:medium; height: auto; overflow: hidden;"><div  style="height:35px;margin-bottom:25px"><div  style="height:30px;float:left;background-color:rgb(0,0,0);color:rgb(255,255,255);font-family:arial;padding-right:100px;padding-left:10px;padding-top:5px">BENZER ÜRÜNLER</div></div>
	
	
	<div  style="width:100%; max-width: 1060px;">
			<?PHP

		$kate =	$kitap['kategori'];
		$tavsiye_query = mysql_query(" SELECT * FROM urunler WHERE kategori = '$kate' ORDER BY id DESC LIMIT 4 ");
		while($tavsiye = mysql_fetch_array($tavsiye_query))
		{?>
		
		<div  style="height:310px;width:200px;float:left;margin-right:20px;margin-top:25px; border:1px solid #BBB; padding-top: 10px; "><a href="https://www.nobelyasam.com/index.php?page=kitap&id=<?php echo $tavsiye['id'];?>" style="height:320px;width:200px;float:left;margin-right:0px;margin-top:0px;text-decoration-line:none;display:block" target="_blank"><div  style="width:165px;margin-right:auto;margin-left:auto"><img src="https://www.nobelyasam.com/img/urunler/<?php echo $tavsiye['gorsel'];?>" width="165" height="220" alt="<?php echo $tavsiye['urunadi'];?>"></div>
			
			<div  align="center" style="font-family:arial;font-size:12px;color:rgb(0,0,0);margin-top:10px; height:35px;"><?php echo $tavsiye['urunadi'];?></div>
	<div  align="center" style="font-family:arial;font-size:16px;color:rgb(0,0,0);margin-top:10px;height:20px"><img src="https://www.nobelyasam.com/img/site/bookicon.png" width="15" >&nbsp; <?php echo $tavsiye['fiyat'];?> TL</div></a></div>
		
		<?php
		}?>
	</div></div></div>
	<div style="text-align: center;font-size: 12px;">Bu e-postayı artık almak istemiyorsanız veya e-posta içeriği size ait değilse, <a href="https://www.nobelyasam.com/mailKaraListe.php" target="_blank">lütfen tıklayınız.</a>
</div>
</div>

<?php
}
				  else{
				  ?>
				  
				  
<label for="bulten">Mesaj</label>
                  <textarea id="editor1" name="bulten" rows="10"  class="form-control" ></textarea>
				  <?php
				  }?>
              </div>

            </div>

			  
			              <div class="col-md-4">
              <div class="form-group">
                <label for="exampleInputEmail1">Test E-Posta Adresi</label>
                  <input type="email" name="testAdres" class="form-control" placeholder="E-Posta Adresi...">
              </div>
							  
							  
          </div>
			<!--
		  <div class="form-group">
                  <label for="exampleInputFile">Görsel Yükleme</label>
				  <input type="file" name="gorsel" class="form-control">
                </div>
-->
        </div>
		
		
	
		
        <div class="box-footer" style="text-align: right;">
            <button type="button" name="onIzleme" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">Bülten Önizleme</button>

            <button type="button" name="testGonder" class="btn btn-warning">Test Gönder</button>

            <button type="button" name="bultenGonder" class="btn btn-success">Şimdi Gönder</button>
        </div>
	</form>
    </section>
		<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Bülten Önizleme</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>
<!-- Small modal -->
<div class="modal fade" id="Sonuc" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" disabled>
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <span class="YukleniyorIkon"></span><font></font>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" disabled>Kapat</button>
      </div>
    </div>
  </div>
</div>
<!-- Small modal -->


		
		<!-- JavaScript Import -->
<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="plugins/fastclick/fastclick.js"></script>
<script src="https://cdn.ckeditor.com/4.5.7/standard/ckeditor.js"></script>
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
		<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap3-dialog/1.34.9/css/bootstrap-dialog.min.css" rel="stylesheet" type="text/css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap3-dialog/1.34.9/js/bootstrap-dialog.min.js"></script>
<script type="text/javascript">
	
	
	
	
	
  $(function () {
    CKEDITOR.replace('editor1');
    $(".textarea").wysihtml5();
  });
	
	$("button[name=onIzleme]").click(function(){
	$("#exampleModalCenter").find(".modal-body").html(CKEDITOR.instances.editor1.getData());
$("#exampleModalCenter").find("#exampleModalLongTitle").html($("input[name=baslik]").val());		
		
	})

	$("button[name=testGonder]").click(function(){
	<?php if(isset($_GET['urunId'])){?>
		var ePosta=$(".UrunDiv").html();
		<?php }else{ ?>
		var ePosta=CKEDITOR.instances.editor1.getData();
		<?php } ?>
		var testAdres=$("input[name=testAdres]").val();
		var baslik=$("input[name=baslik]").val();
		
		if(baslik==""){
			alert("Başlık boş olamaz")
			return false;
		}
		
	var data = new FormData();
	 	data.append("ePosta",  ePosta);
		data.append("testAdres",  testAdres);
		data.append("baslik",  baslik);

		$.ajax({
			type:'POST',
			url:'bultenTest.php',
			data:data,
			timeout:5000,
			dataType:'json',
			processData:false,
			contentType: false,
			success:function(cevap){
		
		$('#Sonuc').find(".modal-body span").css("opacity","0");
				if(cevap.tamam){
					$('#Sonuc').find(".modal-body font").html(cevap.tamam);
					
			
				}
				else{
					$('#Sonuc').find(".modal-body font").html("<strong>"+cevap.hata+"</strong>");
					
				}
				$('button').removeAttr('disabled');
				$('#Sonuc').modal(); 
			}
		})
		
	});
	
	function bultenGonder(){
		<?php if(isset($_GET['urunId'])){?>
		var ePosta=$(".UrunDiv").html();
		<?php }else{ ?>
		var ePosta=CKEDITOR.instances.editor1.getData();
		<?php } ?>
		var baslik=$("input[name=baslik]").val();
		
		if(baslik==""){
			alert("Başlık boş olamaz")
			return false;
		}
		
		var data = new FormData();
	 	data.append("Mesaj",  ePosta);
		data.append("baslik",  baslik);
	
		$.ajax({
			type:'POST',
			url:'bultenGonder.php',
			timeout:5000,
			data:data,
			dataType:'json',
			processData:false,
			contentType: false,
			success:function(cevap){
				if(cevap.tamam=="bitti"){
					$('#Sonuc').find(".modal-body font").html("Bülten Gönderildi");
					//$('#Sonuc').modal('hide'); 
					$('#Sonuc').find(".modal-body span").css("opacity","0");
					  $('button').removeAttr('disabled');
				}
				else{
					$('#Sonuc').find(".modal-body font").html("<strong>"+cevap.tamam+"</strong>");
					bultenGonder();
				}
			}
		})
	}
	$(".Yukleniyor").html($("#Sonuc").html());
	//$(".Yukleniyor").show();
	
	$("button[name=bultenGonder]").click(function(){
		
		bultenGonder();
		$('#Sonuc').find(".modal-body font").html("Bülten Gönderiliyor...");
		 $('#Sonuc').modal(); 
	});
	$("#sonucKapatDugme").click(function(){
		$('.Yukleniyor').hide();
	})
</script>