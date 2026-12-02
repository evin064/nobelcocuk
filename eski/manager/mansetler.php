<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Manşetler</h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Manşetler</li>
      </ol>
    </section>

    
	<!-- Main content -->
	<section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><a href="dashboard.php?p=yenimanset" type="button" class="btn btn-block btn-primary">Yeni Manşet Ekle</a></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th>R</th>
                  <th>Görsel</th>
                  <th>Url</th>
                  <th>İşlem</th>
                </tr>
				<?PHP
				$manset_query = mysql_query(" SELECT * FROM manset ORDER BY id ASC ");
				while($manset_result = mysql_fetch_array($manset_query))
				{
					$counter++;
					echo('
					<tr>
						<td>'.$counter.'</td>
						<td><img src="../img/slider/'.$manset_result['gorsel'].'" width="170" height="60"></td>
						<td>'.$manset_result['url'].'</td>
						<td>
							<a href="dashboard.php?p=mansetduzenle&id='.$manset_result['id'].'" title="Düzenle"  class="btn btn-s btn-primary" ><span class="fa fa-reorder"></span></a>
							<a href="dashboard.php?p=mansetsil&id='.$manset_result['id'].'" title="Sil"  class="btn btn-s btn-danger"  ><span class="fa fa-trash"></span></a>
						</td>
					</tr>
					');
				}
				?>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
      </div>
    </section>