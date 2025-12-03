<ion:partial view="common/header" />
<ion:partial view="common/banner-internas" />
<ion:page>
    <section class="breadcrumbs pt10 pb10">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ion:page:breadcrumb home="true" /> <a href="<ion:page:url />"><ion:page:title /></a>
                </div>
            </div>
        </div>
    </section>

    <div id="contatopag" class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="f28 text-center fazul mt40 mb20 fbold fmuli"><ion:title /></h2>
            </div>
        </div>

        <div class="row mt40 mb60">
            <div class="col-md-12">
                <form action="/enviar/curriculum" class="validacao contato" novalidate method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="text" name="nome" class="campos" data-validate="texto" placeholder="Nome" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="email" name="email" class="campos" data-validate="email" placeholder="E-mail" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="tel" name="telefone" class="campos mascara-celular" data-validate="texto" placeholder="Telefone" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="cidade" class="campos" data-validate="texto" placeholder="Cidade" />
                                </div>
                                <div class="col-md-6">
                                    <select name="estado" class="campos" data-validate="texto">
                                        <option selected value="">Estado </option>
                                        <option value="AC">AC </option>
                                        <option value="AL">AL </option>
                                        <option value="AM">AM </option>
                                        <option value="AP">AP </option>
                                        <option value="BA">BA </option>
                                        <option value="CE">CE </option>
                                        <option value="DF">DF </option>
                                        <option value="ES">ES </option>
                                        <option value="GO">GO </option>
                                        <option value="MA">MA </option>
                                        <option value="MG">MG </option>
                                        <option value="MS">MS </option>
                                        <option value="MT">MT </option>
                                        <option value="PA">PA </option>
                                        <option value="PB">PB </option>
                                        <option value="PE">PE </option>
                                        <option value="PI">PI </option>
                                        <option value="PR">PR </option>
                                        <option value="RJ">RJ </option>
                                        <option value="RN">RN </option>
                                        <option value="RO">RO </option>
                                        <option value="RR">RR </option>
                                        <option value="RS">RS </option>
                                        <option value="SC">SC </option>
                                        <option value="SE">SE </option>
                                        <option value="SP">SP </option>
                                        <option value="TO">TO</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <select name="escolaridade" class="campos" data-validate="texto">
                                        <option selected value="">Escolaridade </option>
                                        <option value="Ensino Fundamental Incompleto">Ensino Fundamento Incompleto </option>
                                        <option value="Ensino Fundamental Completo">Ensino Fundamental Completo </option>
                                        <option value="Ensino Médio Incompleto">Ensino Médio Incompleto </option>
                                        <option value="Ensino Médio Completo">Ensino Médio Completo </option>
                                        <option value="Ensino Superior Incompleto">Ensino Superior Incompleto </option>
                                        <option value="Ensino Superior Completo">Ensino Superior Completo </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <textarea class="campos" name="cargo" rows="3" data-validate="texto" placeholder="Cargo Pretendido"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <textarea class="campos" name="resumo" rows="4" data-validate="texto" placeholder="Resumo de suas qualificações"></textarea>
                                </div>
                            </div>
							
							<div class="row">
                                <div class="col-md-12">
									<div class="origem">
										<div class="content-fields">
											<input class="campos" type="text" id="curriculo-fake" placeholder="Anexe seu arquivo aqui" style="background: #dcd9d9; cursor: pointer; width: 50%" readonly>
											<input class="campos pl0" name="file[]" type="file">
										</div>

										<script type="text/javascript">
											$(document).ready(function(){

												$(document).on('click', '.add-file', function(){
													var html = '<input class="campos" type="text" id="curriculo-fake" placeholder="Anexe seu arquivo aqui" style="background: #dcd9d9; cursor: pointer; width: 50%" readonly>';
													html += '<input class="campos" name="file[]" type="file" style="display: none;">';
													//html += '<button type="button" class="glyphicon glyphicon-plus add-file"></button>';
													html += '<button type="button" id="remover" class="glyphicon glyphicon-minus rem-file"></button>';
													$('.origem').append('<div class="content-fields">'+html+'</div>');
												});

												$(document).on('click', '.rem-file', function(){
													var html = $(this).parent().remove();
												});

												$(document).on('click', '#curriculo-fake', function(){
													$(this).parent().find('input[name="file[]"]').trigger('click');
												});

												$(document).on('change', 'input[name="file[]"]', function(){
													$(this).parent().find('#curriculo-fake').attr('placeholder', 'Arquivo anexado!');
													$(this).parent().find('#curriculo-fake').attr('style', 'background: #dbfdec; cursor: pointer; width: 50%');
												});
											});
										</script>
									</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt30 mb50">
                        <div class="col-md-12">
                            <button type="submit" class="bt-enviacontato">Enviar Mensagem</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</ion:page>
<ion:partial view="common/footer" />