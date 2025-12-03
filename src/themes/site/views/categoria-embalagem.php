<ion:partial view="common/header" />
    
<ion:page>
    <section class="banner-internas" style="background: url('<ion:medias:media:src type='picture' limit='1' />') top center no-repeat;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <ion:page id="segmentos">
                        <h1 class="fwhite fbold fmuli page-title">
                            <ion:title /> de Embalagem
                        </h1>
                    </ion:page>

                </div>
            </div>
        </div>
    </section>
	

    <section class="breadcrumbs pt10 pb10">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ion:page:breadcrumb home="true" />
                </div>
            </div>
        </div>
    </section>

    <section class="conteudo pb50">
        <div class="container">
            <!-- alterar para left Título para esquerda -->
            <div class="row">
                <div class="col-md-12 text-left"> 
                    <h2 class="f28 fazul mt40 mb50 fbold fmuli"><ion:title /> (Packaging)</h2>
                </div>
            </div>

            

            <?php $cont = 0; ?>
            <ion:articles>
                <?php $direction = (($cont%2 == 0) ? 'left' : 'right'); ?>
                <ion:article>
                    <section>
                        <div class="row mb40">
                            <?php if($direction == 'left'): ?>
                                <!--<div class="col-md-6 col-sm-6">
                                    <div class="img">
                                        <ion:medias type="picture" limit="1">
                                            <img class="w100" alt="<ion:article:title />" src="<ion:media:src />" />
                                        </ion:medias>
                                    </div>  
                                </div>-->
                                <div class="col-md-12 col-sm-12 text-left">
                                    <div class="f16 lh27"><ion:content /></div>
                                </div>
                            <?php else: ?>
                                <div class="col-md-12 col-sm-12 text-left">
                                    <!--tentaiva 1-->
                                    <div class="row">
                                        <div class="col-md-12 text-left"> 
                                            <h2 class="f28 fazul mt40 mb50 fbold fmuli"><ion:title /></h2>
                                        </div>
                                    </div>

                                    <div class="f16 lh27"><ion:content /></div>
                                </div>
                                <!--<div class="col-md-6 col-sm-6">
                                    <div class="img">
                                        <ion:medias type="picture" limit="1">
                                            <img class="w100" alt="<ion:article:title />" src="<ion:media:src />" />
                                        </ion:medias>
                                    </div>
                                </div>-->
                            <?php endif; ?>
                        </div>
                    </section>
                </ion:article>
                <?php $cont++; ?>
            </ion:articles>
			

            <!-- inclusao de conheca os processos de fabricação -->                      
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2 class="f28 fazul mt40 mb50 fbold fmuli">
                    <!-- esse é o título do segmento: <ion:title /> -->Conheça os processos de fabricação em que a Böttcher atua</h2>
                </div>
            </div>

            
			<div class="row">
				<ion:pages parent="this" display_hidden="true">
					<ion:page>
						<div class="col-md-4 text-center box-catsegmento mb40">
							<a href="<ion:url />"><img class="w100" src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:page:title />" /></a>
							<h4 class="mt20"><a href="<ion:url />" class="fsemibold fmuli fazul text-notdecoration"><ion:title /></a></h4>
						</div>
					</ion:page>
				</ion:pages>
			</div>

			<div class="row">
				<div class="col-md-12 pt40 pb30">
					<ion:page id="quem-ja-confia-na-bottcher">
						<h3 class="text-center fazul fmuli mb30 fbold"><ion:title /></h3>
						
						<div id="owl-demo">
							<ion:articles>
								<ion:article>
									<div class="text-center">
										<div class="back-maquinas" class="mt20" style="background:url('<ion:medias:media:src />') top center no-repeat;"></div>
									</div>
								</ion:article>
							</ion:articles>
						</div>
					</ion:page>
				</div>
			</div>
        </div>
    </section>

</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />