<ion:partial view="common/header" />
<ion:partial view="common/banner-internas" />
<ion:page>
    <section class="breadcrumbs pt10 pb10">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ion:page:breadcrumb home="true" />
                </div>
            </div>
        </div>
    </section>

    <section class="conteudo">
        <ion:page id="consultores">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="f28 text-center fazul mt40 mb40 fbold fmuli"><ion:subtitle /></h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-6">
                        <div class="hidden-phone">
                            <div id="map-brazil">
                                <ul class="brazil">
                                    <li class="br1"><a href="#acre">Acre</a></li>
                                    <li class="br2"><a href="#alagoas">Alagoas</a></li>
                                    <li class="br3"><a href="#amapa">Amapá</a></li>
                                    <li class="br4"><a href="#amazonas">Amazonas</a></li>
                                    <li class="br5"><a href="#bahia">Bahia</a></li>
                                    <li class="br6"><a href="#ceara">Ceará</a></li>
                                    <li class="br7"><a href="#distrito-federal">Distrito Federal</a></li>
                                    <li class="br8"><a href="#espirito-santo">Espírito Santo</a></li>
                                    <li class="br9"><a href="#goias">Goiás</a></li>
                                    <li class="br10"><a href="#maranhao">Maranhão</a></li>
                                    <li class="br11"><a href="#mato-grosso">Mato Grosso</a></li>
                                    <li class="br12"><a href="#mato-grosso-do-sul">Mato Grosso do Sul</a></li>
                                    <li class="br13"><a href="#minas-gerais">Minas Gerais</a></li>
                                    <li class="br14"><a href="#para">Pará</a></li>
                                    <li class="br15"><a href="#paraiba">Paraíba</a></li>
                                    <li class="br16"><a href="#parana">Paraná</a></li>
                                    <li class="br17"><a href="#pernambuco">Pernambuco</a></li>
                                    <li class="br18"><a href="#piaui">Piauí</a></li>
                                    <li class="br19"><a href="#rio-de-janeiro">Rio de Janeiro</a></li>
                                    <li class="br20"><a href="#rio-grande-do-norte">Rio Grande do Norte</a></li>
                                    <li class="br21"><a href="#rio-grande-do-sul">Rio Grande do Sul</a></li>
                                    <li class="br22"><a href="#rondonia">Rondônia</a></li>
                                    <li class="br23"><a href="#roraima">Roraima</a></li>
                                    <li class="br24"><a href="#santa-catarina">Santa Catarina</a></li>
                                    <li class="br25"><a href="#sao-paulo">São Paulo</a></li>
                                    <li class="br26"><a href="#sergipe">Sergipe</a></li>
                                    <li class="br27"><a href="#tocantins">Tocantins</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="visible-phone">
                            <h3 class="fpadrao mb30 fsemibold">Selecione um estado abaixo</h3>
                            <select class="campos select-brasil col-md-12">
                                <option value="0" selected>Selecione um estado</option>
                                <option value="acre">Acre</option>
                                <option value="alagoas">Alagoas</option>
                                <option value="amapa">Amapá</option>
                                <option value="amazonas">Amazonas</option>
                                <option value="bahia">Bahia</option>
                                <option value="ceara">Ceará</option>
                                <option value="distrito-federal">Distrito Federal</option>
                                <option value="espirito-santo">Espírito Santo</option>
                                <option value="goias">Goiás</option>
                                <option value="maranhao">Maranhão</option>
                                <option value="mato-grosso">Mato Grosso</option>
                                <option value="mato-grosso-do-sul">Mato Grosso do Sul</option>
                                <option value="minas-gerais">Minas Gerais</option>
                                <option value="para">Pará</option>
                                <option value="paraiba">Paraíba</option>
                                <option value="parana">Paraná</option>
                                <option value="pernambuco">Pernambuco</option>
                                <option value="piaui">Piauí</option>
                                <option value="rio-de-janeiro">Rio de Janeiro</option>
                                <option value="rio-grande-do-norte">Rio Grande do Norte</option>
                                <option value="rio-grande-do-sul">Rio Grande do Sul</option>
                                <option value="rondonia">Rondônia</option>
                                <option value="roraima">Roraima</option>
                                <option value="santa-catarina">Santa Catarina</option>
                                <option value="sao-paulo">São Paulo</option>
                                <option value="sergipe">Sergipe</option>
                                <option value="tocantins">Tocantins</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-sm-6" id="resultado-jquery">
                        <p class="f18 pt50 hidden-phone">Selecione um dos estados ao lado para listar os nossos endereços</p>
                    </div>
                </div>
            </div>
        </ion:page>

        <ion:page id="entre-em-contato">
            <div id="contatopag" class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="f28 text-center fazul mt40 mb40 fbold fmuli"><ion:title /></h2>
                    </div>
                </div>

                <div class="row text-center">
                    <ion:articles limit="1">
                        <ion:article>
                            <div class="col-md-4">
                                <div class="box-contato">
                                    <img src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:article:title />" />
                                    <div class="f18 mt20 fpadrao"><ion:content /></div>
                                </div>
                            </div>
                        </ion:article>
                    </ion:articles>

                    <ion:articles range="2,2">
                        <ion:article>
                            <div class="col-md-4">
                                <div class="box-contato">
                                    <img src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:article:title />" />
                                    <p class="f18 mt20"><a class="fpadrao" href="tel:+<ion:subtitle />"><ion:title /></a></p>
                                </div>
                            </div>
                        </ion:article>
                    </ion:articles>

                    <ion:articles range="3,3">
                        <ion:article>
                            <div class="col-md-4">
                                <div class="box-contato">
                                    <img src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:article:title />" />
                                    <p class="f18 mt20"><a class="fpadrao" href="mailto:<ion:title /> />"><ion:title /></a></p>
                                </div>
                            </div>
                        </ion:article>
                    </ion:articles>
                </div>

                <div class="row mt40 mb60">
                    <div class="col-md-6">
                        <p><b>Deixe sua mensagem que entraremos em contato o quanto antes.</b></p>
                        <form action="/enviar/contato" class="validacao contato" novalidate method="post" id="form-contato">
                            <input type="text" name="nome" class="campos api-lahar lahar_nome_contato" data-validate="texto" placeholder="Nome" />
                            <input type="email" name="email" class="campos api-lahar lahar_email_contato" data-validate="email" placeholder="E-mail" />
                            <input type="tel" name="telefone" class="campos api-lahar lahar_tel_empresa mascara-celular" data-validate="texto" placeholder="Telefone" />
                            <select name="interesse" class="campos api-lahar lahar_setor" data-validate="texto">
    							<option selected value="">Interesse</option>
    							<option value="Orçamento">Orçamento</option>
    							<option value="Fornecedor">Fornecedor</option>
    							<option value="Trabalhe Conosco">Trabalhe Conosco</option>
    							<option value="Outros">Outros</option>
    						</select>
                            <textarea class="campos" rows="4" name="msg" placeholder="Mensagem"></textarea>
                            <div class="g-recaptcha" data-sitekey="6LcP5r4UAAAAAKkjOcxo40kw4A-9Bs7LT6IbVbmy"></div>

                            <input type="hidden" name="identificador_tracker_lahar" id="identificador_tracker_lahar" value="">

                            <button type="submit" class="bt-enviacontato">Enviar Mensagem</button>

                        </form>
                    </div>
                    <div class="col-md-6">
                        <div class="localizacao">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14674.249866436056!2d-47.0219584!3d-23.1496628!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x83877616a0145146!2sBottcher+do+Brasil!5e0!3m2!1spt-BR!2sbr!4v1518799963781" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </ion:page>
    </section>
</ion:page>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="https://scripts.lahar.com.br/api_parametros.js" type="text/javascript"></script>
<script type="text/javascript" src="/lahar.app.js"></script>
<ion:partial view="common/footer" />
