<info data-nav="arquivos"></info>
<div class="row-fluid">
	<div class="span6">
		<h2 class="subtitulo fmuli fazul">Adicionar arquivos</h2>
	</div>
    <div class="span6 text-right pb30">
        <a href="<?= site_url('login/logout') ?>"><img src="<?= site_url('assets/img/btn-sair.png') ?>" alt="bt sair area do cliente"/></a>
    </div>
</div>
<div class="espacamento"></div>
<div class="row-fluid">
    <div class="span4 ">
        <div class="btn-group">
        </div>
    </div>
    <div class="span4 offset4">
        <div class="btn-group pull-right">
            <button class="btn btn-blue open-url" data-url="<?= site_url('dashboard/arquivos') ?>"><span class="icon-folder-open icon-white"></span> Listar arquivos</button>
        </div>
    </div>
</div>
<div class="row-fluid">


    <div class="span12">

        <!-- The file upload form used as target for the file upload widget -->
        <form id="fileupload" action="<?= site_url('dashboard/arquivos/save') ?>" method="POST" enctype="multipart/form-data">


            <!-- The fileupload-buttonbar contains buttons to add/delete files and start/cancel the upload -->
            <div class="row-fluid fileupload-buttonbar">
                <div class="span8">
                    <!-- The fileinput-button span is used to style the file input field as button -->
                    <span class="btn btn-success fileinput-button">
                        <i class="glyphicon glyphicon-plus"></i>
                        <span>Adicionar aquivos...</span>
                        <input type="file" name="files[]" multiple>
                    </span>
                    <button type="submit" class="btn btn-primary start">
                        <i class="glyphicon glyphicon-upload"></i>
                        <span>Iniciar transferência</span>
                    </button>
                    <button type="reset" class="btn btn-warning cancel">
                        <i class="glyphicon glyphicon-ban-circle"></i>
                        <span>Cancelar</span>
                    </button>


                    <div class="check-select-files">

                        <input type="checkbox" data-update="status" class="checkbox-button toggle" id="pasta-status" name="status" value="1" data-labelauty="Selecionar Todos|Nenhum">
                    </div>
                    <p id="name-error" style="display: none; margin-top: 2%; color: red">O arquivo <span id="nome-arquivo-erro"></span> contém caracteres especiais e/ou espaços em branco, renomeie o mesmo e tente novamente.</p>

                    <!-- The global file processing state -->
                    <span class="fileupload-process"></span>
                </div>
                <!-- The global progress state -->
                <div class="span4 fileupload-progress fade">
                    <!-- The global progress bar -->
                    <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar progress-bar-success" style="width:0%;"></div>
                    </div>
                    <!-- The extended global progress state -->
                    <div class="progress-extended">&nbsp;</div>
                </div>
            </div>
            <!-- The table listing the files available for upload/download -->
            <table role="presentation" class="table table-striped"><tbody class="files"></tbody></table>
        </form>
        <br>
        <div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls" data-filter=":even">
            <div class="slides"></div>
            <h3 class="title"></h3>
            <a class="prev">‹</a>
            <a class="next">›</a>
            <a class="close">×</a>
            <a class="play-pause"></a>
            <ol class="indicator"></ol>
        </div>
    </div>
</div>

<!-- upload -->
<script id="template-upload" type="text/x-tmpl">
    {% for (var i=0, file; file=o.files[i]; i++) { %}
    <tr class="template-upload fade">
    <td>
    <span class="preview"></span>
    </td>
    <td>
    <p class="name">{%=file.name%}</p>
    {%=file.fileID%}

    <p><input type="text" name="titulo" placeholder="Titulo do arquivo" class="input-fields" /><input class="input-fields" type="hidden"name="file" value="" /></p>
    <p><textarea name="descricao" placeholder="Coloque uma descrição sobre o arquivo" class="input-fields"></textarea></p>
    <p><select  class="select-single input-fields" name="pasta">
    <?php if (isset($arquivo_pastas)) { ?>
        <?php foreach ($arquivo_pastas as $pasta) { ?>
            <option value="<?= $pasta->ID ?>"><?= $pasta->NOME ?></option>
        <?php } ?>
    <?php } ?>
    </select></p>
    <strong class="error text-danger"></strong>
    </td>
    <td>
    <p class="size">Processando...</p>
    <div class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="progress-bar progress-bar-success" style="width:0%;"></div></div>
    </td>
    <td>
                {% if (!i && !o.options.autoUpload) { %}
                <button class="btn btn-primary start hide" disabled>
                    <i class="glyphicon glyphicon-upload"></i>
                    <span>Start</span>
                </button>
            {% } %}

    {% if (!i) { %}
    <button class="btn btn-warning cancel">
    <i class="glyphicon glyphicon-ban-circle"></i>
    <span>Cancelar</span>
    </button>
    {% } %}
    </td>
    </tr>
    {% } %}
</script>

<script>

    $(function () {
        'use strict';
        // Initialize the jQuery File Upload widget:
        var contexto;

        $('#fileupload').fileupload({
            downloadTemplateId: null,
            url: '<?= SITE_URL ?>assets/js/upload/server/php/',
            done: function (a, b) {

                contexto = b.context;

            },
            complete: function (result, textStatus, jqXHR) {

                var inputs = contexto.find('.input-fields');
                var retorno = result.responseJSON;
                var data = retorno.files[0];
                var $form = $('form#fileupload');
                //console.log("Contexto result", contexto);
                //console.log("complete result", data.name);
                //console.log("serialize", inputs.serialize());

                $($form).find('input[type="hidden"]').prop('value', data.name);


                $.ajax({
                    url: $form.attr('action'),
                    data: inputs.serialize(),
                    type: 'POST',
                    dataType: "json",
                    async: false,
                    success: function (data) {
                        if (data.error === null || data.error === undefined) {
                            $('tbody.files').after('<p class="alert alert-success">Arquivo <b>'+data['TITULO']+'</b> foi adicionado com sucesso</p>');
                            $('tbody.files').fadeOut();
                            $('.fileupload-buttonbar').fadeOut();
                        } else {
                            $('#name-error').show();
                            $('#nome-arquivo-erro').text(data.nomeArquivo)
                        }
                        //$('.files').fadeOut();
                        //location.reload();
                    }
                });

            }

        });
    });
    /*
     $('#fileupload').bind('fileuploadsubmit', function (e, data) {
     var inputs = data.context.find('.input-fields');

     data.formData = inputs.serializeArray();

     console('res', data.responseJSON);

     var $form = $('form#fileupload');
     $.ajax({
     url: $form.attr('action'),
     data: inputs.serialize(),
     type: 'POST',
     dataType: "json",
     //async: false,
     beforeSend: function (xhr) {

     }
     });

     });*/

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
                $(form).find('#arquivo-pasta option[value="' + json['PASTA'] + '"]').attr('selected', true);
                //$('#arquivo-pasta').select2({allowClear: true, width: 'resolve' });
                $('.select-single').trigger("change");
            }
        });
    });




</script>
