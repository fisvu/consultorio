<?php
include 'conexao.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $sql = "UPDATE contatos
            SET nome='$nome',
                email='$email',
                telefone='$telefone'
            WHERE id=$id";

    mysqli_query($conexao, $sql);

    header("Location: admin.php");
    exit();
}

$sql = "SELECT * FROM contatos WHERE id=$id";
$resultado = mysqli_query($conexao, $sql);
$contato = mysqli_fetch_assoc($resultado);

include 'includes/header.php';
?>

<div class="container mt-5">

<h2>Editar Contato</h2>

<form method="POST">

<div class="mb-3">
<label>Nome</label>
<input type="text"
       name="nome"
       class="form-control"
       value="<?php echo $contato['nome']; ?>">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email"
       name="email"
       class="form-control"
       value="<?php echo $contato['email']; ?>">
</div>

<div class="mb-3">
<label>Telefone</label>
<input type="text"
       name="telefone"
       class="form-control"
       value="<?php echo $contato['telefone']; ?>">
</div>

<button type="submit" class="btn btn-warning">
Salvar Alterações
</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>
