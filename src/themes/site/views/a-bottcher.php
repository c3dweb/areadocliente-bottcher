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
        <ion:articles limit="1">
            <ion:article>
                <div class="container text-center">
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="f28 fazul fbold mt40 mb30 fmuli"><ion:title /></h2>
                            <div class="f16 lh32 mb40"><ion:content /></div>

                            <div id="empresaimgs" class="mb70 carousel slide" data-ride="carousel">
                                <div class="carousel-inner" role="listbox">
                                    <ion:medias type="picture" limit="1">
                                        <ion:media>
                                            <div class="carousel-item active" style="background: url('<ion:media:src />') top center no-repeat;">
												
												<div class="legenda-slider">
													<h3 class="fwhite fbold mb0"><ion:media:alt /></h3>
												</div>
                                            </div>
                                        </ion:media>
                                    </ion:medias>

                                    <ion:medias type="picture" range="2">
                                        <ion:media>
                                            <div class="carousel-item" style="background: url('<ion:media:src />') top center no-repeat;">
												
												<div class="legenda-slider">
													<h3 class="fwhite fbold mb0"><ion:media:alt /></h3>
												</div>
                                            </div>
                                        </ion:media>
                                    </ion:medias>
                                </div>
                                <a class="carousel-control-prev" href="#empresaimgs" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#empresaimgs" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
				</div>
            </ion:article>
        </ion:articles>
		
		<ion:articles range="2,2">
			<ion:article>
				<div class="sec-ecobotthcer pt40 pb40" style="background:url('<ion:medias:media:src type='picture' limit='1' />') top center no-repeat;">
					<div class="container">
						<div class="row">
							<div class="col-md-8">
								<img class="mb20" src="<ion:medias:media:src type='picture' range='2,2' />" alt="<ion:article:title />" />
								
								<h4 class="fsemibold fazul mb20"><ion:title /></h4>
								<div class="fazul lh27"><ion:content /></div>
							</div>
						</div>
					</div>
				</div>
			</ion:article>
		</ion:articles>
    </section>
</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />