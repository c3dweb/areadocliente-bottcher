<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Área do Cliente | Böttcher do Brasil</title>
		<link rel="alternate" href="<?= URL_SITE ?>" hreflang="pt-br" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link href="<?= URL_SITE ?>favicon.ico" rel="icon" type="image/gif" />
        <meta name="description" content="">
        <meta name="author" content="">

        <!-- Bootstrap -->
        <link href="<?= site_url('assets/css/core/bootstrap.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/css/core/bootstrap-responsive.css') ?>" rel="stylesheet">

        <!-- DataTable -->
        <link href="<?= site_url('assets/js/table/datatable.css') ?>" rel="stylesheet">

        <!-- Checkbox -->
        <link href="<?= site_url('assets/js/checkbox/jquery-labelauty.css') ?>" rel="stylesheet">

        <!-- Select -->
        <link href="<?= site_url('assets/js/select/css/multi-select.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/js/select/select-single/select2.css') ?>" rel="stylesheet">

        <!-- upload -->
        <link href="<?= site_url('assets/js/upload/css/style.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/js/upload/css/blueimp-gallery.min.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/js/upload/css/jquery.fileupload.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/js/upload/css/jquery.fileupload-ui.css') ?>" rel="stylesheet">
        <noscript><link href="<?= site_url('assets/js/upload/css/jquery.fileupload-noscript.css') ?>" rel="stylesheet"></noscript>
        <noscript><link href="<?= site_url('assets/js/upload/css/jquery.fileupload-ui-noscript.css') ?>" rel="stylesheet"></noscript>

        <!-- App -->
        <link href="<?= site_url('assets/css/painel.css') ?>" rel="stylesheet">

        <!-- estilo de cores -->
        <link href="<?= site_url('assets/css/colors.css') ?>" rel="stylesheet">

        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="<?= site_url('assets/js/core/html5shiv.js') ?>"></script>
        <![endif]-->

        <script src="<?= site_url('assets/js/core/jquery.js') ?>"></script>

		<!--ExportSite-->
		<link href="<?= URL_SITE ?>themes/site/assets/css/app.css" rel="stylesheet" media="screen">
		<link href="<?= URL_SITE ?>themes/site/assets/css/reset.css" rel="stylesheet" media="screen">
		<link href="<?= URL_SITE ?>themes/site/assets/css/responsivo.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/3.0.3/normalize.min.css">
		<link rel="stylesheet" href="<?= URL_SITE ?>themes/site/assets/plugins/megamenu/css/style.css">
		<link rel="stylesheet" href="<?= URL_SITE ?>themes/site/assets/plugins/megamenu/css/ionicons.min.css">
		<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>
		<script>
			window.Modernizr || document.write('<script src="<?= URL_SITE ?>themes/site/assets/plugins/megamenu/js/vendor/modernizr-2.8.3.min.js"><\/script>')
		</script>
		<script src="<?= URL_SITE ?>themes/site/assets/plugins/megamenu/js/megamenu.js"></script>

		<link href="https://fonts.googleapis.com/css?family=Muli:400,800,900|Open+Sans:300,400,600,700" rel="stylesheet">

		<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-115911811-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-115911811-1');
</script>

    </head>

    <body class="pt0">
		<header class="pb30">
			<div class="back-azul pt10 pb10 nav-subtopo">
				<div class="container">
					<div class="row-fluid">
						<div class="span12">
							<div class="icones-topo">
								<div class="box-subtopo subnav1">
									<img src="<?= URL_SITE ?>themes/site/assets/img/ico-tel.png" alt="telefone bottcher">
									<a class="claro fwhite text-notdecoration" href="tel:+1129231919">(11) 2923-19194</a>
								</div>
								<div class="box-subtopo subnav1">
									<img src="<?= URL_SITE ?>themes/site/assets/img/ico-email.png" alt="email bottcher">
									<a class="claro fwhite text-notdecoration" href="mailto:faleconosco@boettcher-systems.com">faleconosco@boettcher-systems.com</a>
								</div>
								<div class="box-subtopo">
									<img src="<?= URL_SITE ?>themes/site/assets/img/ico-restrita.png" alt="area restrita bottcher">
									<a class="f16 claro fsemibold text-uppercase fverde text-notdecoration" href="/login">Area do cliente</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<script type="text/javascript">
				$(document).ready(function(){
					$( ".menu > ul > li > ul:not(:has(ul))" ).removeClass( "normal-sub" ).addClass( "produtos-lista" );

					$( "li:contains(Produtos) ul" ).prepend( "<li class='tit-prodmenu'>Produtos</li>" );
				});
			</script>

			<div class="topo-nav">
				<div class="content-nav">
					<div class="container pt20 pb20">
						<div class="row-fluid">
							<div class="span3">
								<div class="logo">
									<a href="<?= URL_SITE ?>"><img src="<?= URL_SITE ?>themes/site/assets/img/logo.png" alt="Böttcher" /></a>
								</div>
							</div>
							<div class="span9 posinherit">
								<div class="menu-container">
									<div class="menu">
										<ul id="menudesk"  class="pl0 posinherit menuul nav menutopo-desktop" >
											<li class=""><a class="" href="<?= URL_SITE ?>a-bottcher">A Böttcher</a></li>
											<li><a href="#">Segmentos</a>
												<ul>
													<li><a href="<?= URL_SITE ?>segmentos-industrial">Industrial</a>
													<ul class="pl0 ml0">
														<li><a href="<?= URL_SITE ?>segmentos-industrial/industria-de-aco">Indústria de Aço</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/industria-de-aluminio">Indústria de Alumínio</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/industria-de-plastico">Indústria de Plástico</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/industria-moveleira">Indústria Moveleira</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/industria-tissue">Indústria Tissue</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/industria-textil">Indústria Têxtil</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/compostos">Compostos</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/corrimao-de-escadas-rolantes">Corrimão de Escadas Rolantes</a></li>
														<li><a href="<?= URL_SITE ?>segmentos-industrial/outras-industrias">Outras Indústrias</a></li>
													</ul>
													</li>

													<li><a href="<?= URL_SITE ?>segmentos-impressao">Impressão</a>
														<ul class="pl0  ml0">
															<li><a href="<?= URL_SITE ?>segmentos-impressao/offset">Offset</a></li>
															<li><a href="<?= URL_SITE ?>segmentos-impressao/rotogravura">Rotogravura</a></li>
															<li><a href="<?= URL_SITE ?>segmentos-impressao/flexografia">Flexografia</a></li>
														</ul>
													</li>
												</ul>
											</li>

											<li><a href="#">Produtos</a>
												<ul>
													<li><a href="<?= URL_SITE ?>rolos-industriais">Rolos Industriais</a></li>
													<li><a href="<?= URL_SITE ?>quimicos-solventes">Químicos - Solventes</a></li>
													<li><a href="<?= URL_SITE ?>panos">Panos</a></li><li><a href="<?= URL_SITE ?>blanquetas">Blanquetas</a></li>
													<li><a href="<?= URL_SITE ?>rolos-graficos">Rolos Gráficos</a></li>
													<li><a href="<?= URL_SITE ?>quimicos-produtos-auxiliares">Químicos - Produtos Auxiliares</a></li>
													<li><a href="<?= URL_SITE ?>acessorios">Acessórios</a></li>
													<li><a href="<?= URL_SITE ?>chapas-de-envernizamento">Chapas de Envernizamento</a></li>
													<li><a href="<?= URL_SITE ?>sleeves">Sleeves</a></li>
													<li><a href="<?= URL_SITE ?>solucao-de-fonte-e-alcoois">Solução de Fonte e Alcoóis</a></li>
												</ul>
											</li><li><a href="<?= URL_SITE ?>print-system">Print System</a></li><li class=""><a class="" href="<?= URL_SITE ?>fale-conosco">Fale Conosco</a></li></ul>
									</div>
								</div>

								<ul id="menu"  class="nav menutopo-mobile" >
									<li>
									<a href="<?= URL_SITE ?>a-bottcher">A Böttcher</a>
									</li>

									<li>
									<a href="#">Segmentos</a>
									</li>

									<li>
									<a href="#">Produtos</a>
									</li>

									<li>
									<a href="<?= URL_SITE ?>print-system">Print System</a>
									</li>

									<li>
									<a href="<?= URL_SITE ?>fale-conosco">Fale Conosco</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>
        <div id="content-html">
            <div class="container">
                <div class="row-fluid">
                    <div class="span4 hidden-phone">
                        <div class="well sidebar-nav">
                            <ul class="nav nav-list">
                                <li class="nav-header">Olá <?= $this->session->userdata('nome') ?> <a href="javascript:;" data-toggle="modal" data-target="#alter-pass"><strong>alterar senha</strong></a></li>
                                <?php foreach ($pastas as $pasta) { ?>
									<li id="nav-pastas"><a href="<?= site_url('downloads/' . $pasta->ID) ?>">
										<img class="mr10" src="<?= site_url('assets/img/img-ico.png')?>" /><?= $pasta->NOME ?></a>
									</li>
								<?php } ?>

                            </ul>
                        </div><!--/.well -->
                    </div><!--/span-->

                    <div class="span8">
                        <?php if (isset($msg)) { ?>
                            <section class="container">
                                <div class="row-fluid">
                                    <div class="span6 offset3">
                                        <p class="alert alert-<?= $msg_type ?>"><?= $msg ?></p>
                                    </div>
                                </div>
                            </section>
                        <?php } ?>

                        <?php $this->load->view('cliente/' . $view) ?>

                        <input type="hidden" id="site-url" value="<?= site_url() ?>" />
                    </div><!--/span-->
                </div><!--/row-->
			</div><!-- DIV CONTEUDO-HTML -->

			<footer class="mt40">
				<div class="container">
					<div class="row-fluid">
						<div class="span4">
							<div class="logo-rodape">
								<img src="<?= URL_SITE ?>themes/site/assets/img/logo-rodape.png" alt="logo rodape Bottcher" />
							</div>




										<div class="infos-rodape">
											<h6 class="mt40 fmuli mb20 fbold">(11) 2923-1919</h6>
											<div class="lh25"><p>Rua Antonio Ovídio Rodrigues, 1470<br />Pq Industrial III - 13213-180 - Jundiaí - SP</p></div>
										</div>





								<div class="redes-sociais">


											<a href="<?= URL_SITE ?>rodape/redes-sociais/facebook" target="_blank">
												<img src="<?= URL_SITE ?>files/redes_sociais/ico_facebook.png" alt="Facebook" />
											</a>



											<a href="<?= URL_SITE ?>rodape/redes-sociais/linkedin" target="_blank">
												<img src="<?= URL_SITE ?>files/redes_sociais/ico_linkedin.png" alt="Linkedin" />
											</a>



											<a href="<?= URL_SITE ?>rodape/redes-sociais/youtube" target="_blank">
												<img src="<?= URL_SITE ?>files/redes_sociais/ico_youtube.png" alt="Youtube" />
											</a>


								</div>

						</div>
						<div class="span8">
							<div class="menu-rodape">


										<div class="box-menurodape">
											<p class="fmuli mb10"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>a-bottcher">A Böttcher</a></p>


													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>fale-conosco">Fale Conosco</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>trabalhe-conosco">Trabalhe Conosco</a></p>


										</div>



										<div class="box-menurodape">
											<p class="fmuli mb10"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>">Segmentos</a></p>


													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>segmentos-impressao">Impressão</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>segmentos-industrial">Industrial</a></p>


										</div>



										<div class="box-menurodape">
											<p class="fmuli mb10"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>print-system">Print System</a></p>
											<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>linha-ecossustentavel">Linha Ecossustentável</a></p>
										</div>



										<div class="box-menurodape">
											<p class="fmuli mb10"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>">Produtos</a></p>


													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>rolos-industriais">Rolos Industriais</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>rolos-graficos">Rolos Gráficos</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>sleeves">Sleeves</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>quimicos-solventes">Químicos - Solventes</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>quimicos-produtos-auxiliares">Químicos - Produtos Auxiliares</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>solucao-de-fonte-e-alcoois">Solução de Fonte e Alcoóis</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>panos">Panos</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>acessorios">Acessórios</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>blanquetas">Blanquetas</a></p>



													<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<?= URL_SITE ?>chapas-de-envernizamento">Chapas de Envernizamento</a></p>


										</div>


							</div>
						</div>
					</div>
				</div>
			</footer>
            <div class="modal fade" tabindex="-1" id="alter-pass" role="dialog">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Alterar minha senha</h4>
                  </div>
                  <form class="" action="<?= site_url('login/alterar-senha') ?>" method="post">
                      <div class="modal-body">
                        <label>Nova senha</label>
                        <input type="password" name="password" value="" class="form-control" height="">
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Alterar</button>
                      </div>
                  </form>
                </div><!-- /.modal-content -->
              </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
		<?php $this->load->view('admin/common/alerts') ?>

        </div><!--/.fluid-container-->
        <script src="<?= site_url('assets/js/core/bootstrap.min.js') ?>"></script>

        <!-- Graficos -->
        <script src="<?= site_url('assets/js/chart.min.js') ?>"></script>

        <!-- DataTable -->
        <script src="<?= site_url('assets/js/table/datatable.js') ?>"></script>

        <!-- Checkbox -->
        <script src="<?= site_url('assets/js/checkbox/jquery-labelauty.js') ?>"></script>

        <!-- Select -->
        <script src="<?= site_url('assets/js/select/js/multi-select.js') ?>"></script>
        <script src="<?= site_url('assets/js/select/js/quicksearch.js') ?>"></script>
        <script src="<?= site_url('assets/js/select/select-single/select2.js') ?>"></script>


        <script src="<?= site_url('assets/js/upload/js/vendor/jquery.ui.widget.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/tmpl.min.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/load-image.all.min.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/canvas-to-blob.min.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.blueimp-gallery.min.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.iframe-transport.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload-process.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload-image.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload-audio.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload-video.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload-validate.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/jquery.fileupload-ui.js') ?>"></script>
        <script src="<?= site_url('assets/js/upload/js/main.js') ?>"></script>

         <!--[if (gte IE 8)&(lt IE 10)]>
         <script src="<?= site_url('assets/js/upload/js/cors/jquery.xdr-transport.js') ?>"></script>
        <![endif]-->

        <!-- App -->
        <script src="<?= site_url('assets/js/form.js') ?>"></script>
        <script src="<?= site_url('assets/js/painel.js') ?>"></script>




        <div id="return-html" class="hide"></div>
    </body>
</html>
