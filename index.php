<?php 
include 'includes/header.php';
include 'conexao.php';

$sql = "SELECT * FROM servicos";
$resultado = mysqli_query($conexao, $sql);

$sql_convenios = "SELECT * FROM convenios";
$resultado_convenios = mysqli_query($conexao, $sql_convenios);
?>

<div class="container mt-5">

    <div class="p-5 mb-4 hero-consultorio">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Psiquiatria Online</h1>
            <p class="col-md-8 fs-5">Atendimento humanizado com o Dr. Jose Flavio, psiquiatra com pós-graduação em psiquiatria. 100% online, com segurança e acolhimento.</p>
            <a href="/consultorio/contato.php" class="btn btn-dark btn-lg me-2">Agendar Consulta</a>
            <a href="/consultorio/sobre.php" class="btn btn-outline-dark btn-lg">Conheça o Dr. Flavio</a>
        </div>
    </div>

    <h2 class="text-center mb-4">Nossos Serviços</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php while($servico = mysqli_fetch_assoc($resultado)): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $servico['nome']; ?></h5>
                    <p class="card-text"><?php echo $servico['descricao']; ?></p>
                    <p class="card-text">
                        <strong>R$ <?php echo number_format($servico['preco'], 2, ',', '.'); ?></strong>
                        | <?php echo $servico['duracao_min']; ?> min
                    </p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <h2 class="text-center mb-4">Convênios Aceitos</h2>
    <div class="row row-cols-1 row-cols-md-2 g-4 mb-5">
        <?php while($convenio = mysqli_fetch_assoc($resultado_convenios)): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body text-center">
                    <h5 class="card-title">✅ <?php echo $convenio['nome']; ?></h5>
                    <p class="card-text text-muted"><?php echo $convenio['cobertura']; ?></p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <h2 class="text-center mb-4 mt-3">Buscar Serviços por Valor</h2>
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="input-group mb-3">
                <input type="number" id="filtroPreco" class="form-control" placeholder="Digite o valor máximo (ex: 300)">
                <button class="btn btn-dark" onclick="buscarServicos()">Buscar</button>
            </div>
            <div id="resultadoBusca"></div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>