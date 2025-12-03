	<footer>
		<div class="container">
			<div class="row">
				<div class="col-md-4">
					<div class="logo-rodape">
						<img src="<ion:theme_url />assets/img/logo-rodape.png" alt="logo rodape <ion:site_title />" />
					</div>

					<ion:page id="rodape">
						<ion:articles>
							<ion:article>
								<div class="infos-rodape">
									<h6 class="mt40 fmuli mb20 fbold"><ion:title /></h6>
									<div class="lh25"><ion:content /></div>
								</div>
							</ion:article>
						</ion:articles>
					</ion:page>

					<ion:page id="redes-sociais">
						<div class="redes-sociais">
							<ion:articles>
								<ion:article>
									<a href="<ion:url />" target="_blank">
										<img class="pr10" src="<ion:medias:media:src type='picture' limit='1' />" alt="<ion:article:title />" />
									</a>
								</ion:article>
							</ion:articles>
						</div>
					</ion:page>
				</div>
				<div class="col-md-8">
					<div class="menu-rodape">
						<ion:pages parent="menu-rodape" display_hidden="true">
							<ion:page>
								<div class="box-menurodape">
									<p class="fmuli mb10"><a class="fpadrao fbold text-notdecoration" href="<ion:url />"><ion:title /></a></p>
									<ion:articles>
										<ion:article>
											<p class="fmuli" style="margin-bottom:7px;"><a class="fpadrao fbold text-notdecoration" href="<ion:url />"><ion:title /></a></p>
										</ion:article>
									</ion:articles>
								</div>
							</ion:page>
						</ion:pages>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-md-12">
					<div class="copy text-center">
						<p>Copyright© 2018 Böttcher do Brasil. Todos os direitos reservados.</p>
					</div>

					<div class="assinatura text-center">
						<a title="agencia de marketing digital" target="_blank" href="https://www.c3dweb.com.br/o-que-fazemos/marketing-digital">
							<img src="<ion:theme_url />assets/img/agencia-de-marketing-digital.png" alt="Logo da agência de marketing digital que desenvolveu o site da Bottcher do Brasil">
						</a>
					</div>
				</div>
			</div>
			
		</div>
	</footer>

	<script type="text/javascript" async src="https://scripts.lahar.com.br/track-c3dweb5Xx1LCEVL3iSwEgTBDfaHpmjARE7eRqutqZB.js"></script>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>

	<!--Bootstrap-->
	<script src="<ion:theme_url />assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<script src="<ion:theme_url />assets/js/app.js"></script>

	<!-- Form -->
	<link href="<ion:theme_url />assets/plugins/form/form.css" rel="stylesheet" media="screen">
	<script src="<ion:theme_url />assets/plugins/form/form.js"></script>

	<!-- Mapa -->
	<script type="text/javascript" src="<ion:theme_url />assets/plugins/mapa/jquery.cssmap.js"></script>
	<script src="<ion:theme_url />assets/plugins/mapa/mapa.js"></script>
	<link rel="stylesheet" media="screen,projection" href="<ion:theme_url />assets/plugins/mapa/cssmap-brazil/cssmap-brazil.css" />
	<script src="<ion:theme_url />assets/js/canais.js"></script>

    <!-- fancybox -->
    <link href="<ion:theme_url />assets/plugins/fancybox/jquery.fancybox.css" rel="stylesheet" media="screen">
    <script src="<ion:theme_url />assets/plugins/fancybox/jquery.fancybox.js"></script>
    <script src="<ion:theme_url />assets/plugins/fancybox/config-fancybox.js"></script>

	<!--Menu Fixo-->
	<script src="<ion:theme_url />assets/js/menu-fixo.js"></script>

	<!--SlickNav-->
	<link href="<ion:theme_url />assets/plugins/slicknav/style.css" rel="stylesheet" media="screen">
	<link rel="stylesheet" href="<ion:theme_url />assets/plugins/slicknav/slicknav.css">
	<script src="<ion:theme_url />assets/plugins/slicknav/modernizr.min.js"></script>
	<script src="<ion:theme_url />assets/plugins/slicknav/jquery.slicknav.js"></script>

	<!-- rotacao logos -->
    <link href="<ion:theme_url />assets/plugins/owl-carousel/owl.carousel.css" rel="stylesheet" media="screen">
    <script src="<ion:theme_url />assets/plugins/owl-carousel/owl.carousel.min.js"></script>

	<script>
        window.Modernizr || document.write('<script src="<ion:theme_url />assets/plugins/megamenu/js/vendor/modernizr-2.8.3.min.js"><\/script>')
    </script>
	<script src="<ion:theme_url />assets/plugins/megamenu/js/megamenu.js"></script>
    <!-- aviso de cookies -->

    <link href="<ion:theme_url />assets/css/cookie_notice_2.css" rel="stylesheet" type="text/css" />
    <link href="<ion:theme_url />assets/css/slickmodal.min.css" rel="stylesheet" type="text/css" />
    <script src="<ion:theme_url />assets/js/jquery.slickmodal.min.js"></script>

    <!-- START COPYING -->
    <div class="cookieNotice-2" data-sm-init="true">
        <div class="title">Aviso</div>
        <p>Utilizamos cookies para melhorar a experiência dos usuários e os nossos anúncios. Ao navegar pelo site, você autoriza e concorda com a nossa <a href="<ion:base_url />politica-privacidade-br">política de privacidade</a></p>
    </div>


    <script>
        $('.cookieNotice-2').SlickModals({
            popup_type: 'instant',
            restrict_cookieSet: true,
            restrict_cookieName: 'sm-cookieNotice-2',
            restrict_cookieDays: '60',
            restrict_cookieSetClass: 'sm-cookieNotice-2-setCookie',
            popup_animation: 'slideBottom',
            popup_position: 'bottomLeft',
            popup_closeButtonStyle: 'text label',
            popup_closeButtonText: 'Concordo',
            popup_closeButtonPlace: 'inside',
            popup_css: {
                'width': '100%',
                'padding': '24px',
                'margin': '0',
                'background': 'rgba(255,255,255,0.8)',
                'color':'#000'
            },
            overlay_isVisible: false,
            page_animate: false,
            mobile_breakpoint: '480px',
            mobile_position: 'bottomLeft',
            mobile_css: {
                'width': '100%',
                'padding': '20px',
                'margin': '0',
                'background': 'rgba(255,255,255,0.8)'
            }
        });
    </script>
    <!-- END COPYING -->
	<script>
		$('#carouselExampleIndicators').carousel({
			interval: 5000
		})
	</script>

	<script>
		$('#empresaimgs').carousel({
			interval: 5000
		})
	</script>

	<script>
		$('#galeriainterna').carousel({
			interval: 5000
		})
	</script>

	<script type="text/javascript">
		$(document).ready(function(){
			$('#menu').slicknav();
		});
	</script>

	<style>
		#owl-demo .item{

			text-align: center;
		}
		#owl-demo .item img{
			max-width: 100%;
			height: auto;
		}
	</style>

<script type="text/javascript">
_linkedin_partner_id = "1008457";
window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
window._linkedin_data_partner_ids.push(_linkedin_partner_id);
</script><script type="text/javascript">
(function(){var s = document.getElementsByTagName("script")[0];
var b = document.createElement("script");
b.type = "text/javascript";b.async = true;
b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
s.parentNode.insertBefore(b, s);})();
</script>
<noscript>
<img height="1" width="1" style="display:none;" alt="" src="https://dc.ads.linkedin.com/collect/?pid=1008457&fmt=gif" />
</noscript>

</body>
</html>
