<?php $canonical="https://bodrum.milaskoltukyikama.com"; $title="Anasayfa"; include("./theme/header.php");?>
	<script>
		var imgpath = "./img/";
		var resimler = [imgpath+"1.jpg", imgpath+"2.jpg"];
		var mesajlar = [["Kanepe ve Koltuklar Tertemiz!","Bize ulaşın kanepe ve koltuklarınızı tertemiz yapalım!"],["Araba Koltuklarınızı da Tertemiz Yapıyoruz!","Araba koltuklarınızı da adresinizde pırıl pırıl hale getiriyoruz!"]]
		var indexer = 0;
		$(document).ready(function(){

			for (i = 0; i < resimler.length; i++){
				if(i == 0) $( "#slider" ).append( "<div align=\"center\" id=\"slide"+i+"\" class=\"slides\" style=\"background-image:url("+resimler[i]+");\">"+"<h2>"+mesajlar[i][0]+"</h2><font class=\"sldmsg\">"+mesajlar[i][1]+"</font></div>" ); else $( "#slider" ).append( "<div align=\"center\" id=\"slide"+i+"\" class=\"slides\" style=\"display:none; background-image:url("+resimler[i]+");\">"+"<h2>"+mesajlar[i][0]+"</h2><font class=\"sldmsg\">"+mesajlar[i][1]+"</font></div>" );
			}
		});
		function startslide(){
			$('#slide'+indexer).fadeOut(700);
			if(indexer == resimler.length-1) indexer = -1;
			$('#slide'+(indexer+1)).fadeIn(700);
			indexer++;
		}
		var slideinterval = setInterval(startslide,8000);
	</script>
</head>
<body>
<?php include("./theme/top.php");?>
<div id="slider">
</div>
<div id="content">
	<h1>Bodrum Koltuk Yıkama</h1><hr>
	<div style="display:block;"><div style="display:table-cell;padding-right:20px;"><img style="width:300px;" src="./img/res1.png"></div><div style="display:table-cell;vertical-align:middle;"><p>Bodrum Koltuk Yıkama olarak, uzun yıllardır Bodrum'da hizmet veren bir firma olarak gurur duyuyoruz. Bodrum genelinde müşterilerimize kaliteli hizmet sunmaktan memnuniyet duyuyoruz. Mobilya ve koltuk temizliğinde kullanılan son teknoloji makinelerle, insan sağlığına uygun anti-bakteriyel temizlik ilaçları kullanarak müşterilerimizin ev ve araç koltukları ile oturma gruplarını titizlikle temizliyoruz.</p></div></div>
	<div style="display:block;"><div style="display:table-cell;vertical-align:middle;"><p>Firmamız, koltuk yıkama sektöründe kendini kanıtlamış bir geçmişe sahiptir ve müşteri memnuniyetini en üst düzeyde tutmayı amaçlamaktadır. Sağlık ve temizlik garantisi veren politikamız, sektörde uzmanlığımızı ve kalitemizi vurgulamaktadır. Bodrum ve çevresinde, koltuk yıkama konusunda kusursuz temizlik sunma hedefiyle çalışıyoruz ve yerinde koltuk yıkama hizmetimizle müşterilerimizin beklentilerine profesyonel bir yaklaşım sergiliyoruz.</p></div><div style="display:table-cell;padding-left:20px;"><img style="width:300px;" src="./img/res2.png"></div></div><hr>
	<iframe class="youtube" src="https://www.youtube.com/embed/tR1e6Bp5CbI" frameborder="0" allowfullscreen></iframe>
	<iframe class="youtube" src="https://www.youtube.com/embed/TXjjB70iefY" frameborder="0" allowfullscreen></iframe>
	<hr>
</div>
<?php include("./theme/footer.php"); ?>