<ion:partial view="common/header" />

<!-- BANNER INTERNAS -->
<ion:page id="fale-conosco">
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
</ion:page>
<!-- FINAL BANNER INTERNAS -->


<ion:page>
    <section id="busca">
        <div class="container pt50 pb50">
            <div class="row">
            <?php $index = 0; ?>
              <ion:busca>
                  <ion:paginas>
                    <ion:pagina>
                      <ion:artigos>
                        <ion:artigo>
                            <?php $index++; ?>
                          <div class="col-md-12 mb30">
                            <h3 class="fbold"><a class="fazul text-notdecoration" href="<ion:url />"><ion:title /></a></h2>
                            <?= substr('<ion:conteudo />', 0, 300); ?>
                          </div>
                        </ion:artigo>
                      </ion:artigos>
                    </ion:pagina>
                  </ion:paginas>
              </ion:busca>
            </div><!-- .row -->

            <?php if($index <= 0): ?>
                <div class="row">
                    <div class="col-md-12">
                        <h2>Nenhum registro foi encontrado</h2>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />