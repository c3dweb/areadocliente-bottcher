$(document).ready(function() {
    $(document).on('click', 'ul.brazil li', function() {
        var estado = $(this).find('a').attr('href').split('#')[1];
        $.ajax({
            url: 'https://' + document.domain + '/consultajquery/',
            type: 'post',
            data: {id_pagina: estado},
            success: function(html) {
                $('#resultado-jquery').html(html);
                $('#resultado-jquery').fadeIn(2000);
            },
            error: function(xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    });

    $(document).on('change', '.select-brasil', function() {
        if ($(this).val() == '0') {
            $('#resultado-jquery').html('');
            $('#resultado-jquery').fadeIn('slow');
        } else {
            $.ajax({
                url: 'https://' + document.domain + '/consultajquery/',
                type: 'post',
                data: {id_pagina: $(this).val()},
                success: function(html) {
                    $('#resultado-jquery').html(html);
                    $('#resultado-jquery').fadeIn('slow');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
                }
            });
        }
    });
});


