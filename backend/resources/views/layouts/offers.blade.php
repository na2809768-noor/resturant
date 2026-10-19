<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Offers</title>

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
select {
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


/* =========================================================
   SIDEBAR
========================================================= */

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
    transition: transform .3s ease;
}


/* LOGO */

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

    box-shadow: 0 7px 18px rgba(255,201,0,.20);
}

.logo-icon i {
    font-size: 18px;
    color: var(--black);
}

.logo-text {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -.7px;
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


/* NAVIGATION */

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

    transition: all .2s ease;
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

    box-shadow: 0 7px 18px rgba(255,201,0,.20);
}

.navigation-link.active i {
    color: var(--black);
}


/* PROFILE */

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


/* =========================================================
   MAIN
========================================================= */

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
    letter-spacing: -.5px;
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


/* SEARCH */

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
}


/* NOTIFICATION */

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


/* PROFILE */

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


/* MOBILE BUTTON */

.mobile-menu-button {
    display: none;

    width: 39px;
    height: 39px;

    border: none;

    background: var(--yellow);

    border-radius: 10px;

    font-size: 15px;

    margin-right: 12px;
}


/* =========================================================
   OFFERS CONTENT
========================================================= */

.offers-content {
    padding: 28px 30px 45px;
}


/* INTRO */

.offers-intro {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 23px;
}

.offers-intro h2 {
    font-size: 24px;
    font-weight: 800;

    letter-spacing: -.6px;
}

.offers-intro p {
    color: var(--gray-text);

    font-size: 10px;

    margin-top: 5px;
}

.add-offer-button {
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

    transition: .2s;
}

.add-offer-button:hover {
    background: var(--yellow-dark);
}


/* =========================================================
   OFFER STATS
========================================================= */

.offer-stats {
    display: grid;

    grid-template-columns: repeat(4,1fr);

    gap: 16px;

    margin-bottom: 22px;
}

.offer-stat {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 18px;

    min-height: 110px;

    transition: .2s;
}

.offer-stat:hover {
    transform: translateY(-2px);

    box-shadow: 0 10px 25px rgba(0,0,0,.05);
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

.stat-icon.green {
    background: #eaf7ef;
    color: #3c9a58;
}

.stat-icon.orange {
    background: #fff0df;
    color: #d47a19;
}

.stat-icon.red {
    background: #fdebea;
    color: #d95d4c;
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


/* =========================================================
   TOOLBAR
========================================================= */

.offers-toolbar {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 15px 18px;

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 15px;

    margin-bottom: 18px;
}

.offer-search {
    width: 260px;

    height: 38px;

    background: #f7f8f6;

    border: 1px solid #e6e8e5;

    border-radius: 10px;

    display: flex;
    align-items: center;

    padding: 0 12px;
}

.offer-search i {
    color: #999d99;

    font-size: 11px;

    margin-right: 8px;
}

.offer-search input {
    border: none;
    outline: none;

    width: 100%;

    background: transparent;

    font-size: 10px;
}

.offer-filters {
    display: flex;
    gap: 8px;
}

.offer-filter {
    height: 38px;

    padding: 0 12px;

    border-radius: 10px;

    border: 1px solid #e6e8e5;

    background: #f7f8f6;

    color: #626762;

    font-size: 9px;

    outline: none;
}


/* =========================================================
   OFFER GRID
========================================================= */

.offer-grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 18px;
}

.offer-card {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 17px;

    overflow: hidden;

    transition: .25s;

    position: relative;
}

.offer-card:hover {
    transform: translateY(-4px);

    box-shadow: 0 14px 32px rgba(0,0,0,.08);
}


/* IMAGE */

.offer-image {
    height: 185px;

    position: relative;

    overflow: hidden;

    background: #eee;
}

.offer-image img {
    width: 100%;
    height: 100%;

    object-fit: cover;

    transition: transform .4s ease;
}

.offer-card:hover .offer-image img {
    transform: scale(1.06);
}


/* DISCOUNT */

.discount-badge {
    position: absolute;

    top: 12px;
    left: 12px;

    background: var(--yellow);

    color: #111;

    padding: 7px 10px;

    border-radius: 9px;

    font-size: 10px;
    font-weight: 800;

    box-shadow: 0 6px 16px rgba(0,0,0,.12);
}

.offer-status {
    position: absolute;

    top: 12px;
    right: 12px;

    padding: 7px 10px;

    border-radius: 20px;

    font-size: 8px;
    font-weight: 800;
}

.status-active {
    background: #eaf7ef;
    color: #348952;
}

.status-expired {
    background: #fdebea;
    color: #ce554b;
}

.status-scheduled {
    background: #eaf1ff;
    color: #4d73b0;
}


/* CARD BODY */

.offer-body {
    padding: 17px;
}

.offer-title {
    font-size: 14px;

    font-weight: 800;

    color: #222522;

    margin-bottom: 5px;
}

.offer-description {
    color: #858985;

    font-size: 9px;

    line-height: 1.55;

    min-height: 29px;
}

.offer-product {
    display: flex;

    align-items: center;

    gap: 7px;

    margin-top: 13px;

    padding-top: 12px;

    border-top: 1px solid #eef0ed;

    color: #555b56;

    font-size: 9px;

    font-weight: 700;
}

.offer-product i {
    color: var(--yellow-dark);
}


/* PRICE */

.price-row {
    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-top: 13px;
}

.old-price {
    color: #a2a6a2;

    font-size: 9px;

    text-decoration: line-through;
}

.new-price {
    color: #222;

    font-size: 14px;

    font-weight: 800;
}


/* DATE */

.offer-date {
    display: flex;

    align-items: center;

    gap: 6px;

    color: #999d99;

    font-size: 8px;

    margin-top: 8px;
}

.offer-date i {
    color: var(--yellow-dark);
}


/* ACTIONS */

.offer-actions {
    display: flex;

    gap: 7px;

    margin-top: 14px;
}

.offer-action {
    flex: 1;

    height: 34px;

    border-radius: 9px;

    border: 1px solid #e5e8e4;

    background: #ffffff;

    color: #6d726e;

    font-size: 9px;

    font-weight: 700;

    transition: .2s;
}

.offer-action:hover {
    background: var(--yellow);

    border-color: var(--yellow);

    color: #111;
}

.offer-action.delete:hover {
    background: #fdebea;

    border-color: #fdebea;

    color: var(--red);
}


/* =========================================================
   MODAL
========================================================= */

.modal {
    position: fixed;

    inset: 0;

    background: rgba(20,23,21,.48);

    display: none;

    align-items: center;
    justify-content: center;

    padding: 20px;

    z-index: 2000;
}

.modal.show {
    display: flex;
}

.modal-box {
    width: 520px;

    max-width: 100%;

    max-height: 90vh;

    overflow-y: auto;

    background: #ffffff;

    border-radius: 18px;

    padding: 24px;

    box-shadow: 0 25px 70px rgba(0,0,0,.18);
}

.modal-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    margin-bottom: 20px;
}

.modal-header h3 {
    font-size: 17px;

    font-weight: 800;
}

.close-modal {
    width: 32px;
    height: 32px;

    border: none;

    background: #f4f5f3;

    border-radius: 8px;

    color: #666;
}

.form-group {
    margin-bottom: 14px;
}

.form-group label {
    display: block;

    font-size: 9px;

    font-weight: 800;

    margin-bottom: 6px;

    color: #4d514e;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;

    border: 1px solid #e1e4e1;

    background: #fafbf9;

    border-radius: 9px;

    outline: none;

    padding: 10px 11px;

    font-size: 10px;
}

.form-group input,
.form-group select {
    height: 40px;
}

.form-group textarea {
    min-height: 80px;

    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--yellow);
}

.form-row {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 12px;
}

.modal-actions {
    display: flex;

    justify-content: flex-end;

    gap: 8px;

    margin-top: 20px;
}

.cancel-button,
.save-button {
    height: 38px;

    border-radius: 9px;

    padding: 0 16px;

    border: none;

    font-size: 9px;

    font-weight: 800;
}

.cancel-button {
    background: #f0f1ef;
    color: #555;
}

.save-button {
    background: var(--yellow);
    color: #111;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1200px) {

    .offer-grid {
        grid-template-columns: repeat(2, minmax(0,1fr));
    }

}

@media (max-width: 1150px) {

    .offer-stats {
        grid-template-columns: repeat(2,1fr);
    }

}

@media (max-width: 900px) {

    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main-content {
        margin-left: 0;
    }

    .mobile-menu-button {
        display: block;
    }

    .topbar {
        padding: 0 18px;
    }

    .search-box {
        display: none;
    }

    .offers-content {
        padding: 24px 18px 40px;
    }

}

@media (max-width: 650px) {

    .offer-stats {
        grid-template-columns: 1fr;
    }

    .offers-intro {
        flex-direction: column;
    }

    .add-offer-button {
        width: 100%;
        justify-content: center;
    }

    .offers-toolbar {
        flex-direction: column;
        align-items: stretch;
    }

    .offer-search {
        width: 100%;
    }

    .offer-filters {
        width: 100%;
    }

    .offer-filter {
        flex: 1;
    }

    .offer-grid {
        grid-template-columns: 1fr;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .top-profile-info {
        display: none;
    }

}

</style>

</head>

<body>


<!-- =====================================================
     SIDEBAR
====================================================== -->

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
                <a href="{{ url('/') }}" class="navigation-link">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/orders') }}" class="navigation-link">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Orders</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/menu') }}" class="navigation-link">
                    <i class="fa-solid fa-bowl-food"></i>
                    <span>Menu Items</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/categories') }}" class="navigation-link">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/offers') }}" class="navigation-link active">
                    <i class="fa-solid fa-tags"></i>
                    <span>Offers</span>
                </a>
            </li>

            <li>
                <a href="#" class="navigation-link">
                    <i class="fa-solid fa-users"></i>
                    <span>Customers</span>
                </a>
            </li>

            <li>
                <a href="#" class="navigation-link">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li>
                <a href="#" class="navigation-link">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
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

                <strong>
                    Noor
                </strong>

                <span>
                    Restaurant Manager
                </span>

            </div>

        </div>

    </div>

</aside>


<!-- =====================================================
     MAIN
====================================================== -->

<main class="main-content">


    <!-- TOPBAR -->

    <header class="topbar">

        <div style="display:flex;align-items:center;">

            <button
                class="mobile-menu-button"
                onclick="toggleSidebar()">

                <i class="fa-solid fa-bars"></i>

            </button>

            <div class="page-title">

                <h1>
                    Offers
                </h1>

                <p>
                    Create and manage restaurant promotions
                </p>

            </div>

        </div>


        <div class="topbar-right">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="topSearch"
                    placeholder="Search offers...">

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

                    <strong>
                        Noor
                    </strong>

                    <span>
                        Admin
                    </span>

                </div>

            </div>

        </div>

    </header>


    <!-- =================================================
         CONTENT
    ================================================== -->

    <section class="offers-content">


        <!-- INTRO -->

        <div class="offers-intro">

            <div>

                <h2>
                    Restaurant Offers
                </h2>

                <p>
                    Manage discounts, deals and special promotions for your customers.
                </p>

            </div>


            <button
                class="add-offer-button"
                onclick="openOfferModal()">

                <i class="fa-solid fa-plus"></i>

                Create Offer

            </button>

        </div>


        <!-- =================================================
             STATISTICS
        ================================================== -->

        <div class="offer-stats">


            <div class="offer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Total Offers
                    </div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-tags"></i>

                    </div>

                </div>

                <div class="stat-number">
                    15
                </div>

                <div class="stat-note">
                    All promotional campaigns
                </div>

            </div>


            <div class="offer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Active Offers
                    </div>

                    <div class="stat-icon green">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                </div>

                <div class="stat-number">
                    9
                </div>

                <div class="stat-note">
                    Currently available
                </div>

            </div>


            <div class="offer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Scheduled
                    </div>

                    <div class="stat-icon orange">

                        <i class="fa-solid fa-calendar-days"></i>

                    </div>

                </div>

                <div class="stat-number">
                    4
                </div>

                <div class="stat-note">
                    Starting soon
                </div>

            </div>


            <div class="offer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Expired
                    </div>

                    <div class="stat-icon red">

                        <i class="fa-solid fa-clock-rotate-left"></i>

                    </div>

                </div>

                <div class="stat-number">
                    2
                </div>

                <div class="stat-note">
                    Previous promotions
                </div>

            </div>


        </div>


        <!-- TOOLBAR -->

        <div class="offers-toolbar">

            <div class="offer-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="offerSearch"
                    placeholder="Search offer or product..."
                    onkeyup="filterOffers()">

            </div>


            <div class="offer-filters">

                <select
                    class="offer-filter"
                    id="statusFilter"
                    onchange="filterOffers()">

                    <option value="all">
                        All Status
                    </option>

                    <option value="active">
                        Active
                    </option>

                    <option value="scheduled">
                        Scheduled
                    </option>

                    <option value="expired">
                        Expired
                    </option>

                </select>


                <select
                    class="offer-filter"
                    id="discountFilter"
                    onchange="filterOffers()">

                    <option value="all">
                        All Discounts
                    </option>

                    <option value="10">
                        10% Off
                    </option>

                    <option value="20">
                        20% Off
                    </option>

                    <option value="30">
                        30% Off
                    </option>

                    <option value="40">
                        40% Off
                    </option>

                    <option value="50">
                        50% Off
                    </option>

                </select>

            </div>

        </div>


        <!-- =================================================
             15 OFFER PRODUCTS
        ================================================== -->

        <div class="offer-grid" id="offerGrid">


            <!-- 1 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="20"
                data-search="classic beef burger burger">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=85"
                        alt="Classic Beef Burger">

                    <span class="discount-badge">
                        20% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Burger Bonanza
                    </div>

                    <div class="offer-description">
                        Enjoy a juicy classic beef burger at a special discounted price.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-burger"></i>
                        Classic Beef Burger
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 550
                        </span>

                        <span class="new-price">
                            PKR 440
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 30 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Burger Bonanza')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 2 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="30"
                data-search="chicken tikka pizza pizza">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=900&q=85"
                        alt="Chicken Tikka Pizza">

                    <span class="discount-badge">
                        30% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Pizza Party Deal
                    </div>

                    <div class="offer-description">
                        Make your meal special with a delicious chicken tikka pizza.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-pizza-slice"></i>
                        Chicken Tikka Pizza
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 950
                        </span>

                        <span class="new-price">
                            PKR 665
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 02 Oct 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Pizza Party Deal')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 3 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="25"
                data-search="zinger burger burger">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1606755962773-d324e0a13086?auto=format&fit=crop&w=900&q=85"
                        alt="Zinger Burger">

                    <span class="discount-badge">
                        25% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Zinger Friday
                    </div>

                    <div class="offer-description">
                        Get your crispy favorite with a special weekend discount.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-burger"></i>
                        Crispy Zinger Burger
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 620
                        </span>

                        <span class="new-price">
                            PKR 465
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Every Friday
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Zinger Friday')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 4 -->

            <article
                class="offer-card"
                data-status="scheduled"
                data-discount="20"
                data-search="mango shake drink">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1546173159-315724a31696?auto=format&fit=crop&w=900&q=85"
                        alt="Mango Shake">

                    <span class="discount-badge">
                        20% OFF
                    </span>

                    <span class="offer-status status-scheduled">
                        Scheduled
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Summer Sip
                    </div>

                    <div class="offer-description">
                        Cool down with a refreshing mango shake at a lower price.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-glass-water"></i>
                        Fresh Mango Shake
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 280
                        </span>

                        <span class="new-price">
                            PKR 224
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Starts 25 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Summer Sip')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 5 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="30"
                data-search="chicken pasta pasta">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=85"
                        alt="Creamy Chicken Pasta">

                    <span class="discount-badge">
                        30% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Pasta Lovers
                    </div>

                    <div class="offer-description">
                        Creamy chicken pasta made more tempting with a special discount.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-utensils"></i>
                        Creamy Chicken Pasta
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 780
                        </span>

                        <span class="new-price">
                            PKR 546
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 28 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Pasta Lovers')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 6 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="40"
                data-search="lava cake chocolate dessert">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85"
                        alt="Chocolate Lava Cake">

                    <span class="discount-badge">
                        40% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Sweet Ending
                    </div>

                    <div class="offer-description">
                        Finish your meal with warm chocolate lava cake and save more.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-cake-candles"></i>
                        Chocolate Lava Cake
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 450
                        </span>

                        <span class="new-price">
                            PKR 270
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 05 Oct 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Sweet Ending')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 7 -->

            <article
                class="offer-card"
                data-status="scheduled"
                data-discount="20"
                data-search="chicken wings wings fast food">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1527477396000-e27163b481c2?auto=format&fit=crop&w=900&q=85"
                        alt="Chicken Wings">

                    <span class="discount-badge">
                        20% OFF
                    </span>

                    <span class="offer-status status-scheduled">
                        Scheduled
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Wing Weekend
                    </div>

                    <div class="offer-description">
                        Crispy chicken wings for your weekend cravings.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-drumstick-bite"></i>
                        Crispy Chicken Wings
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 720
                        </span>

                        <span class="new-price">
                            PKR 576
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Starts 26 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Wing Weekend')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 8 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="15"
                data-search="french fries fries">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=85"
                        alt="French Fries">

                    <span class="discount-badge">
                        15% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Fries Add-On
                    </div>

                    <div class="offer-description">
                        Add crispy golden fries to your favorite meal for less.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-utensils"></i>
                        French Fries
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 220
                        </span>

                        <span class="new-price">
                            PKR 187
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 01 Oct 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Fries Add-On')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 9 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="25"
                data-search="biryani rice desi food">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=900&q=85"
                        alt="Chicken Biryani">

                    <span class="discount-badge">
                        25% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Desi Delight
                    </div>

                    <div class="offer-description">
                        A flavorful chicken biryani deal for lovers of desi food.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-bowl-rice"></i>
                        Chicken Biryani
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 520
                        </span>

                        <span class="new-price">
                            PKR 390
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 04 Oct 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Desi Delight')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 10 -->

            <article
                class="offer-card"
                data-status="scheduled"
                data-discount="30"
                data-search="club sandwich sandwich">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=900&q=85"
                        alt="Club Sandwich">

                    <span class="discount-badge">
                        30% OFF
                    </span>

                    <span class="offer-status status-scheduled">
                        Scheduled
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Lunch Saver
                    </div>

                    <div class="offer-description">
                        Grab a filling club sandwich at a special lunchtime price.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-bread-slice"></i>
                        Chicken Club Sandwich
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 650
                        </span>

                        <span class="new-price">
                            PKR 455
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Starts 27 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Lunch Saver')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 11 -->

            <article
                class="offer-card"
                data-status="expired"
                data-discount="40"
                data-search="red velvet cake dessert">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1586788680434-30d324b2d46f?auto=format&fit=crop&w=900&q=85"
                        alt="Red Velvet Cake">

                    <span class="discount-badge">
                        40% OFF
                    </span>

                    <span class="offer-status status-expired">
                        Expired
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Cake Time
                    </div>

                    <div class="offer-description">
                        A sweet red velvet treat that was recently featured on FoodMate.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-cake-candles"></i>
                        Red Velvet Cake
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 500
                        </span>

                        <span class="new-price">
                            PKR 300
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ended 18 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Cake Time')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 12 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="20"
                data-search="loaded fries fast food">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1630384060421-cb20d0e0649d?auto=format&fit=crop&w=900&q=85"
                        alt="Loaded Fries">

                    <span class="discount-badge">
                        20% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Loaded Fries Deal
                    </div>

                    <div class="offer-description">
                        Cheesy loaded fries made for sharing with friends.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-bowl-food"></i>
                        Loaded Cheese Fries
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 480
                        </span>

                        <span class="new-price">
                            PKR 384
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 03 Oct 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Loaded Fries Deal')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 13 -->

            <article
                class="offer-card"
                data-status="scheduled"
                data-discount="50"
                data-search="cold drink beverage drinks">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=85"
                        alt="Cold Drinks">

                    <span class="discount-badge">
                        50% OFF
                    </span>

                    <span class="offer-status status-scheduled">
                        Scheduled
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Drink Half Price
                    </div>

                    <div class="offer-description">
                        Add a chilled soft drink to your order for half the price.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-bottle-water"></i>
                        Chilled Soft Drink
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 160
                        </span>

                        <span class="new-price">
                            PKR 80
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Starts 29 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Drink Half Price')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 14 -->

            <article
                class="offer-card"
                data-status="active"
                data-discount="30"
                data-search="shawarma wrap fast food">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1529006557810-274b9b2fc783?auto=format&fit=crop&w=900&q=85"
                        alt="Chicken Shawarma">

                    <span class="discount-badge">
                        30% OFF
                    </span>

                    <span class="offer-status status-active">
                        Active
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Shawarma Special
                    </div>

                    <div class="offer-description">
                        A delicious chicken shawarma deal for a quick and tasty meal.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-wrap-text"></i>
                        Chicken Shawarma
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 420
                        </span>

                        <span class="new-price">
                            PKR 294
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ends 06 Oct 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Shawarma Special')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


            <!-- 15 -->

            <article
                class="offer-card"
                data-status="expired"
                data-discount="25"
                data-search="pancakes breakfast">

                <div class="offer-image">

                    <img
                        src="https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=900&q=85"
                        alt="Pancakes">

                    <span class="discount-badge">
                        25% OFF
                    </span>

                    <span class="offer-status status-expired">
                        Expired
                    </span>

                </div>

                <div class="offer-body">

                    <div class="offer-title">
                        Breakfast Treat
                    </div>

                    <div class="offer-description">
                        Fluffy pancakes from our breakfast menu at a discounted rate.
                    </div>

                    <div class="offer-product">
                        <i class="fa-solid fa-mug-hot"></i>
                        Pancake Breakfast
                    </div>

                    <div class="price-row">

                        <span class="old-price">
                            PKR 600
                        </span>

                        <span class="new-price">
                            PKR 450
                        </span>

                    </div>

                    <div class="offer-date">
                        <i class="fa-regular fa-calendar"></i>
                        Ended 15 Sep 2026
                    </div>

                    <div class="offer-actions">

                        <button
                            class="offer-action"
                            onclick="editOffer('Breakfast Treat')">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button
                            class="offer-action delete"
                            onclick="deleteOffer(this)">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>

                    </div>

                </div>

            </article>


        </div>

    </section>

</main>


<!-- =====================================================
     CREATE OFFER MODAL
====================================================== -->

<div class="modal" id="offerModal">

    <div class="modal-box">

        <div class="modal-header">

            <h3>
                Create New Offer
            </h3>

            <button
                class="close-modal"
                onclick="closeOfferModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <div class="form-group">

            <label>
                Offer Name
            </label>

            <input
                type="text"
                id="offerName"
                placeholder="e.g. Weekend Burger Deal">

        </div>


        <div class="form-group">

            <label>
                Product
            </label>

            <select id="offerProduct">

                <option value="">
                    Select product
                </option>

                <option>
                    Classic Beef Burger
                </option>

                <option>
                    Chicken Tikka Pizza
                </option>

                <option>
                    Crispy Zinger Burger
                </option>

                <option>
                    Fresh Mango Shake
                </option>

                <option>
                    Creamy Chicken Pasta
                </option>

                <option>
                    Chocolate Lava Cake
                </option>

                <option>
                    Chicken Biryani
                </option>

                <option>
                    Chicken Shawarma
                </option>

            </select>

        </div>


        <div class="form-row">

            <div class="form-group">

                <label>
                    Discount
                </label>

                <select id="offerDiscount">

                    <option>
                        10%
                    </option>

                    <option>
                        20%
                    </option>

                    <option>
                        25%
                    </option>

                    <option>
                        30%
                    </option>

                    <option>
                        40%
                    </option>

                    <option>
                        50%
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Status
                </label>

                <select id="offerStatus">

                    <option>
                        Active
                    </option>

                    <option>
                        Scheduled
                    </option>

                </select>

            </div>

        </div>


        <div class="form-row">

            <div class="form-group">

                <label>
                    Start Date
                </label>

                <input
                    type="date"
                    id="startDate">

            </div>


            <div class="form-group">

                <label>
                    End Date
                </label>

                <input
                    type="date"
                    id="endDate">

            </div>

        </div>


        <div class="form-group">

            <label>
                Offer Description
            </label>

            <textarea
                id="offerDescription"
                placeholder="Write a short description for this promotion..."></textarea>

        </div>


        <div class="modal-actions">

            <button
                class="cancel-button"
                onclick="closeOfferModal()">

                Cancel

            </button>

            <button
                class="save-button"
                onclick="createOffer()">

                Create Offer

            </button>

        </div>

    </div>

</div>


<script>

/* =========================================================
   MOBILE SIDEBAR
========================================================= */

function toggleSidebar() {

    document
        .getElementById("sidebar")
        .classList.toggle("open");

}


/* =========================================================
   OFFER SEARCH + FILTER
========================================================= */

function filterOffers() {

    const search =
        document
            .getElementById("offerSearch")
            .value
            .toLowerCase();

    const status =
        document
            .getElementById("statusFilter")
            .value;

    const discount =
        document
            .getElementById("discountFilter")
            .value;

    const cards =
        document.querySelectorAll(".offer-card");


    cards.forEach(function(card) {

        const text =
            card
                .getAttribute("data-search")
                .toLowerCase();

        const cardStatus =
            card.getAttribute("data-status");

        const cardDiscount =
            card.getAttribute("data-discount");


        const searchMatch =
            text.includes(search);

        const statusMatch =
            status === "all" ||
            cardStatus === status;

        const discountMatch =
            discount === "all" ||
            cardDiscount === discount;


        if (
            searchMatch &&
            statusMatch &&
            discountMatch
        ) {

            card.style.display = "";

        } else {

            card.style.display = "none";

        }

    });

}


/* =========================================================
   TOP SEARCH
========================================================= */

document
    .getElementById("topSearch")
    .addEventListener("keyup", function() {

        document
            .getElementById("offerSearch")
            .value = this.value;

        filterOffers();

    });


/* =========================================================
   EDIT OFFER
========================================================= */

function editOffer(offerName) {

    alert(
        "Edit Offer\n\n" +
        offerName +
        "\n\nOffer editing will be connected to the database later."
    );

}


/* =========================================================
   DELETE OFFER
========================================================= */

function deleteOffer(button) {

    const confirmDelete =
        confirm(
            "Are you sure you want to delete this offer?"
        );


    if (confirmDelete) {

        button
            .closest(".offer-card")
            .remove();

    }

}


/* =========================================================
   MODAL
========================================================= */

function openOfferModal() {

    document
        .getElementById("offerModal")
        .classList.add("show");

}


function closeOfferModal() {

    document
        .getElementById("offerModal")
        .classList.remove("show");

}


/* =========================================================
   CREATE OFFER
========================================================= */

function createOffer() {

    const name =
        document
            .getElementById("offerName")
            .value
            .trim();

    const product =
        document
            .getElementById("offerProduct")
            .value;


    if (
        name === "" ||
        product === ""
    ) {

        alert(
            "Please enter offer name and select a product."
        );

        return;

    }


    alert(
        "Offer created successfully!\n\n" +
        name +
        " for " +
        product
    );


    document
        .getElementById("offerName")
        .value = "";

    document
        .getElementById("offerProduct")
        .value = "";

    document
        .getElementById("offerDescription")
        .value = "";

    closeOfferModal();

}


/* =========================================================
   CLOSE MODAL OUTSIDE CLICK
========================================================= */

document
    .getElementById("offerModal")
    .addEventListener(
        "click",
        function(event) {

            if (event.target === this) {

                closeOfferModal();

            }

        }
    );

</script>

</body>
</html>