<?php 
$Categoria = $_POST["Categoria"];
$Assunto = $_POST["Assunto"];
$Descricao = $_POST["Descricao"];
$Sugestao = $_POST["Sugestao"];
$Bairro = $_POST["Bairro"];
$Rua = $_POST["Rua"];
$Complemento = $_POST["Complemento"];
$Foto = $_FILES["Foto"];
$Tipo = $_POST["Tipo"];

//ARMAZENAR A FOTO NA PASTA FOTOS E O CAMINHO NO BANCO DE DADOS
//NOME ORIGINAL DA IMAGEM
$nomeOriginal = $Foto['name'];
//CAMINHO TEMPORÁRIO DO ARQUIVO
$caminhoTemporario = $Foto['tmp_name'];

//GERAR UM NOME ÚNICO PARA IMAGEM
//IDENTIFICAR A EXTENSÃO DO ARQUIVO
$extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
$nomeFoto = uniqid() . "." . $extensao;

//CAMINHO DA PASTA ONDE A FOTO FICARÁ
$pasta = "fotos/";
//CAMINHO COMPLETO DA FOTO
$caminhoFoto = $pasta . $nomeFoto;

//MOVER A FOTO PARA A PASTA
move_uploaded_file($caminhoTemporario, $caminhoFoto);

//echo "Categoria: $Categoria <br> Assunto: $Assunto <br> Tipo: $Tipo";

//Conexão com Banco de Dados
$host = "localhost";
$banco = "bd_conexaocidadao";
$usuario = "root";
$senha = "";
//TRY - TENTAR REALIZAR ESSE CONJUNTO DE CÓDIGO
try{
   $conn = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha   
    );
    
    echo "conectado";
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    //O CATCH É ACIONADO CASO TENHA ALGUM ERRO NO TRY
    //EXIBE A MENSAGEM DE ERRO
    die("Erro na conexão: ". $e->getMessage());
}
//VARIÁVEL CONTENTO O COMANDO SQL
$sql = "INSERT INTO tb_reclamacoesa (protocolo, senha, categoria, assunto, descricao, sugestao, bairro, rua, complemento, foto, dataFinal, status) VALUES (:protocolo, :senha, :categoria,:assunto, :descricao, :sugestao, :bairro, :rua, :complemento, :foto, :dataFinal, :status);";

//PREPARA O COMANDO PARA SER EXECUTADO.
//UNI A CONEXÃO COM O COMANDO SQL
$comando = $conn->prepare($sql);

//COMANDO SQL PARA PESQUISAR O MAIOR PROTOCOLO
$sql = "SELECT MAX(protocolo) AS maior_protocolo FROM tb_reclamacoesa";
//PREPARA A PESQUISA COM ACONEXÃO E O COMANDO SQL 
$pesquisa = $conn->prepare($sql);
//EXECUTA A PESQUISA
$pesquisa->execute();
//TRANSFORMA O RESULTADO DA PESQUISA EM UM ARRAY ASSOCIATIVO
$resposta = $pesquisa->fetch(PDO::FETCH_ASSOC);
//INSERE O VALOR DO MAIOR PROTOCOLO NA VARIÁVEL
$maiorProtocolo = $resposta['maior_protocolo'];
//INCREMENTA O VALOR DA VARIÁVEL AUMENTANDO EM + 1 
$maiorProtocolo++;

//GERAR SENHA ALEATÓRIA COM 8 CARACTERES
//caracteres válidos
$caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
$senha = '';
for ($i = 0; $i < 8; $i++) {
    $senha = $senha . $caracteres[random_int(0, strlen($caracteres) - 1)];
}

$ok = $comando->execute([
    ':protocolo' => $maiorProtocolo,
    ':senha' => $senha, 
    ':categoria' => $Categoria,
    ':assunto' => $Assunto, 
    ':descricao' => $Descricao, 
    ':sugestao' => $Sugestao, 
    ':bairro' => $Bairro, 
    ':rua' => $Rua, 
    ':complemento' => $Complemento,
    ':foto' => $caminhoFoto,
    ':dataFinal' => NULL, 
    ':status' => 'Iniciada'
]);
session_start();
if ($ok) {
    $_SESSION["mensagem"] = "Cadastro realizado com sucesso. 
    Anote o protoco e senha para acompanhamento futuro.";
    $_SESSION["protocoloSenha"] = "Protocolo: $maiorProtocolo, Senha: $senha";
    $_SESSION["tema"] = "success";
} else {
    $_SESSION["mensagem"] = "Não foi possível realizar o cadastro.";
    $_SESSION["tema"] = "danger";
}

header("Location: reclamacoes.html.php");






?>