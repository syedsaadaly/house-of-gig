@extends('front.include.app')
@section('content')

    <div class="innerBan">
        <img src="images/innerbnr1.png" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>Vendor Portfolio </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="vendorport-sec inner">
        <div class="container-fluid p-0">
            <div class="portfolio-top">
                <h2 class="mainHead">Portfolio</h2>
                <p>See the vendor’s work and past projects.</p>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="vendor-main">
                        <div class="vendor-left">
                            <img src="images/vendor-portfoliotop.png" class="img-fluid" alt="">
                            <h3>Glamour Studio<span>Makeup Artist</span></h3>
                        </div>
                        <a href="" class="themeBtn">View Services</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="portfoliovendor inner">
        <div class="container-fluid p-0">
            <div class="row">


                <div class="col-md-5">
                    <div class="vendorportfolio-main">
                        <figure>
                            <img src="images/vendorportfolio1.png" class="img-fluid" alt="">
                        </figure>
                        <h3>Bridal Glam</h3>
                        <p>Elegant bridal makeup for summer wedding</p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="vendorportfolio-main">
                        <figure>
                            <img src="images/vendorportfolio2.png" class="img-fluid" alt="">
                        </figure>
                        <h3>Evening Glam</h3>
                        <p>Sophisticated look for gala event</p>
                    </div>
                </div>
                <div class="col-md-12">
                    <h3 class="topHeading">Featured Work </h3>
                    <div class="portfolio-second-main">
                        <div class="portfolio-before">
                            <figure class="before-image">
                                <img src="images/vendorportfolio3.png" class="img-fluid" alt="">
                            </figure>
                        </div>
                        <div class="portfolio-before">
                            <figure class="before-image">
                                <img src="images/vendorportfolio4.png" class="img-fluid" alt="">
                            </figure>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <h3 class="topHeading">Before & After</h3>
                    <div class="portfolio-second-main">
                        <div class="portfolio-before">
                            <figure class="before-image">
                                <img src="images/vendorportfolio5.png" class="img-fluid" alt="">
                            </figure>
                        </div>
                        <div class="portfolio-before">
                            <figure class="before-image">
                                <img src="images/vendorportfolio6.png" class="img-fluid" alt="">
                            </figure>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="portfolio-bottom">
                        <div class="bottom-main">
                            <figure class="bottom-imag">
                                <img src="images/vendorportfolio7.png" class="img-fluid" alt="">
                            </figure>
                            <h3>Bridal Glam</h3>
                            <p>Elegant bridal makeup for summer wedding</p>
                        </div>
                        <div class="bottom-main">
                            <figure class="bottom-imag">
                                <img src="images/vendorportfolio8.png" class="img-fluid" alt="">
                            </figure>
                            <h3>Bridal Glam</h3>
                            <p>Elegant bridal makeup for summer wedding</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
