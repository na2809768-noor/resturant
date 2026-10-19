<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Offers</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            font-family: "DM Sans", sans-serif;
            background: #e9e9e6;
        }

        body {
            display: flex;
            justify-content: center;
        }

        .app-screen {
            width: 430px;
            max-width: 100%;
            min-height: 100vh;
            background: #f7f7f4;
            position: relative;
            overflow-x: hidden;
            box-shadow: 0 0 35px rgba(0, 0, 0, .12);
        }

        .app-content {
            padding-bottom: 105px;
        }


        /* =========================
           HEADER
        ========================= */

        .top-header {
            padding: 20px 18px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .back-btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 13px;
            background: #fff;
            border: 1px solid #e9e9e5;
            color: #171717;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .2s;
        }

        .back-btn:hover {
            background: #ffc900;
            border-color: #ffc900;
        }

        .header-title {
            flex: 1;
            margin-left: 12px;
        }

        .header-title small {
            display: block;
            color: #929292;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .header-title h1 {
            font-size: 20px;
            color: #171717;
            font-weight: 800;
        }

        .header-cart {
            width: 41px;
            height: 41px;
            border: none;
            border-radius: 14px;
            background: #171717;
            color: #ffc900;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 10px;
            background: #ff3b30;
            color: #fff;
            font-size: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }


        /* =========================
           INTRO
        ========================= */

        .menu-intro {
            padding: 5px 18px 14px;
        }

        .menu-intro h2 {
            font-size: 25px;
            line-height: 1.15;
            color: #171717;
            font-weight: 800;
        }

        .menu-intro p {
            margin-top: 6px;
            color: #858585;
            font-size: 11px;
            line-height: 1.5;
        }


        /* =========================
           HERO OFFER CAROUSEL
        ========================= */

        .hero-wrapper {
            padding: 0 18px 4px;
        }

        .hero-track {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none;
            padding-bottom: 4px;
        }

        .hero-track::-webkit-scrollbar {
            display: none;
        }

        .hero-card {
            flex-shrink: 0;
            width: 100%;
            scroll-snap-align: start;
            border-radius: 22px;
            background: linear-gradient(135deg, #171717 0%, #2b2b28 100%);
            padding: 18px;
            position: relative;
            overflow: hidden;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .hero-card::before {
            content: "";
            position: absolute;
            right: -40px;
            top: -40px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: rgba(255, 201, 0, .13);
        }

        .hero-card::after {
            content: "";
            position: absolute;
            right: 20px;
            bottom: -50px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 201, 0, .09);
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ffc900;
            color: #171717;
            font-size: 9px;
            font-weight: 800;
            padding: 5px 9px;
            border-radius: 8px;
            width: fit-content;
            z-index: 2;
            position: relative;
        }

        .hero-title {
            color: #fff;
            font-size: 19px;
            font-weight: 800;
            margin-top: 10px;
            z-index: 2;
            position: relative;
            max-width: 75%;
        }

        .hero-sub {
            color: rgba(255, 255, 255, .55);
            font-size: 10px;
            margin-top: 4px;
            z-index: 2;
            position: relative;
        }

        .hero-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 14px;
            z-index: 2;
            position: relative;
        }

        .hero-countdown {
            display: flex;
            gap: 5px;
        }

        .hero-countdown .unit {
            background: rgba(255, 255, 255, .1);
            border-radius: 7px;
            padding: 4px 6px;
            text-align: center;
            min-width: 30px;
        }

        .hero-countdown .unit b {
            display: block;
            color: #ffc900;
            font-size: 12px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .hero-countdown .unit span {
            display: block;
            color: rgba(255, 255, 255, .45);
            font-size: 6px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .hero-code-btn {
            border: 1.5px dashed rgba(255, 201, 0, .55);
            background: transparent;
            color: #ffc900;
            font-family: inherit;
            font-size: 10px;
            font-weight: 800;
            padding: 7px 10px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }

        .hero-code-btn:hover {
            background: rgba(255, 201, 0, .1);
        }

        .hero-code-btn.copied {
            background: #ffc900;
            color: #171717;
            border-color: #ffc900;
        }

        .hero-dots {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 10px;
        }

        .hero-dots .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #d8d8d3;
            transition: .2s;
        }

        .hero-dots .dot.active {
            width: 16px;
            border-radius: 4px;
            background: #ffc900;
        }


        /* =========================
           SEARCH
        ========================= */

        .search-wrapper {
            padding: 16px 18px 0;
        }

        .search-box {
            height: 53px;
            background: #fff;
            border: 1px solid #e7e7e3;
            border-radius: 17px;
            display: flex;
            align-items: center;
            padding: 0 7px 0 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .045);
            transition: .2s;
        }

        .search-box:focus-within {
            border-color: #ffc900;
            box-shadow: 0 6px 22px rgba(255, 201, 0, .14);
        }

        .search-icon {
            color: #777;
            font-size: 15px;
            margin-right: 10px;
        }

        .search-box input {
            flex: 1;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
            color: #222;
        }

        .search-box input::placeholder {
            color: #999;
        }

        .clear-search {
            width: 31px;
            height: 31px;
            border: none;
            background: transparent;
            color: #999;
            cursor: pointer;
            display: none;
        }

        .clear-search.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .filter-btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 12px;
            background: #ffc900;
            color: #171717;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        /* =========================
           CATEGORIES
        ========================= */

        .category-section {
            padding: 18px 18px 5px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .section-header h2 {
            font-size: 17px;
            color: #171717;
            font-weight: 800;
        }

        .result-count {
            font-size: 10px;
            color: #999;
            font-weight: 700;
        }

        .category-scroll {
            display: flex;
            gap: 9px;
            overflow-x: auto;
            padding-bottom: 6px;
            scrollbar-width: none;
        }

        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .category {
            flex-shrink: 0;
            min-width: 78px;
            padding: 9px 8px;
            background: #fff;
            border: 1px solid #e8e8e4;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .category:hover,
        .category.active {
            background: #ffc900;
            border-color: #ffc900;
            transform: translateY(-2px);
        }

        .category-icon {
            width: 37px;
            height: 37px;
            margin: 0 auto 6px;
            border-radius: 11px;
            background: #fff6cf;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #171717;
            font-size: 16px;
        }

        .category.active .category-icon,
        .category:hover .category-icon {
            background: rgba(255, 255, 255, .55);
        }

        .category span {
            font-size: 9px;
            font-weight: 800;
            color: #333;
        }


        /* =========================
           OFFERS GRID
        ========================= */

        .menu-section {
            padding: 17px 18px 0;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }


        /* =========================
           OFFER CARD (flip)
        ========================= */

        .food-card {
            perspective: 1400px;
            height: 190px;
            position: relative;
        }

        .flip-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform .55s cubic-bezier(.4,.2,.2,1);
            transform-style: preserve-3d;
        }

        .food-card.flipped .flip-inner {
            transform: rotateY(180deg);
        }

        .flip-face {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #ededeb;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
            background: #fff;
        }

        .flip-front {
            display: flex;
        }

        .flip-back {
            transform: rotateY(180deg);
            padding: 16px;
            display: flex;
            flex-direction: column;
            background: #171717;
            color: #fff;
        }

        .flip-back h4 {
            font-size: 12px;
            font-weight: 800;
            color: #ffc900;
            margin-bottom: 8px;
        }

        .flip-back p {
            font-size: 10.5px;
            line-height: 1.6;
            color: rgba(255, 255, 255, .75);
            flex: 1;
        }

        .flip-back-close {
            align-self: flex-end;
            border: none;
            background: #ffc900;
            color: #171717;
            font-size: 9px;
            font-weight: 800;
            padding: 7px 12px;
            border-radius: 9px;
            cursor: pointer;
        }

        .food-image-wrap {
            width: 130px;
            flex-shrink: 0;
            height: 100%;
            position: relative;
            background: #eeeeeb;
            overflow: hidden;
        }

        .food-image {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center center;
        }

        .discount-ribbon {
            position: absolute;
            top: 10px;
            left: -32px;
            transform: rotate(-45deg);
            background: #ff3b30;
            color: #fff;
            font-size: 8px;
            font-weight: 800;
            padding: 3px 34px;
            z-index: 2;
        }

        .favorite-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 27px;
            height: 27px;
            border: none;
            border-radius: 50%;
            background: rgba(255, 255, 255, .94);
            color: #444;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
        }

        .favorite-btn.active {
            color: #ff3b30;
        }

        .expiring-badge {
            position: absolute;
            left: 8px;
            bottom: 8px;
            padding: 4px 7px;
            border-radius: 8px;
            background: #ff3b30;
            color: #fff;
            font-size: 7px;
            font-weight: 800;
            z-index: 2;
            animation: pulse-badge 1.4s infinite;
        }

        @keyframes pulse-badge {
            0%, 100% { opacity: 1; }
            50% { opacity: .55; }
        }

        .used-up-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, .78);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
        }

        .used-up-overlay span {
            background: #171717;
            color: #fff;
            font-size: 9px;
            font-weight: 800;
            padding: 6px 11px;
            border-radius: 8px;
            transform: rotate(-8deg);
        }

        .food-info {
            padding: 12px 13px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .food-info h3 {
            font-size: 13px;
            color: #171717;
            font-weight: 800;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .food-category {
            margin-top: 3px;
            color: #999;
            font-size: 9px;
        }

        .offer-desc {
            margin-top: 5px;
            color: #7a7a7a;
            font-size: 9.5px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .food-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            color: #888;
            font-size: 8.5px;
        }

        .countdown-inline {
            font-weight: 800;
            color: #d94b40;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .progress-track {
            margin-top: 8px;
            height: 5px;
            border-radius: 4px;
            background: #eee;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #ffc900;
            border-radius: 4px;
        }

        .progress-label {
            margin-top: 4px;
            font-size: 7.5px;
            color: #a2a2a2;
            font-weight: 700;
        }

        .food-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 8px;
            gap: 6px;
        }

        .code-chip {
            border: 1.5px dashed #ddd;
            background: #fafafa;
            color: #171717;
            font-family: inherit;
            font-size: 9px;
            font-weight: 800;
            padding: 6px 8px;
            border-radius: 9px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: .2s;
            flex: 1;
        }

        .code-chip:hover {
            border-color: #ffc900;
        }

        .code-chip.copied {
            background: #ffc900;
            border-color: #ffc900;
        }

        .info-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 10px;
            background: #171717;
            color: #ffc900;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .add-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 10px;
            background: #ffc900;
            color: #171717;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
            flex-shrink: 0;
        }

        .add-btn:hover {
            transform: scale(1.07);
        }

        .add-btn:disabled {
            background: #ddd;
            color: #999;
            cursor: not-allowed;
            transform: none;
        }


        /* =========================
           NO RESULTS
        ========================= */

        .no-results {
            display: none;
            text-align: center;
            padding: 45px 20px;
            color: #999;
        }

        .no-results.show {
            display: block;
        }

        .no-results i {
            display: block;
            font-size: 35px;
            color: #ccc;
            margin-bottom: 10px;
        }

        .no-results h3 {
            color: #555;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .no-results p {
            font-size: 10px;
        }


        /* =========================
           CART
        ========================= */

        .cart-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .42);
            z-index: 300;
            align-items: flex-end;
            justify-content: center;
        }

        .cart-overlay.show {
            display: flex;
        }

        .cart-panel {
            width: 430px;
            max-width: 100%;
            background: #fff;
            border-radius: 25px 25px 0 0;
            padding: 20px;
            max-height: 75vh;
            overflow-y: auto;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .cart-header h2 {
            font-size: 18px;
            color: #171717;
        }

        .close-cart {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: #f2f2ef;
            cursor: pointer;
        }

        .cart-empty {
            text-align: center;
            padding: 35px 10px;
            color: #999;
            font-size: 11px;
        }

        .cart-empty i {
            font-size: 30px;
            display: block;
            color: #ccc;
            margin-bottom: 9px;
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cart-item {
            padding: 10px;
            background: #f8f8f5;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-item-name {
            font-size: 11px;
            font-weight: 800;
            color: #222;
        }

        .cart-item-price {
            font-size: 11px;
            font-weight: 800;
            color: #222;
        }

        .cart-footer {
            border-top: 1px solid #eee;
            margin-top: 15px;
            padding-top: 15px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 800;
        }

        .checkout-btn {
            width: 100%;
            height: 45px;
            margin-top: 12px;
            border: none;
            border-radius: 13px;
            background: #171717;
            color: #ffc900;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }


        /* =========================
           BOTTOM NAV
        ========================= */

        .bottom-nav {
            position: fixed;
            bottom: 0;
            width: 430px;
            max-width: 100%;
            height: 72px;
            background: rgba(255, 255, 255, .97);
            backdrop-filter: blur(12px);
            border-top: 1px solid #ededeb;
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 100;
        }

        .nav-item {
            text-decoration: none;
            color: #999;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            font-size: 9px;
            font-weight: 700;
            min-width: 48px;
            cursor: pointer;
        }

        .nav-item i {
            font-size: 18px;
        }

        .nav-item.active {
            color: #171717;
        }

        .nav-item.active i {
            color: #ffc900;
        }


        /* =========================
           TOAST
        ========================= */

        .toast {
            position: fixed;
            left: 50%;
            bottom: 88px;
            transform: translateX(-50%) translateY(20px);
            background: #171717;
            color: #fff;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: 11px;
            opacity: 0;
            pointer-events: none;
            transition: .3s;
            z-index: 500;
            white-space: nowrap;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 360px) {

            .food-image-wrap {
                width: 105px;
            }

            .food-info {
                padding: 10px;
            }

            .food-info h3 {
                font-size: 12px;
            }

        }

    </style>

</head>


<body>

<div class="app-screen">

    <div class="app-content">


        <!-- =========================
             HEADER
        ========================= -->

        <div class="top-header">

            <button class="back-btn" onclick="goHome()">
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <div class="header-title">
                <small>FoodMate</small>
                <h1>Offers &amp; Deals</h1>
            </div>

            <button class="header-cart" onclick="openCart()">

                <i class="fa-solid fa-bag-shopping"></i>

                <span class="cart-badge" id="cartBadge">
                    0
                </span>

            </button>

        </div>


        <!-- =========================
             INTRO
        ========================= -->

        <div class="menu-intro">

            <h2>Save more on every order</h2>

            <p>
                Handpicked deals, combo discounts and
                limited-time coupons just for you.
            </p>

        </div>


        <!-- =========================
             HERO OFFER CAROUSEL
        ========================= -->

        @if(isset($offers) && count($offers) > 0)

            <div class="hero-wrapper">

                <div class="hero-track" id="heroTrack">

                    @foreach($offers->take(5) as $index => $offer)

                        @php

                            $offerTitle = trim((string) ($offer->name ?? 'Special Offer'));

                            $offerCode = trim((string) ($offer->code ?? 'DEAL' . ($index + 1)));

                            $offerDiscountLabel = isset($offer->discount) ? $offer->discount . '% OFF' : 'Special Price';

                            $expiresAtRaw = $offer->end_date ?? null;

                            $expiresTimestamp = $expiresAtRaw
                                ? \Illuminate\Support\Carbon::parse($expiresAtRaw)->timestamp * 1000
                                : null;

                        @endphp

                        <div
                            class="hero-card"
                            data-countdown="{{ $expiresTimestamp }}"
                        >

                            <span class="hero-tag">
                                <i class="fa-solid fa-bolt"></i>
                                {{ $offerDiscountLabel }}
                            </span>

                            <div class="hero-title">
                                {{ $offerTitle }}
                            </div>

                            <div class="hero-sub">
                                {{ $offer->description ?? 'Apply the code below at checkout' }}
                            </div>

                            <div class="hero-bottom">

                                <div class="hero-countdown">

                                    <div class="unit">
                                        <b class="cd-h">00</b>
                                        <span>HRS</span>
                                    </div>

                                    <div class="unit">
                                        <b class="cd-m">00</b>
                                        <span>MIN</span>
                                    </div>

                                    <div class="unit">
                                        <b class="cd-s">00</b>
                                        <span>SEC</span>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    class="hero-code-btn"
                                    onclick="copyCode({{ Js::from($offerCode) }}, this)"
                                >
                                    <i class="fa-regular fa-copy"></i>
                                    {{ $offerCode }}
                                </button>

                            </div>

                        </div>

                    @endforeach

                </div>

                @if($offers->take(5)->count() > 1)

                    <div class="hero-dots" id="heroDots">

                        @foreach($offers->take(5) as $index => $offer)

                            <div class="dot @if($index === 0) active @endif"></div>

                        @endforeach

                    </div>

                @endif

            </div>

        @endif


        <!-- =========================
             SEARCH
        ========================= -->

        <div class="search-wrapper">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass search-icon"></i>

                <input
                    type="text"
                    id="menuSearch"
                    placeholder="Search offers or category..."
                    autocomplete="off"
                >

                <button
                    class="clear-search"
                    id="clearSearch"
                    onclick="clearSearch()"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <button
                    class="filter-btn"
                    onclick="showAllItems()"
                >
                    <i class="fa-solid fa-border-all"></i>
                </button>

            </div>

        </div>


        <!-- =========================
             CATEGORIES
        ========================= -->

        <div class="category-section">

            <div class="section-header">

                <h2>Categories</h2>

                <span class="result-count" id="resultCount">
                    All offers
                </span>

            </div>


            <div class="category-scroll">

                <div
                    class="category active"
                    data-category="all"
                    onclick="filterCategory('all', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-fire"></i>
                    </div>

                    <span>All</span>
                </div>


                <div
                    class="category"
                    data-category="combo"
                    onclick="filterCategory('combo', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <span>Combos</span>
                </div>


                <div
                    class="category"
                    data-category="discount"
                    onclick="filterCategory('discount', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-tags"></i>
                    </div>

                    <span>Discounts</span>
                </div>


                <div
                    class="category"
                    data-category="bogo"
                    onclick="filterCategory('bogo', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-gift"></i>
                    </div>

                    <span>Buy 1 Get 1</span>
                </div>


                <div
                    class="category"
                    data-category="delivery"
                    onclick="filterCategory('delivery', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>

                    <span>Free Delivery</span>
                </div>


                <div
                    class="category"
                    data-category="weekend"
                    onclick="filterCategory('weekend', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <span>Weekend</span>
                </div>

            </div>

        </div>


        <!-- =========================
             OFFERS LIST
        ========================= -->

        <div class="menu-section">

            <div class="menu-grid" id="menuGrid">


                @if(isset($offers) && count($offers) > 0)


                    @foreach($offers as $offer)

                        @php
                            $offerName = trim((string) ($offer->name ?? 'Special Offer'));
                            $offerCategory = trim((string) ($offer->product_name ?? 'Discount'));
                            $offerNameLower = strtolower($offerName);
                            $offerCategoryLower = strtolower($offerCategory);

                            $fallbackImage = 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85';

                            if (str_contains($offerCategoryLower, 'combo')) {
                                $fallbackImage = 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=85';
                            } elseif (str_contains($offerCategoryLower, 'bogo') || str_contains($offerNameLower, 'free')) {
                                $fallbackImage = 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=900&q=85';
                            } elseif (str_contains($offerCategoryLower, 'delivery')) {
                                $fallbackImage = 'https://images.unsplash.com/photo-1526367790999-0150786686a2?auto=format&fit=crop&w=900&q=85';
                            } elseif (str_contains($offerCategoryLower, 'weekend')) {
                                $fallbackImage = 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85';
                            }

                            $rawImage = trim((string) ($offer->image_url ?? ''));
                            if ($rawImage !== '') {
                                if (filter_var($rawImage, FILTER_VALIDATE_URL)) {
                                    $imageUrl = $rawImage;
                                } elseif (str_starts_with(ltrim($rawImage, '/'), 'storage/')) {
                                    $imageUrl = asset(ltrim($rawImage, '/'));
                                } else {
                                    $imageUrl = asset('storage/' . ltrim($rawImage, '/'));
                                }
                            } else {
                                $imageUrl = $fallbackImage;
                            }

                            $offerCode = trim((string) ($offer->code ?? ''));
                            $offerDiscountLabel = isset($offer->discount) ? $offer->discount . '% OFF' : '';
                            $offerDescription = trim((string) ($offer->description ?? 'Grab this deal before it ends.'));
                            $terms = $offerDescription;
                            $isAvailable = ($offer->status ?? '') === 'active';
                            $usageLimit = null;
                            $usedCount = 0;
                            $usagePercent = null;
                            $isSoldOut = false;
                            $expiresAtRaw = $offer->end_date ?? null;
                            $expiresTimestamp = $expiresAtRaw
                                ? \Illuminate\Support\Carbon::parse($expiresAtRaw)->timestamp * 1000
                                : null;
                            $isExpiringSoon = $expiresAtRaw
                                ? \Illuminate\Support\Carbon::parse($expiresAtRaw)->diffInHours(now()) <= 24
                                : false;
                        @endphp


                        <div
                            class="food-card food-item"
                            data-name="{{ strtolower($offerName) }}"
                            data-category="{{ strtolower($offerCategory) }}"
                            data-available="{{ ($isAvailable && !$isSoldOut) ? 1 : 0 }}"
                        >

                            <div class="flip-inner">


                                <!-- FRONT FACE -->

                                <div class="flip-face flip-front">


                                    <div class="food-image-wrap">

                                        @if($offerDiscountLabel !== '')

                                            <span class="discount-ribbon">
                                                {{ $offerDiscountLabel }}
                                            </span>

                                        @endif


                                        <img
                                            class="food-image"
                                            src="{{ $imageUrl }}"
                                            alt="{{ $offerName }}"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
                                        >


                                        <button
                                            type="button"
                                            class="favorite-btn"
                                            onclick="event.stopPropagation();toggleFavorite(this)"
                                        >
                                            <i class="fa-regular fa-heart"></i>
                                        </button>


                                        @if($isSoldOut)

                                            <div class="used-up-overlay">
                                                <span>Fully Claimed</span>
                                            </div>

                                        @elseif($isExpiringSoon)

                                            <span class="expiring-badge">
                                                <i class="fa-solid fa-clock"></i>
                                                Ending soon
                                            </span>

                                        @endif

                                    </div>


                                    <div class="food-info">

                                        <h3>
                                            {{ $offerName }}
                                        </h3>


                                        <div class="food-category">
                                            {{ $offerCategory }}
                                        </div>


                                        <div class="offer-desc">
                                            {{ $offerDescription }}
                                        </div>


                                        @if($expiresTimestamp)

                                            <div class="food-meta">

                                                <span class="countdown-inline" data-countdown-inline="{{ $expiresTimestamp }}">
                                                    <i class="fa-solid fa-hourglass-half"></i>
                                                    <span class="cdi-text">--</span>
                                                </span>

                                            </div>

                                        @endif


                                        @if($usageLimit)

                                            <div class="progress-track">
                                                <div class="progress-fill" style="width:{{ $usagePercent }}%;"></div>
                                            </div>

                                            <div class="progress-label">
                                                {{ $usedCount }} / {{ $usageLimit }} claimed
                                            </div>

                                        @endif


                                        <div class="food-bottom">

                                            @if($offerCode !== '')

                                                <button
                                                    type="button"
                                                    class="code-chip"
                                                    onclick="event.stopPropagation();copyCode({{ Js::from($offerCode) }}, this)"
                                                >
                                                    <i class="fa-regular fa-copy"></i>
                                                    {{ $offerCode }}
                                                </button>

                                            @endif


                                            <button
                                                type="button"
                                                class="info-btn"
                                                onclick="event.stopPropagation();flipCard(this)"
                                            >
                                                <i class="fa-solid fa-circle-info"></i>
                                            </button>


                                            <button
                                                type="button"
                                                class="add-btn"

                                                @if(!$isAvailable || $isSoldOut)
                                                    disabled
                                                @endif

                                                onclick="event.stopPropagation();addToCart(
                                                    {{ Js::from($offerName) }},
                                                    {{ (float) ($offer->price ?? 0) }}
                                                )"
                                            >
                                                <i class="fa-solid fa-plus"></i>
                                            </button>

                                        </div>

                                    </div>

                                </div>


                                <!-- BACK FACE (Terms) -->

                                <div class="flip-face flip-back">

                                    <h4>
                                        <i class="fa-solid fa-file-lines"></i>
                                        Terms &amp; Conditions
                                    </h4>

                                    <p>
                                        {{ $terms }}
                                    </p>

                                    <button
                                        type="button"
                                        class="flip-back-close"
                                        onclick="event.stopPropagation();flipCard(this)"
                                    >
                                        Got it
                                    </button>

                                </div>


                            </div>

                        </div>

                    @endforeach


                @else


                    <!-- EMPTY DATABASE -->

                    <div class="no-results show">

                        <i class="fa-solid fa-tags"></i>

                        <h3>
                            No offers available
                        </h3>

                        <p>
                            Check back soon for new deals.
                        </p>

                    </div>


                @endif


                <!-- NO SEARCH RESULTS -->

                <div
                    class="no-results"
                    id="noResults"
                >

                    <i class="fa-solid fa-face-frown"></i>

                    <h3>
                        No offers found
                    </h3>

                    <p>
                        Try another name or category.
                    </p>

                </div>


            </div>

        </div>

    </div>


    <!-- =========================
         BOTTOM NAV
    ========================= -->

    <nav class="bottom-nav">


        <a
            href="javascript:void(0)"
            class="nav-item"
            onclick="goHome()"
        >

            <i class="fa-solid fa-house"></i>

            <span>
                Home
            </span>

        </a>


        <a
            href="javascript:void(0)"
            class="nav-item"
            onclick="window.location.href='/menu'"
        >

            <i class="fa-solid fa-utensils"></i>

            <span>
                Menu
            </span>

        </a>


        <a
            href="javascript:void(0)"
            class="nav-item active"
        >

            <i class="fa-solid fa-tags"></i>

            <span>
                Offers
            </span>

        </a>


        <a
            href="javascript:void(0)"
            class="nav-item"
            onclick="openCart()"
        >

            <div style="position:relative;">

                <i class="fa-solid fa-bag-shopping"></i>

                <span
                    class="cart-badge"
                    id="bottomCartBadge"
                >
                    0
                </span>

            </div>

            <span>
                Cart
            </span>

        </a>


        <a
            href="javascript:void(0)"
            class="nav-item"
            onclick="showToast('Profile page coming soon')"
        >

            <i class="fa-regular fa-user"></i>

            <span>
                Profile
            </span>

        </a>


    </nav>


    <!-- =========================
         CART
    ========================= -->

    <div
        class="cart-overlay"
        id="cartOverlay"
    >

        <div class="cart-panel">


            <div class="cart-header">

                <h2>
                    Your Cart
                </h2>

                <button
                    type="button"
                    class="close-cart"
                    onclick="closeCart()"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>


            <div id="cartContent">

                <div class="cart-empty">

                    <i class="fa-solid fa-bag-shopping"></i>

                    Your cart is empty.

                </div>

            </div>


        </div>

    </div>


    <!-- =========================
         TOAST
    ========================= -->

    <div
        class="toast"
        id="toast"
    ></div>


</div>


<script>


    /* =========================
       CART DATA
    ========================= */

    let cart = [];


    function addToCart(name, price) {

        const existing = cart.find(item => item.name === name);

        if (existing) {

            existing.quantity++;

        } else {

            cart.push({ name: name, price: Number(price), quantity: 1 });

        }

        updateCart();

        showToast(name + " added to cart");
    }


    function updateCart() {

        const totalQuantity = cart.reduce((total, item) => total + item.quantity, 0);

        document.getElementById("cartBadge").innerText = totalQuantity;
        document.getElementById("bottomCartBadge").innerText = totalQuantity;

        renderCart();
    }


    function renderCart() {

        const container = document.getElementById("cartContent");

        if (cart.length === 0) {

            container.innerHTML = `
                <div class="cart-empty">
                    <i class="fa-solid fa-bag-shopping"></i>
                    Your cart is empty.
                </div>
            `;

            return;
        }

        let total = 0;
        let html = `<div class="cart-items">`;

        cart.forEach(function(item) {

            const itemTotal = item.price * item.quantity;
            total += itemTotal;

            html += `
                <div class="cart-item">
                    <div>
                        <div class="cart-item-name">${item.name}</div>
                        <div style="font-size:9px;color:#999;margin-top:3px;">Qty: ${item.quantity}</div>
                    </div>
                    <div class="cart-item-price">PKR ${itemTotal.toLocaleString()}</div>
                </div>
            `;

        });

        html += `
            </div>
            <div class="cart-footer">
                <div class="total-row">
                    <span>Total</span>
                    <span>PKR ${total.toLocaleString()}</span>
                </div>
                <button type="button" class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
            </div>
        `;

        container.innerHTML = html;
    }


    function openCart() {
        document.getElementById("cartOverlay").classList.add("show");
    }

    function closeCart() {
        document.getElementById("cartOverlay").classList.remove("show");
    }

    document.getElementById("cartOverlay").addEventListener("click", function(event) {
        if (event.target === this) closeCart();
    });


    function checkout() {

        if (cart.length === 0) {
            showToast("Your cart is empty");
            return;
        }

        showToast("Checkout will be connected next");
    }


    /* =========================
       FAVORITE
    ========================= */

    function toggleFavorite(button) {

        button.classList.toggle("active");

        const icon = button.querySelector("i");

        if (button.classList.contains("active")) {

            icon.classList.remove("fa-regular");
            icon.classList.add("fa-solid");
            showToast("Added to favourites");

        } else {

            icon.classList.remove("fa-solid");
            icon.classList.add("fa-regular");
            showToast("Removed from favourites");

        }

    }


    /* =========================
       FLIP CARD (terms & conditions)
    ========================= */

    function flipCard(button) {

        const card = button.closest(".food-card");

        if (card) {
            card.classList.toggle("flipped");
        }

    }


    /* =========================
       COPY COUPON CODE
    ========================= */

    function copyCode(code, button) {

        const finish = function() {

            const original = button.innerHTML;

            button.classList.add("copied");

            button.innerHTML = '<i class="fa-solid fa-check"></i> Copied';

            showToast('Code "' + code + '" copied');

            setTimeout(function() {

                button.classList.remove("copied");
                button.innerHTML = original;

            }, 1600);

        };

        if (navigator.clipboard && navigator.clipboard.writeText) {

            navigator.clipboard.writeText(code).then(finish).catch(finish);

        } else {

            finish();

        }

    }


    /* =========================
       SEARCH
    ========================= */

    const searchInput = document.getElementById("menuSearch");

    searchInput.addEventListener("input", function() {

        const keyword = this.value.toLowerCase().trim();

        document.getElementById("clearSearch").classList.toggle("show", keyword.length > 0);

        filterItems(keyword);

    });


    function filterItems(keyword = "") {

        const items = document.querySelectorAll(".food-item");

        let visible = 0;

        items.forEach(function(item) {

            const name = (item.dataset.name || "").toLowerCase();
            const category = (item.dataset.category || "").toLowerCase();

            if (keyword === "" || name.includes(keyword) || category.includes(keyword)) {

                item.style.display = "";
                visible++;

            } else {

                item.style.display = "none";

            }

        });

        toggleNoResults(visible);

        document.getElementById("resultCount").innerText = visible + (visible === 1 ? " offer" : " offers");

    }


    function toggleNoResults(visible) {

        document.getElementById("noResults").classList.toggle("show", visible === 0);

    }


    function clearSearch() {

        searchInput.value = "";
        document.getElementById("clearSearch").classList.remove("show");
        filterItems("");

    }


    /* =========================
       CATEGORY FILTER
    ========================= */

    function filterCategory(category, button) {

        document.querySelectorAll(".category").forEach(function(item) {
            item.classList.remove("active");
        });

        button.classList.add("active");

        const items = document.querySelectorAll(".food-item");

        let visible = 0;

        items.forEach(function(item) {

            const itemCategory = (item.dataset.category || "").toLowerCase();

            if (category === "all" || itemCategory.includes(category)) {

                item.style.display = "";
                visible++;

            } else {

                item.style.display = "none";

            }

        });

        searchInput.value = "";
        document.getElementById("clearSearch").classList.remove("show");

        document.getElementById("resultCount").innerText = visible + (visible === 1 ? " offer" : " offers");

        toggleNoResults(visible);

    }


    function showAllItems() {

        document.querySelectorAll(".category").forEach(function(item) {
            item.classList.remove("active");
        });

        const allCategory = document.querySelector('.category[data-category="all"]');

        if (allCategory) allCategory.classList.add("active");

        clearSearch();

    }


    function goHome() {
        window.location.href = "/home";
    }


    /* =========================
       TOAST
    ========================= */

    let toastTimer;

    function showToast(message) {

        const toast = document.getElementById("toast");

        toast.innerText = message;
        toast.classList.add("show");

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function() {
            toast.classList.remove("show");
        }, 2200);

    }


    /* =========================
       LIVE COUNTDOWNS (hero + inline)
    ========================= */

    function pad(n) {
        return String(n).padStart(2, "0");
    }

    function tickCountdowns() {

        const now = Date.now();


        // Hero cards

        document.querySelectorAll(".hero-card[data-countdown]").forEach(function(card) {

            const target = Number(card.dataset.countdown);

            if (!target) return;

            let diff = Math.max(0, target - now);

            const h = Math.floor(diff / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);

            const hEl = card.querySelector(".cd-h");
            const mEl = card.querySelector(".cd-m");
            const sEl = card.querySelector(".cd-s");

            if (hEl) hEl.innerText = pad(Math.min(h, 99));
            if (mEl) mEl.innerText = pad(m);
            if (sEl) sEl.innerText = pad(s);

        });


        // Inline card countdowns

        document.querySelectorAll("[data-countdown-inline]").forEach(function(el) {

            const target = Number(el.dataset.countdownInline);

            if (!target) return;

            const textEl = el.querySelector(".cdi-text");

            if (!textEl) return;

            let diff = target - now;

            if (diff <= 0) {

                textEl.innerText = "Expired";
                return;

            }

            const days = Math.floor(diff / 86400000);
            const hours = Math.floor((diff % 86400000) / 3600000);
            const mins = Math.floor((diff % 3600000) / 60000);

            if (days > 0) {

                textEl.innerText = "Ends in " + days + "d " + hours + "h";

            } else if (hours > 0) {

                textEl.innerText = "Ends in " + hours + "h " + mins + "m";

            } else {

                textEl.innerText = "Ends in " + mins + "m";

            }

        });

    }

    setInterval(tickCountdowns, 1000);


    /* =========================
       HERO CAROUSEL DOTS
    ========================= */

    const heroTrack = document.getElementById("heroTrack");

    if (heroTrack) {

        const dots = document.querySelectorAll("#heroDots .dot");

        heroTrack.addEventListener("scroll", function() {

            const index = Math.round(heroTrack.scrollLeft / heroTrack.clientWidth);

            dots.forEach(function(dot, i) {
                dot.classList.toggle("active", i === index);
            });

        });

    }


    /* =========================
       INITIAL STATE
    ========================= */

    document.addEventListener("DOMContentLoaded", function() {

        const items = document.querySelectorAll(".food-item");

        const resultCount = document.getElementById("resultCount");

        if (resultCount) {

            resultCount.innerText = items.length + (items.length === 1 ? " offer" : " offers");

        }

        updateCart();

        tickCountdowns();

    });

</script>


</body>
</html>