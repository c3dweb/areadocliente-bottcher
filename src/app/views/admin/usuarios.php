<info data-nav="usuarios"></info>
<div class="row-fluid">
	<div class="span6">
		<h2 class="subtitulo fmuli fazul">Gerenciar usuários</h2>
	</div>
    <div class="span6 text-right pb30">
        <a href="<?= site_url('login/logout') ?>"><img src="<?= site_url('assets/img/btn-sair.png') ?>" alt="bt sair area do cliente"/></a>
    </div>
</div>
<div class="row-fluid">
    <div class="span4 ">
        <div class="btn-group">
            <a href="#form-usuarios"  role="button" class="btn btn-success open-modal"><span class="icon-plus icon-white"></span> Adicionar</a>
        </div>
    </div>
    <div class="span4 offset4">
        <div class="btn-group pull-right">
            <button class="btn btn-info dropdown-toggle" data-toggle="dropdown"><span class="icon-remove icon-white"></span> Ações <span class="caret"></span></button>
            <ul class="dropdown-menu">
                <li><a href="#">Excluir</a></li>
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
                <th class="back-azul order" data-sort="desc">Nome</th> 
                <th class="back-azul">Empresa</th> 
                <th class="back-azul text-center">Tipo</th> 
                <th class="back-azul text-center">Status</th> 
                <th class="back-azul text-center">Ações</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php foreach ($usuarios as $usuario) { ?>
                <tr id="th-<?= $usuario->ID ?>"> 
                    <td class="text-center"><input type="checkbox" name="files[]" value="<?= $usuario->ID ?>" /></td> 
                    <td><abbr title="<?= $usuario->EMAIL ?>"><?= ucfirst(strtolower($usuario->NOME)) ?></abbr><span class="hide"><?= $usuario->EMAIL ?></span></td> 
                    <td><?= ucfirst(strtolower($usuario->EMPRESA)) ?></td> 

                    <td class="text-center"><strong><?= ($usuario->TIPO == 1) ? 'Administrador' : 'Cliente' ?></strong></td> 
                    <td class="text-center"><span class="<?= ($usuario->ATIVO == 1) ? 'text-success' : 'text-error' ?>"><strong><?= ($usuario->ATIVO == 1) ? 'Ativo' : 'Inativo' ?></strong></span></td> 
                    <td class="text-center"><div class="btn-group">
                            <a href="#form-usuarios" id="getDados" data-id="<?= $usuario->ID ?>" data-lock="true" role="button" class="btn btn-warning open-modal" title="Visualisar dados"><span class="icon-search icon-white"></span></a>
                            <a href="#form-usuarios" id="getDados" data-id="<?= $usuario->ID ?>" role="button" class="btn btn-success open-modal"  title="Alterar dados"><span class="icon-pencil icon-white"></span></a>
                            <a href="#delete-alert" data-action="<?= site_url('dashboard/usuarios/delete') ?>"  data-id="<?= $usuario->ID ?>" role="button" class="btn btn-primary delete-reg" data-toggle="modal" title="Excluir usuario"><span class="icon-remove icon-white"></span></a>
                        </div></td> 
                </tr> 
            <?php } ?>
        </tbody> 
    </table> 
</div>

<script>

    $(document).on('click', '.open-modal', function () {
        var form = $($(this).attr('href')).find('form');
        form.find('input').prop('disabled', false);
        form.find('select').prop('disabled', false);
        form.find('button[type="submit"]').prop('disabled', false);

        //form.find('input').prop('value', '');
        //form.find('select').prop('value', '');

    });

    $(document).on('click', '#getDados', function () {
        var id = $(this).attr('data-id');
        var lock = $(this).attr('data-lock');
        $('#form-usuario-id').val(id);
        var form = $($(this).attr('href')).find('form');

        if (lock && lock === 'true') {
            form.find('input').prop('disabled', true);
            form.find('select').prop('disabled', true);
            form.find('button[type="submit"]').prop('disabled', true);
        } else {
            form.find('input').prop('disabled', false);
            form.find('select').prop('disabled', false);
            form.find('button[type="submit"]').prop('disabled', false);
        }

        $.ajax({
            url: '<?= site_url('dashboard/usuarios/get') ?>',
            data: {'id_usuario': id},
            type: 'POST',
            dataType: "json",
            async: false,
            beforeSend: function (xhr) {
                $(form).each(function () {
                    this.reset();
                });
            },
            success: function (json) {
                $(form).find('#usuario-nome').val(json['NOME']);
                $(form).find('#usuario-empresa').val(json['EMPRESA']);
                $(form).find('#usuario-cnpj').val(json['CNPJ']);
                $(form).find('#usuario-telefone').val(json['TELEFONE']);
                $(form).find('#usuario-departamento').val(json['DEPARTAMENTO']);
                $(form).find('#usuario-email').val(json['EMAIL']);

                $(form).find('#usuario-tipo option[value="' + json['TIPO'] + '"]').attr('selected', true);

                $('.select-single').trigger("change");

                if (json['ATIVO'] === '1') {
                    $(form).find('#usuario-status').attr('checked', true);
                } else {
                    $(form).find('#usuario-status').attr('checked', false);
                }
            }
        });
    });




</script>
