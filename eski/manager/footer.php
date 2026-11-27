<?PHP
	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}
	
	$footer = mysql_fetch_array(mysql_query(" SELECT * FROM footer WHERE id=1 "));
	
?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Footer</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Footer</li>
      </ol>
    </section>

    <!-- Meta Etiketleri Ayarları -->
    <section class="content">
	<form name="metaform" method="POST">

      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">
				<div class="form-group">
                  <input type="text" name="s1" class="form-control" value="<?PHP echo $footer['s1']; ?>">
                </div>  
		  </h3>
        </div>
		
        <div class="box-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Başlık 1</label>
                  <input type="text" name="s1b1" class="form-control" value="<?PHP echo $footer['s1b1']; ?>">
              </div>              
              <div class="form-group">
                <label for="exampleInputEmail1">Başlık 2</label>
                  <input type="text" name="s1b2" class="form-control" value="<?PHP echo $footer['s1b2']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Başlık 3</label>
                  <input type="text" name="s1b3" class="form-control" value="<?PHP echo $footer['s1b3']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Başlık 4</label>
                  <input type="text" name="s1b4" class="form-control" value="<?PHP echo $footer['s1b4']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Başlık 5</label>
                  <input type="text" name="s1b5" class="form-control" value="<?PHP echo $footer['s1b5']; ?>">
              </div>
            </div>
			
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 1</label>
                  <input type="text" name="s1u1" class="form-control" value="<?PHP echo $footer['s1u1']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 2</label>
                  <input type="text" name="s1u2" class="form-control" value="<?PHP echo $footer['s1u2']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 3</label>
                  <input type="text" name="s1u3" class="form-control" value="<?PHP echo $footer['s1u3']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 4</label>
                  <input type="text" name="s1u4" class="form-control" value="<?PHP echo $footer['s1u4']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 5</label>
                  <input type="text" name="s1u5" class="form-control" value="<?PHP echo $footer['s1u5']; ?>">
              </div>
            </div>
          </div>

		  
		  <?PHP
			if(isset($_POST['s1kaydet']))
			{
				$s1 = $_POST['s1'];
				$s1b1 = $_POST['s1b1'];
				$s1b2 = $_POST['s1b2'];
				$s1b3 = $_POST['s1b3'];
				$s1b4 = $_POST['s1b4'];
				$s1b5 = $_POST['s1b5'];
				$s1u1 = $_POST['s1u1'];
				$s1u2 = $_POST['s1u2'];
				$s1u3 = $_POST['s1u3'];
				$s1u4 = $_POST['s1u4'];
				$s1u5 = $_POST['s1u5'];
					
				mysql_query(" UPDATE footer SET s1='$s1',s1b1='$s1b1',s1b2='$s1b2',s1b3='$s1b3',s1b4='$s1b4',s1b5='$s1b5',s1u1='$s1u1',s1u2='$s1u2',s1u3='$s1u3',s1u4='$s1u4',s1u5='$s1u5' WHERE id = 1 ");
				echo ('<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Değişiklikler Kaydediliyor. Lütfen Bekleyin...</div>');
				echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=footer ";');
			}
		  ?>
		  
        </div>
		
		<div class="box-footer">
            <button type="submit" name="s1kaydet" class="btn btn-primary">Değişiklikleri Kaydet</button>
        </div>
	</form>
    </section>
	
	
	
	<!-- İletişim Ayarları -->
	<section class="content">
	<form name="iletisimform" method="POST">
	
      <div class="box box-default">
        <div class="box-header with-border">
          <h3 class="box-title">
			<div class="form-group">
                  <input type="text" name="s2" class="form-control" value="<?PHP echo $footer['s2']; ?>">
            </div>  
		  </h3>
          <div class="box-tools pull-right">
          </div>
        </div>

        <div class="box-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Başlık 1</label>
                  <input type="text" name="s2b1" class="form-control" value="<?PHP echo $footer['s2b1']; ?>">
              </div>              
              <div class="form-group">
                <label for="exampleInputEmail1">Başlık 2</label>
                  <input type="text" name="s2b2" class="form-control" value="<?PHP echo $footer['s2b2']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Başlık 3</label>
                  <input type="text" name="s2b3" class="form-control" value="<?PHP echo $footer['s2b3']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Başlık 4</label>
                  <input type="text" name="s2b4" class="form-control" value="<?PHP echo $footer['s2b4']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Başlık 5</label>
                  <input type="text" name="s2b5" class="form-control" value="<?PHP echo $footer['s2b5']; ?>">
              </div>
            </div>
			
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 1</label>
                  <input type="text" name="s2u1" class="form-control" value="<?PHP echo $footer['s2u1']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 2</label>
                  <input type="text" name="s2u2" class="form-control" value="<?PHP echo $footer['s2u2']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 3</label>
                  <input type="text" name="s2u3" class="form-control" value="<?PHP echo $footer['s2u3']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 4</label>
                  <input type="text" name="s2u4" class="form-control" value="<?PHP echo $footer['s2u4']; ?>">
              </div>
			  <div class="form-group">
                <label for="exampleInputEmail1">Bağlantı 5</label>
                  <input type="text" name="s2u5" class="form-control" value="<?PHP echo $footer['s2u5']; ?>">
              </div>
            </div>
		  </div>
		  <?PHP
			if(isset($_POST['s2kaydet']))
			{
				$s2 = $_POST['s2'];
				$s2b1 = $_POST['s2b1'];
				$s2b2 = $_POST['s2b2'];
				$s2b3 = $_POST['s2b3'];
				$s2b4 = $_POST['s2b4'];
				$s2b5 = $_POST['s2b5'];
				$s2u1 = $_POST['s2u1'];
				$s2u2 = $_POST['s2u2'];
				$s2u3 = $_POST['s2u3'];
				$s2u4 = $_POST['s2u4'];
				$s2u5 = $_POST['s2u5'];
					
				mysql_query(" UPDATE footer SET s2='$s2',s2b1='$s2b1',s2b2='$s2b2',s2b3='$s2b3',s2b4='$s2b4',s2b5='$s2b5',s2u1='$s2u1',s2u2='$s2u2',s2u3='$s2u3',s2u4='$s2u4',s2u5='$s2u5' WHERE id = 1 ");
				echo ('<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    Değişiklikler Kaydediliyor. Lütfen Bekleyin...</div>');
				echo('<meta http-equiv=refresh content=2;URL=dashboard.php?p=footer ";');
			}
		  ?>
		  
        

		<div class="box-footer">
            <button type="submit" name="s2kaydet" class="btn btn-primary">Değişiklikleri Kaydet</button>
        </div>
	
	</form>
    </section>
