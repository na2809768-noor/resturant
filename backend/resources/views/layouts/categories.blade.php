
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Categories</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: "DM Sans", sans-serif;
    background: #f5f6f4;
    color: #171717;
}

button,
input,
select,
textarea {
    font-family: inherit;
}

button {
    cursor: pointer;
}

a {
    text-decoration: none;
    color: inherit;
}

:root {
    --yellow: #ffc900;
    --yellow-dark: #e9ad00;
    --yellow-light: #fff7d5;
    --black: #171717;
    --dark-text: #292c2a;
    --gray-text: #858985;
    --light-text: #a2a6a2;
    --background: #f5f6f4;
    --white: #ffffff;
    --border: #e7e9e6;
    --green: #45a45f;
    --red: #d95d4c;
}


/* SIDEBAR */

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 255px;
    height: 100vh;
    background: #ffffff;
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    z-index: 1000;
    transition: transform 0.3s ease;
}

.logo-area {
    height: 82px;
    display: flex;
    align-items: center;
    padding: 0 22px;
    border-bottom: 1px solid #eeeeec;
}

.logo-icon {
    width: 43px;
    height: 43px;
    background: var(--yellow);
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 11px;
    box-shadow: 0 7px 18px rgba(255, 201, 0, 0.20);
}

.logo-icon i {
    font-size: 18px;
    color: var(--black);
}

.logo-text {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.7px;
}

.logo-text span {
    color: var(--yellow-dark);
}

.logo-subtitle {
    display: block;
    color: #a0a49f;
    font-size: 8px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    margin-top: 2px;
}

.sidebar-navigation {
    flex: 1;
    padding: 25px 13px;
    overflow-y: auto;
}

.navigation-title {
    padding: 0 12px;
    margin-bottom: 10px;
    color: #a3a7a3;
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.4px;
}

.navigation {
    list-style: none;
}

.navigation li {
    margin-bottom: 5px;
}

.navigation-link {
    height: 45px;
    display: flex;
    align-items: center;
    padding: 0 13px;
    border-radius: 12px;
    color: #777c78;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.navigation-link i {
    width: 22px;
    margin-right: 12px;
    text-align: center;
    font-size: 14px;
}

.navigation-link:hover {
    background: #fff8dd;
    color: var(--black);
}

.navigation-link.active {
    background: var(--yellow);
    color: var(--black);
    box-shadow: 0 7px 18px rgba(255, 201, 0, 0.20);
}

.navigation-link.active i {
    color: var(--black);
}

.sidebar-profile {
    padding: 14px;
    border-top: 1px solid #eeeeec;
}

.profile-box {
    display: flex;
    align-items: center;
    background: #f7f8f6;
    border-radius: 13px;
    padding: 10px;
}

.profile-avatar {
    width: 39px;
    height: 39px;
    border-radius: 50%;
    background: var(--yellow);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 800;
    margin-right: 9px;
}

.profile-details strong {
    display: block;
    font-size: 11px;
    color: var(--dark-text);
}

.profile-details span {
    display: block;
    color: #999d99;
    font-size: 8px;
    margin-top: 3px;
}


/* MAIN */

.main-content {
    margin-left: 255px;
    min-height: 100vh;
}


/* TOPBAR */

.topbar {
    height: 76px;
    background: #ffffff;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    position: sticky;
    top: 0;
    z-index: 500;
}

.page-title h1 {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.page-title p {
    font-size: 10px;
    color: var(--gray-text);
    margin-top: 3px;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 11px;
}

.search-box {
    width: 220px;
    height: 39px;
    background: #f7f8f6;
    border: 1px solid #e6e8e5;
    border-radius: 11px;
    display: flex;
    align-items: center;
    padding: 0 12px;
}

.search-box i {
    color: #a0a49f;
    font-size: 12px;
    margin-right: 8px;
}

.search-box input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    font-size: 10px;
    color: #333;
}

.notification-button {
    width: 39px;
    height: 39px;
    border: 1px solid #e6e8e5;
    background: #ffffff;
    border-radius: 11px;
    color: #6d726e;
    position: relative;
}

.notification-button:hover {
    background: #fff9df;
}

.notification-dot {
    position: absolute;
    top: 7px;
    right: 7px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #ef5544;
    border: 2px solid #ffffff;
}

.top-profile {
    display: flex;
    align-items: center;
    gap: 9px;
    padding-left: 5px;
}

.top-avatar {
    width: 39px;
    height: 39px;
    border-radius: 50%;
    background: var(--yellow);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 800;
}

.top-profile-info strong {
    display: block;
    font-size: 11px;
}

.top-profile-info span {
    display: block;
    color: #999d99;
    font-size: 8px;
    margin-top: 2px;
}

.mobile-menu-button {
    display: none;
    width: 39px;
    height: 39px;
    border: none;
    background: var(--yellow);
    border-radius: 10px;
    font-size: 15px;
}


/* CONTENT */

.categories-content {
    padding: 28px 30px 45px;
}

.categories-intro {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 23px;
}

.categories-intro h2 {
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.6px;
}

.categories-intro p {
    color: var(--gray-text);
    font-size: 10px;
    margin-top: 5px;
}

.add-category-button {
    border: none;
    background: var(--yellow);
    color: #111;
    height: 41px;
    padding: 0 18px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 7px;
    transition: 0.2s;
}

.add-category-button:hover {
    background: var(--yellow-dark);
}


/* STATS */

.category-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}

.category-stat {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 18px;
    min-height: 110px;
    transition: 0.2s;
}

.category-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.stat-label {
    color: #858985;
    font-size: 9px;
    font-weight: 700;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: var(--yellow-light);
    color: var(--yellow-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.stat-number {
    font-size: 23px;
    font-weight: 800;
    margin-top: 12px;
}

.stat-note {
    color: #a0a3a0;
    font-size: 8px;
    margin-top: 3px;
}


/* PANEL */

.category-panel {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 17px;
    overflow: hidden;
}

.category-panel-header {
    min-height: 68px;
    padding: 16px 20px;
    border-bottom: 1px solid #eef0ed;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.category-panel-header h3 {
    font-size: 13px;
    font-weight: 800;
}

.category-panel-header h3 span {
    color: #999d99;
    font-size: 8px;
    margin-left: 5px;
}

.category-search {
    width: 215px;
    height: 35px;
    background: #f7f8f6;
    border: 1px solid #e9ebe8;
    border-radius: 9px;
    display: flex;
    align-items: center;
    padding: 0 11px;
}

.category-search i {
    color: #999d99;
    font-size: 10px;
    margin-right: 7px;
}

.category-search input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    font-size: 9px;
}


/* GRID */

.category-grid {
    padding: 20px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
}

.category-card {
    border: 1px solid #e7e9e6;
    border-radius: 16px;
    overflow: hidden;
    background: #ffffff;
    position: relative;
    transition: all 0.25s ease;
}

.category-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(0,0,0,0.08);
    border-color: #dedfdc;
}

.category-image {
    height: 155px;
    position: relative;
    overflow: hidden;
    background: #f0f1ef;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.06);
}

.category-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.45), transparent 60%);
}

.category-badge {
    position: absolute;
    left: 12px;
    bottom: 11px;
    z-index: 2;
    background: rgba(255,255,255,0.93);
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 8px;
    font-weight: 800;
    color: #222;
}

.category-menu {
    position: absolute;
    right: 11px;
    top: 11px;
    z-index: 5;
    width: 32px;
    height: 32px;
    border: none;
    background: rgba(255,255,255,0.94);
    border-radius: 9px;
    color: #555;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.10);
}

.category-menu:hover {
    background: var(--yellow);
}

.category-card-body {
    padding: 16px;
}

.category-card h4 {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 5px;
}

.category-description {
    color: #969a96;
    font-size: 9px;
    line-height: 1.55;
    min-height: 29px;
}

.category-bottom {
    border-top: 1px solid #eeeeec;
    margin-top: 14px;
    padding-top: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.item-count {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #666a66;
    font-size: 9px;
    font-weight: 700;
}

.item-count i {
    color: var(--yellow-dark);
    font-size: 10px;
}

.category-status {
    font-size: 8px;
    font-weight: 700;
    padding: 5px 9px;
    border-radius: 20px;
}

.category-status.active {
    background: #e9f7ed;
    color: #398451;
}

.category-status.inactive {
    background: #ffeaea;
    color: #bd5145;
}


/* DROPDOWN */

.card-dropdown {
    display: none;
    position: absolute;
    right: 12px;
    top: 48px;
    width: 120px;
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 10px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    z-index: 20;
    overflow: hidden;
}

.card-dropdown.show {
    display: block;
}

.card-dropdown button {
    width: 100%;
    height: 36px;
    border: none;
    background: #ffffff;
    text-align: left;
    padding: 0 11px;
    font-size: 9px;
    color: #555;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-dropdown button:hover {
    background: #fff8d8;
}

.card-dropdown .delete-option {
    color: #d45549;
}


/* MODAL */

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.48);
    z-index: 2000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-overlay.show {
    display: flex;
}

.modal {
    width: 470px;
    max-width: 100%;
    background: white;
    border-radius: 17px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.20);
    overflow: hidden;
}

.modal-header {
    padding: 18px 20px;
    border-bottom: 1px solid #eeeeec;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.modal-header h3 {
    font-size: 14px;
    font-weight: 800;
}

.close-modal {
    width: 31px;
    height: 31px;
    border: none;
    background: #f4f5f3;
    border-radius: 8px;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-body {
    padding: 21px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    color: #575b57;
    font-size: 9px;
    font-weight: 700;
    margin-bottom: 6px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    border: 1px solid #e2e4e1;
    background: #fafbfa;
    border-radius: 8px;
    outline: none;
    font-size: 10px;
    padding: 0 11px;
}

.form-group input,
.form-group select {
    height: 39px;
}

.form-group textarea {
    height: 75px;
    padding-top: 10px;
    resize: none;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--yellow-dark);
    background: white;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 20px;
}

.cancel-button {
    height: 38px;
    padding: 0 15px;
    border: 1px solid #dedfdd;
    background: white;
    border-radius: 8px;
    font-size: 9px;
    font-weight: 700;
    color: #666;
}

.save-button {
    height: 38px;
    padding: 0 17px;
    border: none;
    background: var(--yellow);
    border-radius: 8px;
    font-size: 9px;
    font-weight: 800;
    color: #111;
}

.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.35);
    z-index: 900;
}

.sidebar-overlay.show {
    display: block;
}


/* RESPONSIVE */

@media (max-width: 1150px) {

    .category-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .category-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 850px) {

    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.open {
        transform: translateX(0);
        box-shadow: 12px 0 35px rgba(0,0,0,0.15);
    }

    .main-content {
        margin-left: 0;
    }

    .mobile-menu-button {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }

    .topbar {
        padding: 0 18px;
    }

    .page-title {
        display: none;
    }

    .categories-content {
        padding: 22px 18px 35px;
    }
}

@media (max-width: 650px) {

    .search-box {
        display: none;
    }

    .top-profile-info {
        display: none;
    }

    .categories-intro {
        flex-direction: column;
    }

    .add-category-button {
        width: 100%;
        justify-content: center;
    }

    .category-grid {
        grid-template-columns: 1fr;
        padding: 15px;
    }

    .category-panel-header {
        flex-direction: column;
        align-items: stretch;
    }

    .category-search {
        width: 100%;
    }
}

@media (max-width: 430px) {

    .category-stats {
        grid-template-columns: 1fr;
    }

    .categories-content {
        padding: 20px 13px 30px;
    }

    .categories-intro h2 {
        font-size: 20px;
    }

    .category-image {
        height: 175px;
    }
}

</style>

</head>

<body>


<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">

    <div class="logo-area">

        <div class="logo-icon">
            <i class="fa-solid fa-utensils"></i>
        </div>

        <div>
            <div class="logo-text">
                Food<span>Mate</span>
            </div>

            <span class="logo-subtitle">
                Restaurant Admin
            </span>
        </div>

    </div>


    <div class="sidebar-navigation">

        <div class="navigation-title">
            Main Menu
        </div>

        <ul class="navigation">

            <li>
                <a href="/" class="navigation-link">
                    <i class="fa-solid fa-chart-pie"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/orders" class="navigation-link">
                    <i class="fa-solid fa-receipt"></i>
                    Orders
                </a>
            </li>

            <li>
                <a href="/menu" class="navigation-link">
                    <i class="fa-solid fa-bowl-food"></i>
                    Menu Items
                </a>
            </li>

            <li>
                <a href="/categories" class="navigation-link active">
                    <i class="fa-solid fa-layer-group"></i>
                    Categories
                </a>
            </li>

            <li>
                <a href="/offers" class="navigation-link">
                    <i class="fa-solid fa-tags"></i>
                    Offers
                </a>
            </li>

            <li>
                <a href="/customers" class="navigation-link">
                    <i class="fa-solid fa-users"></i>
                    Customers
                </a>
            </li>

            <li>
                <a href="/reports" class="navigation-link">
                    <i class="fa-solid fa-chart-column"></i>
                    Reports
                </a>
            </li>

            <li>
                <a href="/settings" class="navigation-link">
                    <i class="fa-solid fa-gear"></i>
                    Settings
                </a>
            </li>

        </ul>

    </div>


    <div class="sidebar-profile">

        <div class="profile-box">

            <div class="profile-avatar">
                N
            </div>

            <div class="profile-details">

                <strong>Noor</strong>

                <span>Restaurant Admin</span>

            </div>

        </div>

    </div>

</aside>


<div class="sidebar-overlay" id="sidebarOverlay"></div>


<!-- MAIN -->

<main class="main-content">


    <!-- TOPBAR -->

    <header class="topbar">

        <div style="display:flex;align-items:center;">

            <button class="mobile-menu-button" id="mobileMenuButton">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="page-title">

                <h1>Categories</h1>

                <p>
                    Manage your restaurant food categories
                </p>

            </div>

        </div>


        <div class="topbar-right">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="topSearch"
                    placeholder="Search categories...">

            </div>


            <button class="notification-button">

                <i class="fa-regular fa-bell"></i>

                <span class="notification-dot"></span>

            </button>


            <div class="top-profile">

                <div class="top-avatar">
                    N
                </div>

                <div class="top-profile-info">

                    <strong>Noor</strong>

                    <span>Admin</span>

                </div>

            </div>

        </div>

    </header>


    <!-- CONTENT -->

    <section class="categories-content">


        <!-- INTRO -->

        <div class="categories-intro">

            <div>

                <h2>Food Categories</h2>

                <p>
                    Organize your restaurant menu into clear and easy-to-browse categories.
                </p>

            </div>


            <button
                class="add-category-button"
                onclick="openAddModal()">

                <i class="fa-solid fa-plus"></i>

                Add Category

            </button>

        </div>


        <!-- STATS -->

        <div class="category-stats">


            <div class="category-stat">

                <div class="stat-top">

                    <span class="stat-label">
                        Total Categories
                    </span>

                    <div class="stat-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                </div>

                <div class="stat-number">
                    {{ $categories->count() }}
                </div>

                <div class="stat-note">
                    Menu organization
                </div>

            </div>


            <div class="category-stat">

                <div class="stat-top">

                    <span class="stat-label">
                        Active Categories
                    </span>

                    <div class="stat-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                </div>

                <div class="stat-number">
                    {{ $categories->where('status', true)->count() }}
                </div>

                <div class="stat-note">
                    Currently visible
                </div>

            </div>


            <div class="category-stat">

                <div class="stat-top">

                    <span class="stat-label">
                        Menu Items
                    </span>

                    <div class="stat-icon">
                        <i class="fa-solid fa-bowl-food"></i>
                    </div>

                </div>

                <div class="stat-number">
                    {{ \App\Models\Product::count() }}
                </div>

                <div class="stat-note">
                    Across all categories
                </div>

            </div>


            <div class="category-stat">

                <div class="stat-top">

                    <span class="stat-label">
                        Categories
                    </span>

                    <div class="stat-icon">
                        <i class="fa-solid fa-fire"></i>
                    </div>

                </div>

                <div
                    class="stat-number"
                    style="font-size:18px;margin-top:14px;">

                    {{ $categories->count() }}

                </div>

                <div class="stat-note">
                    Created in database
                </div>

            </div>

        </div>


        <!-- CATEGORY PANEL -->

        <div class="category-panel">


            <div class="category-panel-header">

                <h3>

                    All Categories

                    <span>
                        {{ $categories->count() }} categories
                    </span>

                </h3>


                <div class="category-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="categorySearch"
                        placeholder="Find a category...">

                </div>

            </div>


            <!-- CATEGORY GRID -->

            <div class="category-grid" id="categoryGrid">

                @forelse($categories as $category)

                    <div
                        class="category-card"
                        data-category="{{ strtolower($category->name) }}">

                        <div class="category-image">

                            <img
                                src="{{ $category->image ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=85' }}"
                                alt="{{ $category->name }}"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=85';"
                            >

                            <span class="category-badge">
                                Category
                            </span>


                            <button
                                class="category-menu"
                                onclick="toggleMenu(this)">

                                <i class="fa-solid fa-ellipsis"></i>

                            </button>


                            <div class="card-dropdown">

                                <button
                                    onclick='editCategory(@json($category))'>

                                    <i class="fa-solid fa-pen"></i>

                                    Edit

                                </button>


                                <button
                                    class="delete-option"
                                    onclick="deleteCategory({{ $category->id }}, '{{ addslashes($category->name) }}')">

                                    <i class="fa-regular fa-trash-can"></i>

                                    Delete

                                </button>

                            </div>

                        </div>


                        <div class="category-card-body">

                            <h4>
                                {{ $category->name }}
                            </h4>


                            <p class="category-description">

                                {{ $category->description ?: 'No description added for this category.' }}

                            </p>


                            <div class="category-bottom">

                                <div class="item-count">

                                    <i class="fa-solid fa-layer-group"></i>

                                    Category

                                </div>


                                @if($category->status)

                                    <span class="category-status active">
                                        Active
                                    </span>

                                @else

                                    <span class="category-status inactive">
                                        Inactive
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div style="
                        grid-column:1/-1;
                        padding:55px 20px;
                        text-align:center;
                        color:#858985;
                    ">

                        <i
                            class="fa-solid fa-layer-group"
                            style="
                                font-size:32px;
                                color:#e9ad00;
                                margin-bottom:12px;
                            ">
                        </i>

                        <h3 style="
                            color:#292c2a;
                            font-size:16px;
                            margin-bottom:6px;
                        ">
                            No Categories Yet
                        </h3>

                        <p style="font-size:10px;">
                            Click "Add Category" to create your first category.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</main>


<!-- ADD / EDIT CATEGORY MODAL -->

<div
    class="modal-overlay"
    id="categoryModal">

    <div class="modal">

        <div class="modal-header">

            <h3 id="modalTitle">
                Add New Category
            </h3>

            <button
                class="close-modal"
                onclick="closeModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <form
            id="categoryForm"
            method="POST"
            action="{{ route('categories.store') }}">

            @csrf

            <input
                type="hidden"
                name="_method"
                id="methodField"
                value="POST">


            <div class="modal-body">

                <div class="form-group">

                    <label>
                        Category Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="categoryName"
                        placeholder="e.g. Sandwiches"
                        required>

                </div>


                <div class="form-group">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="categoryDescription"
                        placeholder="Write a short category description..."></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Image URL
                    </label>

                    <input
                        type="text"
                        name="image"
                        id="categoryImage"
                        placeholder="Paste food image URL">

                </div>


                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select
                        name="status"
                        id="categoryStatus">

                        <option value="1">
                            Active
                        </option>

                        <option value="0">
                            Inactive
                        </option>

                    </select>

                </div>


                <div class="modal-actions">

                    <button
                        type="button"
                        class="cancel-button"
                        onclick="closeModal()">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        class="save-button"
                        id="saveButton">

                        Save Category

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


<!-- DELETE FORM -->

<form
    id="deleteForm"
    method="POST"
    style="display:none;">

    @csrf

    @method('DELETE')

</form>


<script>

/* SIDEBAR */

const sidebar = document.getElementById("sidebar");
const mobileMenuButton = document.getElementById("mobileMenuButton");
const sidebarOverlay = document.getElementById("sidebarOverlay");

mobileMenuButton.addEventListener("click", function () {

    sidebar.classList.toggle("open");
    sidebarOverlay.classList.toggle("show");

});

sidebarOverlay.addEventListener("click", function () {

    sidebar.classList.remove("open");
    sidebarOverlay.classList.remove("show");

});


/* SEARCH */

const categorySearch = document.getElementById("categorySearch");
const topSearch = document.getElementById("topSearch");

function searchCategories(value) {

    const cards = document.querySelectorAll(".category-card");

    value = value.toLowerCase().trim();

    cards.forEach(function(card) {

        const name = card.dataset.category || "";

        card.style.display =
            name.includes(value) ? "" : "none";

    });

}

categorySearch.addEventListener("input", function() {

    searchCategories(this.value);

});

topSearch.addEventListener("input", function() {

    categorySearch.value = this.value;

    searchCategories(this.value);

});


/* DROPDOWN */

function toggleMenu(button) {

    const dropdown = button.nextElementSibling;

    document
        .querySelectorAll(".card-dropdown")
        .forEach(function(menu) {

            if (menu !== dropdown) {
                menu.classList.remove("show");
            }

        });

    dropdown.classList.toggle("show");

}


document.addEventListener("click", function(event) {

    if (
        !event.target.closest(".category-menu") &&
        !event.target.closest(".card-dropdown")
    ) {

        document
            .querySelectorAll(".card-dropdown")
            .forEach(function(menu) {

                menu.classList.remove("show");

            });

    }

});


/* MODAL */

const categoryModal =
    document.getElementById("categoryModal");

const categoryForm =
    document.getElementById("categoryForm");

const modalTitle =
    document.getElementById("modalTitle");

const methodField =
    document.getElementById("methodField");

const saveButton =
    document.getElementById("saveButton");


function openAddModal() {

    modalTitle.innerText = "Add New Category";

    categoryForm.action = "{{ route('categories.store') }}";

    methodField.value = "POST";

    document.getElementById("categoryName").value = "";
    document.getElementById("categoryDescription").value = "";
    document.getElementById("categoryImage").value = "";
    document.getElementById("categoryStatus").value = "1";

    saveButton.innerText = "Save Category";

    categoryModal.classList.add("show");

    document.getElementById("categoryName").focus();

}


function editCategory(category) {

    document
        .querySelectorAll(".card-dropdown")
        .forEach(function(menu) {

            menu.classList.remove("show");

        });


    modalTitle.innerText = "Edit Category";

    categoryForm.action =
        "/categories/" + category.id;

    methodField.value = "PUT";

    document.getElementById("categoryName").value =
        category.name || "";

    document.getElementById("categoryDescription").value =
        category.description || "";

    document.getElementById("categoryImage").value =
        category.image || "";

    document.getElementById("categoryStatus").value =
        category.status ? "1" : "0";

    saveButton.innerText = "Update Category";

    categoryModal.classList.add("show");

}


function closeModal() {

    categoryModal.classList.remove("show");

}


categoryModal.addEventListener("click", function(event) {

    if (event.target === categoryModal) {

        closeModal();

    }

});


/* DELETE */

function deleteCategory(id, name) {

    const confirmDelete = confirm(
        'Delete category "' + name + '"?'
    );

    if (!confirmDelete) {
        return;
    }

    const deleteForm =
        document.getElementById("deleteForm");

    deleteForm.action =
        "/categories/" + id;

    deleteForm.submit();

}


/* ESCAPE */

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        closeModal();

        sidebar.classList.remove("open");

        sidebarOverlay.classList.remove("show");

    }

});

</script>

</body>
</html>

