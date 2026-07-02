<?php echo View('admin/general/header', ['css' => ['downloads','datatables']]); ?>

<div class="admin-titulo">Downloads do site</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Downloads do site</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <!-- down_id_produto, down_id_arq_produto, down_id_arquivo, , ULTIMO_DOWNLOAD -->

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>Total downloads</th>
                <th>Arquivo</th>
                <th>Último download</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($downloads as $down): ?>
                <tr>
                    <td data-sort="<?= $down->TOTAL_DOWNLOADS ?>"><?= $down->TOTAL_DOWNLOADS ?></td>
                    <td><?= $down->down_nome_aquivo ?></td>
                    <td data-sort="<?= strtotime($down->ULTIMO_DOWNLOAD) ?>"><?= date('d/m/Y - H:i:s', strtotime($down->ULTIMO_DOWNLOAD)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/downloads.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>