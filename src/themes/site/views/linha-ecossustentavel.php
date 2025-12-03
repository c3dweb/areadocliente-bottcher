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

    <section class="conteudo">
        <ion:articles limit="1">
            <ion:article>
                <div class="container">
                    <div class="row mt40">
                        <div class="col-md-12 text-center">
                            <img src="<ion:medias:media:src type='picture' limit='1' />" title="<ion:media:title />" alt="<ion:media:alt />" /> 
							<div class="lh27 mt20 mb60 text-left"><ion:content /></div>
                        </div>
                    </div>
                </div>
            </ion:article>
        </ion:articles>
		
		<ion:articles range="2,2">
            <ion:article>
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <img class="mb20" src="<ion:medias:media:src type='picture' limit='1' />" title="<ion:media:title />" alt="<ion:media:title />" />
							<div class="lh27 mb60 text-left"><ion:content /></div>							
                        </div>
				    </div>
                </div>
            </ion:article>
        </ion:articles>
		
		<div class="container">
			<div class="row">
				<ion:articles range="3">
					<ion:article>
						<div class="col-md-6 text-center">
							<img src="<ion:medias:media:src type='picture' limit='1' />" title="<ion:media:title />" alt="<ion:media:alt />" />
							<div class="lh27 mt20 mb60 text-left"><ion:content /></div>
						</div>
					</ion:article>
				</ion:articles>
			</div>
		</div>
    </section>
</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />