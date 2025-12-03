<ion:partial view="common/header"/>
<ion:page>
    <ion:page id="banners">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <ion:articles limit="1">
                    <ion:article>
                        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    </ion:article>
                </ion:articles>
                <ion:articles range="2">
                    <ion:article>
                        <li data-target="#carouselExampleIndicators" data-slide-to="<ion:index />" class="active"></li>
                    </ion:article>
                </ion:articles>
            </ol>
            <div class="carousel-inner" role="listbox">
                <ion:articles limit="1">
                    <ion:article>
                        <ion:media limit="1">
                            <div class="carousel-item active carousel-mobile"
                                 data-mobile="<ion:extend><ion:imagem-mobile><ion:medias type='picture'><ion:media:src /></ion:medias></ion:imagem-mobile></ion:extend>"
                                 data-desktop="<ion:src/>" >
                        </ion:media>
                        <div class="pelicula-banner visible-phone"></div>
                        <div class="container">
                            <div class="row">
                                <div class="col-md-5 text-mob">
                                    <h2 class="pt120 fmuli fbold fwhite">
                                        <ion:title/>
                                    </h2>

                                    <div class="btt-banner mt40">
                                        <a href="<ion:url />"
                                           class="f18 text-uppercase fwhite text-notdecoration claro">
                                            <ion:subtitle/>
                                            <img src="<ion:theme_url />assets/img/btn-saibamais.png" class="ml10"
                                                 alt="botao saiba mais banners"/>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
            </ion:article>
            </ion:articles>

            <ion:articles range="2">
                <ion:article>
                    <ion:media limit="1">
                        <div class="carousel-item carousel-mobile"
                             data-mobile="<ion:extend><ion:imagem-mobile><ion:medias type='picture'><ion:media:src /></ion:medias></ion:imagem-mobile></ion:extend>"
                             data-desktop="<ion:src/>">
                    </ion:media>
                    <div class="pelicula-banner visible-phone"></div>
                    <div class="container">
                        <div class="row">
                            <div class="col-md-5 text-mob">
                                <h2 class="pt120 fmuli fbold fwhite">
                                    <ion:title/>
                                </h2>

                                <div class="btt-banner mt40">
                                    <a href="<ion:url />"
                                       class="f18 text-uppercase fwhite text-notdecoration claro">
                                        <ion:subtitle/>
                                        <img src="<ion:theme_url />assets/img/btn-saibamais.png" class="ml10"
                                             alt="botao saiba mais banners"/>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
        </div>
        </ion:article>
        </ion:articles>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
        </div>
    </ion:page>

    <ion:page id="destaques">
        <section class="destaques-home pt50 pb70">
            <div class="container">
                <div class="row">
                    <div class="text-center col-md-12">
                        <h1 class="f28 fazul fbold fmuli">
                            <ion:title/>
                        </h1>
                        <p class="f18 mb40">
                            <ion:subtitle/>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <ion:articles>
                        <ion:article>
                            <div class="col-md-6">
                                <div class="box-destaquehome">
                                    <div class="img">
                                        <img class="w100" src="<ion:medias:media:src />" alt="<ion:article:title />"/>
                                    </div>

                                    <div class="textohover">
                                        <h4 class="fsemibold fwhite mb15 fmuli">
                                            <ion:title/>
                                        </h4>
                                        <p class="fwhite lh25">
                                            <ion:subtitle/>
                                        </p>
                                        <div class="btt-destaque">
                                            <a href="<ion:url />"
                                               class="f16 text-uppercase fwhite text-notdecoration claro">
                                                Veja Mais
                                                <img src="<ion:theme_url />assets/img/btn-saibamais.png" class="ml10"
                                                     alt="botao saiba mais banners"/>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </ion:article>
                    </ion:articles>
                </div>
            </div>
        </section>
    </ion:page>

    <ion:articles limit="1">
        <ion:article>
            <section class="destaque2 pt40"
                     style="background: url('<ion:medias:media:src />') top right no-repeat #f3f2f2;">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="fazul fmuli mb30 fbold">
                                <ion:title/>
                            </h3>
                            <div class="fazul mb20 lh25">
                                <ion:content/>
                            </div>

                            <a href="<ion:url />" class="f16 text-uppercase fbold fazul text-notdecoration">
                                <ion:subtitle/>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </ion:article>
    </ion:articles>

</ion:page>
<ion:partial view="common/cta"/>
<ion:partial view="common/footer"/>
<script>
    $(window).on('resize', function () {
        var resizing = true
        var width = $(window).width();
            if (resizing === true) {
                $('.carousel-mobile').each(function () {
                    var mobile = $(this).data('mobile');
                    var desktop = $(this).data('desktop')
                    if (width <= "768") {
                    if (mobile == '') {
                        mobile = desktop
                    }
                     $(this).css({
                         'background-image': 'url("' + mobile + '")',
                         'background-position':'top center',
                         'background-repeat':'no-repeat'
                     });
                    resizing = false
                    } else {
                        $(this).css({
                            'background-image': 'url("' + desktop + '")',
                            'background-position':'top center',
                            'background-repeat':'no-repeat'
                        });
                        resizing = true
                    }

                })
            }
    }).resize();
</script>