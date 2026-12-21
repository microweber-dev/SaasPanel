<!DOCTYPE html>
<html prefix="og: http://ogp.me/ns#" lang="en">

<head>
    <title>Preview Template - {{ ucfirst($template['name']) }}</title>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">


    <?php get_favicon_tag(); ?>
    

    <script
        src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8="
        crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="" id="frame-body">

<div class="main">


    <style>

        #frame-body {
            margin: 0;
        }

        a,a:hover,a:focus{
            color: white;
        }
        .preview-navbar .buttons{
            padding:0;
        }
        .mwbtn {
            font-size: 16px;

            line-height: 60px;
            text-align: center;
            padding: 0 30px;
            color: #fff;
            background-color: #3a3a3a;
            border: 1px solid transparent;
            display: inline-block;
            white-space: nowrap;
            font-weight: 600;
            transition: .3s;
            border-radius: 2px;
            cursor: pointer;
            text-transform: uppercase;
            user-select: none;
            position: relative;
            text-decoration: none;
            font-family: "Inter", sans-serif;
        }


        .btn-primary {
            border-radius: 30px;
            font-weight: 500;
            background-color: #2b2b2b;
            color: #ffffff;
            border-color: #2b2b2b;
            height: 45px;
            padding: 0 40px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Inter", sans-serif;
            font-size: 14px;

        }
        @media screen and (max-width: 900px) {
            .btn-primary {
                font-size: 12px;
                padding: 0 20px;
            }
        }

        .btn-primary:hover,  .btn-primary:focus, .btn-primary.active {
            background-color: #000000;
            border-color: #000000;
            color: #ffffff;

        }


        /*.btn-primary {*/
        /*    color:#fff !important;*/
        /*    background-color: #1062fe;*/
        /*    border-color: #1062fe;*/

        /*}*/
        #preview-toolbar{
            padding: 0 20px 0 20px;
            height: 60px;
            box-sizing: border-box;
            display: flex;
            overflow: hidden;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.9) !important;
            margin: 0;
            box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
            z-index: 10;
            position: relative;
        }

        #template-demo-iframe{
            height: calc(100vh - 60px) !important;
            transition: width .5s;
            margin: 0 auto;
            display: block;
        }

        html, body{
            overflow: hidden;
        }

        #preview-toolbar .screens {
            white-space: nowrap;
        }
        #preview-toolbar .screens button.active svg {
            stroke: #1062fe;
        }
        #preview-toolbar .screens button svg{
            vertical-align: bottom;
        }
        #preview-toolbar .screens button.active{
            background-color: #2c2c2c;
        }
        #preview-toolbar .screens button{
            border: none;
            outline: none;
            cursor: pointer;
            vertical-align: middle;
            margin: 0 5px;
            height: 60px;
            padding: 0 10px;
            transition: .3s;
            background-color: transparent;

        }

        .templates-action-middle-buttons {
            background-color: transparent;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px solid #2b2b2b;
        }

        .templates-action-middle-buttons img {
            transition: .4s;

        }

        .templates-action-middle-buttons:hover {
            background-color: black;
        }

        .templates-action-middle-buttons img:hover {
            filter: invert(1);
            transition: .4s;

        }


        .templates-middle-buttons-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }

    </style>
    <div class="preview-navbar" id="preview-toolbar">
        <div class="left logo">
            <a href="/projects/templates" class="templates-action-middle-buttons">
                <img height="100%" width="48px" alt="screenshot" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-modal-close.svg'); ?>"  />
            </a>
        </div>

{{--        <div class="screens">--}}
{{--            <button class="active" onclick="selectDevice2('desktop', this)" type="button">--}}
{{--                <svg width="28" height="22" viewBox="0 0 28 22" xmlns="http://www.w3.org/2000/svg">--}}
{{--                    <g fill="#fff" fill-rule="evenodd">--}}
{{--                        <path d="M11 18h1v4h-1z"></path>--}}
{{--                        <path d="M9 21h10v1H9z"></path>--}}
{{--                        <path d="M16 18h1v4h-1z"></path>--}}
{{--                        <path d="M1 3v13c0 1.11.891 2 1.996 2h22.008A2.004 2.004 0 0 0 27 16V3c0-1.11-.891-2-1.996-2H2.996A2.004 2.004 0 0 0 1 3zM0 3c0-1.657 1.35-3 2.996-3h22.008A2.994 2.994 0 0 1 28 3v13c0 1.657-1.35 3-2.996 3H2.996A2.994 2.994 0 0 1 0 16V3z"></path>--}}
{{--                    </g>--}}
{{--                </svg>--}}
{{--            </button>--}}
{{--            <button onclick="selectDevice2('tablet', this)" type="button">--}}
{{--                <svg width="20" height="28" viewBox="0 0 20 28" xmlns="http://www.w3.org/2000/svg">--}}
{{--                    <g fill="#fff" fill-rule="evenodd">--}}
{{--                        <path d="M1 2.996v22.008C1 26.1 1.897 27 2.994 27h14.012c1.1 0 1.994-.895 1.994-1.996V2.996A2.001 2.001 0 0 0 17.006 1H2.994C1.894 1 1 1.895 1 2.996zm-1 0A2.997 2.997 0 0 1 2.994 0h14.012A3.001 3.001 0 0 1 20 2.996v22.008A2.997 2.997 0 0 1 17.006 28H2.994A3.001 3.001 0 0 1 0 25.004V2.996z"></path>--}}
{{--                        <path d="M9 23h2v2H9z"></path>--}}
{{--                    </g>--}}
{{--                </svg>--}}
{{--            </button>--}}
{{--            <button onclick="selectDevice2('phone', this)" type="button">--}}
{{--                <svg width="12" height="22" viewBox="0 0 12 22" xmlns="http://www.w3.org/2000/svg">--}}
{{--                    <g fill="#fff" fill-rule="evenodd">--}}
{{--                        <path d="M1 3.001V19C1 20.105 1.894 21 2.997 21h6.006A2 2 0 0 0 11 18.999V3A1.999 1.999 0 0 0 9.003 1H2.997A2 2 0 0 0 1 3.001zm-1 0A3 3 0 0 1 2.997 0h6.006A2.999 2.999 0 0 1 12 3.001V19A3 3 0 0 1 9.003 22H2.997A2.999 2.999 0 0 1 0 18.999V3z"></path>--}}
{{--                        <path d="M5 18h2v2H5z"></path>--}}
{{--                    </g>--}}
{{--                </svg>--}}
{{--            </button>--}}
{{--        </div>--}}


{{--        <div class="templates-middle-buttons-wrapper">--}}
{{--            <a class="templates-action-middle-buttons" style="margin-right: 10px;" href="{{$previousLink}}">--}}
{{--                <img height="100%" width="48px" alt="arrow" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-modal-left.svg'); ?>" />--}}

{{--            </a>--}}
{{--            <a class="templates-action-middle-buttons" href="{{$nextLink}}">--}}
{{--                <img style="margin-left: 2px;" height="100%" width="48px" alt="arrow" src="<?php print site_url('userfiles/modules/panel/img/js-templates-popup-modal-right.svg'); ?>" />--}}

{{--            </a>--}}
{{--        </div>--}}

        <div class="right buttons">

           <a href="/projects?templateId={{$template['id']}}" class="btn-primary">
               START WEBSITE
            </a>
        </div>
    </div>


    <div class="tpl-loader-overlay"></div>
    <div class="tpl-loader">
        <div class="tpl-loader__figure"></div>
    </div>

    <style>


        .tpl-loader-overlay{
            position: absolute;
            top: 0%;
            left: 0%;
            width: 100%;
            height: 100%;
            background-color: rgba(255,255,255,.3);
            z-index: 2;
        }
        .tpl-loader,
        .tpl-loader__figure {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
        }

        .tpl-loader {
            overflow: visible;
            padding-top: 50px;
            height: 0;
            width: 50px;
        }

        .tpl-loader__figure {
            height: 0;
            width: 0;
            box-sizing: border-box;
            border: 0 solid #FE665C;
            border-radius: 50%;
            -webkit-animation: tpl-loader-figure 1.15s infinite cubic-bezier(0.215, 0.61, 0.355, 1);
            -moz-animation: tpl-loader-figure 1.15s infinite cubic-bezier(0.215, 0.61, 0.355, 1);
            animation: tpl-loader-figure 1.15s infinite cubic-bezier(0.215, 0.61, 0.355, 1);
        }



        @-webkit-keyframes tpl-loader-figure {
            0% {
                height: 0;
                width: 0;
                background-color: #FE665C;
            }
            29% {
                background-color: #FE665C;
            }
            30% {
                height: 50px;
                width: 50px;
                background-color: transparent;
                border-width: 1em;
                opacity: 1;
            }
            100% {
                height: 50px;
                width: 50px;
                border-width: 0;
                opacity: 0;
                background-color: transparent;
            }
        }
        @-moz-keyframes tpl-loader-figure {
            0% {
                height: 0;
                width: 0;
                background-color: #FE665C;
            }
            29% {
                background-color: #FE665C;
            }
            30% {
                height: 50px;
                width: 50px;
                background-color: transparent;
                border-width: 1em;
                opacity: 1;
            }
            100% {
                height: 50px;
                width: 50px;
                border-width: 0;
                opacity: 0;
                background-color: transparent;
            }
        }
        @keyframes tpl-loader-figure {
            0% {
                height: 0;
                width: 0;
                background-color: #FE665C;
            }
            29% {
                background-color: #FE665C;
            }
            30% {
                height: 50px;
                width: 50px;
                background-color: transparent;
                border-width: 1em;
                opacity: 1;
            }
            100% {
                height: 50px;
                width: 50px;
                border-width: 0;
                opacity: 0;
                background-color: transparent;
            }
        }

    </style>

    <script>
        $(window).on('load', function (){
            $('.tpl-loader, .tpl-loader-overlay').remove()
        })
    </script>

    <iframe id="template-demo-iframe" src="{{$template['demo_url']}}"
            name="preview-frame" frameborder="0"
            noresize="noresize" data-view="fullScreenPreview"
            referrerpolicy="no-referrer"
            height="1500px" width="100%"
            scrolling="yes"
            style="height: 1000px"
            allow="geolocation 'self'; autoplay 'self'">
        Loading....
    </iframe>


    <!-- Plugins -->
    <script src="https://rawgithub.com/soulwire/fit.js/master/fit.js"></script>
    <script>
        var _selectDeviceTime = null;

        function selectDevice(name) {
            clearTimeout(_selectDeviceTime)
            $(".device-holder iframe").css('opacity', 0)
            $(".device-holder")
                .attr('class', 'device-holder device-' + name)
                .find('.device')
                .css('max-height', innerHeight);
            _selectDeviceTime = setTimeout(function(){
                setScale();
                $(".device-holder iframe").css('opacity', 1)
            }, 700)
        }

        function selectDevice2(name, target) {
            var width = '100%';
            if(name === 'tablet') {
                // width = '768px';
                width = '800px';
            } else if(name === 'phone') {
                width = '480px';
            }
            document.querySelector('#template-demo-iframe').style.width = width;
            Array.from(document.querySelectorAll('#preview-toolbar .screens button.active')).forEach(function (node){
                node.classList.remove('active');
            })
            if(target) {
                target.classList.add('active');
            }
        }

        var _setScaleInit = null;

        function setScale() {
            if(!_setScaleInit){
                var foo = document.querySelector('#foo');
                var bar = document.querySelector('#bar');
                _setScaleInit = fit(bar, foo, {
                    hAlign: fit.CENTER,
                    vAlign: fit.CENTER,
                    cover: false,
                    watch: true,
                    apply: true
                });
            } else {
                _setScaleInit.trigger();
            }
        }

        $(document).ready(function () {
            //   setScale();
        })

    </script>

</div>
</body>
</html>
