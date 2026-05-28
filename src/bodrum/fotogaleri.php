
<?php $canonical="https://bodrum.milaskoltukyikama.com/galeri"; $title="İletişim"; include("./theme/header.php");?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.0.47/jquery.fancybox.min.css" />
<script>
function addimg(call){
	$.ajax({
		url: "./imgapi.php",
		type: 'GET',
		dataType: 'json',
		error: function() {
			alert("Resimler yüklenirken bir hata oluştu. #1");
		},
		success: function(data){
			if(data[0] == 0){
				$.each(data[1], function(index, value){
					$("#content").append("<a class=\"gallery\" data-fancybox=\"gallery\" href=\"./ups/"+value+"\"><div><div style=\"background: url('./ups/"+value+"') center center no-repeat;\"></div></div></a>");
				});
				$("#content").append("<hr>");
			}else{
				alert("Resimler yüklenirken bir hata oluştu. #2");
			}
		}
	});
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.0.47/jquery.fancybox.min.js"></script>
</head>
<body onload="addimg();">
<?php include("./theme/top.php");?>
<div id="slider">
<div align="center" id="slide1" class="slides" style="background-image: url('./img/image.jpg');"><h2>Foto Galeri</h2><font class="sldmsg">Nice mükemmel olarak yaptığımız işlerden bazıları...</font></div>
</div>
<div id="content">
<h1>Foto Galeri</h1>
<hr>
</div>
<?php include("./theme/footer.php"); ?>