<html>	
    <body>
		<?php
			$hostname = "127.0.0.1";
			$user = "root";
			$password = "";
			$database = "clientes.2.0";
		
			$conexao = new mysqli($hostname,$user,$password,$database);

			if ($conexao -> connect_errno) {
				echo "Failed to connect to MySQL: " . $conexao -> connect_error;
				exit();
			} else {
				// Evita caracteres especiais (SQL Inject)
				$cor_carro = $conexao -> real_escape_string($_POST['cor_veiculo']);
				$marca_carro = $conexao -> real_escape_string($_POST['marca_veiculo']);
				$ano_carro = $conexao -> real_escape_string($_POST['ano_veiculo']);


				$sql = "INSERT INTO `clientes.2.0`.`veiculos`
							(`cor_veiculo`,  `marca_veiculo`, `ano_veiculo`)
						VALUES
							('".$cor_carro."', '".$marca_carro."', '".$ano_carro."');";

				$resultado = $conexao->query($sql);

				$conexao -> close();
				header('Location: index.php', true, 301);
			}
		?>
	</body>
</html>