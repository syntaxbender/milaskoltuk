<?php $canonical="https://milaskoltukyikama.com";  $title="Anasayfa"; include("./theme/header.php");?>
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
	<h1>Milas Koltuk Yıkama</h1><hr>
	<div style="display:block;"><div style="display:table-cell;padding-right:20px;"><img style="width:300px;" src="./img/res1.png"></div><div style="display:table-cell;vertical-align:middle;"><p>Milas koltuk yıkama olarak koltuklarınızı adresinize gelerek pratik bir şekilde, zahmetsizce, deneyimli elemanlarımızla tüm koltuklarınızı pırıl pırıl ilk günkü gibi yapıyoruz! Üstelik yalnızca evinizdeki koltuklarla sınırlı kalmayıp araba koltukları için de hizmet vermekteyiz!</p></div></div>
	<div style="display:block;"><div style="display:table-cell;vertical-align:middle;"><p>Yapmanız gereken tek şey yukarıdaki üst menüdeki telefon numarasını arayıp bizden gün ve saat almanız geri kalan her şeyi bize bırakıyorsunuz biz gelip tüm koltuklarınızı büyük bir titizlikle temizliyoruz! </p></div><div style="display:table-cell;padding-left:20px;"><img style="width:300px;" src="./img/res2.png"></div></div><hr>
	<iframe class="youtube" src="https://www.youtube.com/embed/tR1e6Bp5CbI" frameborder="0" allowfullscreen></iframe>
	<iframe class="youtube" src="https://www.youtube.com/embed/TXjjB70iefY" frameborder="0" allowfullscreen></iframe>
	<hr>
</div>
<?php include("./theme/footer.php"); ?>