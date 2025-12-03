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
	
	<section class="conteudo pb50">
        <div class="container">
            <div class="row">
				<ion:pages parent="industrial" display_hidden="true">
					<ion:page>
						<div class="col-md-4 text-center box-catsegmento mb40">
							<a href="<ion:url />"><img class="w100" src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:page:title />" /></a>
							<h4 class="mt20"><a href="<ion:url />" class="fsemibold fmuli fazul text-notdecoration"><ion:title /></a></h4>
						</div>
					</ion:page>
				</ion:pages>
			</div>
        </div>
    </section>

</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />