$(window).load(function() {

    var style = 'error-form-field-validation';
    var span_error_common = '<span class="error-form">Esse campo é obrigatório!</span>';
    var span_error_email = '<span class="error-form">Coloque um email válido!</span>';
    var span_error_cnpj = '<span class="error-form">Coloque um CNPJ válido!</span>';
    var span_error_cpf = '<span class="error-form">Coloque um CPF válido!</span>';
    var span_error_pass = '<span class="error-form">A senha está inválida!</span>';

    $('form.validacao').on('submit', function() {
        var $form = $(this);
        var campo = $($form).find('[data-validate]');
        var erro = 0;
        var button = ($form).find('[type="submit"]');
        var alert_info = false;

        $form.find('.'+style).removeClass(style);

        var style_checkbox = 'style="position: absolute; border: 1px solid rgb(223, 223, 223); background: #fff; font-size: 11px; padding: 5px; left: 242px; color: red;"';

        $('#msg-erro').remove();
        $('.error-form').remove();

        if (campo) {
            $(campo).each(function() {

                var type = $(this).attr('data-validate');
                
                if(!$(this).parent().hasClass('field-validate'))
                	$(this).wrap('<span class="field-validate"></span>');

                $(this).parent().find('span.error-form').remove();
                

                if (type) {
                    if (type === 'email') {
                        if (!validarEmail($(this).val())) {
                            erro += 1;
                            $(this).addClass(style);
                            
                            if(!alert_info) {
                                $(this).parent().css('position', 'relative');
                                $(this).after(span_error_email);
                                alert_info = true;
                            }
                        } else {
                            $(this).removeClass(style);
                        }
                    }

                    if (type === 'cpf') {
                        if (!validarCPF($(this).val())) {
                            $(this).addClass(style);
                            
                            if(!alert_info) {
                                $(this).parent().css('position', 'relative');
                                $(this).after(span_error_cpf);
                                alert_info = true;
                            }
                            erro += 1;
                        } else {
                            $(this).removeClass(style);
                        }
                    }

                    if (type === 'cnpj') {
                        if (!validarCNPJ($(this).val())) {
                            $(this).addClass(style);
                            
                            if(!alert_info) {
                                $(this).parent().css('position', 'relative');
                                $(this).after(span_error_cnpj);
                                alert_info = true;
                            }
                            erro += 1;
                        } else {
                            $(this).removeClass(style);
                        }
                    }

                    if (type === 'texto') {
                        if ($(this).val() === '') {
                            erro += 1;
                            $(this).addClass(style);

                            if(!alert_info) {
                                $(this).parent().css('position', 'relative');
                                $(this).after(span_error_common);
                                alert_info = true;
                            }
                        } else {
                            $(this).removeClass(style);
                        }
                    }

                    if (type === 'icheckbox') {
                        if (!$(this).prop('checked')) {
                            erro += 1;
                            $(this).parent().parent().parent().attr('style', 'color: #A02222;');
                            $('.info-check-required').click(function() {
                                $(this).fadeOut();
                            });
                        } else {
                            campo.parent().parent().parent().attr('style', '');
                            campo.parent().parent().attr('style', '');
                        }
                    }

                    if (type === 'checkbox') {
                        if (!$(this).prop('checked')) {
                            erro += 1;
                            $(this).next('label').attr('style', 'color: red;');
                            $(this).next('label').append('<div class="info-check-required" ' + style_checkbox + '>Você deve aceitar os termos</div>');
                            $('.info-check-required').click(function() {
                                $(this).fadeOut();
                            });
                        } else {
                            $(this).next('label').attr('style', '');
                            $('.info-check-required').fadeOut();
                        }
                    }

                    if (type === 'compare') {
                        var compare_to = $(this).attr('data-compare');
                        var compare_field = $($form).find(compare_to);
                        if ($(this).val() === '' || compare_field.val() !== $(this).val()) {
                            erro += 1;
                            $(this).addClass(style);
                            compare_field.addClass(style);
                            if(!alert_info) {
                                compare_field.parent().css('position', 'relative');
                                compare_field.after(span_error_pass);
                                alert_info = true;
                            }
                        } else {
                            $(this).removeClass(style);
                            compare_field.removeClass(style);
                            compare_field.next('span').remove();
                        }
                    }
                }
            });
        }

        if (erro === 0) {
            if($form.hasClass('ajax')){

                var action = $form.attr('data-function');

                if(action) {
                    window[action]($form, button);
                }
                
                return false;
            }
            return true;
        } else {

            if($(document).find('.panel-body').length > 0){
                $('.formulario').prepend('<div class="alert alert-danger" id="msg-erro">Ops! Existem erros no seu formulário. Verifique os campos destacados abaixo.</div>');
            }
            $('html, body').animate({
                scrollTop : $('span.error-form').offset().top - 650
            }, 800);
            return false;
        }
    });




    $(document).find('[data-validate]').each(function(){
        //$(this).attr('style', 'border-right: 1px solid #A02222;');
    })

    $(document).on('change', '[data-validate="texto"]', function(){
        var campo = $(this);

        if(!$(this).parent().hasClass('field-validate'))
                	$(this).wrap('<span class="field-validate"></span>');

        $(this).parent().find('span.error-form').remove();

        if(campo.val() != ''){
            campo.removeClass(style);
            $(this).next('span').remove();
        }else{
            campo.addClass(style);
            $(this).parent().css('position', 'relative');
            $(this).after(span_error_common);
        }
    });

    $(document).on('change', 'input[data-validate="email"]', function(){
        var campo = $(this);

        if(!$(this).parent().hasClass('field-validate'))
                	$(this).wrap('<span class="field-validate"></span>');

        $(this).parent().find('span.error-form').remove();

        if (validarEmail(campo.val())) {
            campo.removeClass(style);
            $(this).next('span').remove();
        }else{
            campo.addClass(style);
            $(this).parent().css('position', 'relative');
            $(this).after(span_error_email);
        }
    });

    $(document).on('change', 'input[data-validate="cpf"]', function(){
        var campo = $(this);

        if(!$(this).parent().hasClass('field-validate'))
                	$(this).wrap('<span class="field-validate"></span>');

        $(this).parent().find('span.error-form').remove();

        if (validarCPF(campo.val())) {
            campo.removeClass(style);
            $(this).next('span').remove();
        }else{
            campo.addClass(style);
            $(this).parent().css('position', 'relative');
            $(this).after(span_error_cpf);
        }

    });

    $(document).on('change', 'input[data-validate="cnpj"]', function(){
        var campo = $(this);

        if(!$(this).parent().hasClass('field-validate'))
                	$(this).wrap('<span class="field-validate"></span>');

        $(this).parent().find('span.error-form').remove();

        if (validarCNPJ(campo.val())) {
            campo.removeClass(style);
            $(this).next('span').remove();
        }else{
            campo.addClass(style);
            $(this).parent().css('position', 'relative');
            $(this).after(span_error_cnpj);
        }

    });

    /**
     * Faz o autopreenchimeto do endereço pelo cep
     */
    $(document).on('change', 'input.mascara-cep[data-autocomplete="true"]', function(){
        var campo = $(this);

        $('#loading-cep-autocomplete').remove();

        if(campo.val() == '')
            return false;

        var parent = campo.parent();
        parent.css('position', 'relative');
        parent.append('<style> #loading-cep-autocomplete { position: absolute;\
        top: 12px;\
        z-index: 999;\
        background-color: #fff;\
        color: #BFBFBF; }</style>');

        var cep = campo.val().replace('-', '');

        var field = ($(this).data('fields')) ? $(this).data('fields').split(',') : false;

        $.ajax({
            url: 'http://viacep.com.br/ws/'+cep+'/json/',
            type: 'GET',
            dataType: 'JSON',
            beforeSend: function(){
                parent.append('<div id="loading-cep-autocomplete">Carregando...</div>');
            },
            success: function(retorno){
                $('#loading-cep-autocomplete').remove();
                if(field){
                    $(field).each(function(key, value){
                        var campo = value.split(':');
                        //console.log(campo[1]+': '+campo[0]);
                        $(document).find(campo[1].trim()).val(retorno[campo[0].trim()]);
                    });
                }else{
                    $(document).find('input[name="cidade"]').val(retorno['localidade']);
                    $(document).find('input[name="endereco"]').val(retorno['logradouro']);
                    $(document).find('input[name="bairro"]').val(retorno['bairro']);
                    $(document).find('input[name="complemento"]').val(retorno['complemento']);
                    $(document).find('[name="estado"] option[value="'+retorno['uf'].toLowerCase()+'"]').attr('selected', true);
                }


            }
        });

    });




    $(document).on('click', 'input[data-validate="icheckbox"]', function(){
        var campo = $(this);

        if (campo.prop('checked')) {
            campo.parent().parent().parent().attr('style', '');
            campo.parent().parent().attr('style', '');
        }else{
            campo.parent().parent().parent().attr('style', 'color: #A02222');
            campo.parent().parent().attr('style', 'background: #A02222');
        }

    });

    //MASCARAS
    $(document).find('.mascara-data').mask('99/99/9999');
    $(document).find('.mascara-telefone').mask('(99) 9999-9999');
    $(document).find('.mascara-celular').mask('(99) 9999-9999?9');
    $(document).find('.mascara-cep').mask('99999-999');
    $(document).find('.mascara-cpf').mask('999.999.999-99');
    $(document).find('.mascara-cnpj').mask('99.999.999/9999-99');
    $(document).find('.mascara-hora').mask('99:99');
    $(document).find('.mascara-cartao').mask('9999 9999 9999 99?99');
    $(document).find('.mascara-moeda').maskMoney({
        showSymbol : true,
        symbol : "R$",
        decimal : ",",
        thousands : ".",
        precision: 2
    });
	
	//ConversaoGoogleAdwords
	function trackConv(google_conversion_id, google_conversion_label) {
	   var image = new Image(1, 1);
	   image.src = "//www.googleadservices.com/pagead/conversion/" + google_conversion_id + "/?label=" + google_conversion_label + "&script=0";
	   return false;
	}

    $(document).on('keypress', '.mascara-numero', function(e) {
        if (e.which != 8 && e.which != 0 && (e.which < 43 || e.which > 57)) {
            return false;
        }
    });





    /**
     * Função para checar a autenticidade do CPF
     * @param value
     * @returns {boolean}
     */
    function validarCPF(value) {
        value = value.replace('.', '');
        value = value.replace('.', '');
        var cpf = value.replace('-', '');
        var i,
            x,
            b,
            y;
        while (cpf.length < 11)
            cpf = "0" + cpf;
        var expReg = /^0+$|^1+$|^2+$|^3+$|^4+$|^5+$|^6+$|^7+$|^8+$|^9+$/;
        var a = [];
        var b = new Number;
        var c = 11;
        for ( i = 0; i < 11; i++) {
            a[i] = cpf.charAt(i);
            if (i < 9)
                b += (a[i] * --c);
        }
        if (( x = b % 11) < 2) {
            a[9] = 0;
        } else {
            a[9] = 11 - x;
        }
        b = 0;
        c = 11;
        for ( y = 0; y < 10; y++)
            b += (a[y] * c--);
        if (( x = b % 11) < 2) {
            a[10] = 0;
        } else {
            a[10] = 11 - x;
        }
        if ((cpf.charAt(9) != a[9]) || (cpf.charAt(10) != a[10]) || cpf.match(expReg)) {
            return false;
        } else {
            return true;
        }
    }

    /**
     * Função para checar a autenticidade do CNPJ
     * @param cnpj
     * @returns {boolean}
     */
    function validarCNPJ(cnpj) {

        cnpj = cnpj.replace(/[^\d]+/g,'');

        if(cnpj == '') return false;

        if (cnpj.length != 14)
            return false;

        // Elimina CNPJs invalidos conhecidos
        if (cnpj == "00000000000000" ||
            cnpj == "11111111111111" ||
            cnpj == "22222222222222" ||
            cnpj == "33333333333333" ||
            cnpj == "44444444444444" ||
            cnpj == "55555555555555" ||
            cnpj == "66666666666666" ||
            cnpj == "77777777777777" ||
            cnpj == "88888888888888" ||
            cnpj == "99999999999999")
            return false;

        // Valida DVs
        tamanho = cnpj.length - 2
        numeros = cnpj.substring(0,tamanho);
        digitos = cnpj.substring(tamanho);
        soma = 0;
        pos = tamanho - 7;
        for (i = tamanho; i >= 1; i--) {
            soma += numeros.charAt(tamanho - i) * pos--;
            if (pos < 2)
                pos = 9;
        }
        resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
        if (resultado != digitos.charAt(0))
            return false;

        tamanho = tamanho + 1;
        numeros = cnpj.substring(0,tamanho);
        soma = 0;
        pos = tamanho - 7;
        for (i = tamanho; i >= 1; i--) {
            soma += numeros.charAt(tamanho - i) * pos--;
            if (pos < 2)
                pos = 9;
        }
        resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
        if (resultado != digitos.charAt(1))
            return false;

        return true;

    }

    /**
     * Função para validar o email
     * @param email
     * @returns {boolean}
     */
    function validarEmail(email){
        var filtro = /^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/i;

        if (!filtro.test(email)) {
            return false;
        } else {
            return true;
        }
    }
});

function formatMoney(n, c, d, t){
            c = isNaN(c = Math.abs(c)) ? 2 : c,
            d = d == undefined ? "." : d,
            t = t == undefined ? "," : t,
            s = n < 0 ? "-" : "",
            i = parseInt(n = Math.abs(+n || 0).toFixed(c)) + "",
            j = (j = i.length) > 3 ? j % 3 : 0;
        return s + (j ? i.substr(0, j) + t : "") + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + t) + (c ? d + Math.abs(n - i).toFixed(c).slice(2) : "");
    };

/*
 Masked Input plugin for jQuery
 Copyright (c) 2007-2013 Josh Bush (digitalbush.com)
 Licensed under the MIT license (http://digitalbush.com/projects/masked-input-plugin/#license)
 Version: 1.3.1
 */
(function(e) {
    function t() {
        var e = document.createElement("input"),
            t = "onpaste";
        return e.setAttribute(t, ""), "function" == typeof e[t] ? "paste" : "input"
    }

    var n,
        a = t() + ".mask",
        r = navigator.userAgent,
        i = /iphone/i.test(r),
        o = /android/i.test(r);
    e.mask = {
        definitions : {
            9 : "[0-9]",
            a : "[A-Za-z]",
            "*" : "[A-Za-z0-9]"
        },
        dataName : "rawMaskFn",
        placeholder : "_"
    }, e.fn.extend({
        caret : function(e, t) {
            var n;
            if (0 !== this.length && !this.is(":hidden"))
                return "number" == typeof e ? ( t = "number" == typeof t ? t : e, this.each(function() {
                    this.setSelectionRange ? this.setSelectionRange(e, t) : this.createTextRange && ( n = this.createTextRange(), n.collapse(!0), n.moveEnd("character", t), n.moveStart("character", e), n.select())
                })) : (this[0].setSelectionRange ? ( e = this[0].selectionStart,
                    t = this[0].selectionEnd) : document.selection && document.selection.createRange && ( n = document.selection.createRange(),
                    e = 0 - n.duplicate().moveStart("character", -1e5),
                    t = e + n.text.length), {
                    begin : e,
                    end : t
                })
        },
        unmask : function() {
            return this.trigger("unmask")
        },
        mask : function(t, r) {
            var c,
                l,
                s,
                u,
                f,
                h;
            return !t && this.length > 0 ? ( c = e(this[0]), c.data(e.mask.dataName)()) : ( r = e.extend({
                placeholder : e.mask.placeholder,
                completed : null
            }, r),
                l = e.mask.definitions,
                s = [],
                u = h = t.length,
                f = null, e.each(t.split(""), function(e, t) {
                "?" == t ? (h--,
                    u =
                        e) : l[t] ? (s.push(RegExp(l[t])), null === f && ( f = s.length - 1)) : s.push(null)
            }), this.trigger("unmask").each(function() {
                function c(e) {
                    for (; h > ++e && !s[e]; )
                        ;
                    return e
                }

                function d(e) {
                    for (; --e >= 0 && !s[e]; )
                        ;
                    return e
                }

                function m(e, t) {
                    var n,
                        a;
                    if (!(0 > e)) {
                        for ( n = e,
                                  a = c(t); h > n; n++)
                            if (s[n]) {
                                if (!(h > a && s[n].test(R[a])))
                                    break;
                                R[n] = R[a], R[a] = r.placeholder,
                                    a = c(a)
                            }
                        b(), x.caret(Math.max(f, e))
                    }
                }

                function p(e) {
                    var t,
                        n,
                        a,
                        i;
                    for ( t = e,
                              n = r.placeholder; h > t; t++)
                        if (s[t]) {
                            if ( a = c(t),
                                    i = R[t], R[t] =
                                    n, !(h > a && s[a].test(i)))
                                break;
                            n = i
                        }
                }

                function g(e) {
                    var t,
                        n,
                        a,
                        r = e.which;
                    8 === r || 46 === r || i && 127 === r ? ( t = x.caret(),
                        n = t.begin,
                        a = t.end, 0 === a - n && ( n = 46 !== r ? d(n) : a = c(n - 1),
                        a = 46 === r ? c(a) : a), k(n, a), m(n, a - 1), e.preventDefault()) : 27 == r && (x.val(S), x.caret(0, y()), e.preventDefault())
                }

                function v(t) {
                    var n,
                        a,
                        i,
                        l = t.which,
                        u = x.caret();
                    t.ctrlKey || t.altKey || t.metaKey || 32 > l || l && (0 !== u.end - u.begin && (k(u.begin, u.end), m(u.begin, u.end - 1)),
                        n = c(u.begin - 1), h > n && ( a = String.fromCharCode(l), s[n].test(a) && (p(n), R[n] =
                        a, b(),
                        i = c(n), o ? setTimeout(e.proxy(e.fn.caret, x, i), 0) : x.caret(i), r.completed && i >= h && r.completed.call(x))), t.preventDefault())
                }

                function k(e, t) {
                    var n;
                    for ( n = e; t > n && h > n; n++)
                        s[n] && (R[n] = r.placeholder)
                }

                function b() {
                    x.val(R.join(""))
                }

                function y(e) {
                    var t,
                        n,
                        a = x.val(),
                        i = -1;
                    for ( t = 0,
                              pos = 0; h > t; t++)
                        if (s[t]) {
                            for (R[t] = r.placeholder; pos++ < a.length; )
                                if ( n = a.charAt(pos - 1), s[t].test(n)) {
                                    R[t] = n,
                                        i =
                                            t;
                                    break
                                }
                            if (pos > a.length)
                                break
                        } else
                            R[t] === a.charAt(pos) && t !== u && (pos++,
                                i =
                                    t);
                    return e ? b() : u > i + 1 ? (x.val(""), k(0, h)) : (b(), x.val(x.val().substring(0, i + 1))), u ? t : f
                }

                var x = e(this),
                    R = e.map(t.split(""), function(e) {
                        return "?" != e ? l[e] ? r.placeholder : e :
                            void 0
                    }),
                    S = x.val();
                x.data(e.mask.dataName, function() {
                    return e.map(R, function(e, t) {
                        return s[t] && e != r.placeholder ? e : null
                    }).join("")
                }), x.attr("readonly") || x.one("unmask", function() {
                    x.unbind(".mask").removeData(e.mask.dataName)
                }).bind("focus.mask", function() {
                    clearTimeout(n);
                    var e;
                    S = x.val(),
                        e = y(),
                        n = setTimeout(function() {
                            b(), e == t.length ? x.caret(0, e) : x.caret(e)
                        }, 10)
                }).bind("blur.mask", function() {
                    y(), x.val() != S && x.change()
                }).bind("keydown.mask", g).bind("keypress.mask", v).bind(a, function() {
                    setTimeout(function() {
                        var e = y(!0);
                        x.caret(e), r.completed && e == x.val().length && r.completed.call(x)
                    }, 0)
                }), y()
            }))
        }
    })
})(jQuery);

/**
 * Mascara moeda
 */
(function(e) {
    "use strict";
    if (!e.browser) {
        e.browser = {};
        e.browser.mozilla = /mozilla/.test(navigator.userAgent.toLowerCase()) && !/webkit/.test(navigator.userAgent.toLowerCase());
        e.browser.webkit = /webkit/.test(navigator.userAgent.toLowerCase());
        e.browser.opera = /opera/.test(navigator.userAgent.toLowerCase());
        e.browser.msie = /msie/.test(navigator.userAgent.toLowerCase())
    }
    var t = {
        destroy : function() {
            e(this).unbind(".maskMoney");
            if (e.browser.msie) {
                this.onpaste = null
            }
            return this
        },
        mask : function(t) {
            return this.each(function() {
                var n = e(this),
                    r;
                if ( typeof t === "number") {
                    n.trigger("mask");
                    r = e(n.val().split(/\D/)).last()[0].length;
                    t = t.toFixed(r);
                    n.val(t)
                }
                return n.trigger("mask")
            })
        },
        unmasked : function() {
            return this.map(function() {
                var t = e(this).val() || "0",
                    n = t.indexOf("-") !== -1,
                    r;
                e(t.split(/\D/).reverse()).each(function(e, t) {
                    if (t) {
                        r = t;
                        return false
                    }
                });
                t = t.replace(/\D/g, "");
                t = t.replace(new RegExp(r + "$"), "." + r);
                if (n) {
                    t = "-" + t
                }
                return parseFloat(t)
            })
        },
        init : function(t) {
            t = e.extend({
                prefix : "",
                suffix : "",
                affixesStay : true,
                thousands : ",",
                decimal : ".",
                precision : 2,
                allowZero : false,
                allowNegative : false
            }, t);
            return this.each(function() {
                function i() {
                    var e = n.get(0),
                        t = 0,
                        r = 0,
                        i,
                        s,
                        o,
                        u,
                        a;
                    if ( typeof e.selectionStart === "number" && typeof e.selectionEnd === "number") {
                        t = e.selectionStart;
                        r = e.selectionEnd
                    } else {
                        s = document.selection.createRange();
                        if (s && s.parentElement() === e) {
                            u = e.value.length;
                            i = e.value.replace(/\r\n/g, "\n");
                            o = e.createTextRange();
                            o.moveToBookmark(s.getBookmark());
                            a = e.createTextRange();
                            a.collapse(false);
                            if (o.compareEndPoints("StartToEnd", a) > -1) {
                                t = r = u
                            } else {
                                t = -o.moveStart("character", -u);
                                t += i.slice(0, t).split("\n").length - 1;
                                if (o.compareEndPoints("EndToEnd", a) > -1) {
                                    r = u
                                } else {
                                    r = -o.moveEnd("character", -u);
                                    r += i.slice(0, r).split("\n").length - 1
                                }
                            }
                        }
                    }
                    return {
                        start : t,
                        end : r
                    }
                }

                function s() {
                    var e = !(n.val().length >= n.attr("maxlength") && n.attr("maxlength") >= 0),
                        t = i(),
                        r = t.start,
                        s = t.end,
                        o = t.start !== t.end && n.val().substring(r, s).match(/\d/) ? true : false,
                        u = n.val().substring(0, 1) === "0";
                    return e || o || u
                }

                function o(e) {
                    n.each(function(t, n) {
                        if (n.setSelectionRange) {
                            n.focus();
                            n.setSelectionRange(e, e)
                        } else if (n.createTextRange) {
                            var r = n.createTextRange();
                            r.collapse(true);
                            r.moveEnd("character", e);
                            r.moveStart("character", e);
                            r.select()
                        }
                    })
                }

                function u(e) {
                    var n = "";
                    if (e.indexOf("-") > -1) {
                        e = e.replace("-", "");
                        n = "-"
                    }
                    return n + t.prefix + e + t.suffix
                }

                function a(e) {
                    var n = e.indexOf("-") > -1 && t.allowNegative ? "-" : "",
                        r = e.replace(/[^0-9]/g, ""),
                        i = r.slice(0, r.length - t.precision),
                        s,
                        o,
                        a;
                    i = i.replace(/^0*/g, "");
                    i = i.replace(/\B(?=(\d{3})+(?!\d))/g, t.thousands);
                    if (i === "") {
                        i = "0"
                    }
                    s = n + i;
                    if (t.precision > 0) {
                        o = r.slice(r.length - t.precision);
                        a = (new Array(t.precision + 1 - o.length)).join(0);
                        s += t.decimal + a + o
                    }
                    return u(s)
                }

                function f(e) {
                    var t = n.val().length,
                        r;
                    n.val(a(n.val()));
                    r = n.val().length;
                    e = e - (t - r);
                    o(e)
                }

                function l() {
                    var e = n.val();
                    n.val(a(e))
                }

                function c() {
                    var e = n.val();
                    if (t.allowNegative) {
                        if (e !== "" && e.charAt(0) === "-") {
                            return e.replace("-", "")
                        } else {
                            return "-" + e
                        }
                    } else {
                        return e
                    }
                }

                function h(e) {
                    if (e.preventDefault) {
                        e.preventDefault()
                    } else {
                        e.returnValue = false
                    }
                }

                function p(t) {
                    t = t || window.event;
                    var r = t.which || t.charCode || t.keyCode,
                        o,
                        u,
                        a,
                        l,
                        p;
                    if (r === undefined) {
                        return false
                    }
                    if (r < 48 || r > 57) {
                        if (r === 45) {
                            n.val(c());
                            return false
                        } else if (r === 43) {
                            n.val(n.val().replace("-", ""));
                            return false
                        } else if (r === 13 || r === 9) {
                            return true
                        } else if (e.browser.mozilla && (r === 37 || r === 39) && t.charCode === 0) {
                            return true
                        } else {
                            h(t);
                            return true
                        }
                    } else if (!s()) {
                        return false
                    } else {
                        h(t);
                        o = String.fromCharCode(r);
                        u = i();
                        a = u.start;
                        l = u.end;
                        p = n.val();
                        n.val(p.substring(0, a) + o + p.substring(l, p.length));
                        f(a + 1);
                        return false
                    }
                }

                function d(e) {
                    e = e || window.event;
                    var r = e.which || e.charCode || e.keyCode,
                        s,
                        o,
                        u,
                        a,
                        l;
                    if (r === undefined) {
                        return false
                    }
                    s = i();
                    o = s.start;
                    u = s.end;
                    if (r === 8 || r === 46 || r === 63272) {
                        h(e);
                        a = n.val();
                        if (o === u) {
                            if (r === 8) {
                                if (t.suffix === "") {
                                    o -= 1
                                } else {
                                    l = a.split("").reverse().join("").search(/\d/);
                                    o = a.length - l - 1;
                                    u = o + 1
                                }
                            } else {
                                u += 1
                            }
                        }
                        n.val(a.substring(0, o) + a.substring(u, a.length));
                        f(o);
                        return false
                    } else if (r === 9) {
                        return true
                    } else {
                        return true
                    }
                }

                function v() {
                    r = n.val();
                    l();
                    var e = n.get(0),
                        t;
                    if (e.createTextRange) {
                        t = e.createTextRange();
                        t.collapse(false);
                        t.select()
                    }
                }

                function m() {
                    setTimeout(function() {
                        l()
                    }, 0)
                }

                function g() {
                    var e = parseFloat("0") / Math.pow(10, t.precision);
                    return e.toFixed(t.precision).replace(new RegExp("\\.", "g"), t.decimal)
                }

                function y(i) {
                    if (e.browser.msie) {
                        p(i)
                    }
                    if (n.val() === "" || n.val() === u(g())) {
                        if (!t.allowZero) {
                            n.val("")
                        } else if (!t.affixesStay) {
                            n.val(g())
                        } else {
                            n.val(u(g()))
                        }
                    } else {
                        if (!t.affixesStay) {
                            var s = n.val().replace(t.prefix, "").replace(t.suffix, "");
                            n.val(s)
                        }
                    }
                    if (n.val() !== r) {
                        n.change()
                    }
                }

                function b() {
                    var e = n.get(0),
                        t;
                    if (e.setSelectionRange) {
                        t = n.val().length;
                        e.setSelectionRange(t, t)
                    } else {
                        n.val(n.val())
                    }
                }

                var n = e(this),
                    r;
                t = e.extend(t, n.data());
                n.unbind(".maskMoney");
                n.bind("keypress.maskMoney", p);
                n.bind("keydown.maskMoney", d);
                n.bind("blur.maskMoney", y);
                n.bind("focus.maskMoney", v);
                n.bind("click.maskMoney", b);
                n.bind("cut.maskMoney", m);
                n.bind("paste.maskMoney", m);
                n.bind("mask.maskMoney", l)
            })
        }
    };
    e.fn.maskMoney = function(n) {
        if (t[n]) {
            return t[n].apply(this, Array.prototype.slice.call(arguments, 1))
        } else if ( typeof n === "object" || !n) {
            return t.init.apply(this, arguments)
        } else {
            e.error("Method " + n + " does not exist on jQuery.maskMoney")
        }
    }
})(window.jQuery || window.Zepto)