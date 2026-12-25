<?php
if (!isset($IncludeSecurity)) die('Sayfa Bulunamadı!');
?>
<div class="kurumsal">
<?php ncCizimler(array(array('tamir.jpg', 'sol', '50px'), array('hediye.jpg', 'sag', '150px'))); ?>
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="kurumsalMenu">
<?php include('include/kurumsalMenu.php');?>
				</div>
			</div>
			<div class="col">

            <style type="text/css">
    
	.kurumsalAdresler{
	/*overflow:hidden;*/
	clear: both;
	text-align:center;
	}
	.kurumsalAdresler .baslik{
		font-weight: bold;
		color:#008bd2;
		text-align: center; 
		margin-top:30px;
		font-size:14pt;
		position: relative;
		display: inline-flex;
		align-items: center;
		height: inherit;
		box-sizing: border-box;
		font-family:'roboto';
	}
	.kurumsalAdresler ul{
	padding:0px;
	text-align:center;
	width:70%;
	margin:auto;
	}
	.kurumsalAdresler ul li{
	list-style:none;
	display:inline-block;
	padding:5px 15px;
	margin:18px 0px;
	font-size:12pt;
	/*border:1px solid #e4daeb;
	border-radius:10px;
	background-color:#f9f8f9;*/
	width: 100%;
    box-sizing:border-box;
	min-height:92px;
	box-shadow: 0px 5px 20px rgb(1 1 1 / 20%);
	}
	.kurumsalAdresler ul li.tek font{
	  /*  padding:18px 15px;*/
		margin-top: 32px;
		display: block;
	}
	.kurumsalAdresler ul li > *{
		display:block;
		margin:6px 0px;
		color:#000;
	}
	.kurumsalAdresler ul li > div{
		font-weight:bold;
		font-size:12pt;
		color: #6f3e82;
		/*display:flex;*/
		/*height:40px;*/
	}
    .kurumsalAdresler ul li > strong{
        color:#00919b;
    }
		</style>

            <div class="kurumsalAdresler">
	<ul class="nc-kisi-agaci">
		<li class="nc-kisi--ust">
			<div><font>Genel Yayın Yönetmeni</font></div>
			<strong>Nevzat Argun</strong>
			<span>nargun@nobelyayin.com</span>
		</li>
		<li>
			<div><font>Yayın Koordinatörü</font></div>
			<strong>Semra Gültekin</strong>
			<span>nobelkids@nobelyayin.com</span>
		</li>
		<li>
			<div><font>Reklam, Sosyal Medya ve Kurumsal İş Birliği</font></div>
			<strong>Sevde KAPU</strong>
			<span>sevde@nobelyayin.com</span>
		</li>
		<li>
			<div><font>İnternet Satış</font></div>
			<strong>Emre AKKUŞ</strong>
			<span>emre@nobelyayin.com</span>
		</li>
		<li>
			<div><font>Genel Dağıtım</font></div>
			<strong>Çetin Erdoğan</strong>
			<span>siparis@nobelyayin.com</span>
		</li>
		</ul>
	</div>
			</div>
		</div>
	</div>
</div>
	