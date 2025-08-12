<?php
//index.php

$error = '';
$name = '';
$email = '';
$subject = '';
$message = '';

function clean_text($string)
{
	$string = trim($string);
	$string = stripslashes($string);
	$string = htmlspecialchars($string);
	return $string;
}

if(isset($_POST["submit"]))
{
	if(empty($_POST["name"]))
	{
		$error .= '<p><label class="text-danger">Please Enter your Name</label></p>';
	}
	else
	{
		$name = clean_text($_POST["name"]);
		if(!preg_match("/^[a-zA-Z ]*$/",$name))
		{
			$error .= '<p><label class="text-danger">Only letters and white space allowed</label></p>';
		}
	}
	if(empty($_POST["email"]))
	{
		$error .= '<p><label class="text-danger">Input email penerima!</label></p>';
	}
	else
	{
		$email = clean_text($_POST["email"]);
		if(!filter_var($email, FILTER_VALIDATE_EMAIL))
		{
			$error .= '<p><label class="text-danger">Format email salah!</label></p>';
		}
	}
	if(empty($_POST["subject"]))
	{
		$error .= '<p><label class="text-danger">Subject is required</label></p>';
	}
	else
	{
		$subject = clean_text($_POST["subject"]);
	}
	if(empty($_POST["message"]))
	{
		$error .= '<p><label class="text-danger">Message is required</label></p>';
	}
	else
	{
		$message = clean_text($_POST["message"]);
	}
	if($error == '')
	{
		require 'src/class.phpmailer.php';
		$mail = new PHPMailer;
		$mail->IsSMTP();								//Sets Mailer to send message using SMTP
		$mail->Host = 'smtp.gmail.com';		//Sets the SMTP hosts of your Email hosting, this for Godaddy
		$mail->Port = 587;								//Sets the default SMTP server port
		$mail->SMTPAuth = true;							//Sets SMTP authentication. Utilizes the Username and Password variables
		$mail->Username = 'simpledevelopt@gmail.com';					//Sets SMTP username
		$mail->Password = 'pxaeuvzshznslgod';					//Sets SMTP password
		$mail->SMTPSecure = 'tls';							//Sets connection prefix. Options are "", "ssl" or "tls"
		$mail->setFrom($_POST["email"],$_POST["name"]);					//Sets the From email address for the message
		$mail->AddAddress($_POST["email"]);		//Adds a "To" address
		$mail->AddReplyTo($_POST["email"], $_POST["name"]);	//Adds a "Cc" address							//Sets word wrapping on the body of the message to a given number of characters
		$mail->IsHTML(true);							//Sets message type to HTML				
		$mail->Subject = $_POST["subject"];				//Sets the Subject of the message
		$mail->Body = $_POST["message"];				//An HTML or plain text message body
		$mail->addAttachment("D://Download/".$_POST["attach"]);
		//$mail->addAttachment("D://Download/result.jpg");
		if($mail->Send())								//Send an Email. Return true on success or false on error
		{
			$error = '<label class="text-success">Email dengan citra stego telah dikirim ke penerima!</label>';
		}
		else
		{
			$error = '<label class="text-danger">Error!</label>';
		}
		$name = '';
		$email = '';
		$subject = '';
		$message = '';
	}
}

if (isset($_POST['proses'])) {
	$msg = $_POST['msg'];
	$keys = $_POST['key'];    
  
	if(strlen($keys) < 4){ 
	  echo "Input kunci 4 karakter angka.";
	  return; 
	  }
		  for($i=0;$i<4;$i++) 
		  $keys[$i] = $keys[$i]%95;
		  // calc inv matrix
		  $det = $keys[0]*$keys[3] - $keys[1]*$keys[2];
		  $det = (($det%95)+95)%95;
		  $di=0;
		  for($i=0;$i<95;$i++){ 
		  if(($det*$i)%95 == 1) 
		  $di = $i; 
		  }
		  if($di == 0){
			echo "Kunci tidak memiliki nilai inverse, silahkan coba pasangan kunci lainnya.";
		  return; 
		  }
  }

?>
<!DOCTYPE html>
<html>
	<head>
		<title>Hill Cipher & DCT</title>
		<link href="dist/css/bootstrap.css" rel="stylesheet">
		<link rel="stylesheet" href="css/styles.css">
	</head>
	<body>
		<!--navbar-->
		<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <a class="nav-item nav-link active" href="index.html">HALAMAN UTAMA</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-item nav-link" href="encode.php">ENCODE</a>
          <a class="nav-item nav-link" href="decode.html">DECODE</a>
          <a class="nav-item nav-link" href="psnr.html">PENGUJIAN PSNR</a>
        </div>
      </div>
    </nav>
<!--navbarend-->
<br>
<div class="container">
<div class="card mx-auto" style="max-width: 100%;">
<div class="card-header">
	PROSES ENCODE
</div>
</div>
<?php echo $error; ?>
<div class="card mx-auto">
<div class="row">
<div class="col-md-12"></br>
<div class="d-flex justify-content-center">
	<label for="gambar" class="font-weight-bold">PILIH CITRA</label>
</div></br>

<div class="d-flex justify-content-center">
	<input type="file" id="file" accept="image/*" id="">
</div></br>

<div class="d-flex justify-content-center">
	<label for="pesan" class="font-weight-bold">PESAN EMAIL</label>
</div>
<div class="d-flex justify-content-center">
	<textarea class="form-control msg" id="msg" name="msg" style="width:80%;height:80px;" placeholder="Input pesan email.."></textarea>	
</div></br>

<div class="d-flex justify-content-center">
	<label for="pesan" class="font-weight-bold">KUNCI</label>
</div>
<div class="d-flex justify-content-center">
	<input type="text" class="form-control key" id="key" name="key" style="width:80%;" placeholder="Input kunci.."/>
</div></br>

<div class="d-flex justify-content-center">
	<button class="btn btn-primary" style="width:80%;" name="proses" id="proses" onclick='writeIMG()'>PROSES ENKRIPSI</button>
</div></br>

<form method="post">
<div class="d-flex justify-content-center">
	<label for="pesan" class="font-weight-bold">EMAIL PENERIMA</label>
</div>
<div class="d-flex justify-content-center">
	<input type="text" class="form-control email" id="email" name="email" style="width:80%;" placeholder="Input email penerima.."/>
	<input type="hidden" class="form-control attach" id="attach" name="attach"/>
</div></br>
<div class="d-flex justify-content-center">
	<button type="submit" name="submit" class="btn btn-primary submit" style="width:80%;">KIRIM EMAIL</button>
</div></br>
<div class="form-group">
	<input type="hidden" name="subject" class="form-control" placeholder="Enter Subject" value="Stegano Image" />
</div>
<div class="form-group">
	<input type="hidden" name="name" placeholder="Enter Name" class="form-control" value=" " />
</div>
<div class="form-group">
	<input type="hidden" name="message" class="form-control" placeholder="Enter Message" value="Stegano Image"></textarea>
</div>
</div>  
</form>
</div>
</div></br></br>

    </body>
    <script src="jquery.min.js"></script>
    <script src="dct.js"></script>
    <script src="cryptostego.min.js"></script>
    <script>
    function writeIMG(){
		var ciphertext = "";
		var keys = $(".key").val().split("");
		plaintext = $(".msg").val()

        // do some error checking
        if(plaintext.length < 1){ alert("Input pesan email!"); return; }
        if(plaintext.length % 2 == 1){ plaintext = plaintext + "x"; }
        if(keys.length != 4){ alert("Kunci harus terdiri dari 4 karakter numerik"); return; }
        for(i=0;i<4;i++) keys[i] = keys[i]%95;
        ciphertext="";
        for(i=0; i<plaintext.length; i+=2){
            ciphertext += String.fromCharCode((keys[0]*(plaintext.charCodeAt(i)-32) + keys[1]*(plaintext.charCodeAt(i+1)-32))%95 + 32);
            ciphertext += String.fromCharCode((keys[2]*(plaintext.charCodeAt(i)-32) + keys[3]*(plaintext.charCodeAt(i+1)-32))%95 + 32);
        }

        $(".msg").val(ciphertext);

      var start = new Date().getTime();
	  var d = Date.now();
	  var ds = d.toString();
	  var ext = ".jpg";
	  var result = ds.concat(ext);
      console.time('embed');
        function writefunc(){
            if(writeMsgToCanvas('canvas',$("#msg").val(),$("#pass").val(),3)!=null){ 
            var myCanvas = document.getElementById("canvas");  
            var image = myCanvas.toDataURL("image/jpeg",1.0);    
            var element = document.createElement('a');
            element.setAttribute('href', image);
            element.setAttribute('download', result);
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);  
			$(".attach").val(result);      
        }
        }
        loadIMGtoCanvas('file','canvas',writefunc,500);
        var end = new Date().getTime();
        var time = end-start;
        console.log(time);
        console.timeEnd('embed');
    }

	var form = document.getElementById("formSubmit");
      function submitForm(event) {
         event.preventDefault();
         form.style.display = "none";
    }
    form.addEventListener('submit', submitForm);

function showPreviewOne(event){
      if(event.target.files.length > 0){
        let src = URL.createObjectURL(event.target.files[0]);
        let preview = document.getElementById("file-ip-1-preview");
        preview.src = src;
        preview.style.display = "block";
      } 
    }

function add_trade()
{    
    setTimeout(function(){ 
    	var myElement = $('#source');
    	var img = myElement.clone();
    	var element = document.getElementById("temp");
    	element.parentNode.removeChild(element);
    	$('#value').append(img); }, 5000);
}

	function showPreviewTwo(event){
      if(event.target.files.length > 0){
        let src = URL.createObjectURL(event.target.files[0]);
        let preview = document.getElementById("file-ip-2-preview");
        preview.src = src;
        preview.style.display = "block";
      } 
    }

    function myImgRemoveFunctionOne() {
      document.getElementById("file-ip-1-preview").src = "https://i.ibb.co/ZVFsg37/default.png";
    }

	function Decrypt(){
      var plaintext = "";
	  var keys = $(".key").val().split("");
	  ciphertext = $(".msg").val()

      // do some error checking
      if(ciphertext.length < 1){ alert("please enter some ciphertext (letters only, numbers should be spelled)"); return; }
      if(ciphertext.length % 2 == 1){ alert("ciphertext is not divisible by 2 (wrong algorithm?)"); return; }
      if(keys.length != 4){ alert("key should consist of 4 integers"); return; }
      for(i=0;i<4;i++) keys[i] = keys[i]%95;
      // calc inv matrix
      det = keys[0]*keys[3] - keys[1]*keys[2];
      det = ((det%95)+95)%95;
      di=0;
      for(i=0;i<95;i++){ if((det*i)%95 == 1) di = i; }
      if(di == 0){alert("Tidak dapat nilai kunci invert!"); return; }
      ikeys = new Array(4);
      ikeys[0] = (di*keys[3])%95; ikeys[1] = (-1*di*keys[1])%95;
      ikeys[2] = (-1*di*keys[2])%95; ikeys[3] = di*keys[0];
      for(i=0;i<4;i++){ if(ikeys[i] < 0) ikeys[i] += 95; }
      plaintext="";
      for(i=0; i<ciphertext.length; i+=2){
        plaintext += String.fromCharCode((ikeys[0]*(ciphertext.charCodeAt(i)-32) + ikeys[1]*(ciphertext.charCodeAt(i+1)-32))%95 + 32);
        plaintext += String.fromCharCode((ikeys[2]*(ciphertext.charCodeAt(i)-32) + ikeys[3]*(ciphertext.charCodeAt(i+1)-32))%95 + 32);
      }
      $(".msg").val(plaintext);
    }
    </script>
	</body>
</html>