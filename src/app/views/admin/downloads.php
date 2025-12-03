<info data-nav="downloads"></info>
<div class="row-fluid">
	<div class="span6">
		<h2 class="subtitulo fmuli fazul">Downloads</h2>
	</div>
    <div class="span6 text-right pb30">
        <a href="<?= site_url('login/logout') ?>"><img src="<?= site_url('assets/img/btn-sair.png') ?>" alt="bt sair area do cliente"/></a>
    </div>
</div>

<div class="espacamento"></div>
<div class="row-fluid">
    <table class="tablesorter table table-striped table-bordered table-hover"> 
        <thead> 
            <tr> 
                <th class="back-azul">Id</th> 
                <th class="order back-azul" data-sort="desc">Arquivo</th> 
                <th class="back-azul">Cliente</th> 
                <th class="text-center back-azul">Data</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php foreach ($downloads as $download) { ?>
                <tr id="th-<?= $download->id ?>"> 
                    <td><?= $download->id ?></td> 
                    <td><?= $download->nomearquivo ?></td> 
                    <td><?= $download->nomecliente ?></td> 
                    <td class="text-center"><span class="hide"><?= $download->data ?></span><?= $this->configsite->formatData($download->data, true) ?></td> 
                </tr> 
            <?php } ?>
        </tbody> 
    </table> 
</div>