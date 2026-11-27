<?PHP	if($_SESSION['durum']!="online")	{echo "Erisim Engellendi!"; 	exit();}	?>
	
	<!-- Sayfa Kafası -->
	<section class="content-header">
      <h1>Bülten</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Ana Sayfa</a></li>
        <li class="active">Bülten</li>
      </ol>
    </section>

  
  <!-- Ürünler -->
  <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title"><a href="#" id="epostaEklemodalDugme" onClick="epostaEklemodalDugme();" type="button" class="btn btn-block btn-primary">E-Posta Ekle</a></h3>
				<h3 class="box-title"><a href="dashboard.php?p=bultenOlustur" type="button" class="btn btn-block btn-success">Bülten Oluştur</a></h3>
				 
            </div>
            <div class="box-body">
              <table class="table table-bordered">
                <tr>
                  <th width="20">R</th>
                  <th>E-Posta</th>
                  <th>IP Adresi</th>
				  <th>Kayıt Tarihi</th>
					<th>İşlem</th>
                </tr>
				<?PHP
					$bulten_query = mysql_query(" SELECT * FROM bulten where blackList=false ORDER BY id ASC ");
					while($bulten = mysql_fetch_array($bulten_query))
					{
						$counter++;
						echo('
							<tr>
							<td>'.$counter.'</td>
							<td>'.$bulten['eposta'].'</td>
							<td>'.$bulten['ip'].'</td>
							<td>'.$bulten['tarih'].'</td>
														<td>
					
								<a href="#" title="Sil"  class="btn btn-s btn-danger"  onclick="bultenSil(\''.$bulten['id'].'\')"><span class="fa fa-trash"></span></a>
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
<!-- Small modal -->
<div class="modal fade" id="modalSil" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Bülten Sil</h5>

	
      </div>
      <div class="modal-body">
       Seçili Bülteni Silmek istediğinize emin misiniz?
      </div>
      <div class="modal-footer">
       
		  <button type="button" class="btn btn-secondary" onclick="bultenSilVazgecDugme();">Vazgeç</button>
		   <button type="button" class="btn btn-danger" onclick="bultenSilDugme();">Şimdi Sil</button>
      </div>
    </div>
  </div>
</div>


<!-- Small modal -->
<div class="modal fade" id="modalEPostaEkle" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">E Posta Ekle</h5>

	
      </div>
      <div class="modal-body">
		  <label for="epostalar">E Posta adresleri arasına ' , ' (virgül) bırakın.</label>
       <textarea name="epostalar" id="epostalar" cols="30" rows="10" style="width: 100%;"></textarea>
      </div>
      <div class="modal-footer">
       
		  <button type="button" class="btn btn-secondary" data-dismiss="modal">Vazgeç</button>
		   <button type="button" class="btn btn-danger" onclick="bultenEPostaEkle();">E Posta Ekle</button>
      </div>
    </div>
  </div>
</div>

	

<script type="text/javascript">
	
		function epostaEklemodalDugme(){
		$("#modalEPostaEkle").modal();
	}
	
	
var bultenSilId=0;
function bultenSil(Id){
	bultenSilId=Id;
	$("#modalSil").modal();
//alert(Id);
}
function bultenSilDugme(){
	$("#modalSil").find("button").attr("disabled",true);
			
	var data = new FormData();
	 	data.append("id",  bultenSilId);
	
	
			$.ajax({
			type:'POST',
			url:'bultenSil.php',
			data:data,
			timeout:5000,
			dataType:'json',
			processData:false,
			contentType: false,
			success:function(cevap){
				$("#modalSil").modal('toggle');
				location.reload();
				
			}
		})
}
	
	
function bultenEPostaEkle(){
	$("#modalEPostaEkle").find("button").attr("disabled",true);
			
	var data = new FormData();
	 	data.append("epostalar",  $("#epostalar").val());
			$.ajax({
			type:'POST',
			url:'bultenEPostaEkle.php',
			data:data,
			timeout:5000,
			dataType:'json',
			processData:false,
			contentType: false,
			success:function(cevap){
			
				$("#modalEPostaEkle").modal('toggle');
				$("#modalEPostaEkle").find("button").removeAttr('disabled');
	
				location.reload();
			}
		})
}
function bultenSilVazgecDugme(){
	bultenSilId=0;
	$("#modalSil").modal('toggle');
}
	

</script>
