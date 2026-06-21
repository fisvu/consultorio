<?php
include 'includes/header.php';
include 'conexao.php';

$sql = "SELECT * FROM contatos";
$resultado = mysqli_query($conexao, $sql);
?>

<div class="container mt-5">
    <h2 class="mb-4">Contatos Recebidos</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

        <?php while($contato = mysqli_fetch_assoc($resultado)): ?>

        <tr>
            <td><?php echo $contato['id']; ?></td>
            <td><?php echo $contato['nome']; ?></td>
            <td><?php echo $contato['email']; ?></td>
            <td><?php echo $contato['telefone']; ?></td>

            <td>
                <a href="editar.php?id=<?php echo $contato['id']; ?>" class="btn btn-warning btn-sm">
                    Editar
                </a>

                <a href="excluir.php?id=<?php echo $contato['id']; ?>" class="btn btn-danger btn-sm">
                    Excluir
                </a>
            </td>
        </tr>

        <?php endwhile; ?>

        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
