<?php if(isset($breadcrumb) and count($breadcrumb)): ?>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>

    <?php foreach($breadcrumb as $titulo => $link): ?>
        <?php if(empty($link)): ?>
            <li class="breadcrumb-item active"><?= $titulo ?></li>
        <?php else: ?>
            <li class="breadcrumb-item"><a href="<?= $link ?>"><?= $titulo ?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>

    </ol>
<?php endif; ?>