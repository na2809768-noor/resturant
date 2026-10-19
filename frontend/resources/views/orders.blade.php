@php

    /*
     * ==========================================
     * DUMMY / SAMPLE OFFERS (TESTING ONLY)
     * ==========================================
     *
     * Agar controller se $offers nahi bheja gaya,
     * ya empty aaya, to yeh sample data use hoga
     * taake UI test kiya ja sake. Jab real data
     * (DB se) aane lage to yeh block khud hi
     * skip ho jayega — isay hata bhi sakte hain.
     */

    if (! isset($offers) || count($offers) === 0) {

        $offers = collect([

            (object) [
                'id'                => 1,
                'title'             => '50% Off All Pizzas',
                'name'              => '50% Off All Pizzas',
                'code'              => 'PIZZA50',
                'category'          => 'Discount',
                'discount'          => 50,
                'discount_label'    => '50%',
                'min_spend'         => 1200,
                'short_description' => 'Every pizza on the menu, half price today only.',
                'description'       => 'Get flat 50% off on every pizza in our menu. Valid on dine-in, pickup and delivery orders.',
                'terms'             => 'Valid once per customer. Cannot be combined with other offers. Applicable on regular-priced pizzas only. Valid till stocks last.',
                'image'             => '',
                'price'             => 0,
                'available'         => true,
                'usage_limit'       => 100,
                'used_count'        => 62,
                'expires_at'        => now()->addHours(6)->toDateTimeString(),
            ],

            (object) [
                'id'                => 2,
                'title'             => 'Burger + Fries + Drink Combo',
                'name'              => 'Burger + Fries + Drink Combo',
                'code'              => 'COMBO25',
                'category'          => 'Combo',
                'discount'          => 25,
                'discount_label'    => '25%',
                'min_spend'         => 800,
                'short_description' => 'The ultimate combo, bundled and discounted.',
                'description'       => 'Any burger with regular fries and a chilled drink at a special combo price.',
                'terms'             => 'One combo per order. Drink flavour subject to availability. Not valid with other combo deals.',
                'image'             => '',
                'price'             => 0,
                'available'         => true,
                'usage_limit'       => 50,
                'used_count'        => 12,
                'expires_at'        => now()->addDays(2)->toDateTimeString(),
            ],

            (object) [
                'id'                => 3,
                'title'             => 'Buy 1 Get 1 Free — Fried Chicken',
                'name'              => 'Buy 1 Get 1 Free — Fried Chicken',
                'code'              => 'CHICKBOGO',
                'category'          => 'BOGO',
                'discount'          => null,
                'discount_label'    => 'B1G1',
                'min_spend'         => 0,
                'short_description' => 'Order one fried chicken platter, get another free.',
                'description'       => 'Perfect for sharing — buy one fried chicken platter and get the second one absolutely free.',
                'terms'             => 'Free item must be of equal or lesser value. Valid on selected chicken items only. Limited time offer.',
                'image'             => '',
                'price'             => 0,
                'available'         => true,
                'usage_limit'       => 40,
                'used_count'        => 40,
                'expires_at'        => now()->addHours(20)->toDateTimeString(),
            ],

            (object) [
                'id'                => 4,
                'title'             => 'Free Delivery on Orders Above PKR 1500',
                'name'              => 'Free Delivery on Orders Above PKR 1500',
                'code'              => 'FREEDEL',
                'category'          => 'Delivery',
                'discount'          => null,
                'discount_label'    => 'FREE',
                'min_spend'         => 1500,
                'short_description' => 'No delivery charges on qualifying orders.',
                'description'       => 'Spend PKR 1500 or more and we will waive the delivery fee automatically at checkout.',
                'terms'             => 'Applicable within city limits only. Minimum order value calculated before taxes. Cannot be combined with other delivery offers.',
                'image'             => '',
                'price'             => 0,
                'available'         => true,
                'usage_limit'       => null,
                'used_count'        => 0,
                'expires_at'        => now()->addDays(7)->toDateTimeString(),
            ],

            (object) [
                'id'                => 5,
                'title'             => 'Weekend Family Deal',
                'name'              => 'Weekend Family Deal',
                'code'              => 'WEEKEND20',
                'category'          => 'Weekend',
                'discount'          => 20,
                'discount_label'    => '20%',
                'min_spend'         => 2000,
                'short_description' => 'Family-size orders, every Saturday and Sunday.',
                'description'       => 'Get 20% off on all family-size meals every weekend. Great for get-togethers.',
                'terms'             => 'Valid only on Saturdays and Sundays. Applicable on family-size meals only. Dine-in and pickup only.',
                'image'             => '',
                'price'             => 0,
                'available'         => false,
                'usage_limit'       => 30,
                'used_count'        => 8,
                'expires_at'        => now()->addDays(3)->toDateTimeString(),
            ],

        ]);

    }

@endphp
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
           HERO OFFER BANNER (foodpanda style)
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
            border-radius: 20px;
            background: #171717;
            background-image: radial-gradient(circle at 100% 0%, rgba(255,201,0,.22), transparent 55%);
            padding: 20px;
            position: relative;
            overflow: hidden;
            min-height: 148px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .hero-ribbon {
            position: absolute;
            top: 14px;
            right: -30px;
            background: #ff3b30;
            color: #fff;
            font-size: 8px;
            font-weight: 800;
            padding: 3px 30px;
            transform: rotate(45deg);
            letter-spacing: .3px;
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
        }

        .hero-title {
            color: #fff;
            font-size: 20px;
            font-weight: 800;
            margin-top: 10px;
            max-width: 78%;
            line-height: 1.2;
        }

        .hero-sub {
            color: rgba(255, 255, 255, .5);
            font-size: 10px;
            margin-top: 5px;
            max-width: 85%;
        }

        .hero-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
        }

        .hero-countdown {
            display: flex;
            gap: 5px;
        }

        .hero-countdown .unit {
            background: rgba(255, 255, 255, .08);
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
            color: rgba(255, 255, 255, .4);
            font-size: 6px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .hero-code-btn {
            border: none;
            background: #ffc900;
            color: #171717;
            font-family: inherit;
            font-size: 10.5px;
            font-weight: 800;
            padding: 9px 14px;
            border-radius: 11px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }

        .hero-code-btn:active {
            transform: scale(.96);
        }

        .hero-code-btn.copied {
            background: #23c46a;
            color: #fff;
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
           VOUCHER LIST
        ========================= */

        .menu-section {
            padding: 17px 18px 0;
        }

        .menu-grid {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }


        /* =========================
           VOUCHER CARD (ticket style, foodpanda-inspired)
        ========================= */

        .voucher-card {
            display: flex;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .05);
            position: relative;
            overflow: visible;
        }

        .voucher-card.sold-out {
            opacity: .55;
        }

        .voucher-left {
            width: 84px;
            flex-shrink: 0;
            background: #171717;
            border-radius: 16px 0 0 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 10px 6px;
            position: relative;
            text-align: center;
        }

        .voucher-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(255, 201, 0, .14);
            color: #ffc900;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .voucher-big {
            color: #ffc900;
            font-size: 19px;
            font-weight: 800;
            line-height: 1;
        }

        .voucher-off-label {
            color: rgba(255, 255, 255, .5);
            font-size: 7.5px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        /* perforated ticket divider */

        .voucher-notch {
            position: absolute;
            right: -8px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #e9e9e6;
            z-index: 2;
        }

        .voucher-notch.top {
            top: -8px;
        }

        .voucher-notch.bottom {
            bottom: -8px;
        }

        .voucher-dashed-line {
            position: absolute;
            top: 10px;
            bottom: 10px;
            right: 0;
            border-right: 2px dashed #3a3a37;
        }

        .voucher-right {
            flex: 1;
            padding: 12px 13px 12px 16px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .voucher-top-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .voucher-top-row h3 {
            font-size: 13px;
            color: #171717;
            font-weight: 800;
            line-height: 1.3;
        }

        .favorite-btn {
            border: none;
            background: transparent;
            color: #ccc;
            font-size: 14px;
            cursor: pointer;
            flex-shrink: 0;
            padding: 2px;
        }

        .favorite-btn.active {
            color: #ff3b30;
        }

        .voucher-desc {
            margin-top: 3px;
            color: #999;
            font-size: 9.5px;
            line-height: 1.4;
        }

        .voucher-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 7px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f5f5f2;
            color: #6b6b6b;
            font-size: 8px;
            font-weight: 700;
            padding: 4px 7px;
            border-radius: 7px;
        }

        .chip.urgent {
            background: #fdeceb;
            color: #d94b40;
            animation: pulse-badge 1.4s infinite;
        }

        @keyframes pulse-badge {
            0%, 100% { opacity: 1; }
            50% { opacity: .55; }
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

        .voucher-bottom {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 9px;
        }

        .code-chip {
            border: 1.5px dashed #ddd;
            background: #fafafa;
            color: #171717;
            font-family: inherit;
            font-size: 9px;
            font-weight: 800;
            padding: 7px 9px;
            border-radius: 9px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: .2s;
            flex: 1;
            min-width: 0;
        }

        .code-chip:hover {
            border-color: #ffc900;
        }

        .code-chip.copied {
            background: #23c46a;
            border-color: #23c46a;
            color: #fff;
        }

        .details-toggle {
            border: none;
            background: transparent;
            color: #999;
            font-size: 9px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 7px 4px;
            flex-shrink: 0;
        }

        .details-toggle i {
            transition: transform .25s;
        }

        .details-toggle.open i {
            transform: rotate(180deg);
        }

        .add-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 10px;
            background: #ffc900;
            color: #171717;
            font-size: 14px;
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

        .voucher-terms-panel {
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s ease;
        }

        .voucher-terms-panel.open {
            max-height: 160px;
        }

        .voucher-terms-inner {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #eee;
            font-size: 9.5px;
            line-height: 1.6;
            color: #8a8a8a;
        }

        .voucher-terms-inner strong {
            display: block;
            color: #555;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .sold-out-ribbon {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #171717;
            color: #fff;
            font-size: 7.5px;
            font-weight: 800;
            padding: 4px 8px;
            border-radius: 7px;
            z-index: 3;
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

            .voucher-left {
                width: 72px;
            }

            .voucher-right {
                padding: 11px 11px 11px 14px;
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
             HERO OFFER BANNER
        ========================= -->

        @if(isset($offers) && count($offers) > 0)

            <div class="hero-wrapper">

                <div class="hero-track" id="heroTrack">

                    @foreach($offers->take(5) as $index => $offer)

                        @php

                            $offerTitle = trim((string) ($offer->title ?? $offer->name ?? 'Special Offer'));

                            $offerCode = trim((string) ($offer->code ?? 'DEAL' . ($index + 1)));

                            $offerDiscountLabel = trim(
                                (string) (
                                    $offer->discount_label
                                    ?? (isset($offer->discount) ? $offer->discount . '% OFF' : 'Special Price')
                                )
                            );

                            $expiresAtRaw = $offer->expires_at ?? $offer->valid_until ?? null;

                            $expiresTimestamp = $expiresAtRaw
                                ? \Illuminate\Support\Carbon::parse($expiresAtRaw)->timestamp * 1000
                                : null;

                        @endphp

                        <div
                            class="hero-card"
                            data-countdown="{{ $expiresTimestamp }}"
                        >

                            <span class="hero-ribbon">HOT DEAL</span>

                            <span class="hero-tag">
                                <i class="fa-solid fa-bolt"></i>
                                {{ $offerDiscountLabel }}
                            </span>

                            <div class="hero-title">
                                {{ $offerTitle }}
                            </div>

                            <div class="hero-sub">
                                {{ $offer->short_description ?? 'Apply the code below at checkout' }}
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
             VOUCHER LIST
        ========================= -->

        <div class="menu-section">

            <div class="menu-grid" id="menuGrid">


                @if(isset($offers) && count($offers) > 0)


                    @foreach($offers as $offer)

                        @php

                            $offerName = trim((string) ($offer->title ?? $offer->name ?? 'Special Offer'));

                            $offerCategory = trim(
                                (string) (
                                    $offer->category->name
                                    ?? $offer->category
                                    ?? 'Discount'
                                )
                            );

                            $offerCategoryLower = strtolower($offerCategory);

                            $categoryIcon = 'fa-tags';

                            if (str_contains($offerCategoryLower, 'combo')) {
                                $categoryIcon = 'fa-layer-group';
                            } elseif (str_contains($offerCategoryLower, 'bogo')) {
                                $categoryIcon = 'fa-gift';
                            } elseif (str_contains($offerCategoryLower, 'delivery')) {
                                $categoryIcon = 'fa-truck-fast';
                            } elseif (str_contains($offerCategoryLower, 'weekend')) {
                                $categoryIcon = 'fa-calendar-days';
                            }

                            $offerCode = trim((string) ($offer->code ?? ''));

                            $bigLabel = trim((string) ($offer->discount_label ?? (isset($offer->discount) ? $offer->discount . '%' : 'DEAL')));

                            $offLabel = 'OFF';

                            if (str_contains(strtoupper($bigLabel), 'FREE')) {
                                $offLabel = 'DELIVERY';
                            } elseif (str_contains(strtoupper($bigLabel), 'B1G1') || str_contains($offerCategoryLower, 'bogo')) {
                                $offLabel = 'BUY 1 GET 1';
                            }

                            $offerDescription = trim((string) ($offer->description ?? $offer->short_description ?? 'Grab this deal before it ends.'));

                            $terms = trim((string) ($offer->terms ?? $offer->conditions ?? 'Cannot be combined with other offers. One use per customer. Valid on select items only. Subject to availability.'));

                            $isAvailable = isset($offer->available) ? (bool) $offer->available : true;

                            $minSpend = $offer->min_spend ?? null;

                            $usageLimit = $offer->usage_limit ?? null;
                            $usedCount = $offer->used_count ?? 0;
                            $usagePercent = $usageLimit ? min(100, round(($usedCount / max($usageLimit, 1)) * 100)) : null;
                            $isSoldOut = $usageLimit ? ($usedCount >= $usageLimit) : false;

                            $expiresAtRaw = $offer->expires_at ?? $offer->valid_until ?? null;

                            $expiresTimestamp = $expiresAtRaw
                                ? \Illuminate\Support\Carbon::parse($expiresAtRaw)->timestamp * 1000
                                : null;

                            $isExpiringSoon = $expiresAtRaw
                                ? \Illuminate\Support\Carbon::parse($expiresAtRaw)->diffInHours(now()) <= 24
                                : false;

                            $cardUid = 'voucher-' . ($offer->id ?? $loop->index);

                        @endphp


                        <div
                            class="voucher-card food-item @if($isSoldOut) sold-out @endif"
                            data-name="{{ strtolower($offerName) }}"
                            data-category="{{ $offerCategoryLower }}"
                            data-available="{{ ($isAvailable && !$isSoldOut) ? 1 : 0 }}"
                        >

                            @if($isSoldOut)

                                <span class="sold-out-ribbon">FULLY CLAIMED</span>

                            @elseif(!$isAvailable)

                                <span class="sold-out-ribbon">UNAVAILABLE</span>

                            @endif


                            <div class="voucher-left">

                                <div class="voucher-notch top"></div>

                                <div class="voucher-icon">
                                    <i class="fa-solid {{ $categoryIcon }}"></i>
                                </div>

                                <div class="voucher-big">
                                    {{ $bigLabel }}
                                </div>

                                <div class="voucher-off-label">
                                    {{ $offLabel }}
                                </div>

                                <div class="voucher-notch bottom"></div>

                                <div class="voucher-dashed-line"></div>

                            </div>


                            <div class="voucher-right">

                                <div class="voucher-top-row">

                                    <h3>
                                        {{ $offerName }}
                                    </h3>

                                    <button
                                        type="button"
                                        class="favorite-btn"
                                        onclick="toggleFavorite(this)"
                                    >
                                        <i class="fa-regular fa-heart"></i>
                                    </button>

                                </div>


                                <div class="voucher-desc">
                                    {{ $offerDescription }}
                                </div>


                                <div class="voucher-chips">

                                    @if($minSpend)

                                        <span class="chip">
                                            <i class="fa-solid fa-wallet"></i>
                                            Min PKR {{ number_format((float) $minSpend) }}
                                        </span>

                                    @endif


                                    @if($expiresTimestamp)

                                        <span
                                            class="chip @if($isExpiringSoon) urgent @endif"
                                            data-countdown-inline="{{ $expiresTimestamp }}"
                                        >
                                            <i class="fa-solid fa-clock"></i>
                                            <span class="cdi-text">--</span>
                                        </span>

                                    @endif

                                </div>


                                @if($usageLimit)

                                    <div class="progress-track">
                                        <div class="progress-fill" style="width:{{ $usagePercent }}%;"></div>
                                    </div>

                                    <div class="progress-label">
                                        {{ $usedCount }} / {{ $usageLimit }} claimed
                                    </div>

                                @endif


                                <div class="voucher-bottom">

                                    @if($offerCode !== '')

                                        <button
                                            type="button"
                                            class="code-chip"
                                            onclick="copyCode({{ Js::from($offerCode) }}, this)"
                                        >
                                            <i class="fa-regular fa-copy"></i>
                                            {{ $offerCode }}
                                        </button>

                                    @endif


                                    <button
                                        type="button"
                                        class="details-toggle"
                                        onclick="toggleTerms(this, '{{ $cardUid }}')"
                                    >
                                        Details
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>


                                    <button
                                        type="button"
                                        class="add-btn"

                                        @if(!$isAvailable || $isSoldOut)
                                            disabled
                                        @endif

                                        onclick="addToCart(
                                            {{ Js::from($offerName) }},
                                            {{ (float) ($offer->price ?? 0) }}
                                        )"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                    </button>

                                </div>


                                <div class="voucher-terms-panel" id="terms-{{ $cardUid }}">

                                    <div class="voucher-terms-inner">
                                        <strong>Terms &amp; conditions</strong>
                                        {{ $terms }}
                                    </div>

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
       EXPAND / COLLAPSE TERMS
    ========================= */

    function toggleTerms(button, uid) {

        const panel = document.getElementById("terms-" + uid);

        if (!panel) return;

        const isOpen = panel.classList.toggle("open");

        button.classList.toggle("open", isOpen);

        button.innerHTML = isOpen
            ? 'Hide <i class="fa-solid fa-chevron-down"></i>'
            : 'Details <i class="fa-solid fa-chevron-down"></i>';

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


        // Inline chip countdowns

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
