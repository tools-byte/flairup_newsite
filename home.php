<?php
/**
* Template Name: Home_page
*
* @package WordPress
* @subpackage Twenty_Fourteen
* @since Twenty Fourteen 1.0
*/
get_header();

?>
<?php if ( is_front_page() ) : ?>
<link rel="stylesheet" href="<?php echo get_site_url(); ?>/assets/css/new-style.css">

    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet" />
    <style>
        a.cta_button {
            -moz-box-sizing: content-box !important;
            -webkit-box-sizing: content-box !important;
            box-sizing: content-box !important;
            vertical-align: middle
        }

        .hs-breadcrumb-menu {
            list-style-type: none;
            margin: 0px 0px 0px 0px;
            padding: 0px 0px 0px 0px
        }

        .hs-breadcrumb-menu-item {
            float: left;
            padding: 10px 0px 10px 10px
        }

        .hs-breadcrumb-menu-divider:before {
            content: '›';
            padding-left: 10px
        }

        .hs-featured-image-link {
            border: 0
        }

        .hs-featured-image {
            float: right;
            margin: 0 0 20px 20px;
            max-width: 50%
        }

        @media (max-width: 568px) {
            .hs-featured-image {
                float: none;
                margin: 0;
                width: 100%;
                max-width: 100%
            }
        }

        .hs-screen-reader-text {
            clip: rect(1px, 1px, 1px, 1px);
            height: 1px;
            overflow: hidden;
            position: absolute !important;
            width: 1px
        }
    </style>


    <link rel="stylesheet" href="<?php echo get_site_url(); ?>/assets/css/template_main.min.css">
    <style>
        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 400;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 800;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 300;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 700;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 200;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 600;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
        }

        @font-face {
            font-family: "druk-cyr";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/druk-cyr/druk-cyr-bold.woff2") format("woff2");
            font-display: swap;
        }

        @font-face {
            font-family: "druk-cyr";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/druk-cyr/druk-cyr-bold.woff2") format("woff2");
            font-display: swap;
            font-weight: 700;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 100;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 500;
        }

        @font-face {
            font-family: "funnel-display";
            src: url("<?php echo get_site_url(); ?>/assets/fonts/Funnel-display/FunnelDisplay-VariableFont_wght.ttf") format("truetype-variations");
            font-display: swap;
            font-weight: 900;
        }
    </style>

    <!-- Editor Styles -->
    <style id="hs_editor_style" type="text/css">
        /* HubSpot Styles (default) */
        .main_dnd-row-1-hidden {
            display: block !important;
        }

        .main_dnd-row-6-padding {
            padding-top: 80px !important;
        }

        .widget_1741551298453-hidden {
            display: block !important;
        }

        .cell_17415515188772-hidden {
            display: block !important;
        }
		section#get-started {
    position: relative !important;
}
    </style>
	


<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/Draggable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/DrawSVGPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/EaselPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/Flip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/GSDevTools.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/InertiaPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/MotionPathHelper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/MotionPathPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/MorphSVGPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/Observer.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/Physics2DPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/PhysicsPropsPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/PixiPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrambleTextPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
<!-- ScrollSmoother requires ScrollTrigger -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollSmoother.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollToPlugin.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/SplitText.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/TextPlugin.min.js"></script>

<!-- RoughEase, ExpoScaleEase and SlowMo are all included in the EasePack file -->    
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/EasePack.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/CustomEase.min.js"></script>
<!-- CustomBounce requires CustomEase -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/CustomBounce.min.js"></script>
<!-- CustomWiggle requires CustomEase -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/CustomWiggle.min.js"></script>
	
	
	
	
    <script src="<?php echo get_site_url(); ?>/assets/js/template_main.min.js"></script>

<?php endif; ?>
    <div class="hs-content-id-187082315074 hs-site-page page ">
        <main>
            <div class="container-fluid">
                <div class="row-fluid-wrapper">
                    <div class="row-fluid">
                        <div class="span12 widget-span widget-type-cell " style="" data-widget-type="cell" data-x="0"
                            data-w="12">

                            <div class="row-fluid-wrapper row-depth-1 row-number-1 dnd-section">
                                <div class="row-fluid ">
                                    <div class="span12 widget-span widget-type-cell dnd-column" style=""
                                        data-widget-type="cell" data-x="0" data-w="12">

                                        <div class="row-fluid-wrapper row-depth-1 row-number-2 dnd-row">
                                            <div class="row-fluid ">
                                                <div class="span12 widget-span widget-type-custom_widget widget_1741551298453-hidden dnd-module"
                                                    style="" data-widget-type="custom_widget" data-x="0" data-w="12">
                                                    <div id="hs_cos_wrapper_widget_1741551298453"
                                                        class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module"
                                                        style="" data-hs-cos-general-type="widget"
                                                        data-hs-cos-type="module">
                                                    </div>

                                                </div><!--end widget-span -->
                                            </div><!--end row-->
                                        </div><!--end row-wrapper -->

                                    </div><!--end widget-span -->
                                </div><!--end row-->
                            </div><!--end row-wrapper -->

                            <div class="row-fluid-wrapper row-depth-1 row-number-3 dnd-section main_dnd-row-1-hidden">
                                <div class="row-fluid ">
                                    <div class="span12 widget-span widget-type-cell dnd-column cell_17415515188772-hidden"
                                        style="" data-widget-type="cell" data-x="0" data-w="12">

                                        <div class="row-fluid-wrapper row-depth-1 row-number-4 dnd-row">
                                            <div class="row-fluid ">
                                                <div class="span12 widget-span widget-type-custom_widget dnd-module"
                                                    style="" data-widget-type="custom_widget" data-x="0" data-w="12">
                                                    <div id="hs_cos_wrapper_widget_1741551518651"
                                                        class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module"
                                                        style="" data-hs-cos-general-type="widget"
                                                        data-hs-cos-type="module">
                                                        <flairup-hero-video
                                                            logo1="<?php echo get_site_url(); ?>/assets/images/partner-logos/googlePartner1.webp"
                                                            logo2="<?php echo get_site_url(); ?>/assets/images/partner-logos/hubspot1.webp"
                                                            logo3="<?php echo get_site_url(); ?>/assets/images/partner-logos/semrush1.webp"
                                                            logo4="<?php echo get_site_url(); ?>/assets/images/partner-logos/shopify1.webp"
                                                            logo5="<?php echo get_site_url(); ?>/assets/images/partner-logos/wordpress1.webp"
                                                            getstartedtext="Let’s FlairUp"
                                                            headline="Your Sales on Flair"
                                                            description="Partners and Collaborators with Industry leading Platforms"
                                                            box1="Get more leads, faster" box1number="+300%"
                                                            box1text="More Impressions on Search"
                                                            box2="Tailored solutions for your brand" box2number="50%"
                                                            box2text="More Clicks on Website"
                                                            box3="Turn ad spend into ROI" box3number="85%"
                                                            box3text="New Patients in all calls received"
                                                            box4="Drive More Sales with Strategies" box4number="+198"
                                                            box4text="Ad Leads In less than ₹10K" title1="Accelerate"
                                                            title2="Your" title3="Growth" getstartedurl="#service"
                                                            heroimg="<?php echo get_site_url(); ?>/assets/images/hero-girl-1.webp"
                                                            ctatext="A Full-Service Digital Marketing Agency Delivering Data-Driven Success and Organic Business Growth.">
                                                        </flairup-hero-video>
                                                    </div>

                                                </div><!--end widget-span -->
                                            </div><!--end row-->
                                        </div><!--end row-wrapper -->

                                        <div
                                            class="mbl-spacing pt-40 mb-20 lg:pt-48 lg:mb-24 3xl:pt-40 row-fluid-wrapper row-depth-1 row-number-5 dnd-row">
                                            <div class="row-fluid ">
                                                <div
                                                    class="flx-dir-mobile flex justify-center items-center flex-row mt-12 mb-12 gap-5">
                                                    <img src="<?php echo get_site_url(); ?>/assets/images/trusted.svg" alt="">

                                                    <h2
                                                        class="font-druk-cyr uppercase font-bold heading-style text-center">
                                                        We Build Brands That Deliver Measurable Impact</h2>
                                                </div>
                                                <div class="slider">
                                                    <div class="slide-track">
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/agarwaal dental.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/amaraa farms.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/assure tooth.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/baaliyan.webp" alt=""></div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/cosmodont.webp" alt=""></div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/dentistree dental.webp"
                                                                alt=""></div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/healthy 32.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/kaashi vastra.webp" alt="">
                                                        </div>
                                                        <!-- same 8 slides doubled (duplicate) -->
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/agarwaal dental.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/amaraa farms.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/assure tooth.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/baaliyan.webp" alt=""></div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/cosmodont.webp" alt=""></div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/dentistree dental.webp"
                                                                alt=""></div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/healthy 32.webp" alt="">
                                                        </div>
                                                        <div class="slide"><img
                                                                src="<?php echo get_site_url(); ?>/assets/images/logos/kaashi vastra.webp" alt="">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!--  Carousel 2 -->
                                                <h1 class="mt-12 mb-4 font-semibold text-xl">
                                                    <div class="slider">
                                                        <div class="slide-track2">
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/manomay dental care.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/my legal route.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/natures dental.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/opch.webp" alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/sahaj hospital.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/the 32 dental solutions.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/the hot tooth.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/NOVA.webp" alt=""></div>



                                                            <!-- same 7 slides doubled (duplicate)-->
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/manomay dental care.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/my legal route.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/natures dental.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/opch.webp" alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/sahaj hospital.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/the 32 dental solutions.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/the hot tooth.webp"
                                                                    alt=""></div>
                                                            <div class="slide"><img
                                                                    src="<?php echo get_site_url(); ?>/assets/images/logos/NOVA.webp" alt=""></div>

                                                        </div>
                                                    </div>

                                            </div>
                                        </div>

                                        <!-- Our Services -->
                                        <div class="row-fluid-wrapper row-depth-1 row-number-5 dnd-row">
                                            <div class="row-fluid ">
                                                <div class="span12 widget-span widget-type-custom_widget dnd-module"
                                                    style="" data-widget-type="custom_widget" data-x="0" data-w="12">
                                                    <div id="hs_cos_wrapper_widget_1741556676312"
                                                        class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module"
                                                        style="" data-hs-cos-general-type="widget"
                                                        data-hs-cos-type="module"><services-section id="service">
                                                            <span class="font-exprt" slot="headline">We are experts in
                                                                Lead Generation for
                                                                Small Businesses</span>

                                                            <service-block class="basis-full" item="01" link="#"
                                                                buttontext="Explore" color="blue"
                                                                image="<?php echo get_site_url(); ?>/assets/images/WD.svg">
                                                                <span slot="before">WEB</span>
                                                                <span slot="after">DEVELOPMENT</span>
                                                                <span slot="description">Great for businesses needing
                                                                    optimal guidance.</span>
                                                            </service-block>

                                                            <service-block class="basis-full" item="02" link="#"
                                                                buttontext="Explore" color="orange"
                                                                image="<?php echo get_site_url(); ?>/assets/images/seo-rocket.webp">
                                                                <span slot="before">SEO</span>
                                                                <span slot="after">EXPERT</span>
                                                                <span slot="description">Ideal for companies that
                                                                    require continuous project
                                                                    support.</span>
                                                            </service-block>

                                                            <service-block class="basis-full" item="03"
                                                                link="https://flairup.com/crm-leader"
                                                                buttontext="Explore" color="green"
                                                                image="<?php echo get_site_url(); ?>/assets/images/ppc.webp">
                                                                <span slot="before">PPC</span>
                                                                <span slot="after">EXPERT</span>
                                                                <span slot="description">Ideal for companies requiring
                                                                    ownership of HubSpot CRM.</span>
                                                            </service-block>

                                                            <service-block class="basis-full" item="04"
                                                                link="https://flairup.com/bespoke-marketing-services"
                                                                buttontext="Explore" color="dark-orange"
                                                                image="<?php echo get_site_url(); ?>/assets/images/SMM.webp">
                                                                <span slot="before">Social </span>
                                                                <span slot="after">Media</span>
                                                                <span slot="description">Consulting and managed paid
                                                                    advertising services.</span>
                                                            </service-block>
                                                            <service-block class="basis-full" item="05"
                                                                link="https://flairup.com/bespoke-marketing-services"
                                                                buttontext="Explore" color="media"
                                                                image="<?php echo get_site_url(); ?>/assets/images/SMM.webp">
                                                                <span slot="before">Media </span>
                                                                <span slot="after">Production</span>
                                                                <span slot="description">Create captivating visuals that
                                                                    tell your brand story.</span>
                                                            </service-block>

                                                            <service-block class="basis-full" item="06"
                                                                link="https://flairup.com/bespoke-marketing-services"
                                                                buttontext="Explore" color="email"
                                                                image="<?php echo get_site_url(); ?>/assets/images/SMM.webp">
                                                                <span slot="before">Email </span>
                                                                <span slot="after">Marketing</span>
                                                                <span slot="description">Turn subscribers into loyal
                                                                    customers with powerful emails.</span>
                                                            </service-block>



                                                        </services-section></div>

                                                </div><!--end widget-span -->
                                            </div><!--end row-->
                                        </div><!--end row-wrapper -->

                                        <div class="row-fluid-wrapper row-depth-1 row-number-6 dnd-row">
                                            <div class="row-fluid ">
                                                <div class="span12 widget-span widget-type-custom_widget dnd-module"
                                                    style="" data-widget-type="custom_widget" data-x="0" data-w="12">
                                                    <div id="hs_cos_wrapper_widget_1741551635359"
                                                        class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module widget-type-rich_text"
                                                        style="" data-hs-cos-general-type="widget"
                                                        data-hs-cos-type="module"><span
                                                            id="hs_cos_wrapper_widget_1741551635359_"
                                                            class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text"
                                                            style="" data-hs-cos-general-type="widget"
                                                            data-hs-cos-type="rich_text">
                                                            <div style="display: none;">
                                                                <p><span
                                                                        style="font-family: druk-cyr, arial, sans-serif; font-weight: bold;">Druk
                                                                        Cyr -
                                                                        700</span></p>
                                                                <p><span style="font-family: Funnel-display, arial, f
                                                                        sans-serif;">ABC
                                                                        Favorit - All</span>
                                                                </p>
                                                            </div>
                                                        </span></div>

                                                </div><!--end widget-span -->
                                            </div><!--end row-->
                                        </div><!--end row-wrapper -->

                                    </div><!--end widget-span -->
                                </div><!--end row-->
                            </div><!--end row-wrapper -->

                            <div class="row-fluid-wrapper row-depth-1 row-number-7 dnd-section">
                                <div class="row-fluid ">
                                    <div class="span12 widget-span widget-type-cell dnd-column" style=""
                                        data-widget-type="cell" data-x="0" data-w="12">

                                        <!-- two box design homepage -->
                                        <section
                                            class="my-20 lg:my-24 3xl:my-40 px-4 md:px-8 3xl:px-12 flex flex-col gap-4 lg:gap-6 sm:flex-row w-screen justify-stretch">
                                            <div class="row-fluid">
                                                <div class="flex-1 bg-neon">
                                                    <a href="#">
                                                        <div class="flx-spces-algn flex"
                                                            style="justify-content: space-between; align-items: baseline;">
                                                            <h2 slot="title" class="main-heading"
                                                                style="color:#001d96;">A Fully managed Creative agency
                                                                building digital experiences</h2>
                                                            <img class="position-mve"
                                                                src="<?php echo get_site_url(); ?>/assets/images/pacman-circle.svg">
                                                        </div>

                                                        <p class="text-contnt">
                                                            At FlairUP, we transform companies by harnessing the power
                                                            of design, innovation and cutting-edge digital solutions
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="row-fluid">
                                                <div class="flex-1 bg-blue-box">
                                                    <a href="#">
                                                        <div class="flx-spces-algn flex"
                                                            style="justify-content: space-between; align-items: baseline;">
                                                            <h2 slot="title" class="main-heading"
                                                                style="color:#ecff64;">Every site we create is a
                                                                reflection of your brand’s identity</h2>
                                                            <img class="position-mve"
                                                                src="<?php echo get_site_url(); ?>/assets/images/pac-neon-circle.svg">
                                                        </div>

                                                        <p class="text-contnt" style="color:#fff">
                                                            Your website won’t just look great—it will work flawlessly
                                                            across all devices, ensuring an exceptional experience for
                                                            every visitor
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                        </section>

                                        <div class="row-fluid-wrapper row-depth-1 row-number-9 dnd-row">
                                            <div class="row-fluid ">
                                                <div class="span12 widget-span widget-type-custom_widget dnd-module"
                                                    style="" data-widget-type="custom_widget" data-x="0" data-w="12">
                                                    <div id="hs_cos_wrapper_widget_1741556987367"
                                                        class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module"
                                                        style="" data-hs-cos-general-type="widget"
                                                        data-hs-cos-type="module"><testimonials-section>

                                                            <testimonial-block item="01" color="bg-blue">

                                                                <img slot="logo" src="<?php echo get_site_url(); ?>/assets/images/32-solutions.webp"
                                                                    alt="logo">

                                                                <p slot="content">““If you are looking to migrate your
                                                                    current CRM or start out in
                                                                    HubSpot, bringing on Cory and his team is a no
                                                                    brainer. Thank you Zipcio!””</p>
                                                                <span slot="author">Dr. Arohan Singh</span>
                                                                <span slot="designation">The 32 Solutions Dental
                                                                    Studio</span>
                                                            </testimonial-block>

                                                            <testimonial-block class="cls-neon" item="02"
                                                                color="bg-neon">

                                                                <img slot="logo"
                                                                    src="<?php echo get_site_url(); ?>/assets/images/mlr-Black-Logo.webp"
                                                                    alt="logo">

                                                                <p slot="content">““Zipcio has gone above and beyond....
                                                                    Zipcio doesn’t just execute;
                                                                    they innovate. We only work with A-players, and
                                                                    Zipcio is undoubtedly one of them.””
                                                                </p>
                                                                <span slot="author">Mr. Soheb Alam</span>
                                                                <span slot="designation">My Legal Route </span>
                                                            </testimonial-block>

                                                            <testimonial-block item="03" color="bg-new-purple">

                                                                <img slot="logo" src="<?php echo get_site_url(); ?>/assets/images/hot-tooth.webp"
                                                                    alt="logo">

                                                                <p slot="content">““We couldn't be more impressed with
                                                                    ZIPCIO and their expertise in
                                                                    getting our company up and running on HubSpot! ....
                                                                    ZIPCIO truly understands
                                                                    operations””</p>
                                                                <span slot="author">Dr. Ashutosh Singh</span>
                                                                <span slot="designation">The Hot Tooth</span>
                                                            </testimonial-block>

                                                        </testimonials-section></div>

                                                </div><!--end widget-span -->
                                            </div><!--end row-->
                                        </div><!--end row-wrapper -->

                                    </div><!--end widget-span -->
                                </div><!--end row-->
                            </div><!--end row-wrapper -->
                            <!-- About us section -->
                            <div class="px-4 md:px-8 3xl:px-12 row-fluid rebrand-background" style="background-image: url(<?php echo get_site_url(); ?>/assets/images/header-background.webp);background-size: cover;
            background-repeat: no-repeat;">
                                <div class="about-section md:flex flex-wrap items-center justify-between">
                                    <h2
                                        class="abt-hdng font-druk-cyr uppercase font-bold text-[76px] md:text-[122px] 3xl:text-[230px] leading-none">
                                        About Us</h2>

                                    <a href="#" class="button-pac">Read More
                                        <img class="hideicnhvr" src="<?php echo get_site_url(); ?>/assets/images/button-pac.svg" alt="">
                                        <!-- <img class="showicn-hvr" src="<?php echo get_site_url(); ?>/assets/images/pacman-circle.svg" alt=""> -->

                                    </a>
                                </div>
                                <div class="abt-content">
                                    <p>FlairUP is a next-generation digital marketing solutions provider built for
                                        today’s dynamic business landscape. With
                                        over 10 years of experience serving clients across the USA, UK, Saudi Arabia,
                                        Dubai, and India, FlairUP embraces the
                                        essence of the digital age.
                                    </p>
                                </div>
                                <div class="img-founder">
                                    <img src="<?php echo get_site_url(); ?>/assets/images/founders.webp" alt="">
                                </div>

                            </div>
                        </div><!--end widget-span -->
                    </div>
                </div>
            </div>
        </main>


    </div>

<?php if ( is_front_page() ) : ?>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
 <script defer src="<?php echo get_site_url(); ?>/assets/js/index.js"></script>
 <script>
    window.addEventListener('load', function() {
  // Use setTimeout to ensure the scroll happens after any potential browser-default scroll restoration.
  setTimeout(() => {
    window.scrollTo(0, 0);
  }, 0);
});
 </script>

<?php endif; ?>

    <?php get_footer(); ?>