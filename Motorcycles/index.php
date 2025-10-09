<?php
require_once __DIR__ . '/includes/auth.php';
$caminhoBase = basePath();
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<div class="px-4 py-5 text-center">
  <h1 class="display-5 fw-bold">
    Traga sua moto para <span class="text-primary">Carreteiro Motorcycles</span>
  </h1>

  <div class="col-lg-8 mx-auto">
    <p class="lead texto-secundario mb-4">
      Escolha o melhor profissional e o melhor horário para você — rápido, prático e sem complicação.
    </p>

    <?php
      // versão para o logo do index (usar o arquivo exato)
      $logoFileNameIndex = 'logo_carretero-Photoroom-Photoroom.png.png';
      $logoFsIndex = __DIR__ . "/imagens/{$logoFileNameIndex}";
      $logoVerIndex = file_exists($logoFsIndex) ? filemtime($logoFsIndex) : time();
    ?>
    <img
      id="logo-index"
      src="<?= $caminhoBase ?>/imagens/<?= $logoFileNameIndex ?>?v=<?= $logoVerIndex ?>"
      alt="Carreteiro Motorcycles"
      class="img-fluid mx-auto d-block"
      style="width: 25%; max-width: 250px;"
    >

    <!-- Card explicativo -->
    <div class="col-12 col-sm-10 col-md-8 col-lg-6 mx-auto">
      <div class="card sombra-suave shadow-sm rounded-3 mb-4 bg-body-secondary">
        <div class="card-body text-start">
          <h5 class="card-title fw-bold mb-3">Como funciona?</h5>
          <ol class="mb-0">
            <li>Crie sua conta ou faça login.</li>
            <li>Informe sua moto e o horário.</li>
            <li>Confirme o agendamento e pronto!</li>
          </ol>
        </div>
      </div>
    </div>

    <!-- Botões -->
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
      <a class="btn btn-outline-secondary btn-lg px-4" href="<?= $caminhoBase ?>/pages/agendamento.php">Agendar agora</a>
      <a class="btn btn-outline-secondary btn-lg px-4" href="<?= $caminhoBase ?>/pages/agendamento.php">Ver serviços</a>
    </div>
  </div>
</div>

<!-- Serviços -->
<section id="servicos" class="py-5">
  <div class="row text-center">
    <h2 class="fw-bold mb-5">Serviços</h2>

    <div class="col-lg-4">
      <div class="card mb-4 sombra-suave">
        <div class="card-body">
          <h4 class="card-title">Troca de Óleo</h4>
          <p class="card-text texto-secundario">Troca rápida e segura do óleo da sua moto, com lubrificantes de alta qualidade.</p>
          <h5 class="fw-bold">R$ 80,00</h5>
          <a href="<?= $caminhoBase ?>/pages/agendamento.php" class="btn btn-outline-primary">Agendar</a>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card mb-4 sombra-suave border-primary">
        <div class="card-body">
          <h4 class="card-title">Revisão Completa</h4>
          <p class="card-text texto-secundario">Verificação geral dos principais componentes e ajustes necessários.</p>
          <h5 class="fw-bold">R$ 250,00</h5>
          <a href="<?= $caminhoBase ?>/pages/agendamento.php" class="btn btn-primary">Agendar</a>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card mb-4 sombra-suave">
        <div class="card-body">
          <h4 class="card-title">Troca de Pneu</h4>
          <p class="card-text texto-secundario">Substituição e balanceamento dos pneus com equipamentos profissionais.</p>
          <h5 class="fw-bold">R$ 120,00</h5>
          <a href="<?= $caminhoBase ?>/pages/agendamento.php" class="btn btn-outline-primary">Agendar</a>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.same-size{ width:100%; height:400px; object-fit:cover; object-position:center; }
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
