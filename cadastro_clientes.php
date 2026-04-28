<html>
    <head>
        <title>Cadastrar cliente</title>
    
		<style>
			.imagemLogo{
				width:8%;
				height:12%;
			}
			
			.tituloSite{
				position:absolute;
				top:22px;
				font-size:44px;
				text-shadow:2px 2px #ff0000;
			}
		</style>
	</head>
	
    <body>
		<form method="post" action="banco3.php">
			<label>>nome do cliente: </label>
			<input type="text" name="nome_cliente" id="nome_cliente" size="20">

            <label>>telefone do cliente: </label>
            <input type="text" name="tel_cliente" id="tel_cliente" size="20">

			<label>>locação do veículo: </label>
            <input type="text" name="locacao" id="locacao" size="20">

			<br>
			<center>
				<input type="submit" value="CADASTRAR"  />
			</center>
		</form>
	</body>
</html>