<?php echo View('admin/general/header', ['css' => ['dashboard']]); ?>

<div class="admin-titulo">Dashboard</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>
</div>

<div class="admin-content dashboard-cards text-center">

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-production.png') ?>">
            <h5 class="card-title">Linhas</h5>
            <h6 class="card-subtitle mb-1 text-muted">cadastradas</h6>
            <p class="card-text"><?php echo( $linhas ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-products.png') ?>">
            <h5 class="card-title">Produtos</h5>
            <h6 class="card-subtitle mb-1 text-muted">cadastrados</h6>
            <p class="card-text"><?php echo( $produtos ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-treinamento.png') ?>">
            <h5 class="card-title">Treinamentos</h5>
            <h6 class="card-subtitle mb-1 text-muted">cadastrados</h6>
            <p class="card-text"><?php echo( $treinamentos ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-calculo.png') ?>">
            <h5 class="card-title">Dimensionamentos</h5>
            <h6 class="card-subtitle mb-1 text-muted">realizados</h6>
            <p class="card-text"><?php echo( $dimensionamentos ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-novidades.png') ?>">
            <h5 class="card-title">Novidades</h5>
            <h6 class="card-subtitle mb-1 text-muted">cadastradas</h6>
            <p class="card-text"><?php echo( $novidades ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-apps.png') ?>">
            <h5 class="card-title">Atividades Apps</h5>
            <h6 class="card-subtitle mb-1 text-muted">realizadas</h6>
            <p class="card-text"><?php echo( $atividades_app ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-download.png') ?>">
            <h5 class="card-title">Downloads</h5>
            <h6 class="card-subtitle mb-1 text-muted">realizados</h6>
            <p class="card-text"><?php echo( $downloads ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-location.png') ?>">
            <h5 class="card-title">Assistências</h5>
            <h6 class="card-subtitle mb-1 text-muted">cadastradas</h6>
            <p class="card-text"><?php echo( $assistencias ); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-body text-right">
            <img src="<?= base_url('static/admin/images/icon-location.png') ?>">
            <h5 class="card-title">Representantes</h5>
            <h6 class="card-subtitle mb-1 text-muted">cadastrados</h6>
            <p class="card-text"><?php echo( $vendedores ); ?></p>
        </div>
    </div>

</div>

<?php echo View('admin/general/footer'); ?>