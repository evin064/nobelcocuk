<?PHP
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
	
	$meta_result = mysql_fetch_array(mysql_query(" SELECT * FROM meta WHERE id = 1 "));
	$iletisim_result = mysql_fetch_array(mysql_query(" SELECT * FROM iletisim WHERE id = 1 "));
	$sosyal_result = mysql_fetch_array(mysql_query(" SELECT * FROM sosyalmedya WHERE id = 1 "));
?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Genel Ayarlar</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Genel Ayarlar</li>
      </ol>
    </section>

    <!-- Meta Etiketleri Ayarları -->
    <section class="content">
	<form name="metaform" method="POST">

      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Anasayfa Meta Etiketleri</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
        </div>
		
        <div class="box-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Title</label>
                  <input type="text" name="title" class="form-control" value="<?PHP echo $meta_result['title']; ?>">
              </div>              
              <div class="form-group">
                <label for="exampleInputEmail1">Keywords</label>
                  <input type="text" name="keywords" class="form-control" value="<?PHP echo $meta_result['keywords']; ?>">
              </div>
            </div>
			
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Description</label>
                  <input type="text" name="description" class="form-control" value="<?PHP echo $meta_result['description']; ?>">
              </div>
            </div>
          </div>

		  
		  <?PHP
			if(isset($_POST['metakaydet']))
			{
				$title = $_POST['title'];
				$keywords = $_POST['keywords'];
				$description = addslashes($_POST['description']);
					
				mysql_query(" UPDATE meta SET title='$title', keywords='$keywords', description='$description' WHERE id=1 ");
				echo ('<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Değişiklikler Kaydediliyor. Lütfen Bekleyin...</div>');
				echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=genelayarlar ";');
			}
		  ?>
		  
        </div>
		
		<div class="box-footer">
            <button type="submit" name="metakaydet" class="btn btn-primary">Değişiklikleri Kaydet</button>
        </div>
	</form>
    </section>
	
	
	
	<!-- İletişim Ayarları -->
	<section class="content">
	<form name="iletisimform" method="POST">
	
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">İletişim Ayarları</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
        </div>

        <div class="box-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Telefon</label>
                  <input type="text" name="telefon" class="form-control" value="<?PHP echo $iletisim_result['telefon']; ?>">
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">E-Posta</label>
                  <input type="text" name="eposta" class="form-control" value="<?PHP echo $iletisim_result['eposta']; ?>">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
               <label for="exampleInputEmail1">Fax</label>
                  <input type="text" name="fax" class="form-control" value="<?PHP echo $iletisim_result['fax']; ?>">
              </div>
              <div class="form-group">
               <label for="exampleInputEmail1">Adres</label>
                  <input type="text" name="adres" class="form-control" value="<?PHP echo $iletisim_result['adres']; ?>">
              </div>
            </div>
          </div>
		  
		  <?PHP
			if(isset($_POST['iletisimkaydet']))
			{
				$telefon = $_POST['telefon'];
				$fax = $_POST['fax'];
				$eposta = $_POST['eposta'];
				$adres = $_POST['adres'];
					
				mysql_query(" UPDATE iletisim SET telefon='$telefon', fax='$fax', eposta='$eposta', adres='$adres' WHERE id=1 ");
				echo ('<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Değişiklikler Kaydediliyor. Lütfen Bekleyin...</div>');
				echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=genelayarlar ";');
			}
		  ?>
		  
        </div>

		<div class="box-footer">
            <button type="submit" name="iletisimkaydet" class="btn btn-primary">Değişiklikleri Kaydet</button>
        </div>
	
	</form>
    </section>
	
	
	<!-- Sosyal Medya Ayarları -->
	<section class="content">
	<form name="iletisimform" method="POST">

      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">Sosyal Medya Ayarları</h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
          </div>
        </div>
		
        <div class="box-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Facebook</label>
                  <input type="text" name="facebook" class="form-control" value="<?PHP echo $sosyal_result['facebook']; ?>">
              </div>
              <div class="form-group">
               <label for="exampleInputEmail1">Twitter</label>
                  <input type="text" name="twitter" class="form-control" value="<?PHP echo $sosyal_result['twitter']; ?>">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
               <label for="exampleInputEmail1">Instagram</label>
                  <input type="text" name="instagram" class="form-control" value="<?PHP echo $sosyal_result['instagram']; ?>">
              </div>
            </div>
          </div>
		  
		  <?PHP
			if(isset($_POST['sosyalmedyakaydet']))
			{
				$facebook = $_POST['facebook'];
				$instagram = $_POST['instagram'];
				$twitter = $_POST['twitter'];
					
				mysql_query(" UPDATE sosyalmedya SET facebook='$facebook', instagram='$instagram', twitter='$twitter' WHERE id=1 ");
				echo ('<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Değişiklikler Kaydediliyor. Lütfen Bekleyin...</div>');
				echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=genelayarlar ";');
			}
		  ?>
		  
        </div>

		<div class="box-footer">
            <button type="submit" name="sosyalmedyakaydet" class="btn btn-primary">Değişiklikleri Kaydet</button>
        </div>
	</form>
    </section>
