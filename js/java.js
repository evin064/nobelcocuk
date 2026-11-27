//	$(document).on("pagecreate", ".AnaSayfaSlider > li", function() {
	//		alert();
	//	});
	//$("#miktarArtir").click(function(){

			
			//$('.AnaSayfaSlider').draggable();
			var website = $('link[rel="alternate"]').attr('href');
			var mouseDefault=0;

	$("#basvuruYap").submit(function(e){
		e.preventDefault();
		if(!this.checkValidity()){
			this.reportValidity();
			return;
		}
        $(".Yukleniyor").fadeIn();
        var data = new FormData($(this)[0]);
        $.ajax({
            type : 'POST',
            url : website+'?islem=basvuruYap',
            data: data,
            dataType : 'json',
            processData: false,
            contentType: false,
            timeout:600000,
            success: function(cevap){
                $(".Yukleniyor").fadeOut();
                $("#guvenlikKodu").css('background-image','url('+website+'guvenlikKodu.jpg?kod='+new Date().getTime()+')');
                if(cevap.tamam){
                    Mesaj("Başvurunuz Alındı","onay");
                    $("#basvuruYap")[0].reset();
                    $("#eserDosyaAdi").text("");
                }
                if(cevap.hata){
                    if(cevap.mesaj)
                    Mesaj(cevap.mesaj,"hata");
                    //alert(cevap.mesaj);
                }
            }
        });
	})


    var MesajDurum=false;
    var MesajToplam=0;
    var MesajSay=0;
    var MesajCalistir;
    function Mesaj(Mesaj,Durum){
            var classDeger;
            if(Durum=="hata")
                classDeger="MesajHata";
            else if(Durum=="onay")
                classDeger="MesajOnay";
            else if(Durum=="uyari")
                classDeger="MesajUyari";
            MesajToplam++;
        
            $(".Mesaj").append('<div class="'+classDeger+'">'+Mesaj+'</div>');
            if(MesajDurum==false){
                MesajDurum=true;
                $(".Mesaj").fadeIn();
                MesajCalistir=setInterval("MesajKapat()",5000);
            }
    }

    function MesajKapat(){
    
        $(".Mesaj > div").eq(MesajSay).animate({opacity:"0"},300,function(){
            $(".Mesaj > div").eq(MesajSay-1).slideUp();
        });
        
        if(MesajToplam==(MesajSay+1))	{
            clearInterval(MesajCalistir);
            $(".Mesaj").fadeOut();
            MesajDurum=false;
        }
        MesajSay++;
    }

    

	var scrollDefault=0;


		var genislik = $(window).width();
			$(".altUst > div").width(genislik/$(".altUst > div").length+"px");
			$(".altUst > div").height(genislik/$(".altUst > div").length+"px");
			$(".alt").css("margin-top",-((genislik/$(".altUst > div").length)/2)+"px");
			

			
			var urunToplamMesaj = $(".urunuInceleyenler").length;
			var urunInceleSayDef=10;
			var urunInceleSira=0;
			var urunInceleSay=urunInceleSayDef+2;
			//var urunInceleInt = setInterval('urunIncele()',1000);

			
			$(".urunDetayTab > div").click(function(){
				$(".urunIcerik > div").hide();
				$(".urunIcerik > div").eq($(this).index()).show();
				$(".urunDetayTab div").removeClass("urunDetayTabSecili");
				$(this).addClass("urunDetayTabSecili");
				
			})
			$("#urunYorumYapUst").click(function(){
				urunDetayGit(2);
			})
			$(".urunTaksitBilgisi").click(function(){
				urunDetayGit(3);
			})

			



/////////////////JAVA2



function Yukleniyor(Deger){
    if(Deger==false)
        $(".Yukleniyor").fadeOut(200);
    else
        $(".Yukleniyor").fadeIn(200);
}
if($("meta[name=pagename]").attr("content")=="kategori"){
    var data= new FormData();
    data.append('deger',$("#deger").val());
    //data.append('deger',$("#filtre").val());
    if($("#filtreDeger").val().length>0){
    data.append("filtre",$("#filtreDeger").val());	
    }
    
    //Islem("?islem=filtreMarkalar2",data);
    Islem("?islem=filtreMarkalar2",data,'#listeleMarkalar','','',false);
}

$('.listeFiltre ul').on('click', 'li', function (){
    if($(this).attr("list"))
        return false;
    var data= new FormData();
    data.append('deger',$(this).attr("deger"));
    data.append('filtre',$(this).attr("val"));
    
    var url = new URL(tamWebSite);
    var ss = url.searchParams.get("ss");
    if(ss!=null)
    data.append('ss',ss);

    if($(this).attr("val")!="")
    Islem("?islem=filtrele",data,'','','',false);
    
})
$('.listeFiltre ul').on('click', 'li[list="fiyat"]', function (){
    $('.listeFiltre ul li[list="fiyat"] button').show();
});
$('.listeFiltre ul li[list="fiyat"] input').keyup(function(e){
        if(e.which==13){
            fiyatFiltre();
        }
})
$('.listeFiltre ul li[list="fiyat"]').on('click', 'input', function (){
    $('.listeFiltre ul li[list="fiyat"] button').show();
})
$('.listeFiltre ul li[list="fiyat"]').on('click', 'button', function (){
    fiyatFiltre();
})
function fiyatFiltre(){
    var min = $("#filtreFiyatMin").val();
    var max = $("#filtreFiyatMax").val();

    if(min.length==0 && max.length==0)
        return false;
    if(inputSayiKontrol(min)=='hayir' || inputSayiKontrol(max) == 'hayir'){
           Mesaj('Fiyat aralığı olarak sadece sayı girebilirsiniz',"hata");
           return false;
    }
    if(min.length>7 || max.length>7){
        Mesaj('Fiyat için çok uzun değer girdiniz',"hata");
        return false;
    }
    if(parseInt(min) > parseInt(max)){
        Mesaj('Min fiyat Max fiyattan büyük olamaz',"hata");
        return false;
    }
    var data= new FormData();
    data.append('deger',parseInt(min)+'-'+parseInt(max));
    data.append('filtre','fiyat');
    Islem("?islem=filtrele",data,'','','',false);
}

function Islem(url,veriler,div,popup,fonksyion,yukleniyorDurum=true){
    if(yukleniyorDurum==true)
    Yukleniyor();

        $.ajax({
        type : 'POST',
        url : website+url,
        data: veriler,
        dataType : 'json',
        processData: false,
        contentType: false,
        timeout:10000,
        success: function(cevap){
            Yukleniyor(false);
            
            if(cevap.tamam){
                
                if(fonksyion)
                    fonksyion();
                
                if(cevap.mesaj)
                    Mesaj(cevap.mesaj,"onay");
                    //alert(cevap.mesaj);

                if(cevap.veriler)
                    $(".Listele").html(cevap.veriler);

                if(cevap.guncelle)
                    veriGetir();
                if(cevap.sepetVeri){
                    $(".SepetimIcerik ul").html(cevap.sepetVeri);
                }
                
                if(cevap.popupKapat)
                    PopupKapat();
                if(cevap.veri){
                    if(popup){
                        PopupAc(cevap.veri);
                        $(".Baslik").html(cevap.baslik);
                    }
                    if(div){
                        $(div).html(cevap.veri)
                    }
                }
                
                
            }
            if(cevap.yonlendir){
                $(".Yukleniyor").fadeIn();
                if(cevap.yonlendir=="yenile")
                    location.reload();
                else
                    location.href=cevap.yonlendir;
            }
            if(cevap.cikis)
                Islem("?islem=cikis","");
            if(cevap.hata)
            if(cevap.mesaj)
                Mesaj(cevap.mesaj,"hata");
        },
        error: function(jqXHR, textStatus){
            Yukleniyor(false);
    if(textStatus === 'timeout')
    {     
        Mesaj(cevap.mesaj,"Sayfa yanÄ±t vermiyor");
    }
},	
    })	
}

function sadeceSayi(deger) {
    $('.listeFiltre ul li[list="fiyat"] button').show();
    var charCode = (deger.which) ? deger.which : event.keyCode;

    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    else
        return true;
}

function inputSayiKontrol(Deger)
{
    if(Deger=="")
        Deger="0";
    var kontrol=/^[0-9]+$/;
    if (Deger.match(kontrol))
    {
        return 'evet';
    }
    else{
        return 'hayir';
    }
}


var aramaKontrolDeger="";
var aramaKontrolInt;
function sonucGetir(){
    $("#aramaYap").removeClass("fa-search");
    $("#aramaYap").addClass("fa-times");
    $(".aramaSonuclari").fadeIn(200,function(){
        $(".aramaSonuclari > div").animate({maxHeight:"100%"});
    });
}
$("#aramaYap").click(function(){
    aramaKapat();
    
})
function aramaKapat(){
    $("#aramaYap").removeClass("fa-times");
    $("#aramaYap").addClass("fa-search");
        aramaKontrolDeger="";
        $("#arama,#mobilArama").val("");
    
    $(".aramaSonuclari > div").animate({maxHeight:"0%"},function(){
            $(".aramaSonuclari").fadeOut(100);
        });
}
function aramaYap(){
    //alert("arama başladı");
    var data = new FormData();
    data.append("arama",aramaKontrolDeger);
    Islem("?islem=aramaYap",data,".aramaSonuclari > div","",sonucGetir,false);
}
$(document).ready(function() {
    $('html').click(function(){
        aramaKapat();
      }); 
      $('.aramaSonuclari > div,#arama,#aramaYap').click(function(e){
        e.stopPropagation();
      })
});
function aramaKontrol(){
    
    if($("#arama").val()!=aramaKontrolDeger){
        aramaKontrolDeger=$("#arama").val();
        
    }
        
    else{
        clearInterval(aramaKontrolInt);
        aramaYap();
    }
}
$("input[type=text],input[type=password]").keyup(function(e){
    if($(this).attr("foruminput")=="evet" && $("#uyeOlGirisYapIslemDugme")){
        if(e.which==13){
            uyeOlGirisYap();
        }
    }
})


$("#arama,#mobilArama").keyup(function(e){
    if($(this).attr("arama")=="web")
        $("#mobilArama").val($(this).val());
    else
        $("#arama").val($(this).val());
    if($(this).val().length > 3){
        if(e.which==13){
            aramaKontrolDeger=$(this).val();
            if(aramaKontrolInt!=undefined)
                clearInterval(aramaKontrolInt);
                   aramaYap();
           }
        else if(e.which==27){
            aramaKapat();
        }else{
               if(aramaKontrolInt==undefined){
                    aramaKontrolInt = setInterval(aramaKontrol,500);
                }
           }
            
    }else{
        if(aramaKontrolInt!=undefined){
            clearInterval(aramaKontrolInt);
            aramaKontrolInt=undefined;
        }
    }
})



$("#sirala").change(function(){
    //alert($(this).val());
    var url = new URL(tamWebSite);
    var f = url.searchParams.get("f");
    if(f!=null)
        location.href="?f="+f+"&ss="+$(this).val();
    else
        location.href="?ss="+$(this).val();
})
var title = document.title;
var alttitle = "Çocuk Kitapları";
window.onblur = function () {
document.title = alttitle;
SliderHover=true;
$(".SliderYukleniyor").stop();	
clearInterval(SliderHareket);
};
window.onfocus = function () {
document.title = title;						 
SliderHover=false;
$(".SliderYukleniyor").animate({width:"100%"}, (SliderSuresi-otosay));
SliderHareket = setInterval("SliderOto()", 100);
};


//SliderAyarla();
$(window).resize(function() {
//BoyutAyarla();
//SliderAyarla();
});
function mobilMenuKapat(){
    $(".mobilMenuIcerik").removeClass("mobil-menu-acik");
    $("body").removeClass("mobil-menu-open");
}
$("#mobilMenu").click(function(e){
    e.stopPropagation();
    $(".mobilMenuIcerik").addClass("mobil-menu-acik");
    $("body").addClass("mobil-menu-open");
});
$(".mobilMenuKapat").click(function(){
    mobilMenuKapat();
});
function filtreMobilKapat(){
    $(".col.filtreler").removeClass("filtre-mobil-acik");
    $("body").removeClass("filtre-mobil-open");
}
$(document).on("click", function(e){
    if($("body").hasClass("filtre-mobil-open")){
        if(!$(e.target).closest(".col.filtreler, .filtreleMobilDugme").length)
            filtreMobilKapat();
    }
    if(!$("body").hasClass("mobil-menu-open"))
        return;
    if($(e.target).closest(".mobilMenuIcerik, #mobilMenu").length)
        return;
    mobilMenuKapat();
});
$(".kurumsalMenu span").click(function(){
    if($(this).attr("durum")=="false"){
        
    $(".kurumsalMenu").animate({height:"270px"},function(){
        $(".kurumsalMenu span").attr("durum","true");
    });
        
    }
    else{
        
        $(".kurumsalMenu").animate({height:"53px"},function(){
        $(".kurumsalMenu span").attr("durum","false");
    });
        
    }
    
})


$(".mobilMenuIcerik > div").css({marginLeft: 0, width: "100%"});
$(".mobilMenuIcerik > div > ul").css({width: "100%"});
$(".filtreleMobilDugme").click(function(e){
    e.stopPropagation();
    if($(window).width() > 900){
        $(".listeFiltre").slideDown();
        return;
    }
    mobilMenuKapat();
    $(".col.filtreler").addClass("filtre-mobil-acik");
    $("body").addClass("filtre-mobil-open");
});
$(".filtreKapat").click(function(e){
    e.stopPropagation();
    if($(window).width() > 900){
        $(".listeFiltre").slideUp();
        return;
    }
    filtreMobilKapat();
});
