<ion:partial view="common/header" />

<ion:page>
	<section class="banner-internas" style="background: url('<ion:medias:media:src type='picture' limit='1' />') top center no-repeat;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="fwhite fbold fmuli page-title">
                        <ion:title />
                    </h1>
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
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2 class="f28 fazul mt40 mb50 fbold fmuli"><ion:title /></h2>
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
                                <div class="col-md-12 col-sm-12">
                                    <div class="f16 lh27"><ion:content /></div>
                                </div>
                            <?php else: ?>
                                <div class="col-md-12 col-sm-12">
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