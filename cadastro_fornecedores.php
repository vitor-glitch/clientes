<html>
    <head>
        <title>Cadastrar carro</title>
    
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
		<form method="post" action="banco2.php">
			<label>>nome do fornecedor: </label>
			<input type="text" name="nome_fornecedor" id="nome_fornecedor" size="20">

            <label>>telefone do fornecedor: </label>
            <input type="text" name="tel_fornecedor" id="tel_fornecedor" size="20">

			<label>>fornecedor possui acordo?: </label>
			<input type="text" name="acordo" id="acordo" size="20">
			<br>
			<center>
				<input type="submit" value="CADASTRAR"  />
			</center>
		</form>
	</body>
</html>