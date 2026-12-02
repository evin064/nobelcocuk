
var SliderAdet;
var SliderGenislik;
var Slider;
var SliderIslem="Ileri";
var SliderKontrol=false;
var siteurl=$("link[rel=alternate]").attr("href");
var sayfaIsmi=$("meta[name=pagename]").attr("content");
var SliderDurum=false;
function Sliders(){
	for(var i =0;i<$(".Sliders").length;i++){
		var Genislik=$(".Sliders").eq(i).find("ul li").eq(2).outerWidth(true);
		var Yukseklik=$(".Sliders").eq(i).find("ul li").eq(2).outerHeight(true);
		var Adet=Math.ceil($(".Sliders").eq(i).find("ul li").length/$(".Sliders").eq(i).find("strong").eq(1).html());
		var YeniDeger=Genislik*Adet;
		$(".Sliders").eq(i).find("ul").height(Math.ceil(Yukseklik)*Math.ceil($(".Sliders").eq(i).find("strong").eq(1).html())+"px");
		var Sayfalar=$(".Sliders").eq(i).find("strong").eq(1).html()*$(".Sliders").eq(i).find("strong").eq(0).html();

		Sayfalar=Math.ceil($(".Sliders").eq(i).find("ul li").length/Sayfalar);
		$(".Sliders .Slider").eq(i).css("width", YeniDeger + "px");
		var SayfalaraBol='<i class="fas fa-circle SliderSayfa" onClick="SliderSayfa(0);" aria-hidden="true" style="font-size: 16px;"></i>';
		for(var a=1;a<Sayfalar;a++)
			SayfalaraBol=SayfalaraBol+'<i class="far fa-circle SliderSayfa" onClick="SliderSayfa('+a+');" aria-hidden="true" style="font-size: 16px;"></i>';
		$(".Sliders").eq(i).find("font").html(SayfalaraBol);
	}
	SliderDurum=true;
}
if(sayfaIsmi=="")
Sliders();
window.onload = function () {


if(SliderDurum==true){
	for(var s=0;s<$(".AnaSayfaSlider > li").length;s++)
	$(".AnaSayfaSlider > li").eq(s).find("img").attr("src",siteurl+"images/sliders/mega/"+$(".AnaSayfaSlider > li").eq(s).find("img").attr("gorsel"));
	//$(".AnaSayfaSlider > li").eq(s).css("background-image","url("+siteurl+"images/sliders/mega/"+$(".AnaSayfaSlider > li").eq(s).attr("gorsel")+")");

	for(var aa=0; aa< $(".listeResim").length; aa++){

		$(".listeResim").eq(aa).css("background-image","url('"+$(".listeResim").eq(aa).attr("gorsel")+"')");
		$(".listeResim").eq(aa).removeAttr("gorsel");
	}

}
else{
	for(var i=0; i< 32; i++){
		$("#urunler > li").eq(i).find(".listeResim").css("background-image","url('"+$("#urunler > li").eq(i).find(".listeResim").attr("resim")+"')");
		$("#urunler > li").eq(i).find(".listeResim").removeAttr("resim");
	}
}
}
var SliderDegisFark=0;
function SliderAyarla(){
	var Yukseklik=$(this).height();
	var Genislik=$(this).width();
	var HVideo=(360/640)*Genislik;
	var Divst=$(".Divst").width();
	
	if(Genislik<=700){
		var DivstLi=((Divst-15)/1);
		SliderDegisFark=3;
		$(".Sliders font").hide();
	}
	else if(Genislik<=900){
		var DivstLi=((Divst-40)/2);
		SliderDegisFark=2
		$(".Sliders font").hide();
	}
	else if(Genislik<=1150){
		var DivstLi=((Divst-65)/3);
		SliderDegisFark=1;
		$(".Sliders font").show();
	}
	else{
		SliderDegisFark=0;
		var DivstLi=((Divst-90)/4);
		$(".Sliders font").show();
	}
	
	$(".Slider li,.Bolumler li").css("width",DivstLi+"px");
	$(".Slider li,.Bolumler li").css("height",((360/640)*DivstLi)+"px");
	$(".Slider li span,.Bolumler li span").css("height",(((360/640)*DivstLi)-20)+"px");
	
	
	
	for(var i =0;i<$(".Sliders").length;i++){
		var Genislik=$(".Sliders").eq(i).find("ul li").eq(2).outerWidth(true);
		var Yukseklik=$(".Sliders").eq(i).find("ul li").eq(2).outerHeight(true);
		var Adet=Math.ceil($(".Sliders").eq(i).find("ul li").length/$(".Sliders").eq(i).find("strong").eq(1).html());
		var YeniDeger=Genislik*Adet;
		$(".Sliders .Slider").eq(i).css("width", YeniDeger + "px");

		var Yukseklik=$(".Sliders").eq(i).find("ul li").eq(2).outerHeight(true);
		$(".Sliders").eq(i).find("ul").height(Math.ceil(Yukseklik)*Math.ceil($(".Sliders").eq(i).find("strong").eq(1).html())+"px");
		SliderDegis($(".Sliders").eq(i).find("strong").eq(2).html(),'NoAnimate');
	}
}


$('body').on('click', '.SliderIleriButton', function (){
	SliderIslem="Ileri";
	SliderDegis(SliderIslem);
})
$('body').on('click', '.Sliders li', function (){
	SliderIslem="Yok";
})
$('body').on('click', '.SliderGeriButton', function (){
	SliderIslem="Geri";
	SliderDegis(SliderIslem);
})
$('body').on('mouseup', '.Sliders', function (){
	if(SliderIslem=="Yok"){
		SliderIslem="";
	}
	else{
		SliderGenislik=$(this).find("ul li").eq(2).outerWidth(true);
		SliderAdet=Math.ceil($(this).find("ul li").length/$(this).find("strong").eq(1).html());
		Slider=$(".Sliders").index($(this));
	}
	
})
function SliderDegis(Islem,Durum,Baslangic){

	if(Islem==undefined)
		return false;

	var SliderMiktar=Math.ceil($(".Sliders").eq(Slider).find("strong").eq(0).html());
	var SliderDeger=Math.ceil($(".Sliders").eq(Slider).find("strong").eq(2).html());
	SliderMiktar=SliderMiktar-SliderDegisFark;
	var SliderIDurum=true;
	if(Islem=="Ileri"){
		if (SliderDeger < SliderAdet - 1){
			if((SliderDeger+(SliderMiktar*2)) < SliderAdet){
				SliderDeger=SliderDeger+SliderMiktar;
			}
			else{
				SliderDeger=SliderAdet-SliderMiktar;
			}
		}
		else
			SliderIDurum=false;
	}
	else if(Islem=="Geri"){
		if (SliderDeger > 0){
			if (SliderDeger-SliderMiktar > 0){
				SliderDeger=SliderDeger-SliderMiktar;
			}
			else{
				SliderDeger=0;
			}
		}
		else
			SliderIDurum=false;
	}else{
		SliderDeger=SliderMiktar*Islem;
		if(SliderDeger+SliderMiktar > SliderAdet - 1){
			SliderDeger=SliderAdet-SliderMiktar;
		}
		else
			SliderIDurum=false;
	}
	var Genislik=$(this).width();
		$(".Sliders").eq(Slider).find("i.SliderSayfa").removeClass("fas fa-circle");
		$(".Sliders").eq(Slider).find("i.SliderSayfa").addClass("far fa-circle");
		$(".Sliders").eq(Slider).find("i.SliderSayfa").eq(Math.ceil(SliderDeger/SliderMiktar)).removeClass("far fa-circle");
		$(".Sliders").eq(Slider).find("i.SliderSayfa").eq(Math.ceil(SliderDeger/SliderMiktar)).addClass("fas fa-circle"); 
		$(".Sliders").eq(Slider).find("strong").eq(2).html(SliderDeger);	
	
	var SliderYeniGenislik =  SliderGenislik* SliderDeger;
	if(SliderMenuDurum==true && SliderIDurum==true){
		SliderMenuDurum=false;
		SliderYeniGenislik=SliderYeniGenislik+(xPoss-IlkX);
		xPoss=0;
		lkX=0;
	}

	if(Durum=="NoAnimate"){
		$(".Sliders").eq(Slider).find("ul").css("margin-left", SliderYeniGenislik + "px");
	}
	else{
		if(Baslangic==undefined)
	$(".Sliders").eq(Slider).find("ul").animate({marginLeft: "-" + SliderYeniGenislik + "px"}, 500);	
		else
			$(".Sliders").eq(Slider).find("ul").animate({marginLeft: (Baslangic + SliderYeniGenislik) + "px"}, 500);
	}
	Islem=undefined;
}

function SliderSayfa(Sayfa){
	SliderIslem=Sayfa;
	SliderDegis(SliderIslem);
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////	
///////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////




var ASStoplamLi = $(".AnaSayfaSlider li").length;
var ASSliDeger = 0;
var otosay=0;
var SliderSuresi=6000;
var SliderHover=false;
$('.AnaSayfaSlider li').eq(0).animate({opacity:"1"},500);
//$(".SliderYukleniyor").animate({width:"100%"},SliderSuresi);

$("#SliderIleriButton").click(function(){
//	$(".SliderYukleniyor").animate({width:"0%"},0,function(){
//		if(SliderHover==false)
//		$(".SliderYukleniyor").animate({width:"100%"},SliderSuresi);
//	});
	if (ASSliDeger < ASStoplamLi-1){
		$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"0"},300);
		ASSliDeger++;
		$('.AnaSayfaSlider li').eq(ASSliDeger).show();
		$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"1"},500);
	}
	else{
		$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"0"},300);
		ASSliDeger=0;
		$('.AnaSayfaSlider li').eq(ASSliDeger).show();
		$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"1"},500);
	}
	$('.AnaSayfaSlider li').hide();
	$('.AnaSayfaSlider li').eq(ASSliDeger).show();
	return false;
})
	$("#SliderGeriButton").click(function(){
	//	$(".SliderYukleniyor").animate({width:"0%"},0,function(){
	//		if(SliderHover==false)
	//		$(".SliderYukleniyor").animate({width:"100%"},SliderSuresi);			
	//	});
	if (ASSliDeger > 0){
		$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"0"},300);
		ASSliDeger--;
		$('.AnaSayfaSlider li').eq(ASSliDeger).show();
		$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"1"},500);
	}
		else{
			$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"0"},300);
			ASSliDeger=(ASStoplamLi-1);
			$('.AnaSayfaSlider li').eq(ASSliDeger).show();
			$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"1"},500);
		}
		$('.AnaSayfaSlider li').hide();
		$('.AnaSayfaSlider li').eq(ASSliDeger).show();
	return false;
})

function SliderOto(){
	if(SliderHover==false){
		if(otosay>=SliderSuresi){
			otosay=0;
		//	$(".SliderYukleniyor").animate({width:"0%"},0,function(){
		//		$(".SliderYukleniyor").animate({width:"100%"},SliderSuresi);
		//	});
			if (ASSliDeger < ASStoplamLi-1){
				$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"0"},300);
				ASSliDeger++;
				$('.AnaSayfaSlider li').eq(ASSliDeger).show();
				$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"1"},500);
			}
			else{
				$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"0"},300);
				ASSliDeger=0;
				$('.AnaSayfaSlider li').eq(ASSliDeger).show();
				$('.AnaSayfaSlider li').eq(ASSliDeger).animate({opacity:"1"},500);
			}
			$('.AnaSayfaSlider li').hide();
			$('.AnaSayfaSlider li').eq(ASSliDeger).show();
		
		}
		else{
			otosay+=100;	
		}
	}
	return false;
}
// Ana sayfa slider zamanlayıcısı. Global olmalı: java.js pencere odak olaylarında durdurup yeniden başlatır.
// Sayfada slider yoksa zamanlayıcı hiç başlatılmaz.
var SliderHareket = null;
$(document).ready(function(){
	if ($('.AnaSayfaSlider li').length > 1)
		SliderHareket = setInterval(SliderOto, 100);
});
$(".AnaSayfaSlider").hover(function(){
	SliderHover=true;
	//$(".SliderYukleniyor").stop();	
	//clearInterval(SliderHareket);
}, function(){
	SliderHover=false;
	//$(".SliderYukleniyor").animate({width:"100%"}, (SliderSuresi-otosay));
	//SliderHareket = setInterval("SliderOto()", 100);
})



//////////////////////////////////////////////////
/////////////////////////////////////////////////