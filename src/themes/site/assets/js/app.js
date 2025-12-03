

    function isotopeGallery() {

        var $container = $('.gallery-full');
        $container.isotope({
            itemSelector : '.gallery-item',
            //layoutMode : 'fitRows'
            masonry: {
                //columnWidth: 100,
                isFitWidth: true
            }
        });

        // filter items when filter link is clicked
        $('#filters li').click(function(){
            var $allFilters = $('#filters li');
            $allFilters.removeClass('tags__link--active');
            $(this).addClass('tags__link--active');

            var selector = $(this).attr('data-filter');
            $container.isotope({ filter: selector });
            setProjects();
            return false;

        });

        function splitColumns() {
            var winWidth = $(window).width(),
                columnNumb = 1;

            if (winWidth > 2100) {
                columnNumb = 5;
            } else if (winWidth > 1200) {
                columnNumb = 3;
            } else if (winWidth > 900) {
                columnNumb = 2;
            } else if (winWidth > 600) {
                columnNumb = 2;
            } else if (winWidth > 300) {
                columnNumb = 1;
            }

            //console.log(winWidth+' = '+columnNumb);

            return columnNumb;
        }

        function setColumns() {
            var winWidth = $('.gallery-full').width(),//$(window).width(),
                columnNumb = splitColumns(),
                postWidth = Math.floor(winWidth / columnNumb);


            $container.find('.gallery-item').each(function () {
                $(this).css( {
                    width : postWidth + 'px'
                    //height : postWidth + 'px'
                });
            });

            $container.find('.mask-inner').each(function () {
                $(this).css( {
                    width : postWidth + 'px'
                    //height : postWidth + 'px'
                });
            });
        }

        function setProjects() {
            setColumns();
            $container.isotope('reLayout');
        }

        $container.imagesLoaded(function () {
            setProjects();
        });


        $(window).bind('resize', function () {
            setProjects();
        });
    }

    $(document).ready(function(){
		
		$("#owl-demo").owlCarousel({
			autoPlay: 5000, //Set AutoPlay to 3 seconds
			items : 4
		});

        $("ul#main-nav li a").mouseover(function(){
            var index = $("#main-nav li a").index(this);
            $("ul#main-nav li").eq(index).children("ul").slideDown();

            if($(this).siblings('ul').size() > 0){
                return false;
            }
        });

        $("#main-nav li").mouseleave(function(){
            var index = $("#main-nav li").index(this);
            $("#main-nav li").eq(index).children("ul").slideUp();
        });
    });
