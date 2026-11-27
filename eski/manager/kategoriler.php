<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Kategoriler</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Kategoriler</li>
      </ol>
    </section>

    <!-- Main content -->

  <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><a href="dashboard.php?p=yenikategori" type="button" class="btn btn-block btn-primary">Yeni Kategori Ekle</a></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th>Sıra</th>
                  <th>Kategori</th>
                  <th>İşlem</th>
                </tr>
				<?PHP
					$kategori_query = mysql_query(" SELECT * FROM kategoriler ORDER BY kategori_sira ASC ");
					while($kategori_result = mysql_fetch_array($kategori_query))
					{
						echo('
						<tr>
							<td>'.$kategori_result['kategori_sira'].'</td>
							<td>'.$kategori_result['kategori_adi'].'</td>
							<td>
								<a href="dashboard.php?p=kategoriduzenle&id='.$kategori_result['kategori_id'].'" title="Düzenle"  class="btn btn-s btn-primary"  ><span class="fa fa-reorder"></span></a>
								<a href="dashboard.php?p=kategorisil&id='.$kategori_result['kategori_id'].'" title="Sil"  class="btn btn-s btn-danger"  ><span class="fa fa-trash"></span></a></td>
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
