<?php 
echo "Sistema da Banco de Dados'<br>'";
$hostname = "localhost"; //rota do servidor 
$username = "root";  //nome do usuario
$password = "";  //senha do usuario
$dbname = "exemplo";  //nome do banco de dados
$conexao = mysqli_connect($hostname,$username,$password,$dbname);
if(!$conexao) {
    die("Erro na conexão com o banco de dados ");
}


?>