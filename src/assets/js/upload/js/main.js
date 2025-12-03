/*
 * jQuery File Upload Plugin JS Example 8.9.1
 * https://github.com/blueimp/jQuery-File-Upload
 *
 * Copyright 2010, Sebastian Tschan
 * https://blueimp.net
 *
 * Licensed under the MIT license:
 * http://www.opensource.org/licenses/MIT
 */

/* global $, window */

$(function () {
    'use strict';
    
    // Verificar se o elemento #fileupload existe antes de usar
    var $fileupload = $('#fileupload');
    if ($fileupload.length === 0) {
        return; // Elemento não existe, sair sem fazer nada
    }
    
/*
    // Initialize the jQuery File Upload widget:
    $('#fileupload').fileupload({
        // Uncomment the following to send cross-domain cookies:
        //xhrFields: {withCredentials: true},
        url: '/sistema/assets/js/upload/server/php/',
        complete: function (result, textStatus, jqXHR) {
            var retorno = result.responseJSON;
            $(retorno.files).each(function(item, data){
                    console.log("complete result", data.name);
            });
            
            
        }


    });*/

    // Verificar se o fileupload foi inicializado antes de acessar opções
    try {
        // Enable iframe cross-domain access via redirect option:
        $fileupload.fileupload(
                'option',
                'redirect',
                window.location.href.replace(
                        /\/[^\/]*$/,
                        '/cors/result.html?%s'
                        )
                );
    } catch (e) {
        // Fileupload não foi inicializado ainda, ignorar
        return;
    }

    if (window.location.hostname === 'blueimp.github.io') {
        // Demo settings:
        $fileupload.fileupload('option', {
            url: '//jquery-file-upload.appspot.com/',
            // Enable image resizing, except for Android and Opera,
            // which actually support image resizing, but fail to
            // send Blob objects via XHR requests:
            disableImageResize: /Android(?!.*Chrome)|Opera/
                    .test(window.navigator.userAgent),
            maxFileSize: 5000000,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i
        });
        // Upload server status check for browsers with CORS support:
        if ($.support.cors) {
            $.ajax({
                url: '//jquery-file-upload.appspot.com/',
                type: 'HEAD'
            }).fail(function () {
                $('<div class="alert alert-danger"/>')
                        .text('Upload server currently unavailable - ' +
                                new Date())
                        .appendTo('#fileupload');
            });
        }
    } else {
        // Verificar se o fileupload foi inicializado e tem URL configurada
        try {
            var uploadUrl = $fileupload.fileupload('option', 'url');
            
            // Verificar se a URL é uma string válida
            if (typeof uploadUrl !== 'string' || uploadUrl === '') {
                return; // URL inválida ou não configurada
            }
            
            // Load existing files:
            $fileupload.addClass('fileupload-processing');
            $.ajax({
                // Uncomment the following to send cross-domain cookies:
                //xhrFields: {withCredentials: true},
                url: uploadUrl,
                dataType: 'json',
                context: $fileupload[0]
            }).always(function () {
                $(this).removeClass('fileupload-processing');
            }).done(function (result) {
                $(this).fileupload('option', 'done')
                        .call(this, $.Event('done'), {result: result});
            });
        } catch (e) {
            // Fileupload não inicializado ou erro ao acessar opções
            console.warn('FileUpload não inicializado ou URL não configurada:', e);
        }
    }

});
