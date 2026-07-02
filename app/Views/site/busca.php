<?php echo View('site/general/header', ['css' => ['busca']]); ?>

<main>

    <div class="busca container my-3">

        <div class="row my-3 px-2">
            <div class="col-12">
                <h2>Resultado da busca por: <em><?= $q ?></em></h2>
                <div class="resultado pt-2 pb-2">

                    <script async src="https://cse.google.com/cse.js?cx=99f09331b164db2b5"></script>
                    <div class="gcse-search"></div>

                </div>
            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer'); ?>