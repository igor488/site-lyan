<?php echo View('admin/general/header', ['css' => ['datatables', 'representantes-log']]); ?>

<div class="admin-titulo">Assistências - Log</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Assistências - Log</li>
        </ol>
    </nav>
</div>

<div class="admin-content pb-3">

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Ref. #</th>
                <th>Tipo</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Infos</th>
                <th>IP</th>
                <th>Navegador</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($log as $l) : ?>
                <tr>
                    <td><?= $l->avlog_id ?></td>
                    <td><?= $l->avlog_id_ref ?></td>
                    <td><?= $l->avlog_tipo ?></td>
                    <td><?= $l->avlog_nome ?></td>
                    <td><?= $l->avlog_email ?></td>
                    <td><?= $l->avlog_telefone ?></td>
                    <td><?php
                        if(!empty($l->arr_nome)){
                            ?>
                                <div><strong>Assistência: </strong><?= $l->arr_nome ?></div>
                                <div><strong>Cidade: </strong><?= $l->cidade ?></div>
                            <?php
                        }
                        
                        if(!empty($l->arr_nome) and !empty($l->avlog_payload)){
                            echo '<hr>';
                        }
                        
                        if(!empty($l->avlog_payload)){
                            $json = json_decode($l->avlog_payload, true);
                            foreach($json as $key => $value){
                                ?>
                                    <div><strong><?= $key ?>: </strong><?= $value ?></div>
                                <?php
                            }
                        }
                    ?></td>
                    <td><?= $l->avlog_ip ?></td>
                    <td>
                        <img src="<?= base_url('static/admin/images/icon-info-g.png') ?>" data-toggle="tooltip" title="<?= $l->avlog_navegador ?>">
                    </td>
                    <td data-order="<?= strtotime($l->avlog_data) ?>"><?= date('d/m/Y - H:i:s', strtotime($l->avlog_data)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
</div>

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/representantes-log.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>