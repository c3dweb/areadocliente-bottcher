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
    <div class="span4 ">
        <div class="btn-group">
            <button class="btn btn-success open-url" data-url="<?= site_url('dashboard/arquivos/new') ?>"><span class="icon-plus icon-white"></span> Adicionar</button>
        </div>
    </div>
    <div class="span4 offset4">
        <div class="btn-group pull-right">
            <button class="btn btn-warning open-url" data-url="<?= site_url('dashboard/pastas') ?>"><span class="icon-folder-open icon-white"></span> Pastas</button>
            <button class="btn btn-info dropdown-toggle" data-toggle="dropdown"><span class="icon-remove icon-white"></span> Ações <span class="caret"></span></button>
            <ul class="dropdown-menu">
                <li><a href="#delete-alert" data-action="<?= site_url('dashboard/arquivos/delete') ?>" data-id="" class="excluir-selecionados delete-reg" data-toggle="modal" title="Excluir arquivos">Excluir</a></li>
            </ul>
        </div>
    </div>
</div>
<div class="espacamento"></div>
<div class="row-fluid">
    <table class="tablesorter table table-striped table-bordered table-hover"> 
        <thead> 
            <tr> 
                <th class="back-azul order_disabled text-center"><input type="checkbox" class="check-all" /></th> 
                <th class="back-azul">Id</th> 
                <th class="order back-azul" data-sort="asc">Titulo</th> 
                <th class="back-azul">Descrição</th> 
                <th class="back-azul text-center">Pasta</th> 
                <th class="back-azul text-center">Ações</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php foreach ($arquivos as $arquivo) { ?>
                <tr id="th-<?= $arquivo->ID ?>"> 
                    <td class="text-center"><input type="checkbox" name="files[]" value="<?= $arquivo->ID ?>" /></td> 
                    <td><?= $arquivo->ID ?></td> 
                    <td><?= $arquivo->TITULO ?></td> 
                    <td><abbr title="<?= $arquivo->DESCRICAO ?>"><?= word_limiter($arquivo->DESCRICAO, 6) ?></abbr></td> 
                    <td class="text-center"><?= $arquivo->NOMEPASTA ?></td>
                    <td class="text-center"><div class="btn-group">
                            <a href="#form-arquivos" id="getDados" data-id="<?= $arquivo->ID ?>" role="button" class="btn btn-success open-modal"  title="Alterar dados"><span class="icon-pencil icon-white"></span></a>
                            <a href="#delete-alert" data-action="<?= site_url('dashboard/arquivos/delete') ?>"  data-id="<?= $arquivo->ID ?>" role="button" class="btn btn-primary delete-reg open-modal"  title="Excluir arquivos"><span class="icon-remove icon-white"></span></a>
                        </div></td> 
                </tr> 
            <?php } ?>
        </tbody> 
    </table> 
</div>


<script>
    
    $(document).on('click', '#getDados', function () {
        var id = $(this).attr('data-id');
        $('#form-arquivo-id').val(id);
        var form = $($(this).attr('href')).find('form');

        $.ajax({
            url: '<?= site_url('dashboard/arquivos/get') ?>',
            data: {'id_arquivo': id},
            type: 'POST',
            dataType: "json",
            async: false,
            beforeSend: function (xhr) {
                $(form).each(function () {
                   this.reset();
                });
            },
            success: function (json) {
                $(form).find('#arquivo-nome').val(json['TITULO']);
                $(form).find('#arquivo-descricao').val(json['DESCRICAO']);
                $(form).find('#arquivo-pasta option[value="'+json['PASTA']+'"]').attr('selected', true);
                
                //$('#arquivo-pasta').select2({allowClear: true, width: 'resolve' });
                $('.select-single').trigger("change");
               
            }
        });
    });
    
    
    
    
</script>
