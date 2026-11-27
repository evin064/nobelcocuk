<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Yeni Duyuru Ekle</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li><a href="dashboard.php?p=duyurular">Duyurular</a></li>
		<li class="active">Yeni Duyuru</li>
      </ol>
    </section>

    <!-- Duyuru Ekle -->
    <section class="content">
	<form name="duyuruekle" method="POST" enctype="multipart/form-data">
	
      <div class="row">
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Lütfen yeni duyuru bilgilerini eksiksiz girin.</h3>
            </div>

            <form role="form">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Başlık</label>
                  <input type="text" name="baslik" class="form-control"  placeholder="Duyuru Başlığı">
                </div>
				
				<div class="form-group">
                  <label for="exampleInputFile">Görsel</label>
				  <input type="file" name="gorsel" class="form-control">
				</div>
				
				<div class="form-group">
                  <label for="exampleInputPassword1">İçerik</label>
                  <textarea id="editor1" name="icerik" class="form-control" rows="6" ></textarea>
                </div>
				
				<div class="form-group">
                <label>Kitapla İlişkilendir</label>
                <select class="form-control select2" name="kitapx" style="width: 100%;">
				  <option value="0">Seçiniz</option>
				  <?PHP
					$urunx_sorgu = mysql_query(" SELECT * FROM urunler ");
					while($urunx = mysql_fetch_array($urunx_sorgu))
					{
						echo('<option value="'.$urunx['id'].'">'.$urunx['urunadi'].'</option>');
					}
				  ?>
                </select>
				</div>
              
			  
				<div class="form-group">
                  <label for="exampleInputEmail1">Etiketler</label>
                  <input type="text" name="etiketler" class="form-control"  placeholder="Etiketleri virgül ile ayırarak yazınız.">
                </div>
				
				
				
				</div>
				<?PHP
				if(isset($_POST['kaydet']))
				{
					$baslik = $_POST['baslik'];
					$icerik = $_POST['icerik'];
					$etiketler = $_POST['etiketler'];
					$kitapx = $_POST['kitapx'];
					$tarih = date('d.m.Y');
					include('dist/functions/seflink.php');
					$seflink = duzenle($baslik);
					
					$resim__1 = $_FILES["gorsel"];
					if ($resim__1 =="") {}
					else
					{
						include_once('dist/functions/class.upload.php');
						if (isset($_FILES['gorsel']))
						{
							$upload = new upload($_FILES['gorsel']);
							if ($upload->uploaded)
							{
								$rand=rand(0,999999);
								$upload->file_new_name_body = $rand;
								$upload->process('../img/blog');
				
								if ($upload->processed)
								{
									$resim1 = "$upload->file_dst_name";
									$upload->clean();
								}
								else
								{
									echo 'Image Upload Error: '.$upload->error;
								}
					}else { }}}
							
					
					mysql_query(" INSERT INTO duyurular(baslik,seflink,icerik,gorsel,tarih,etiketler,urunid) VALUES('$baslik','$seflink','$icerik','$resim1','$tarih','$etiketler','$kitapx') ");
					echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Kaydediliyor. Lütfen bekleyin...</div>');
					echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=duyurular ";');
					
				}
				?>


              <div class="box-footer">
                <button type="submit" name="kaydet" class="btn btn-primary">Kaydet</button>
              </div>
            </form>
          </div>

        </div>

      </div>

	</form>
    </section>
	
	
<!-- JavaScript Import -->
<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="plugins/fastclick/fastclick.js"></script>
<script src="https://cdn.ckeditor.com/4.5.7/standard/ckeditor.js"></script>
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script>
  $(function () {
    CKEDITOR.replace('editor1');
    $(".textarea").wysihtml5();
  });
</script>