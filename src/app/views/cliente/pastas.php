<info data-nav="arquivos"></info>
<div class="row-fluid">
	<div class="span6">
		<h2 class="subtitulo fmuli fazul">Central de Downloads</h2>
	</div>
    <div class="span6 text-right pb30">
        <a href="<?= site_url('login/logout') ?>"><img src="<?= site_url('assets/img/btn-sair.png') ?>" alt="bt sair area do cliente"/></a>
    </div>
</div>

<div class="row-fluid visible-phone mt30">
	<div class="span12">
		<div class="well sidebar-nav">
			<ul class="nav nav-list">
				<li class="nav-header">Olá <?= $this->session->userdata('nome') ?></li>
				<?php foreach ($pastas as $pasta) { ?>
					<li id="nav-pastas"><a href="<?= site_url('downloads/' . $pasta->ID) ?>">
						<img class="mr10" src="<?= site_url('assets/img/img-ico.png')?>" /><?= $pasta->NOME ?></a>
					</li>
				<?php } ?>
			</ul>
		</div><!--/.well -->
	</div>
</div>

<div class="row-fluid">
	<div class="span12">
        <?php foreach ($pastas as $pasta) { ?>
			<div class="box-pastas">
				<a href="<?= site_url('downloads/' . $pasta->ID) ?>"> <img
					src="<?= site_url('assets/img/folder.png') ?>" class="mb10" /><br />
						<?= $pasta->NOME ?></a> <br />
				<div class="btn-group mt10">
					<a href="<?= site_url('downloads/' . $pasta->ID) ?>" role="button" class="btn btn-warning" title="Visualizar arquivos">
						<span class="icon-search icon-white"></span>
					</a>
					<a href="<?= site_url('downloads/pasta/' . $pasta->ID) ?>"	role="button" class="btn btn-success" title="Baixar pasta">
						<span class="icon-download-alt icon-white"></span>
					</a>
				</div>
			</div>
        <?php } ?>
    </div>
</div>


<script>

    $(document).on('click', '#getDownload', function () {
        var id = $(this).attr('data-id');
        $('#form-arquivo-id').val(id);

        $.ajax({
            url: '<?= site_url('downloads/baixar') ?>',
            data: {'id_arquivo': id},
            type: 'POST',
            dataType: "json",
            async: false,
            success: function (json) {

                window.open('<?= site_url('upload') ?>/' + json['CAMINHO'], '_blank');

            }
        });
    });




</script>
