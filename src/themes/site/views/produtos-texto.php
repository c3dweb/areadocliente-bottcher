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
                <div class="col-md-12 mt40 mb70 text-center">
                    <div class="dropdown info-maisprodutos">
						<button class="btn btn-primary dropdown-toggle f16 pt10 pb10 pl20 pr20 fwhite claro back-azul fbold fmuli" type="button" data-toggle="dropdown">Para mais informações clique aqui</button>
						<ul class="dropdown-menu">
							<li><a href="/login">Sou Cliente Böttcher</a></li>
							<li><a href="/login">Não Sou Cliente Böttcher</a></li>
						</ul>
					</div>
                </div>
            </div>

            <ion:articles>
				<ion:article>
					<div class="col-md-12 mb40">
						<div class="box-produto text-center" style="border:none; min-height:auto;">
							<div class="texto">
								<h5 class="mb20"><ion:title /></h5>
								<div class="f16 mb0 fsemibold fazul"><ion:content /></div>
							</div>
						</div>
					</div>
				</ion:article>
			</ion:articles>

        </div>
    </section>

</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />