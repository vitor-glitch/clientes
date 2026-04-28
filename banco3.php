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
				$nome_cliente = $conexao -> real_escape_string($_POST['nome_cliente']);
				$tel_cliente = $conexao -> real_escape_string($_POST['tel_cliente']);
				$locacao = $conexao -> real_escape_string($_POST['locacao']);


				$sql = "INSERT INTO `clientes.2.0`.`clientes`
							(`nome_cliente`,  `tel_cliente`, `locacao`)
						VALUES
							('".$nome_cliente."', '".$tel_cliente."', '".$locacao."');";

				$resultado = $conexao->query($sql);

				$conexao -> close();
				header('Location: index.php', true, 301);
			}
		?>
	</body>
</html>