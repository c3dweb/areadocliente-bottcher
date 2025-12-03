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
        <ion:articles>
            <ion:article>
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h2 class="f28 fazul fbold mt40 mb30 fmuli"><ion:title /></h2>
                            <img class="w100-mobile" src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:media:alt />" />
                            <div class="f16 lh32 mt40 mb60 text-left"><ion:content /></div>
                        </div>
                    </div>
                </div>
            </ion:article>
        </ion:articles>
    </section>
</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />