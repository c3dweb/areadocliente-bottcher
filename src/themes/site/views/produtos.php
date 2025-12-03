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

    <section class="conteudo mb50">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mt40 mb30 text-center">
                    <div class="dropdown info-maisprodutos">
						<button class="btn btn-primary dropdown-toggle f16 pt10 pb10 pl20 pr20 fwhite claro back-azul fbold fmuli" type="button" data-toggle="dropdown">Para mais informações clique aqui</button>
						<ul class="dropdown-menu">
							<li><a href="/login">Sou Cliente Böttcher</a></li>
							<li><a href="/login">Não Sou Cliente Böttcher</a></li>
						</ul>
					</div>
                </div>
            </div>

            <ion:pages parent="this" display_hidden="true">
				<ion:page>
					<div class="divisao-linha mt40">
						<h4 class="fazul fbold"><ion:title /></h4>
						<hr>
					</div>
					<div class="row">
						<ion:articles>
							<ion:article>
								<div class="col-md-6 col-sm-6 mb40">
									<div class="box-produto">
										<div class="row">
											<div class="col-md-4">
												<ion:medias type="picture" size="300" limit="1">
													<div class="back-produtos" style="background:url('<ion:media:src />') top center no-repeat;"></div>
												</ion:medias></div>
											<div class="col-md-8">
												<div class="texto">
													<h5 class="mb10 fsemibold fazul"><ion:title /></h5>
													<div class="mb0 fsemibold"><ion:content /></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</ion:article>
						</ion:articles>
					</div>
				</ion:page>
			</ion:pages>

        </div>
    </section>

</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />