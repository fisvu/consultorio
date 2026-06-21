<?php
include 'includes/header.php';
include 'conexao.php';

$mensagem_sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $id_servico = $_POST['servico'];
    $mensagem = $_POST['mensagem'];
    $data_envio = date('Y-m-d H:i:s');

    $sql = "INSERT INTO contatos (nome, email, telefone, id_servico, mensagem, data_envio) 
            VALUES ('$nome', '$email', '$telefone', '$id_servico', '$mensagem', '$data_envio')";

    if (mysqli_query($conexao, $sql)) {
        $mensagem_sucesso = "Solicitação enviada com sucesso! Entraremos em contato em breve.";
    }
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Solicitar Agendamento</h2>

    <?php if ($mensagem_sucesso): ?>
    <div class="alert alert-success text-center"><?php echo $mensagem_sucesso; ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nome completo</label>
                            <input type="text" class="form-control" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telefone</label>
                            <input type="text" class="form-control" name="telefone" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Serviço de interesse</label>
                            <select class="form-select" name="servico">
                                <option value="1">Consulta Inicial</option>
                                <option value="2">Retorno</option>
                                <option value="3">Avaliação Psiquiátrica</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mensagem</label>
                            <textarea class="form-control" name="mensagem" rows="4"></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Enviar Solicitação</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>