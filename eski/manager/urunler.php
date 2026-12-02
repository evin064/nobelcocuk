<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Ürünler</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Ürünler</li>
      </ol>
    </section>

  
  <!-- Ürünler -->
  <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><a href="dashboard.php?p=yeniurun" type="button" class="btn btn-block btn-primary">Yeni Ürün Ekle</a></h3>
			  <h3 class="box-title"><a href="dashboard.php?p=fiyatguncelle" type="button" class="btn btn-block btn-success">Fiyatları Güncelle</a></h3>
            </div>

            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th width="20">R</th>
                  <th>Ürün Adı</th>
                  <th >Kategori</th>
                  <th width="16">Vitrin</th>
                  <th width="16">Stok</th>
                  <th>İşlem</th>
                </tr>
				<?PHP
					$urun_query = mysql_query(" SELECT * FROM urunler LEFT JOIN kategoriler ON urunler.kategori = kategoriler.kategori_id ORDER BY id DESC ");
					while($urun_result = mysql_fetch_array($urun_query))
					{
						$counter++;
						if($urun_result['vitrin']==1) $vtrn = "<img src='dist/img/apply.png' width='16' title='Vitrinde Görünüyor'>"; else $vtrn="<img src='dist/img/stoktayok.png' width='16'>";
						if($urun_result['stok']==1) $stk = "<img src='dist/img/apply.png' width='16' title='Stokta Var'>"; else $stk="<img src='dist/img/stoktayok.png' width='16' ";
						echo('
							<tr>
							<td>'.$counter.'</td>
							<td>'.$urun_result['urunadi'].'</td>
							<td>'.$urun_result['kategori_adi'].'</td>
							<td>'.$vtrn.'</td>
							<td>'.$stk.'</td>
							<td>
								<a href="dashboard.php?p=urunduzenle&id='.$urun_result['id'].'" title="Düzenle"  class="btn btn-s btn-primary"  ><span class="fa fa-reorder"></span></a>
								<a href="dashboard.php?p=urunsil&id='.$urun_result['id'].'" title="Sil"  class="btn btn-s btn-danger"  ><span class="fa fa-trash"></span></a>
								<a href="dashboard.php?p=bultenOlustur&urunId='.$urun_result['id'].'" title="BultenGonder" class="btn btn-s btn-warning"><span class="fa fa-envelope-o"></span></a>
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
