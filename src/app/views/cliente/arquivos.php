<info data-nav="arquivos"></info>
<div class="row-fluid">
	<div class="span6">
		<h2 class="subtitulo fmuli fazul">Gerenciar arquivos</h2>
	</div>
    <div class="span6 text-right pb30">
        <a href="<?= site_url('login/logout') ?>"><img src="<?= site_url('assets/img/btn-sair.png') ?>" alt="bt sair area do cliente"/></a>
    </div>
</div>
<div class="row-fluid">
	<?php
	$colunas = 3;
	$cont = 1;
	?>
	<?php  $total = '<ion:count />'; ?>
	<?php foreach ($arquivos as $arquivo) { ?>
		<?php
		if ($cont == 1) {
			echo '<div class="row-fluid">';
		}
		?>
			<div class="span4">
		<a href="#" id="getDownload" data-id="<?= $arquivo->ID ?>"
		role="button" class="btn open-modal"
		title="Baixar arquivo">
			<img class="mr10" src="<?= site_url('assets/img/ico-user.png')?>" /><?= $pasta->NOME ?><?= $arquivo->TITULO ?>
		</a>
	</div>
		<?php
		if ($cont == $colunas or $total == 1) {
			echo '</div><div class="espacamento"></div>';
			$cont = 0;
		}
		$cont++;
		$total--;
		?>
	<?php } ?>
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

    $(document).on('click', '.download-selecionados', function () {
       $('#form-download').submit();
       return false;

    });




</script>
