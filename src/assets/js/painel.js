$(document).ready(function () {

    var site_url = $('#site-url').val();

    var active = $('info').attr('data-nav');

    $('.nav-list li').each(function () {
        $(this).removeClass('active');
    });

    $('.nav-list').find('li#nav-' + active).addClass('active');


    $('.open-url').click(function () {
        location = $(this).attr('data-url');
    });

    $(document).on('change', 'input[type="checkbox"].check-all', function () {
        var checkbox = $(this).parent().parent().parent().parent().find('tr td input[type="checkbox"]');
        var excluir = '';
        if ($(this).is(':checked')) {
            $(checkbox).each(function (item, data) {
                excluir += $(data).val() + ',';
                $(checkbox).attr('checked', true);
            });

            $('.excluir-selecionados').attr('data-id', excluir);
        } else {
            $(checkbox).each(function () {
                $('.excluir-selecionados').attr('data-id', '');
                $(checkbox).attr('checked', false);
            });
        }
    });


    $('table tbody tr td input[type="checkbox"]').change(function(){
        var excluir = $('.excluir-selecionados').attr('data-id');

        if ($(this).is(':checked')) {
            //alert('ok');
            excluir += $(this).val()+',';
        }else{
            excluir = $('.excluir-selecionados').attr('data-id').replace($(this).val()+',', '');
        }

        $('.excluir-selecionados').attr('data-id', excluir);


    });




    /**
     * TABLE
     */

    $(".tablesorter").DataTable({
        "order": [[$('th.order').index(), $('th.order').attr('data-sort')]],
        "aoColumnDefs": [
            {'bSortable': false, 'aTargets': [$('th.order_disabled').index()]}
        ],
        "language": {
            "decimal": ",",
            "thousands": "."
        },
        "language": {
            "lengthMenu": "Mostrando _MENU_ resultados por pagina",
            "zeroRecords": "Nenhum registro encontrado!",
            "info": "Pagina _PAGE_ de _PAGES_",
            "infoEmpty": "Sem registros",
            "infoFiltered": "(Filtrando _MAX_ total de registros)",
            "sSearch": "",
            "oPaginate": {
                "sNext": "Proximo",
                "sPrevious": "Anterior",
                "sFirst": "Primeiro",
                "sLast": "Último"
            },
            "oAria": {
                "sSortAscending": ": Ordenar colunas de forma ascendente",
                "sSortDescending": ": Ordenar colunas de forma descendente"
            }
        }
    });


    $('#DataTables_Table_0_wrapper').find('input[type="search"]').addClass('search-query').attr('placeholder', 'Buscar');
    $('#DataTables_Table_0_wrapper').find('select').addClass('input-small');

    $('button, a').tooltip({
        'daley': {show: 500, hide: 100}
    });


    /**
     * Checkbox
     */
    $(":checkbox.checkbox-button").labelauty();

    /**
     * Multiple select
     */
    $('.search-select').multiSelect({
        selectableHeader: "<input type='text' class='search-input' autocomplete='off' placeholder='Buscar'>",
        selectionHeader: "<input type='text' class='search-input' autocomplete='off' placeholder='Buscar'>",
        afterInit: function (ms) {
            var that = this,
                    $selectableSearch = that.$selectableUl.prev(),
                    $selectionSearch = that.$selectionUl.prev(),
                    selectableSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selectable:not(.ms-selected)',
                    selectionSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selection.ms-selected';

            that.qs1 = $selectableSearch.quicksearch(selectableSearchString)
                    .on('keydown', function (e) {
                        if (e.which === 40) {
                            that.$selectableUl.focus();
                            return false;
                        }
                    });

            that.qs2 = $selectionSearch.quicksearch(selectionSearchString)
                    .on('keydown', function (e) {
                        if (e.which == 40) {
                            that.$selectionUl.focus();
                            return false;
                        }
                    });
        }
    });

    /**
     * Select simples com busca
     */
    $(".select-single").select2({
        placeholder: "Selecione...",
        allowClear: true,
        width: 'resolve'
    });


    $(document).on('submit', '.form-ajax', function () {
        var $form = $(this);
        var $alert = $form.parent();
        var altura_pag = $('html').height() + 'px';
        var style_gb = 'style="background: rgba(0,0,0,0.8); position: absolute; top: 0; left: 0; width: 100%; height: ' + altura_pag + '; z-index: 9999"';
        var style_img = 'style="position: fixed; top: 50%; left: 50%; margin-left:-135px; margin-top:-34px;border-radius: 9px; padding: 25px; background: #fff;"';
        var style_alert = 'style="z-index: 9999; text-align: center; position: fixed;  top: 50%; left: 50%; margin-left:-240px; margin-top:-62px;border-radius: 9px; padding: 25px; height: auto;"';
        var bg = '<div id="bg-loading" ' + style_gb + '><img ' + style_img + ' src="' + site_url + 'assets/img/loading.gif" /></div>';

        $.ajax({
            url: $form.attr('action'),
            type: 'post',
            data: $form.serialize(),
            dataType: 'json',
            async: false,
            beforeSend: function (xhr) {
                $('body').after(bg).fadeIn();
                $('#' + $alert.attr('id')).modal('hide');
            },
            success: function (data) {
                $('#bg-loading').fadeOut();


                if (data['erro'] === 0) {
                    $('#bg-loading').after(('<div class="alert alert-success" id="alert-message" ' + style_alert + '>Seus dados foram salvos com sucesso!</div>'));
                    $('#bg-loading').remove();
                } else {
                    $('#bg-loading').after(('<div class="alert alert-error" id="alert-message" ' + style_alert + '>Ops! sua solicitação não foi processada. Por favor tente novamente</div>'));
                    $('#' + $alert.attr('id')).modal('show');
                    setTimeout(function () {
                        $('#alert-message').fadeOut();
                        $('#bg-loading').remove();
                    }, 3000);
                }
            }
        });
        //$('#bg-loading').remove();
        //return false;

        setTimeout(function () {
            $('#alert-message').fadeOut();
            $('.modal-backdrop').each(function () {
                $(this).remove();
            });

            $('#return-html').each(function () {
                $(this).html('');
            });

            setTimeout(function () {
                location.reload();
            }, 0001);

        }, 2500);

        $('body').click(function () {
            $('#alert-message').fadeOut();
            location.reload();
        });
        return false;
    });

    $(document).on('click', '.delete-reg', function () {
        var id = $(this).attr('data-id');
        var th = '#th-' + id;

        $('#delete-alert').find('form').attr('action', $(this).attr('data-action'));
        $('#delete-id').val(id);
    });

    $(document).on('click', '.open-modal', function () {
        var modal = $(this).attr('href');
        $(modal).modal('show');

        return false;
    });
});
