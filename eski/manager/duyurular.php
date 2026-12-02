<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Duyurular</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Duyurular</li>
      </ol>
    </section>

  <!-- Duyurular -->
  <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><a href="dashboard.php?p=yeniduyuru" type="button" class="btn btn-block btn-primary">Yeni Duyuru Ekle</a></h3>
            </div>

            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th>R</th>
                  <th>Başlık</th>
                  <th>Tarih</th>
                  <th>İşlem</th>
                </tr>
				<?PHP
					$duyurular_query = mysql_query(" SELECT * FROM duyurular ");	
					while($duyurular_result = mysql_fetch_array($duyurular_query))
					{
						$counter++;
						echo('
						<tr>
							<td>'.$counter.'</td>
							<td>'.$duyurular_result['baslik'].'</td>
							<td>'.$duyurular_result['tarih'].'</td>
							<td>
								<a href="dashboard.php?p=duyuruduzenle&id='.$duyurular_result['id'].'" title="Düzenle"  class="btn btn-s btn-primary"  ><span class="fa fa-reorder"></span></a>
								<a href="dashboard.php?p=duyurusil&id='.$duyurular_result['id'].'" title="Sil"  class="btn btn-s btn-danger"  ><span class="fa fa-trash"></span></a>
							</td>
						</tr>
						');
					}
				?>
              </table>
            </div>

          </div>

        </div>
      </div>
    </section>
