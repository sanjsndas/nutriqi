<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Calistoga&display=swap" rel="stylesheet">

        <title>Nutriqiaex . You are subscribed to the newsletter!</title>

        <meta property="og:title" content="Nutriqiaex . You are subscribed to the newsletter!" />
        <meta property="og:image" content="logo-black.svg"/>
        
        <meta property="og:description" content="Nutriqiaex . You are subscribed to the newsletter!">
        <meta name="description" content="Nutriqiaex . You are subscribed to the newsletter!">
        <meta name="twitter:title" content="Nutriqiaex . You are subscribed to the newsletter!">
        <meta name="twitter:image" content="logo-black.svg"/>
        


        <script src="widgets/js/jquery-3.7.1.min.js"></script>
        <script src="widgets/js/bootstrap.js"></script>
        <script src="widgets/js/slick.js"></script>

        <link rel="shortcut icon" href="logo-black.svg" type="image/x-icon">
        
        <link rel="stylesheet" href="widgets/style/icons.css">
        <link rel="stylesheet" href="widgets/style/bootstrap.min.css" >
        <link rel="stylesheet" href="widgets/style/slick.css">
        <link rel="stylesheet" href="widgets/style/slick-theme.css">
        

   
        <style>

            body{
                direction: ltr;
                font-family: 'Merriweather', sans-serif !important;
                font-size: 16px;
                margin: 0;
                padding: 0;
            }
            a {
                text-decoration: none;
            }
            i {
              color: gold;
            }

            .floating-windows-banner-headerefg { z-index: 99  !important; }

            .main-block-head {
              width: 100%;
              overflow-x: hidden;
              height: auto;
              padding: 0;
            }

            .cont {
              display: flex;
              justify-content: space-around;
              flex-wrap: wrap;
              height: auto;
              margin: 0 auto;
            }

            .mail, .adres, .tel {
              padding: 1%;
              width: auto;
              height: 100%;
              font-size: 13px;
            }


            .logo-and-menu {
              position: relative;
              display: flex;
              flex-direction: row-reverse;
              justify-content: space-between;
              flex-wrap: wrap;
              height: auto;
              margin: 0 auto;
              padding: 10px 0;
            }

            .logo-and-name {
              height: 100%;
              width: auto;
              padding: 0;
            }

            .logo {
              display: flex;
              justify-content: end;
              padding: 0;
              width: 50%;
              height: 100%;
            }

            .img-logo {
             width: 100%;
             object-fit: contain;
              height: 55px;
            }

            .name {
              width: auto;
              height: 100%;
              margin: auto 0;
              font-size: 20px;
            }

            .menu {
              position: relative;
              height: 100%;
              width: auto;
              margin: auto 5%;
            }

            .main-menu-list {
              text-align: center;
              display: flex;
            }

            .nav-li {
              display: block;
              margin: auto 0;
              padding: 16px;
              list-style: none;
            }

            a {
              color: #000;
              text-decoration: none;
            }

            
            .burger-menu {
              display: none;
              width: 35px;
              height: 22px;
            }

            .line {
              display: block;
              width: 100%;
              height: 6px;
              margin-bottom: 3px;
              background-color: #000;
              border-bottom: 1px solid #333;

            }

            #menu2 {
              display: none;
              position: absolute;
              top: 0;
              left: 0;
              z-index: 100;
              background-color: #f8f8f8;
            }


            .nav-li1 {
              padding: 16px;
              list-style: none;
              border-bottom: 1px solid #333;
            }


            .slider1 {
              position: relative;
              width: 100%;
              height: 100%;
              margin: 0;
            }

            .slide {
              padding-left: 0;
              padding-right: 0;
            }

            .carousel-item {
              background-color: black;
            }

            .darkened-image {
              object-fit: cover;
              height: 80vh;
              opacity: 0.4;
            }

            .cont-in-slider {
              display: flex;
              position: absolute;
              left: 20%;
              height: 100%;
              width: 60%;
              z-index: 10;
            }

            .block1 {
             max-height: 90%;
              width: 100%;
              margin: auto;
              padding: 50px 0;
            }

            h1 {
              color: white;
              text-align: center;
              font-size: 22px;
            }

            h3 {
              color: white;
              text-align: center;
              font-size: 20px;
            }

            .btn1 {
              width: auto;
              margin: 2% auto;
              padding: 2% 3em;
              font-size: 12px;
              text-transform: uppercase;
              letter-spacing: 2.5px;
              font-weight:  700;
              color: #000;
              background-color:#903749;
              border: none;
              border-radius: 45px;
              box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
              transition: all 0.3s ease 0s;
              cursor: pointer;
              outline: none;
            }
            
            .btn1 p {
              margin-bottom: 0rem;
            }

            .btn1:hover {
              background-color: #310B0B;
              box-shadow: 0px 15px 20px;
              color: #fff;
              transform: translateY(-7px);
            }

            .btn1:active {
              transform: translateY(-1px);
            }

            .main-cont {
              width: 100%;
              overflow-x: hidden;
              height: auto;
              padding: 0;
              margin-top: 2%;
            }

            .services, .statistics-section {
              display: flex;
              justify-content: space-around;
              flex-wrap: wrap;
              width: 100%;
              height: auto;
              margin: 50px auto;
            }

            .blok2 {
              position: relative;
              width: 300px;
              height: auto;
              border-radius: 10px;
              margin-top: 37px;
              background-color: #f5f5f5;
              box-shadow: 0 0 1px #cccccc;
              padding: 27px
            }

            .icon {
              position: relative;
              z-index: 5;
            }

            .icon svg {
              width: 35%;
              height: 20%;
              display: block;
              margin: 11px auto;

            }


            .services-title, .services-subtitle {
              position: relative;
              z-index: 5;
              text-align: center;
              padding-bottom: 11px;
              transition: 0.5s;
            }

            h2 {
              font-weight: 800;
            }

            .bg-color {
              position: absolute;
              bottom: 0;
              left: 0;
              width: 100%;
              height: 0%;
              z-index: 2;
              border-radius: 10px;
              background-color: #903749;
              transition: 0.5s;
            }

            .blok2:hover .bg-color {
              height: 100%;
              transition: 0.5s;
            }

            .blok2:hover .services-title {
              color: white;
              transition: 0.5s;
            }

            .blok2:hover .services-subtitle {
              color: white;
              transition: 0.5s;
            }


            



            .main-section {
              display: flex;
              flex-direction: row-reverse;
              flex-wrap: wrap;
              width: 80%;
              height: auto;
              margin: 100px auto;
              border-radius: 10px;
            }

            .img-sect {
              display: grid;
              place-items: center;
              width: auto;
              margin: 0 auto;
              
            }

            .img-sect img {
              width: 100%;
              max-width: 600px;
              display: block;
              margin: 0 auto;
            }


            .info-sect {
              width: 600px;
              margin: 27px auto;
            }

            .titl-sect {
              width: 100%;
              height: auto;
              padding-bottom: 24px;
            }
            
            .titl-sect h3 {
              color: #000;
              font-size: 38px;
              
            }

            .text-sect {
              width: 100%;
              height: auto;
              padding-bottom: 24px;
              color: #666;
            }

            .price {
              width: 100%;
              height: auto;
              text-align: center;
              font-size: 30px;
            }


            
            
            .statistics-section {
              justify-content: space-between;
              margin-bottom: 50px;
            }

            .stats-title {
              width: 100%;
              margin: 0 auto;
              height: auto;
              
            }

            .stats-title h3 {
              color: #000;
              text-align: center;
              font-size: 38px;
              
            }

            .stats-subtitle {
              width: 100%;
              margin: 16px auto;
              height: auto;
              text-align: center;
            }

            .blok3 {
              width: 250px;
              height: auto;
              margin-top:24px;
              padding: 37px 0;
              border-radius: 10px;
              background-color: #f5f5f5;
              box-shadow: 0 0 1px #cccccc;
            }

            .stats-numb {
              text-align: center;
              color: #000;
              font-weight: 800;
              color: #903749;
              font-size: 38px;
            }

            .stats-info {
              text-align: center;
              color: #666;
              padding: 6px;
              font-size: #FF6F91;
            }


            .slider2 {
              height: auto;
              width: 100%;
              margin: 100px auto;
              background-color: #903749;
            }

            .content {
              margin: auto;
              padding: 50px 27px 0 !important;
              width: 100%;
              max-width: 1300px !important;
              box-sizing: border-box;
            }

            .slick-dots {
              display: none !important;
            }

            .slider-block1 {
              display: flex !important;
              width: auto !important;
              padding: 0 128px !important;
            }

            .slider-block1 img {
              height: 60px;
              display: block;
              margin: auto 0 !important;
            }


            .teams-section {
              justify-content: space-between;
              margin: 100px auto;
            }

            .stats-title {
              text-align: center;
              font-weight: 800;
            }

            .blok4 {
              width: 250px;
              height: auto;
              margin-top: 24px;
              padding: 0;
              border-radius: 10px;
              background-color: #f5f5f5;
              box-shadow: 0 0 1px #cccccc;
              overflow: hidden;
              display: flex;
              align-items: center;
              flex-direction: column-reverse;
              gap: 16px;
            }


            .blok4 img {
              height: 270px;
              object-fit: cover;
              width: 100%;
              transition: transform 0.5s;
            }

            .blok4:hover img {
              transform: scale(1.1);
            }

            .blok4 h4 {
              font-weight: 800;
            }

           
            .slider3 {
              width: 100%;
              margin: 100px auto;
              border-radius: 10px;
              background-color: #ffffff;
            }

            .slider3 h2 {
              padding-top: 27px;
              text-align: center;
            }

            .content1 {
              margin: auto;
              padding: 27px;
              width: 100%;
              max-width: 1500px;
              box-sizing: border-box;
            }

            .rating {
              text-align: center;
              padding: 16px 0 11px;
            }
            
            .comm {
              text-align: center;
              color: #000;
              font-style: italic;
              padding: 0 24px;
            }

            .slider-block2 img {
              width: 30%;
              border-radius: 50px;
              display: block;
              margin: 24px auto;
            }

            .name-review {
              text-align: center;
              font-weight: 800;
              font-size: 20px;
            }

            .name-review-2 {
              text-align: center;
              padding: 0 24px;
            }

          .paddingRand {
            word-break: break-all;
            padding: 102px 0px;
          }
            .map {
              margin-top: 37px;
            }

            .form {
              width: 100%;
              margin: 37px 0 150px 0;
            }

            .block-form {
              width: 70%;
              margin: 0 auto;
              padding: 6px 16px;
            }

            .titl-form {
              text-align: center;
              padding: 16px;
            }

            .input-control-panel--section {
              border-radius: 20px; 
              border: 0.5px solid #bbb;
              margin-bottom: 16px !important; 
              padding: 6px 16px; 
            }

            .textarea-control-panel--section {
              min-height: 150px;
              border-radius: 20px; 
              border: 0.5px solid #bbb;
              padding: 6px 16px;
            }

            .form-check {
              display: flex;
              justify-content: center;
              padding: 24px;
            }
            
            .form-check label {
              display: block;
              text-align: center;
              padding: 0 11px;
            }

            #check-inp {
              width: auto;
              margin: 0;
            }

            .block-form input, textarea {
              margin: 0 auto;
              width: 100%;
            }

            .inp-btn {
              display: block;
              width: auto;
              margin: 0 auto;
              padding: 1.3em 3em;
              font-size: 12px;
              text-transform: uppercase;
              letter-spacing: 2.5px;
              font-weight:  700;
              color: #ffffff;
              background-color:#000;
              border: none;
              border-radius: 45px;
              box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
              transition: all 0.3s ease 0s;
              cursor: pointer;
              outline: none;
            }

            .inp-btn:hover {
              background-color: #310B0B;
              color: #fff;
              transform: translateY(-7px);
            }

            .inp-btn:active {
              transform: translateY(-1px);
            }




            
            .foot {
              width: 100%;
              overflow-x: hidden;
              height: auto;
              margin: 0 auto;
              padding: 0 50px 24px;
              color: white;
              background-color: #180707;
            }

            .foot-1 {
              overflow-x: hidden;
              display: flex;
              flex-wrap: wrap;
              justify-content: space-between;
              height: auto;
              margin: 0 auto;
              padding: 0 50px 24px;
              background-color: #180707;
            }
              

            .foot-logo-and-name {
              display: flex;
              justify-content: start;
              padding: 27px 0;
            }

            .foot-logo-and-name .logo {
              width: 20%;
            }

            .foot-logo-and-name .logo img {
              width: 100%;
            }

            .foot-logo {
              display: flex;
              flex-wrap: wrap;
              width: 400px;
              height: auto;
            }
            
            .foot-logo-and-name .name{
              display: block;
              margin: auto 111px;
              height: auto;
            }

            .foot-logo-and-name .name p{
              margin-bottom: 0;
            }

            .foot-menu {
              width:150px;
              height: auto;
              padding-top: 27px;
            }


            .foot-menu .main-menu-list {
              display: block;
              text-align: left;
            }

            .foot-menu .main-menu-list .nav-li {
              padding: 16px 0;
            }

            .foot-menu .main-menu-list a {
              color: white;
            }

            .newsletter {
              width: 400px;
              height: 100%;
              padding-bottom: 27px;
              padding-top: 27px;
            }

            .newsletter h4 {
              padding: 0 0 24px;
            }

            .newsletter .input-control-panel--section {
              width: 100%;
            }

            .btn-foot {
              margin-top: 6px;
              padding: 1.3em 3em;
              font-size: 12px;
              text-transform: uppercase;
              letter-spacing: 2.5px;
              font-weight:  700;
              color: #000;
              background-color: #fff;
              border: none;
              border-radius: 45px;
              box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
              transition: all 0.3s ease 0s;
              cursor: pointer;
              outline: none;
            }

            .btn-foot:hover {
              background-color:  #903749;
              color: #fff;
              transform: translateY(-7px);
            }

            .btn-foot:active {
              transform: translateY(-1px);
            }

            .privacy-foot {
              border-top: 1px solid;
              display: flex;
              flex-wrap: wrap;
              justify-content: space-between;
              padding: 27px 0 16px;
            }

            .privacy-foot a {
              color: #ccc;
            }


            .galleri {
              height: 70%;
            }
            .galleri img {
              height: 500px;
              object-fit: cover;
            }
            .map-and-form {
              display: flex;
              flex-direction: column-reverse;
            }
            @media (min-width: 1200px) and (max-width: 1300px) {
              body{
                overflow-x: hidden;
              }
              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }

              .logo {
                width: 30%;
              }

             

              .menu {
                margin: auto 2%;
              }

              .block1 {
                padding: 30px 0;
              }
              .darkened-image {
                height: 100vh;
              }

              .blok2 {
                width: 590px;
              }

              .blok3 {
                width: 220px;
              }

              .content {
                padding: 27px 27px 6px !important;
              }

              .slider-block1 {
                padding: 0 111px !important;
              }

              .blok4 {
                width: 250px;
              }

              .content1 {
                max-width: 900px;
              }


            }

            @media (min-width: 992px) and (max-width: 1199px) {
              .foot-1 {
                flex-direction: column !important;
              }

              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }
              
              .logo {
                width: 40%;
              }

              .logo {
                width: 30%;
              }

              
              .menu {
                margin: auto 1%;
              }

              .nav-li {
                padding: 10px;
              }

              .block1 {
                padding: 20px 0;
              }

              h1 {
                font-size: 22px;
              }

              h3 {
                font-size: 20px;
              }

              .blok2 {
                width: 590px;
              }

              .blok3 {
                width: 180px;
              }

              .content {
                padding: 27px 27px 6px !important;
              }

              .slider-block1 {
                padding: 0 77px !important;
              }

              .blok4 {
                width: 210px;
              }

              .content1 {
                max-width: 850px;
              }

              .foot-logo {
                width: 300px;
              }
          

            }

            @media (min-width: 768px) and (max-width: 991px) {

              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }


              .logo {
                width: 30%;
              }


              .menu {
                margin: auto 0;
              }

              .main-menu-list {
                display: none;
              }

              .burger-menu {
                display: block;
              }

              .block1 {
                padding: 60px 0;
              }

              h1 {
                font-size: 20px;
              }

              h3 {
                font-size: 16px;
              }

              .btn1 {
                height: 50px;
                padding: 3% 3em;
                font-size: 14px;
              }

              .statistics-section {
                justify-content: space-around;
              }

              .blok2 {
                width: 375px;
              }

              .blok3 {
                width: 375px;
              }

              .content {
                padding: 30px 30px 6px !important;
              }

              .slider-block1 {
                padding: 0 39px !important;
              }

              .teams-section {
                justify-content: space-around;
              }

              .blok4 {
                width: 289px;
              }
              
              .block-form {
                width: 80%;
              }

              .foot {
                padding: 0 27px 20px;
              }

              .foot-logo-and-name {
                padding: 0;
              }

              .foot-logo {
                width: 300px;
              }

              .newsletter {
                text-align: center;
                width: 100%;
              }


            }

            @media (min-width: 600px) and (max-width: 767px) {

              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }

              .logo-and-name {
                width: 65%;
              }

              .logo {
                width: 20%;
              }

         

              .menu {
                margin: auto 0;
              }

              .main-menu-list {
                display: none;
              }

              .burger-menu {
                display: block;
              }

              .cont-in-slider {
                left: 15%;
                width: 70%;
              }

              .block1 {
                padding: 60px 0;
              }

              h1 {
                font-size: 13px;
              }

              h3 {
                font-size: 12px;
              }

              .btn1 {
                height: 50px;
                padding: 4% 1.5em;
                font-size: 14px;
              }

              .blok2 {
                width: 375px;
              }

              .statistics-section {
                justify-content: space-around;
              }

              .blok3 {
                width: 278px;
              }

              .slider2 {
                width: 100%;            
              }

              .content {
                padding: 30px 30px 6px !important;
              }

              .slider-block1 {
                padding: 0 11px !important;
              }

              .teams-section {
                justify-content: space-around;
              }
              
              .blok4 {
                width: 342px;
              }

              .foot-1 {
                justify-content: space-around;
              }

              .block-form {
                width: 90%;
              }
            
              .foot-logo {
                width: 300px;
              }

              .foot-menu .nav-li {
                padding: 10px;
              }

              .newsletter {
                padding-top: 27px;
                width: 100%;
                text-align: center;
              }
              
              .privacy-foot a {
                width: 100%;
                text-align: center;
                padding-bottom: 10px;
                color: #ccc;
              }

            }

            @media (min-width: 480px) and (max-width: 599px) {

              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }

              .logo-and-name {
                width: 80%;
              }

              .logo {
                width: 30%;
              }


              .menu {
                margin: auto 0;
              }

              .main-menu-list {
                display: none;
              }

              .burger-menu {
                display: block;
              }

              .cont-in-slider {
                left: 10%;
                width: 80%;
              }

              .block1 {
                padding: 22px 0;
              }


              h1 {
                font-size: 12px;
              }

              h3 {
                font-size: 14px;
              }

              .btn1 {
                text-align: center;
                padding: 3% 1em;
                font-size: 14px;
              }

              .blok2 {
                width: 375px;
              }

              .statistics-section {
                justify-content: space-around;
              }

              .blok3 {
                width: 278px;
              }

              .slider2 {
                width: 100%;
              }

              .content {
                padding: 30px 30px 6px !important;
              }

              .slider-block1 {
                display: flex !important;
                justify-content: center ;
                height: 50px !important;
                width: 6% !important;
                padding: 0 11px !important;
              }
            

              .slider-block1 img {
                width: 40%;
                margin: auto 0 !important;
              }

              .teams-section {
                justify-content: space-around;
              }
              
              .blok4 {
                width: 342px;
              }

              .block-form {
                width: 90%;
              }

              .foot-1 {
                justify-content: space-around;
              }

              .foot {
                padding: 0 25px 20px;
              }

              .foot-logo {
                width: 220px;
              }

              .foot-menu .nav-li {
                padding: 10px;
              }

              .newsletter {
                width: 100%;
                text-align: center;
              }

              .privacy-foot a {
                width: 100%;
                text-align: center;
                padding-bottom: 10px;
                color: #ccc;
              }

            }

            @media (min-width: 320px) and (max-width: 479px) {

              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }

              .logo-and-name {
                width: 80%;
              }

              .logo {
                width: 20%;
              }

        

              .menu {
                margin: auto 0;
              }

              .main-menu-list {
                display: none;
              }

              .burger-menu {
                display: block;
              }

              .cont-in-slider {
                left: 10%;
                width: 80%;
              }

              .block1 {
                padding: 22px 0;
              }


              h1 {
                font-size: 12px;
              }

              h3 {
                font-size: 14px;
              }

              .btn1 {
                text-align: center;
                padding: 3% 1em;
                font-size: 14px;
              }

              .blok2 {
                margin: 40px 10px;
                width: 278px;
              }

              .main-section {
                width: 95%;
                margin: 50px auto;
              }

              .statistics-section {
                justify-content: space-around;
              }

              .content {
                padding: 30px 6px 6px !important;
              }

              .slider-block1 {
                height: 50px !important;
                width: auto !important;
                padding: 0 2px !important;
              }
              
              .slider-block1 img{
                width: 80% !important;
              }

              .teams-section {
                justify-content: space-around;
              }

              .blok3 {
                width: 278px;
              }
              
              .blok4 {
                width: 278px;
              }
          
              .name-review {
                width: 80%;
                margin: 0 auto 20px;
              }

              .block-form {
                width: 100%;
              }

              .foot-1 {
                justify-content: space-around;
                padding: 0 15px 20px;
                text-align: center;
              }

              .foot-logo-and-name {
                justify-content: center;
              }

              .foot-menu {
                padding-top: 10px;
              }
              
              .foot-menu .nav-li {
                padding: 10px;
              }

              .newsletter h4 {
                padding: 30px 0 0 0;
              }

              .privacy-foot a {
                width: 100%;
                text-align: center;
                padding-bottom: 10px;
                color: #ccc;
              }
            
            }

            @media (max-width: 320px) {
              .stats-title h3 {
                font-size: 18px;
              }

              .mail, .adres, .tel {
                width: 100%;
                text-align: center;
              }

              .logo-and-name {
                width: 80%;
              }

              .logo {
                width: 20%;
              }

   

              .menu {
                margin: auto 0;
              }

              .main-menu-list {
                display: none;
              }

              .burger-menu {
                display: block;
              }

              .cont-in-slider {
                left: 10%;
                width: 80%;
              }

              .block1 {
                padding: 22px 0;
              }


              h1 {
                font-size: 12px;
              }

              h3 {
                font-size: 14px;
              }

              .btn1 {
                text-align: center;
                padding: 3% 1em;
                font-size: 14px;
              }

              .blok2 {
                width: 300px;
                margin: 40px 10px;
              }

              .main-section {
                width: 95%;
                margin: 50px auto;
              }

              .statistics-section {
                width: 90%;
                justify-content: space-around;
              }

              .slider-block1 {
                padding: 0 19px !important;
              }

              .content {
                padding: 30px 15px 6px !important;
              }

              .slider-block1 {
                height: 50px !important;
                width: auto !important;
                padding: 0 3px !important;
              }
              

            }


        </style>
       
        
    </head>

    <body>

      

        <a name="home"></a>
        <header class="container-fluid main-block-head">
          


          <div class="row container logo-and-menu">
            <div class="row logo-and-name">
              <div class="logo">
                <img src="logo-black.svg" alt="" class="img-logo">
              </div>
              <div class="name">Nutriqiaex</div>  
            </div>
            <div class="menu">
             
              <nav class="main-menu-list shopog--tag" >
                <li class="nav-li"><a href="./" class="aMenuBlok">Home</a></li>
                 <li class="nav-li"><a href="./#coment" class="aMenuBlok">Comments</a></li>
                  <li class="nav-li"><a href="./#worker" class="aMenuBlok">Our People</a></li>
                
              </nav>
        
             
              <div class="burger-menu">
                <div class="func" onmousedown="toggleMenuVisibility()">  
                  <span class="line"></span>
                  <span class="line"></span>
                  <span class="line"></span>
                </div>
              </div>
            </div>
          </div>

          <div class="row slider1">
            
            <div id="menu2">
              <nav>
                <li class="nav-li1"><a href="./" class="aMenuBlok">Home</a></li>
                 <li class="nav-li1"><a href="./#coment" class="aMenuBlok">Comments</a></li>
                 <li class="nav-li1"><a href="./#worker" class="aMenuBlok">Our People</a></li> 
                
              </nav>
            </div>
            
            <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">

                  <div class="cont-in-slider">
                    <div class="row block1">
                      <div class="main-title">
                        <h1>Welcome to Nutriqiaex, your trusted partner in healthy eating. We are dedicated to helping you achieve a balanced and nutritious lifestyle through expert guidance, personalized meal plans, and quality resources. Start your journey to better health with us today and experience the benefits of wholesome nutrition tailored just for you.</h1>
                      </div>
                      <div class="subtitle">
                        <h3> You can use our services by writing to us or calling us. We will be happy to answer any questions and help you order services!</h3>
                      </div>
                      
                    </div>
                  </div>

                  <img src="assets/images/background-rk0.jpg" class="d-block w-100 darkened-image" alt="">
                </div>
                <div class="carousel-item">

                  <div class="cont-in-slider">
                    <div class="row block1">
                      <div class="main-title">
                        <h1> Nutriqiaex  – healthy nutrition tailored to your lifestyle</h1>
                      </div>
                      <div class="subtitle">
                        <h3>At Nutriqiaex, we believe that healthy eating is the foundation of a vibrant life. Our mission is to empower individuals and families to make informed nutritional choices that support overall well-being. With a team of experienced nutritionists and wellness experts, we provide customized meal plans, educational content, and ongoing support to help you maintain a balanced diet. We prioritize fresh, natural ingredients and sustainable practices to ensure that your health and the planet thrive together. Join Nutriqiaex and discover a new approach to nutrition that fits your lifestyle and goals.</h3>
                      </div>
                      
                    </div>
                  </div>
                  <img src="assets/images/background-rk1.jpg" class="d-block w-100 darkened-image" alt="">
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"  data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"  data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
              </button>
            </div>
          </div>
        </header>


      


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-category-sectionhy{
		margin: 0px;
		padding: 0px;
		font-family: 'Kumbh Sans', sans-serif;
		width: 100%;
		font-size: 17px;
		padding: 286px 0px;
	}
	.bodyClass1-category-sectionhy{
		background: #ffffff;
		color: #ffffff;
	}
	.bodyClass2-category-sectionhy{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-category-sectionhy{
		background: #fff;
		color: #111;
	}
	.wrapage-block-category-sectionhy{
		background-size: 100%;
		width: 100%;
	}
	.box_main-category-sectionhy{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-category-sectionhy h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-category-sectionhy p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-category-sectionhy{
		text-align: center;
	}
	.mainBlock-category-sectionhy ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-category-sectionhy ul>li span{
		font-weight: bold;
	}
	.mainBlock-category-sectionhy{
		max-width: 820px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-category-sectionhy .cBlock-category-sectionhy{
		text-align: center;
	}

	.bodyClass3-category-sectionhy .mainBlock-category-sectionhy{
		background: none;
		border-top: 2px solid #9ddfd3;
		border-bottom: 2px solid #9ddfd3;
	}
	.bodyClass2-category-sectionhy .mainBlock-category-sectionhy{
		background: #220E24;
		color: #fff !important;
		box-shadow: 0px 0px 20px #220E24;
	}
	.bodyClass2-category-sectionhy .mainBlock-category-sectionhy p{
		color: #fff !important;
	}
	.bodyClass1-category-sectionhy .mainBlock-category-sectionhy{
		background: #5E1030;
		color: #ffffff;
		border-left: 1px solid #FFA069;
	}
	.bodyClass1-category-sectionhy .mainBlock-category-sectionhy p{
		color: #ffffff !important;
	}
	.order-category-sectionhy{
		font-size: 19px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-category-sectionhy p{
			padding: 0px 15px;
		  }
		  .box_main-category-sectionhy h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-category-sectionhy{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-category-sectionhy{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-category-sectionhy" id="mainWrapp-category-sectionhy">


	<div class="wrapage-block-category-sectionhy">
		<div class="box_main-category-sectionhy">
			<div class="mainBlock-category-sectionhy">
				<p>Greetings and welcome to our vibrant community!</p>
<p>What Comes Next?</p>
<p>You're on the verge of receiving a verification email. Please take a moment to inspect your inbox (and peek into the 'Spam' or 'Junk' folders should it seem missing).</p>
<p>Our forthcoming newsletters will be brimming with the freshest updates, special deals, upcoming events, and member-only exclusives.</p>
<p>Should queries or insights arise, we're only a message away. Your input is highly valued and always welcomed.</p>
<p>A Helpful Hint:</p>
<p>Consider adding our email to your contacts; this ensures our future communications grace your inbox directly, bypassing the 'Spam' or 'Promotions' folders.<br>
We're thrilled to count you among us! Brace for a trove of engaging and beneficial content ahead.</p>
<p class="cBlock-category-sectionhy">With our warmest regards!</p>
			</div>
		</div>
	</div>


</div>



    <footer class="container-fluid foot banner-headerefg">
      <div class="container foot-1">
          <div class="foot-logo">
            <div class="foot-logo-and-name">
              <div class="logo">
                <img src="logo-black.svg" alt="" class="img-logo">
              </div>
              <div class="name"><p>Nutriqiaex</p></div>
            </div>
            <p>You can use our services by writing to us or calling us. We will be happy to answer any questions and help you order services!</p>
          </div>


          <div class="foot-menu">
            <nav class="main-menu-list">
              <li class="nav-li"><a href="./" class="aMenuBlok">Home</a></li>
               <li class="nav-li"><a href="./#coment" class="aMenuBlok">Comments</a></li>
               <li class="nav-li"><a href="./#worker" class="aMenuBlok">Our People</a></li>
               
            </nav>
          </div>
          <div class="newsletter">
            <p>Receive our news and new offers, products and more and get a discount on your next order</p>
             <form method="post" action="{thx-page-newsletter}">
              <input type="email" class="input-control-panel--section" placeholder="Mailing address">
              <button class="btn-foot">I want to subscribe</button>
            </form>
          </div>

      
      </div>
      <div class="container privacy-foot">
        <a href="privacy.html">Privacy policy</a>
        <a href="terms-of-service.html">Terms & Conditions</a>
        <a href="legal-disclaimer.html">Disclaimer</a>
      </div>
    </footer>
   
   

</body>
</html>
