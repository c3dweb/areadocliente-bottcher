<!DOCTYPE html>
<html>
<head>
    <title><ion:meta_title /></title>
    <meta charset="utf-8">
	<link rel="alternate" href="<ion:base_url />" hreflang="pt-br" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<ion:base_url />favicon.ico" rel="icon" type="image/gif" />

    <meta name="description" content="<ion:meta_description />">
    <meta name="keywords" content="<ion:meta_keywords />">

	<link href="<ion:theme_url />assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="<ion:theme_url />assets/css/app.css" rel="stylesheet" media="screen">
    <link href="<ion:theme_url />assets/css/reset.css" rel="stylesheet" media="screen">
    <link href="<ion:theme_url />assets/css/responsivo.css" rel="stylesheet" media="screen">

    <link href="https://fonts.googleapis.com/css?family=Muli:400,800,900|Open+Sans:300,400,600,700" rel="stylesheet">

    <script src="<ion:theme_url />assets/js/jquery.min.js"></script>
    <link href="<ion:theme_url />assets/plugins/fontawesome/css/fontawesome-all.min.css" rel="stylesheet" media="screen">

	<link rel="stylesheet" href="<ion:theme_url />assets/plugins/font-awesome/css/font-awesome.min.css">

	<!-- megamenu -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/3.0.3/normalize.min.css">
    <link rel="stylesheet" href="<ion:theme_url />assets/plugins/megamenu/css/style.css">
    <link rel="stylesheet" href="<ion:theme_url />assets/plugins/megamenu/css/ionicons.min.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js"></script>

    <script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "Organization",
            "url": "https://www.bottcher.com.br",
            "logo": "https://www.bottcher.com.br/themes/site/assets/img/logo.png",
            "contactPoint": [{
                "@type": "ContactPoint",
                "telephone": "+55-11-2923-1919",
                "contactType": "customer service"
            }],
            "sameAs": [
                "https://www.facebook.com/B%C3%B6ttcher-do-Brasil-1917224334986598/",
                "https://www.linkedin.com/company/b%C3%B6ttcher-do-brasil/"                
            ]
        }

    </script>

	<!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5HBPGTC');</script>
<!-- End Google Tag Manager -->


	<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window,document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
 fbq('init', '801082056949489'); 
fbq('track', 'PageView');
</script>
<noscript>
 <img height="1" width="1" 
src="https://www.facebook.com/tr?id=801082056949489&ev=PageView
&noscript=1"/>
</noscript>
<!-- End Facebook Pixel Code -->

<script src='https://www.google.com/recaptcha/api.js'></script>

    <ion:google_analytics />

</head>

<body>
	<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 820411043;
var google_custom_params = window.google_tag_params;
var google_remarketing_only = true;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>

 <!-- Google Tag Manager (noscript) -->
 <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5HBPGTC"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/820411043/?guid=ON&amp;script=0"/>
</div>
</noscript>
	<header>
        <div class="back-azul pt10 pb10 nav-subtopo">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="icones-topo">
                            <div class="box-subtopo subnav1">
                                <img src="<ion:theme_url />assets/img/ico-tel.png" alt="telefone bottcher">
                                <a class="claro fwhite text-notdecoration" href="tel:+551135115344">(11) 2923-1919</a>
                            </div>
                            <div class="box-subtopo subnav1">
                                <img src="<ion:theme_url />assets/img/ico-email.png" alt="email bottcher">
                                <a class="claro fwhite text-notdecoration" href="mailto:faleconosco@boettcher-systems.com">faleconosco@boettcher-systems.com</a>
                            </div>
                            <div class="box-subtopo">
                                <img src="<ion:theme_url />assets/img/ico-restrita.png" alt="area restrita bottcher">
                                <a class="f16 claro fsemibold text-uppercase fverde text-notdecoration" href="/login">Area do cliente</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

		<script type="text/javascript">
			$(document).ready(function(){
				setTimeout(function(){
					var search = $(document).find('.search-content').html();
					$(document).find('ul.menuul').append('<li class="search">'+search+'</li>');
				}, 800);

				$(document).on('click', '.action-search', function(){
					var html_button = $(this).html();

					if($(this).find('i').hasClass('fa-search')){
						$(this).find('i').addClass('fa-close');
						$(this).find('i').removeClass('fa-search');
					}else{
						$(this).find('i').removeClass('fa-close');
						$(this).find('i').addClass('fa-search');
					}

					$(this).parent().find('.search-input').slideToggle();
					setTimeout(function(){
						$('input[name="filtro"]').focus();
					}, 300);
				});

				$( ".menu > ul > li > ul:not(:has(ul))" ).removeClass( "normal-sub" ).addClass( "produtos-lista" );

				$( "li:contains(Produtos) ul" ).prepend( "<li class='tit-prodmenu'>Produtos</li>" );
			});
		</script>

        <div class="topo-nav">
            <div class="content-nav">
                <div class="container pt20 pb20">
                    <div class="row">
                        <div class="col-md-3 col-sm-3">
                            <div class="logo">
                                <a href="<ion:base_url />"><img src="<ion:theme_url />assets/img/logo.png" alt="<ion:site_title />" /></a>
                            </div>
                        </div>
                        <div class="col-md-9 col-sm-9 posinherit">
                            <div class="search-content" style="display: none;">
                                <a href="javascript:;" class="action-search"><i class="fa fa-search"></i></a>
                                <div class="search-input" style="display: none;">
                                    <form class="" action="/buscar" method="post">
                                        <input type="text" name="filtro" value="" autocomplete="off" placeholder="O que você está buscando?">
                                        <input type="hidden" name="lang" value="br">
                                    </form>
                                </div>
                            </div>

                            <div class="menu-container">
                                <div class="menu">
									<ion:tree_navigation active_class="active" id="menudesk" tag="ul" class="posinherit menuul nav menutopo-desktop" />
								</div>
                            </div>

                            <ion:tree_navigation active_class="active" id="menu" tag="ul" class="nav menutopo-mobile" />

                            <script>
                                $(document).ready(function(){
                                   var menu = $(document).find('ul.posinherit.menuul.nav.menutopo-desktop li a, ul.nav.menutopo-mobile li a');
                                   $.each(menu, function(){
                                       if($(this).attr('href') == 'http://blog.bottcherdobrasil.com.br/'){
                                           $(this).attr('target', '_blank');
                                       }
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
