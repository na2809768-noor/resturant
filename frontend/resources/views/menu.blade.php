<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Menu</title>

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
           SEARCH
        ========================= */

        .search-wrapper {
            padding: 0 18px;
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
           MENU GRID
        ========================= */

        .menu-section {
            padding: 17px 18px 0;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }


        /* =========================
           FOOD CARD
        ========================= */

        .food-card {
            background: #fff;
            border: 1px solid #ededeb;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
            transition: .2s;
            position: relative;
        }

        .food-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .07);
        }

        .food-image-wrap {
            height: 135px;
            width: 100%;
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
            transition: transform .3s ease;
        }

        .food-card:hover .food-image {
            transform: scale(1.04);
        }

        .favorite-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 31px;
            height: 31px;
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

        .available-badge {
            position: absolute;
            left: 8px;
            bottom: 8px;
            padding: 5px 7px;
            border-radius: 8px;
            background: #fff;
            color: #23823b;
            font-size: 8px;
            font-weight: 800;
            z-index: 2;
        }

        .unavailable-badge {
            position: absolute;
            left: 8px;
            bottom: 8px;
            padding: 5px 7px;
            border-radius: 8px;
            background: #fff;
            color: #e04444;
            font-size: 8px;
            font-weight: 800;
            z-index: 2;
        }

        .food-info {
            padding: 11px;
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
            margin-top: 4px;
            color: #999;
            font-size: 9px;
        }

        .food-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
            color: #888;
            font-size: 9px;
        }

        .rating {
            color: #d99d00;
            font-weight: 800;
        }

        .food-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 10px;
        }

        .price {
            color: #171717;
            font-size: 14px;
            font-weight: 800;
        }

        .add-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 10px;
            background: #ffc900;
            color: #171717;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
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
            grid-column: 1 / -1;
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

            .menu-grid {
                gap: 8px;
            }

            .food-image-wrap {
                height: 115px;
            }

            .food-info {
                padding: 9px;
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
                <h1>Our Menu</h1>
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

            <h2>Find your favourite food</h2>

            <p>
                Fresh food, delicious flavours and
                something for every craving.
            </p>

        </div>


        <!-- =========================
             SEARCH
        ========================= -->

        <div class="search-wrapper">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass search-icon"></i>

                <input
                    type="text"
                    id="menuSearch"
                    placeholder="Search food or category..."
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
                    All items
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
                    data-category="burger"
                    onclick="filterCategory('burger', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-burger"></i>
                    </div>

                    <span>Burgers</span>
                </div>


                <div
                    class="category"
                    data-category="pizza"
                    onclick="filterCategory('pizza', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-pizza-slice"></i>
                    </div>

                    <span>Pizza</span>
                </div>


                <div
                    class="category"
                    data-category="chicken"
                    onclick="filterCategory('chicken', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-drumstick-bite"></i>
                    </div>

                    <span>Chicken</span>
                </div>


                <div
                    class="category"
                    data-category="fast food"
                    onclick="filterCategory('fast food', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-hotdog"></i>
                    </div>

                    <span>Fast Food</span>
                </div>


                <div
                    class="category"
                    data-category="drinks"
                    onclick="filterCategory('drinks', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-glass-water"></i>
                    </div>

                    <span>Drinks</span>
                </div>


                <div
                    class="category"
                    data-category="desserts"
                    onclick="filterCategory('desserts', this)"
                >
                    <div class="category-icon">
                        <i class="fa-solid fa-ice-cream"></i>
                    </div>

                    <span>Desserts</span>
                </div>

            </div>

        </div>


        <!-- =========================
             MENU ITEMS
        ========================= -->

        <div class="menu-section">

            <div class="menu-grid" id="menuGrid">


                @if(isset($foods) && count($foods) > 0)


                    @foreach($foods as $food)

                        @php

                            /*
                             * ==========================================
                             * FOOD IMAGE HANDLING
                             * ==========================================
                             *
                             * 1. Agar DB mein full URL hai:
                             *    https://....
                             *    direct use hoga.
                             *
                             * 2. Agar DB mein:
                             *    foods/pizza.jpg
                             *    hai to:
                             *    /storage/foods/pizza.jpg
                             *
                             * 3. Agar DB mein:
                             *    storage/foods/pizza.jpg
                             *    hai to double storage nahi lagega.
                             *
                             * 4. Agar image missing hai to food name/category
                             *    ke according different fallback image milegi.
                             */

                            $rawImage = trim((string) ($food->image ?? ''));

                            $foodName = trim((string) ($food->name ?? 'Food Item'));

                            $foodCategory = trim(
                                (string) (
                                    $food->category->name
                                    ?? $food->category
                                    ?? 'Food'
                                )
                            );

                            $foodNameLower = strtolower($foodName);
                            $foodCategoryLower = strtolower($foodCategory);


                            /*
                             * DEFAULT FOOD IMAGE
                             */

                            $fallbackImage =
                                'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=85';


                            /*
                             * BURGER IMAGE
                             */

                            if (
                                str_contains($foodNameLower, 'burger') ||
                                str_contains($foodCategoryLower, 'burger')
                            ) {

                                $fallbackImage =
                                    'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=85';

                            }


                            /*
                             * PIZZA IMAGE
                             */

                            elseif (
                                str_contains($foodNameLower, 'pizza') ||
                                str_contains($foodCategoryLower, 'pizza')
                            ) {

                                $fallbackImage =
                                    'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=900&q=85';

                            }


                            /*
                             * CHICKEN IMAGE
                             */

                            elseif (
                                str_contains($foodNameLower, 'chicken') ||
                                str_contains($foodCategoryLower, 'chicken')
                            ) {

                                $fallbackImage =
                                    'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=900&q=85';

                            }


                            /*
                             * DRINK IMAGE
                             */

                            elseif (
                                str_contains($foodNameLower, 'drink') ||
                                str_contains($foodNameLower, 'juice') ||
                                str_contains($foodNameLower, 'shake') ||
                                str_contains($foodNameLower, 'cola') ||
                                str_contains($foodNameLower, 'pepsi') ||
                                str_contains($foodNameLower, 'water') ||
                                str_contains($foodCategoryLower, 'drink')
                            ) {

                                $fallbackImage =
                                    'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=900&q=85';

                            }


                            /*
                             * DESSERT / CAKE / LAVA CAKE IMAGE
                             */

                            elseif (
                                str_contains($foodNameLower, 'lava') ||
                                str_contains($foodNameLower, 'cake') ||
                                str_contains($foodNameLower, 'brownie') ||
                                str_contains($foodNameLower, 'chocolate') ||
                                str_contains($foodNameLower, 'dessert') ||
                                str_contains($foodCategoryLower, 'dessert')
                            ) {

                                $fallbackImage =
                                    'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85';

                            }


                            /*
                             * FINAL IMAGE URL
                             */

                            if ($rawImage !== '') {

                                if (
                                    filter_var($rawImage, FILTER_VALIDATE_URL)
                                ) {

                                    /*
                                     * Full URL
                                     */

                                    $imageUrl = $rawImage;

                                }

                                elseif (
                                    str_starts_with(
                                        ltrim($rawImage, '/'),
                                        'storage/'
                                    )
                                ) {

                                    /*
                                     * Already contains storage/
                                     */

                                    $imageUrl = asset(
                                        ltrim($rawImage, '/')
                                    );

                                }

                                else {

                                    /*
                                     * Normal Laravel storage path
                                     */

                                    $imageUrl = asset(
                                        'storage/' . ltrim($rawImage, '/')
                                    );

                                }

                            }

                            else {

                                /*
                                 * No DB image
                                 */

                                $imageUrl = $fallbackImage;

                            }


                            $foodPrice = $food->price ?? 0;


                            $isAvailable =
                                isset($food->available)
                                ? (bool) $food->available
                                : true;

                        @endphp


                        <div
                            class="food-card food-item"
                            data-name="{{ strtolower($foodName) }}"
                            data-category="{{ strtolower($foodCategory) }}"
                            data-available="{{ $isAvailable ? 1 : 0 }}"
                        >


                            <!-- IMAGE -->

                            <div class="food-image-wrap">

                                <img
                                    class="food-image"
                                    src="{{ $imageUrl }}"
                                    alt="{{ $foodName }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
                                >


                                <!-- FAVORITE -->

                                <button
                                    type="button"
                                    class="favorite-btn"
                                    onclick="toggleFavorite(this)"
                                >
                                    <i class="fa-regular fa-heart"></i>
                                </button>


                                <!-- AVAILABILITY -->

                                @if($isAvailable)

                                    <span class="available-badge">
                                        Available
                                    </span>

                                @else

                                    <span class="unavailable-badge">
                                        Unavailable
                                    </span>

                                @endif

                            </div>


                            <!-- FOOD INFO -->

                            <div class="food-info">

                                <h3>
                                    {{ $foodName }}
                                </h3>


                                <div class="food-category">
                                    {{ $foodCategory }}
                                </div>


                                <div class="food-meta">

                                    <span class="rating">
                                        ★ {{ $food->rating ?? '4.8' }}
                                    </span>

                                    <span>•</span>

                                    <span>
                                        {{ $food->time ?? '20-30 min' }}
                                    </span>

                                </div>


                                <div class="food-bottom">

                                    <span class="price">
                                        PKR {{ number_format((float) $foodPrice) }}
                                    </span>


                                    <button
                                        type="button"
                                        class="add-btn"

                                        @if(!$isAvailable)
                                            disabled
                                        @endif

                                        onclick="addToCart(
                                            {{ Js::from($foodName) }},
                                            {{ (float) $foodPrice }}
                                        )"
                                    >
                                        +
                                    </button>

                                </div>

                            </div>

                        </div>

                    @endforeach


                @else


                    <!-- EMPTY DATABASE -->

                    <div
                        class="no-results show"
                        style="grid-column:1/-1;"
                    >

                        <i class="fa-solid fa-utensils"></i>

                        <h3>
                            No food available
                        </h3>

                        <p>
                            No menu items have been added yet.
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
                        No food found
                    </h3>

                    <p>
                        Try another food name or category.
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
            class="nav-item active"
        >

            <i class="fa-solid fa-utensils"></i>

            <span>
                Menu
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
            onclick="showToast('Orders page coming soon')"
        >

            <i class="fa-solid fa-receipt"></i>

            <span>
                Orders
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


    /* =========================
       ADD TO CART
    ========================= */

    function addToCart(name, price) {

        const existing =
            cart.find(item => item.name === name);

        if (existing) {

            existing.quantity++;

        } else {

            cart.push({
                name: name,
                price: Number(price),
                quantity: 1
            });

        }

        updateCart();

        showToast(name + " added to cart");
    }


    /* =========================
       UPDATE CART
    ========================= */

    function updateCart() {

        const totalQuantity =
            cart.reduce(
                (total, item) =>
                    total + item.quantity,
                0
            );


        document.getElementById(
            "cartBadge"
        ).innerText = totalQuantity;


        document.getElementById(
            "bottomCartBadge"
        ).innerText = totalQuantity;


        renderCart();
    }


    /* =========================
       RENDER CART
    ========================= */

    function renderCart() {

        const container =
            document.getElementById("cartContent");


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


        let html = `
            <div class="cart-items">
        `;


        cart.forEach(function(item) {

            const itemTotal =
                item.price * item.quantity;

            total += itemTotal;


            html += `
                <div class="cart-item">

                    <div>

                        <div class="cart-item-name">
                            ${item.name}
                        </div>

                        <div style="
                            font-size:9px;
                            color:#999;
                            margin-top:3px;
                        ">
                            Qty: ${item.quantity}
                        </div>

                    </div>

                    <div class="cart-item-price">
                        PKR ${itemTotal.toLocaleString()}
                    </div>

                </div>
            `;

        });


        html += `
            </div>

            <div class="cart-footer">

                <div class="total-row">

                    <span>
                        Total
                    </span>

                    <span>
                        PKR ${total.toLocaleString()}
                    </span>

                </div>


                <button
                    type="button"
                    class="checkout-btn"
                    onclick="checkout()"
                >
                    Proceed to Checkout
                </button>

            </div>
        `;


        container.innerHTML = html;
    }


    /* =========================
       CART OPEN / CLOSE
    ========================= */

    function openCart() {

        document
            .getElementById("cartOverlay")
            .classList.add("show");

    }


    function closeCart() {

        document
            .getElementById("cartOverlay")
            .classList.remove("show");

    }


    document
        .getElementById("cartOverlay")
        .addEventListener(
            "click",
            function(event) {

                if (event.target === this) {

                    closeCart();

                }

            }
        );


    /* =========================
       CHECKOUT
    ========================= */

    function checkout() {

        if (cart.length === 0) {

            showToast("Your cart is empty");

            return;
        }


        showToast(
            "Checkout will be connected next"
        );

    }


    /* =========================
       FAVORITE
    ========================= */

    function toggleFavorite(button) {

        button.classList.toggle("active");


        const icon =
            button.querySelector("i");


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
       SEARCH
    ========================= */

    const searchInput =
        document.getElementById("menuSearch");


    searchInput.addEventListener(
        "input",
        function() {

            const keyword =
                this.value
                    .toLowerCase()
                    .trim();


            if (keyword.length > 0) {

                document
                    .getElementById("clearSearch")
                    .classList.add("show");

            } else {

                document
                    .getElementById("clearSearch")
                    .classList.remove("show");

            }


            filterItems(keyword);

        }
    );


    /* =========================
       FILTER ITEMS
    ========================= */

    function filterItems(keyword = "") {

        const items =
            document.querySelectorAll(".food-item");


        let visible = 0;


        items.forEach(function(item) {

            const name =
                (
                    item.dataset.name || ""
                ).toLowerCase();


            const category =
                (
                    item.dataset.category || ""
                ).toLowerCase();


            if (
                keyword === "" ||
                name.includes(keyword) ||
                category.includes(keyword)
            ) {

                item.style.display = "";

                visible++;

            } else {

                item.style.display = "none";

            }

        });


        const noResults =
            document.getElementById("noResults");


        if (visible === 0) {

            noResults.classList.add("show");

        } else {

            noResults.classList.remove("show");

        }


        document.getElementById(
            "resultCount"
        ).innerText =
            visible +
            (
                visible === 1
                    ? " item"
                    : " items"
            );

    }


    /* =========================
       CLEAR SEARCH
    ========================= */

    function clearSearch() {

        searchInput.value = "";


        document
            .getElementById("clearSearch")
            .classList.remove("show");


        filterItems("");

    }


    /* =========================
       CATEGORY FILTER
    ========================= */

    function filterCategory(category, button) {

        document
            .querySelectorAll(".category")
            .forEach(function(item) {

                item.classList.remove("active");

            });


        button.classList.add("active");


        const items =
            document.querySelectorAll(".food-item");


        let visible = 0;


        items.forEach(function(item) {

            const itemCategory =
                (
                    item.dataset.category || ""
                ).toLowerCase();


            if (
                category === "all" ||
                itemCategory.includes(category)
            ) {

                item.style.display = "";

                visible++;

            } else {

                item.style.display = "none";

            }

        });


        searchInput.value = "";


        document
            .getElementById("clearSearch")
            .classList.remove("show");


        document.getElementById(
            "resultCount"
        ).innerText =
            visible +
            (
                visible === 1
                    ? " item"
                    : " items"
            );


        const noResults =
            document.getElementById("noResults");


        if (visible === 0) {

            noResults.classList.add("show");

        } else {

            noResults.classList.remove("show");

        }

    }


    /* =========================
       SHOW ALL
    ========================= */

    function showAllItems() {

        document
            .querySelectorAll(".category")
            .forEach(function(item) {

                item.classList.remove("active");

            });


        const allCategory =
            document.querySelector(
                '.category[data-category="all"]'
            );


        if (allCategory) {

            allCategory.classList.add("active");

        }


        clearSearch();

    }


    /* =========================
       HOME
    ========================= */

    function goHome() {

        window.location.href = "/home";

    }


    /* =========================
       TOAST
    ========================= */

    let toastTimer;


    function showToast(message) {

        const toast =
            document.getElementById("toast");


        toast.innerText = message;


        toast.classList.add("show");


        clearTimeout(toastTimer);


        toastTimer =
            setTimeout(
                function() {

                    toast.classList.remove("show");

                },
                2200
            );

    }


    /* =========================
       INITIAL STATE
    ========================= */

    document.addEventListener(
        "DOMContentLoaded",
        function() {

            const foodItems =
                document.querySelectorAll(".food-item");


            const resultCount =
                document.getElementById("resultCount");


            if (resultCount) {

                resultCount.innerText =
                    foodItems.length +
                    (
                        foodItems.length === 1
                            ? " item"
                            : " items"
                    );

            }


            updateCart();

        }
    );

</script>


</body>
</html>