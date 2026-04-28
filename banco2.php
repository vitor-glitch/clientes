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
				$nome_fornecedor = $conexao -> real_escape_string($_POST['nome_fornecedor']);
				$tel_fornecedor = $conexao -> real_escape_string($_POST['tel_fornecedor']);
				$acordo = $conexao -> real_escape_string($_POST['acordo']);


				$sql = "INSERT INTO `clientes.2.0`.`fornecedores`
							(`nome_fornecedor`,  `tel_fornecedor`, `acordo`)
						VALUES
							('".$nome_fornecedor."', '".$tel_fornecedor."', '".$acordo."');";

				$resultado = $conexao->query($sql);

				$conexao -> close();
				header('Location: index.php', true, 301);
			}
		?>
	</body>
</html>