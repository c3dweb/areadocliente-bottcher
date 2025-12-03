$(document).ready(function () {

    var site_url = $('#site-url').val();


    $('#esqueci_senha').change(function () {
        var form = $(this).parent().parent();
        if ($(this).is(':checked')) {
            $(this).parent().parent().find('input[type="password"]').fadeOut();
            $(this).parent().parent().find('button[type="submit"]').html('Solicitar nova senha!');
            form.attr('action', site_url + 'login/esqueci-senha');
        } else {
            $(this).parent().parent().find('input[type="password"]').fadeIn();
            $(this).parent().parent().find('button[type="submit"]').html('Logar');
            form.attr('action', site_url + 'login/logar');
        }
    });


});