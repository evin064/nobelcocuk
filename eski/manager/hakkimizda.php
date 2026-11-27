<?PHP
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
	$hakkimizda_result = mysql_fetch_array(mysql_query(" SELECT * FROM hakkimizda WHERE id = 1 "));
	$satis_result = mysql_fetch_array(mysql_query(" SELECT * FROM hakkimizda WHERE id = 2 "));
?>    
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Hakkımızda</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Hakkımızda</li>
      </ol>
    </section>

    <!-- Hakkımızda -->
    <section class="content">
	<form name="hakkimizdaform" method="POST">
	
      <div class="row">
        <div class="col-md-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Hakkımızda Yazısı</h3>
			  
              <div class="pull-right box-tools">
                <button type="button" class="btn btn-info btn-sm" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-info btn-sm" data-widget="remove" data-toggle="tooltip" title="Remove">
                  <i class="fa fa-times"></i></button>
              </div>

            </div>

            <div class="box-body pad">
                <textarea id="editor1" name="hakkimizda" rows="10" cols="80"><?PHP echo $hakkimizda_result['hakkimizda']; ?></textarea>
				
				<?PHP
					if(isset($_POST['guncelle1']))
					{
						$hakkimizda = $_POST['hakkimizda'];
						mysql_query(" UPDATE hakkimizda SET hakkimizda='$hakkimizda' WHERE id=1 ");
						
						echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydediliyor. Lütfen bekleyin...</div>');
						echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=hakkimizda ";
					}
				?>
				
			    <div class="box-footer">
                <button type="submit" name="guncelle1" class="btn btn-primary">Değişiklikleri Kaydet</button>
              </div>
            </div>
          </div>
        </div>

      </div>
	
	</form>	
    </section>
	
	
	<!-- Hakkımızda -->
    <section class="content">
	<form name="hakkimizdaform" method="POST">
	
      <div class="row">
        <div class="col-md-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Satış Noktaları</h3>
			  
              <div class="pull-right box-tools">
                <button type="button" class="btn btn-info btn-sm" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fa fa-minus"></i></button>
                <button type="button" class="btn btn-info btn-sm" data-widget="remove" data-toggle="tooltip" title="Remove">
                  <i class="fa fa-times"></i></button>
              </div>

            </div>

            <div class="box-body pad">
                <textarea id="editor2" name="satisnoktalari" rows="10" cols="80"><?PHP echo $satis_result['hakkimizda']; ?></textarea>
				
				<?PHP
					if(isset($_POST['guncelle2']))
					{
						$satisnoktalari = $_POST['satisnoktalari'];
						mysql_query(" UPDATE hakkimizda SET hakkimizda='$satisnoktalari' WHERE id=2 ");
						
						echo('<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Değişiklikler Kaydediliyor. Lütfen bekleyin...</div>');
						echo "<meta http-equiv=refresh content=2;URL=dashboard.php?p=hakkimizda ";
					}
				?>
				
			    <div class="box-footer">
                <button type="submit" name="guncelle2" class="btn btn-primary">Değişiklikleri Kaydet</button>
              </div>
            </div>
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
  
   $(function () {
    CKEDITOR.replace('editor2');
    $(".textarea").wysihtml5();
  });
</script>
