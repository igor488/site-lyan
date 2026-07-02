<div class="destaques jumbotron mb-4 py-4">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<h4>Produtos em destaques</h4>
				<hr>
				<div class="row">

                    <?php foreach($destaques as $destaque): ?>
                    
                        <div class="pb-4 pb-md-0 col-sm-6 col-lg-3 mb-md-4 mb-lg-0 mx-auto">
                            <a href="<?= base_url('/produtos/'.$destaque->pro_slug) ?>" class="card">
                                <div class="card-header font-weight-bold">
                                    <?= $destaque->pro_nome ?>
                                </div>
                                <div class="card-body py-2">
                                    <img class="card-img-top" src="<?= base_url('/arquivos/produtos/imagens/'.$destaque->img_caminho) ?>" alt="<?= $destaque->pro_nome ?>">
                                </div>
                            </a>
                        </div>
                    
                    <?php endforeach; ?>
					
				</div>
			</div>
		</div>
	</div>
</div>