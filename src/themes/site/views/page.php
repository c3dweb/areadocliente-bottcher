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
                        <div class="col-md-12">
                            <h2 class="f28 fazul fbold fmuli"><ion:title /></h2>
                            <div class="f16 mb40"><ion:content /></div>
                        </div>
                    </div>
                </div>
            </ion:article>
        </ion:articles>
    </section>
</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />