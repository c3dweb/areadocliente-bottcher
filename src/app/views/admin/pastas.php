<info data-nav="pastas"></info>
<div class="row-fluid">
	<div class="span6">
		<h2 class="subtitulo fmuli fazul">Gerenciar pastas</h2>
	</div>
    <div class="span6 text-right pb30">
        <a href="<?= site_url('login/logout') ?>"><img src="<?= site_url('assets/img/btn-sair.png') ?>" alt="bt sair area do cliente"/></a>
    </div>
</div>
<div class="row-fluid">
    <div class="span4 ">
        <div class="btn-group">
            <a href="#form-pastas"  role="button" class="btn btn-success open-modal"><span class="icon-plus icon-white"></span> Adicionar</a>
        </div>
    </div>
    <div class="span4 offset4">
        <div class="btn-group pull-right">
            <button class="btn btn-blue open-url" data-url="<?= site_url('dashboard/arquivos') ?>"><span class="icon-file icon-white"></span> Arquivos</button>
            <button class="btn btn-info dropdown-toggle" data-toggle="dropdown"><span class="icon-remove icon-white"></span> Ações <span class="caret"></span></button>
            <ul class="dropdown-menu">
                <li><a href="#delete-alert" data-action="<?= site_url('dashboard/pastas/delete') ?>" data-id="" class="excluir-selecionados delete-reg" data-toggle="modal" title="Excluir pasta">Excluir</a></li>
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
                <th class="back-azul order" data-sort="desc">Nome</th> 
                <th class="back-azul text-center">Status</th> 
                <th class="back-azul text-center">Ações</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php foreach ($pastas as $pasta) { ?>
                <tr id="th-<?= $pasta->ID ?>"> 
                    <td class="text-center"><input type="checkbox" name="files[]" value="<?= $pasta->ID ?>" /></td> 
                    <td><?= $pasta->ID ?></td> 
                    <td><?= $pasta->NOME ?></td> 
                    <td class="text-center"><span class="<?= ($pasta->ATIVO == 1) ? 'text-success' : 'text-error' ?>"><strong><?= ($pasta->ATIVO == 1) ? 'Ativo' : 'Inativo' ?></strong></span></td> 
                    <td class="text-center"><div class="btn-group">
                            <a href="<?= site_url('dashboard/pastas/arquivos/'.$pasta->ID)?>" role="button" class="btn btn-info" title="Visiarlizar arquivos"><span class="icon-file icon-white"></span></a>
                            <a href="#permissoes-pastas" id="getPermissoes" data-id="<?= $pasta->ID ?>" role="button" class="btn btn-warning open-modal" title="Alterar permissões"><span class="icon-lock icon-white"></span></a>
                            <a href="#form-pastas" id="getDados" data-id="<?= $pasta->ID ?>" role="button" class="btn btn-success open-modal"  title="Alterar dados"><span class="icon-pencil icon-white"></span></a>
                            <a href="#delete-alert" data-action="<?= site_url('dashboard/pastas/delete') ?>"  data-id="<?= $pasta->ID ?>" role="button" class="btn btn-primary delete-reg" data-toggle="modal" title="Excluir pasta"><span class="icon-remove icon-white"></span></a>
                        </div></td> 
                </tr> 
            <?php } ?>
        </tbody> 
    </table> 
</div>

<script>
    
    $(document).on('click', '#getPermissoes', function () {
        var id = $(this).attr('data-id');
        $('#permissoes-pasta-id').val(id);
        
        
        $.ajax({
            url: '<?= site_url('dashboard/pastas/get-permissoes') ?>',
            data: {'id_pasta': id},
            type: 'POST',
            dataType: "json",
            async: false,
            beforeSend: function (xhr) {
                $('#select-permissoes option').remove();
                $('#select-permissoes').multiSelect('refresh');
            },
            success: function (json) {

                $(json).each(function (item, array) {
                    $(array['permissoes']).each(function (item, value) {
                        $('#select-permissoes').append('<option value="' + value['ID'] + '" selected>' + value['NOME'] + '</option>');
                    });

                    $(array['usuarios']).each(function (item, value) {
                        $('#select-permissoes').append('<option value="' + value['ID'] + '">' + value['NOME'] + '</option>');
                    });

                    
                });

                $('#select-permissoes').multiSelect('refresh');
            }
        });
    });

    $(document).on('click', '#getDados', function () {
        var id = $(this).attr('data-id');
        $('#form-pasta-id').val(id);
        var form = $($(this).attr('href')).find('form');

        $.ajax({
            url: '<?= site_url('dashboard/pastas/get') ?>',
            data: {'id_pasta': id},
            type: 'POST',
            dataType: "json",
            async: false,
            beforeSend: function (xhr) {
                $(form).each(function () {
                   this.reset();
                });
            },
            success: function (json) {
                $(form).find('#pasta-nome').val(json['NOME']);

                if (json['ATIVO'] === '1') {
                    $(form).find('#pasta-status').attr('checked', true);
                } else {
                    $(form).find('#pasta-status').attr('checked', false);
                }
            }
        });
    });
    
    
    
    
</script>
