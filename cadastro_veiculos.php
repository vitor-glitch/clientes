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
		<form method="post" action="banco.php">
			<label>>nome do veículo: </label>
			<input type="text" name="marca_veiculo" id="marca_veiculo" size="20"><br />

            <label>>Data do veículo: </label>
            <input type="text" name="ano_veiculo" id="ano_veiculo" size="20">

			<label>>cor do veículo: </label>
			<input type="text" name="cor_veiculo" id="cor_veiculo" size="20">

			<br>
			<center>
				<input type="submit" value="CADASTRAR"  />
			</center>
		</form>
	</body>
</html>