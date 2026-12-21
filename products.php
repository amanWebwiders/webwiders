<?php include 'includes/header.php'; ?>

<div class="breadcrumb-wrapper bg-cover" style="background-image: url('assets/img/breadcrumb.jpg');">
    <div class="left-shape">
        <img src="assets/img/breadcrumb-shape.png" alt="img">
    </div>
    <div class="right-shape">
        <img src="assets/img/breadcrumb-shape-2.png" alt="img">
    </div>
    <div class="container">
        <div class="page-heading">
            <div class="breadcrumb-sub-title">
                <h1 class="wow fadeInUp" data-wow-delay=".3s"
                    style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">Our Products </h1>
            </div>
            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s"
                style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                <li>
                    <a href="<?= url('/') ?>">Home :</a>
                </li>
                <li>
                    <i class="fa-solid fa-chevron-right"></i>
                </li>
                <li>
                    Our Products </li>
            </ul>
        </div>
    </div>
</div>


<section class="news-section section-padding fix" id="products-section">
    <style>
        #products-section .case-studies-card-items {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        #products-section .case-studies-card-items .thumb {
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 24px;
            background: #f8f9fa;
            border: 1px solid #eceef2;
        }

        #products-section .case-studies-card-items .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            border-radius: 24px;
            transition: transform 0.35s ease;
        }

        #products-section .case-studies-card-items:hover .thumb img {
            transform: scale(1.03);
        }

        #products-section .case-studies-card-items .content {
            margin-top: 20px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-grow: 1;
        }

        #products-section .case-studies-card-items .content .title {
            flex: 1;
            min-width: 0;
        }

        #products-section .case-studies-card-items .content .title h3 {
            margin-bottom: 8px;
            font-size: 22px;
            line-height: 1.35;
        }

        #products-section .case-studies-card-items .content .title p {
            margin: 0;
            font-size: 14.5px;
            line-height: 1.6;
            color: #555;
            text-transform: none;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        #products-section .case-studies-card-items .content .icon {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            line-height: 48px;
        }

        @media (max-width: 767px) {
            #products-section .case-studies-card-items .content .title h3 {
                font-size: 18px;
            }

            #products-section .case-studies-card-items .content .title p {
                font-size: 13.5px;
                -webkit-line-clamp: 2;
            }

            #products-section .case-studies-card-items .content .icon {
                width: 42px;
                height: 42px;
                line-height: 42px;
            }
        }
    </style>
    <div class="container">

        <div class="row g-4">
            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="assets/img/thevenco.png" alt="TheVenco">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="<?= url('the-venco') ?>">TheVenco</a>
                            </h3>
                            <p>Staffing Solutions</p>
                        </div>
                        <a href="<?= url('the-venco') ?>" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="assets/img/healthcare.png" alt="Healthcard">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="<?= url('health-card') ?>">Healthcard</a>
                            </h3>
                            <p>Medical Solutions</p>
                        </div>
                        <a href="<?= url('health-card') ?>" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="assets/img/aumnia-product.jpg" alt="Aumnia Super App">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="<?= url('project') ?>">Aumnia – All-in-One Super App</a>
                            </h3>
                            <p>An all-in-one super-app platform built with Flutter and NestJS combining food &amp; grocery ordering, taxi booking, parcel delivery, and shipping &amp; transportation.</p>
                        </div>
                        <a href="<?= url('project') ?>" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="assets/images/portfolio/misy-app.png" alt="Misy Ride Booking Platform">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="<?= url('smart-taxi') ?>">Misy – Ride Booking Platform</a>
                            </h3>
                            <p>A complete ride-hailing solution with dedicated Rider and Driver Flutter apps featuring real-time GPS tracking, Google Maps navigation, and secure payments.</p>
                        </div>
                        <a href="<?= url('smart-taxi') ?>" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="assets/img/case-studies/aliadoai1.png" alt="AliadoAI Productivity Platform">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="<?= url('aliado-ai') ?>">AliadoAI – AI Productivity Platform</a>
                            </h3>
                            <p>An AI-powered SaaS platform that automates scheduling, reminders, payments, invoicing, and client communication, enabling independent professionals to focus on serving their clients.</p>
                        </div>
                        <a href="<?= url('aliado-ai') ?>" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="assets/images/portfolio/sidelick-app.png" alt="Sidelick Pet Care App">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="<?= url('project') ?>">Sidelick – Pet Sitting &amp; Dog Walking App</a>
                            </h3>
                            <p>A cross-platform Flutter mobile application connecting pet owners with trusted pet sitters and dog walkers with live GPS tracking, in-app chat, and Stripe payments.</p>
                        </div>
                        <a href="<?= url('project') ?>" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="https://digtek.ex-coders.com/wp-content/uploads/2024/11/02-3.jpg"
                            alt="">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="">
                                    Real Estate CRM </a>
                            </h3>
                            <p>Property Solutions</p>
                        </div>
                        <a href="" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="case-studies-card-items mt-0">
                    <div class="thumb">
                        <img decoding="async" src="https://digtek.ex-coders.com/wp-content/uploads/2024/11/06-3.jpg"
                            alt="">
                    </div>
                    <div class="content">
                        <div class="title">
                            <h3>
                                <a href="">
                                    Manufacturing ERP </a>
                            </h3>
                            <p>Product Solutions</p>
                        </div>
                        <a href="" class="icon"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div> -->
        </div>

    </div>
</section>



<?php include 'includes/footer.php'; ?>