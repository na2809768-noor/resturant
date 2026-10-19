<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Orders</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

/* =========================================================
   RESET
========================================================= */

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


/* =========================================================
   COLORS
========================================================= */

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

    transition: transform 0.3s ease;
}


/* =========================================================
   LOGO
========================================================= */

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

    box-shadow:
        0 7px 18px rgba(255, 201, 0, 0.20);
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


/* =========================================================
   SIDEBAR NAVIGATION
========================================================= */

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

    box-shadow:
        0 7px 18px rgba(255, 201, 0, 0.20);
}

.navigation-link.active i {
    color: var(--black);
}


/* =========================================================
   SIDEBAR PROFILE
========================================================= */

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


/* =========================================================
   TOPBAR
========================================================= */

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

    color: #333;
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


/* MOBILE MENU */

.mobile-menu-button {

    display: none;

    width: 39px;
    height: 39px;

    border: none;

    background: var(--yellow);

    border-radius: 10px;

    font-size: 15px;
}


/* =========================================================
   ORDERS CONTENT
========================================================= */

.orders-content {

    padding: 28px 30px 45px;
}


/* =========================================================
   INTRO
========================================================= */

.orders-intro {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 23px;
}

.orders-intro h2 {

    font-size: 24px;

    font-weight: 800;

    letter-spacing: -0.6px;
}

.orders-intro p {

    color: var(--gray-text);

    font-size: 10px;

    margin-top: 5px;
}

.add-order-button {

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

.add-order-button:hover {
    background: var(--yellow-dark);
}


/* =========================================================
   ORDER STATISTICS
========================================================= */

.order-stats {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 16px;

    margin-bottom: 22px;
}

.order-stat {

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 18px;

    min-height: 110px;

    transition: 0.2s;
}

.order-stat:hover {

    transform: translateY(-2px);

    box-shadow:
        0 10px 25px rgba(0,0,0,0.05);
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
   ORDERS PANEL
========================================================= */

.orders-panel {

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 17px;

    overflow: hidden;
}

.orders-panel-header {

    min-height: 68px;

    padding: 16px 20px;

    border-bottom: 1px solid #eef0ed;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;
}

.orders-panel-header h3 {

    font-size: 13px;

    font-weight: 800;
}

.orders-panel-header h3 span {

    color: #999d99;

    font-size: 8px;

    margin-left: 5px;
}


/* =========================================================
   FILTER AREA
========================================================= */

.order-filters {

    display: flex;

    align-items: center;

    gap: 8px;
}

.order-search {

    width: 200px;

    height: 35px;

    background: #f7f8f6;

    border: 1px solid #e9ebe8;

    border-radius: 9px;

    display: flex;

    align-items: center;

    padding: 0 11px;
}

.order-search i {

    color: #999d99;

    font-size: 10px;

    margin-right: 7px;
}

.order-search input {

    border: none;
    outline: none;

    background: transparent;

    width: 100%;

    font-size: 9px;
}

.status-filter {

    height: 35px;

    border: 1px solid #e9ebe8;

    background: #f7f8f6;

    border-radius: 9px;

    padding: 0 10px;

    color: #666b67;

    font-size: 9px;

    outline: none;
}


/* =========================================================
   TABLE
========================================================= */

.orders-table-wrapper {

    width: 100%;

    overflow-x: auto;
}

.orders-table {

    width: 100%;

    min-width: 1050px;

    border-collapse: collapse;
}

.orders-table th {

    background: #f7f8f6;

    color: #929792;

    font-size: 8px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .7px;

    padding: 13px 17px;

    text-align: left;

    border-bottom: 1px solid #eceeeb;
}

.orders-table td {

    padding: 15px 17px;

    font-size: 10px;

    color: #444944;

    border-bottom: 1px solid #f0f1ef;

    vertical-align: middle;
}

.orders-table tbody tr {

    transition: .2s;
}

.orders-table tbody tr:hover {

    background: #fffdf4;
}

.orders-table tbody tr:last-child td {

    border-bottom: none;
}


/* =========================================================
   ORDER ID
========================================================= */

.order-id {

    font-size: 10px;

    font-weight: 800;

    color: #222;
}

.order-date {

    display: block;

    margin-top: 3px;

    color: #a0a4a0;

    font-size: 8px;
}


/* =========================================================
   CUSTOMER
========================================================= */

.customer-box {

    display: flex;

    align-items: center;

    gap: 9px;
}

.customer-avatar {

    width: 34px;
    height: 34px;

    border-radius: 50%;

    background: var(--yellow-light);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 9px;

    font-weight: 800;

    color: #6f5900;

    flex-shrink: 0;
}

.customer-name {

    font-size: 10px;

    font-weight: 800;

    color: #292c2a;
}

.customer-phone {

    display: block;

    color: #a0a4a0;

    font-size: 8px;

    margin-top: 3px;
}


/* =========================================================
   ITEMS
========================================================= */

.order-items {

    max-width: 220px;

    line-height: 1.5;

    color: #656a66;

    font-size: 9px;
}

.item-count {

    color: #a0a4a0;

    font-size: 8px;

    margin-top: 3px;
}


/* =========================================================
   TOTAL
========================================================= */

.order-total {

    font-size: 10px;

    font-weight: 800;

    color: #242724;
}

.payment-method {

    display: block;

    color: #a0a4a0;

    font-size: 8px;

    margin-top: 3px;
}


/* =========================================================
   STATUS
========================================================= */

.order-status {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 9px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 800;

    white-space: nowrap;
}

.order-status i {

    font-size: 5px;
}

.status-pending {

    background: #fff0df;

    color: #c66d16;
}

.status-preparing {

    background: #fff7d5;

    color: #9c7700;
}

.status-delivery {

    background: #eaf1ff;

    color: #4d73b0;
}

.status-delivered {

    background: #eaf7ef;

    color: #348952;
}

.status-cancelled {

    background: #fdebea;

    color: #ce554b;
}


/* =========================================================
   ACTIONS
========================================================= */

.action-buttons {

    display: flex;

    gap: 5px;
}

.action-button {

    width: 30px;
    height: 30px;

    border: 1px solid #e6e8e5;

    background: #ffffff;

    border-radius: 8px;

    color: #747974;

    font-size: 10px;

    transition: .2s;
}

.action-button:hover {

    background: var(--yellow);

    border-color: var(--yellow);

    color: #111;
}

.action-button.delete:hover {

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

    background: rgba(20, 23, 21, .45);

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

    width: 470px;

    max-width: 100%;

    background: #ffffff;

    border-radius: 17px;

    padding: 24px;

    box-shadow:
        0 25px 70px rgba(0,0,0,.18);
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
.form-group select {

    width: 100%;

    height: 40px;

    border: 1px solid #e1e4e1;

    background: #fafbf9;

    border-radius: 9px;

    outline: none;

    padding: 0 11px;

    font-size: 10px;
}

.form-group input:focus,
.form-group select:focus {

    border-color: var(--yellow);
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

@media (max-width: 1150px) {

    .order-stats {

        grid-template-columns:
            repeat(2, 1fr);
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

        margin-right: 12px;
    }

    .topbar {

        padding: 0 18px;
    }

    .page-title {

        flex: 1;
    }

    .search-box {

        display: none;
    }

    .orders-content {

        padding: 24px 18px 40px;
    }
}


@media (max-width: 650px) {

    .order-stats {

        grid-template-columns: 1fr;
    }

    .orders-intro {

        flex-direction: column;
    }

    .add-order-button {

        width: 100%;

        justify-content: center;
    }

    .orders-panel-header {

        align-items: flex-start;

        flex-direction: column;
    }

    .order-filters {

        width: 100%;

        flex-wrap: wrap;
    }

    .order-search {

        flex: 1;

        width: auto;
    }

    .status-filter {

        flex: 1;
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


    <!-- LOGO -->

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


    <!-- NAVIGATION -->

    <div class="sidebar-navigation">

        <div class="navigation-title">
            Main Menu
        </div>


        <ul class="navigation">


            <li>

                <a href="{{ url('/') }}"
                   class="navigation-link">

                    <i class="fa-solid fa-chart-pie"></i>

                    <span>
                        Dashboard
                    </span>

                </a>

            </li>


            <li>

                <a href="{{ url('/orders') }}"
                   class="navigation-link active">

                    <i class="fa-solid fa-receipt"></i>

                    <span>
                        Orders
                    </span>

                </a>

            </li>


            <li>

                <a href="{{ url('/menu') }}"
                   class="navigation-link">

                    <i class="fa-solid fa-bowl-food"></i>

                    <span>
                        Menu Items
                    </span>

                </a>

            </li>


            <li>

                <a href="{{ url('/categories') }}"
                   class="navigation-link">

                    <i class="fa-solid fa-layer-group"></i>

                    <span>
                        Categories
                    </span>

                </a>

            </li>


            <li>

                <a href="#"
                   class="navigation-link">

                    <i class="fa-solid fa-tags"></i>

                    <span>
                        Offers
                    </span>

                </a>

            </li>


            <li>

                <a href="#"
                   class="navigation-link">

                    <i class="fa-solid fa-users"></i>

                    <span>
                        Customers
                    </span>

                </a>

            </li>


            <li>

                <a href="#"
                   class="navigation-link">

                    <i class="fa-solid fa-chart-column"></i>

                    <span>
                        Reports
                    </span>

                </a>

            </li>


            <li>

                <a href="#"
                   class="navigation-link">

                    <i class="fa-solid fa-gear"></i>

                    <span>
                        Settings
                    </span>

                </a>

            </li>


        </ul>

    </div>


    <!-- PROFILE -->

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
                    Orders
                </h1>

                <p>
                    Manage your restaurant orders
                </p>

            </div>

        </div>


        <div class="topbar-right">


            <!-- SEARCH -->

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="topSearch"
                    placeholder="Search orders...">

            </div>


            <!-- NOTIFICATION -->

            <button class="notification-button">

                <i class="fa-regular fa-bell"></i>

                <span class="notification-dot"></span>

            </button>


            <!-- PROFILE -->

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

    <section class="orders-content">


        <!-- INTRO -->

        <div class="orders-intro">

            <div>

                <h2>
                    Restaurant Orders
                </h2>

                <p>
                    Track, manage and update customer orders from one place.
                </p>

            </div>


            <button
                class="add-order-button"
                onclick="openOrderModal()">

                <i class="fa-solid fa-plus"></i>

                New Order

            </button>

        </div>



        <!-- =================================================
             STATISTICS
        ================================================== -->

        <div class="order-stats">


            <!-- TOTAL -->

            <div class="order-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Total Orders
                    </div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-receipt"></i>

                    </div>

                </div>

                <div class="stat-number">
                    128
                </div>

                <div class="stat-note">
                    All restaurant orders
                </div>

            </div>


            <!-- PENDING -->

            <div class="order-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Pending
                    </div>

                    <div class="stat-icon orange">

                        <i class="fa-solid fa-clock"></i>

                    </div>

                </div>

                <div class="stat-number">
                    12
                </div>

                <div class="stat-note">
                    Waiting for confirmation
                </div>

            </div>


            <!-- PREPARING -->

            <div class="order-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Preparing
                    </div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-fire-burner"></i>

                    </div>

                </div>

                <div class="stat-number">
                    18
                </div>

                <div class="stat-note">
                    Currently in kitchen
                </div>

            </div>


            <!-- DELIVERED -->

            <div class="order-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Delivered
                    </div>

                    <div class="stat-icon green">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                </div>

                <div class="stat-number">
                    91
                </div>

                <div class="stat-note">
                    Successfully completed
                </div>

            </div>


        </div>



        <!-- =================================================
             ORDERS PANEL
        ================================================== -->

        <div class="orders-panel">


            <!-- PANEL HEADER -->

            <div class="orders-panel-header">

                <h3>

                    Recent Orders

                    <span>
                        128 total
                    </span>

                </h3>


                <div class="order-filters">


                    <!-- SEARCH -->

                    <div class="order-search">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="orderSearch"
                            placeholder="Search order or customer..."
                            onkeyup="filterOrders()">

                    </div>


                    <!-- STATUS -->

                    <select
                        id="statusFilter"
                        class="status-filter"
                        onchange="filterOrders()">

                        <option value="all">
                            All Status
                        </option>

                        <option value="pending">
                            Pending
                        </option>

                        <option value="preparing">
                            Preparing
                        </option>

                        <option value="delivery">
                            Out for Delivery
                        </option>

                        <option value="delivered">
                            Delivered
                        </option>

                        <option value="cancelled">
                            Cancelled
                        </option>

                    </select>


                </div>

            </div>



            <!-- =================================================
                 TABLE
            ================================================== -->

            <div class="orders-table-wrapper">

                <table class="orders-table">


                    <thead>

                        <tr>

                            <th>
                                Order
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Items
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Order Time
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody id="ordersTable">


                        <!-- =================================================
                             ORDER 1
                        ================================================== -->

                        <tr
                            data-status="preparing"
                            data-search="FM1042 Ali Raza burger fries">

                            <td>

                                <span class="order-id">
                                    #FM-1042
                                </span>

                                <span class="order-date">
                                    Today
                                </span>

                            </td>


                            <td>

                                <div class="customer-box">

                                    <div class="customer-avatar">
                                        AR
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Ali Raza
                                        </div>

                                        <span class="customer-phone">
                                            0301 4567890
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="order-items">

                                    Classic Beef Burger,
                                    French Fries

                                    <div class="item-count">
                                        2 items
                                    </div>

                                </div>

                            </td>


                            <td>

                                <span class="order-total">
                                    PKR 690
                                </span>

                                <span class="payment-method">
                                    Cash on Delivery
                                </span>

                            </td>


                            <td>

                                <span class="order-status status-preparing">

                                    <i class="fa-solid fa-circle"></i>

                                    Preparing

                                </span>

                            </td>


                            <td>
                                12:42 PM
                            </td>


                            <td>

                                <div class="action-buttons">

                                    <button
                                        class="action-button"
                                        onclick="viewOrder('FM-1042')">

                                        <i class="fa-regular fa-eye"></i>

                                    </button>

                                    <button
                                        class="action-button"
                                        onclick="editOrder('FM-1042')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- =================================================
                             ORDER 2
                        ================================================== -->

                        <tr
                            data-status="pending"
                            data-search="FM1041 Sana Ahmed chicken pizza drink">

                            <td>

                                <span class="order-id">
                                    #FM-1041
                                </span>

                                <span class="order-date">
                                    Today
                                </span>

                            </td>


                            <td>

                                <div class="customer-box">

                                    <div class="customer-avatar">
                                        SA
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Sana Ahmed
                                        </div>

                                        <span class="customer-phone">
                                            0322 7894561
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="order-items">

                                    Chicken Tikka Pizza,
                                    Cold Drink

                                    <div class="item-count">
                                        3 items
                                    </div>

                                </div>

                            </td>


                            <td>

                                <span class="order-total">
                                    PKR 1,120
                                </span>

                                <span class="payment-method">
                                    Card — Paid
                                </span>

                            </td>


                            <td>

                                <span class="order-status status-pending">

                                    <i class="fa-solid fa-circle"></i>

                                    Pending

                                </span>

                            </td>


                            <td>
                                12:28 PM
                            </td>


                            <td>

                                <div class="action-buttons">

                                    <button
                                        class="action-button"
                                        onclick="viewOrder('FM-1041')">

                                        <i class="fa-regular fa-eye"></i>

                                    </button>

                                    <button
                                        class="action-button"
                                        onclick="editOrder('FM-1041')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- =================================================
                             ORDER 3
                        ================================================== -->

                        <tr
                            data-status="delivery"
                            data-search="FM1039 Ayesha Malik zinger burger fries">

                            <td>

                                <span class="order-id">
                                    #FM-1039
                                </span>

                                <span class="order-date">
                                    Today
                                </span>

                            </td>


                            <td>

                                <div class="customer-box">

                                    <div class="customer-avatar">
                                        AM
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Ayesha Malik
                                        </div>

                                        <span class="customer-phone">
                                            0333 6147825
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="order-items">

                                    Crispy Zinger Burger,
                                    French Fries

                                    <div class="item-count">
                                        3 items
                                    </div>

                                </div>

                            </td>


                            <td>

                                <span class="order-total">
                                    PKR 1,390
                                </span>

                                <span class="payment-method">
                                    Card — Paid
                                </span>

                            </td>


                            <td>

                                <span class="order-status status-delivery">

                                    <i class="fa-solid fa-circle"></i>

                                    Out for Delivery

                                </span>

                            </td>


                            <td>
                                11:36 AM
                            </td>


                            <td>

                                <div class="action-buttons">

                                    <button
                                        class="action-button"
                                        onclick="viewOrder('FM-1039')">

                                        <i class="fa-regular fa-eye"></i>

                                    </button>

                                    <button
                                        class="action-button"
                                        onclick="editOrder('FM-1039')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- =================================================
                             ORDER 4
                        ================================================== -->

                        <tr
                            data-status="delivered"
                            data-search="FM1040 Hamza Khan pasta lava cake">

                            <td>

                                <span class="order-id">
                                    #FM-1040
                                </span>

                                <span class="order-date">
                                    Today
                                </span>

                            </td>


                            <td>

                                <div class="customer-box">

                                    <div class="customer-avatar">
                                        HK
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Hamza Khan
                                        </div>

                                        <span class="customer-phone">
                                            0315 2258741
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="order-items">

                                    Creamy Chicken Pasta,
                                    Chocolate Lava Cake

                                    <div class="item-count">
                                        2 items
                                    </div>

                                </div>

                            </td>


                            <td>

                                <span class="order-total">
                                    PKR 1,230
                                </span>

                                <span class="payment-method">
                                    Cash on Delivery
                                </span>

                            </td>


                            <td>

                                <span class="order-status status-delivered">

                                    <i class="fa-solid fa-circle"></i>

                                    Delivered

                                </span>

                            </td>


                            <td>
                                11:54 AM
                            </td>


                            <td>

                                <div class="action-buttons">

                                    <button
                                        class="action-button"
                                        onclick="viewOrder('FM-1040')">

                                        <i class="fa-regular fa-eye"></i>

                                    </button>

                                    <button
                                        class="action-button"
                                        onclick="editOrder('FM-1040')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- =================================================
                             ORDER 5
                        ================================================== -->

                        <tr
                            data-status="cancelled"
                            data-search="FM1038 Usman Tariq beef burger mango shake">

                            <td>

                                <span class="order-id">
                                    #FM-1038
                                </span>

                                <span class="order-date">
                                    Today
                                </span>

                            </td>


                            <td>

                                <div class="customer-box">

                                    <div class="customer-avatar">
                                        UT
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Usman Tariq
                                        </div>

                                        <span class="customer-phone">
                                            0300 8874512
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="order-items">

                                    Beef Burger,
                                    Mango Shake

                                    <div class="item-count">
                                        2 items
                                    </div>

                                </div>

                            </td>


                            <td>

                                <span class="order-total">
                                    PKR 830
                                </span>

                                <span class="payment-method">
                                    Cash on Delivery
                                </span>

                            </td>


                            <td>

                                <span class="order-status status-cancelled">

                                    <i class="fa-solid fa-circle"></i>

                                    Cancelled

                                </span>

                            </td>


                            <td>
                                11:08 AM
                            </td>


                            <td>

                                <div class="action-buttons">

                                    <button
                                        class="action-button"
                                        onclick="viewOrder('FM-1038')">

                                        <i class="fa-regular fa-eye"></i>

                                    </button>

                                    <button
                                        class="action-button delete"
                                        onclick="deleteOrder(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- =================================================
                             ORDER 6
                        ================================================== -->

                        <tr
                            data-status="delivered"
                            data-search="FM1037 Maryam Iqbal chicken pizza pasta">

                            <td>

                                <span class="order-id">
                                    #FM-1037
                                </span>

                                <span class="order-date">
                                    Yesterday
                                </span>

                            </td>


                            <td>

                                <div class="customer-box">

                                    <div class="customer-avatar">
                                        MI
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Maryam Iqbal
                                        </div>

                                        <span class="customer-phone">
                                            0345 3216748
                                        </span>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <div class="order-items">

                                    Chicken Tikka Pizza,
                                    Chicken Pasta

                                    <div class="item-count">
                                        2 items
                                    </div>

                                </div>

                            </td>


                            <td>

                                <span class="order-total">
                                    PKR 1,680
                                </span>

                                <span class="payment-method">
                                    Card — Paid
                                </span>

                            </td>


                            <td>

                                <span class="order-status status-delivered">

                                    <i class="fa-solid fa-circle"></i>

                                    Delivered

                                </span>

                            </td>


                            <td>
                                10:45 AM
                            </td>


                            <td>

                                <div class="action-buttons">

                                    <button
                                        class="action-button"
                                        onclick="viewOrder('FM-1037')">

                                        <i class="fa-regular fa-eye"></i>

                                    </button>

                                    <button
                                        class="action-button"
                                        onclick="editOrder('FM-1037')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                    </tbody>

                </table>

            </div>

        </div>

    </section>

</main>



<!-- =====================================================
     NEW ORDER MODAL
====================================================== -->

<div class="modal" id="orderModal">


    <div class="modal-box">


        <div class="modal-header">

            <h3>
                Create New Order
            </h3>

            <button
                class="close-modal"
                onclick="closeOrderModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <div class="form-group">

            <label>
                Customer Name
            </label>

            <input
                type="text"
                id="customerName"
                placeholder="Enter customer name">

        </div>


        <div class="form-group">

            <label>
                Menu Item
            </label>

            <select id="menuItem">

                <option value="">
                    Select menu item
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
                    Creamy Chicken Pasta
                </option>

                <option>
                    Chocolate Lava Cake
                </option>

                <option>
                    Fresh Mango Shake
                </option>

            </select>

        </div>


        <div class="form-group">

            <label>
                Payment Method
            </label>

            <select id="paymentMethod">

                <option>
                    Cash on Delivery
                </option>

                <option>
                    Card
                </option>

                <option>
                    Online Payment
                </option>

            </select>

        </div>


        <div class="form-group">

            <label>
                Total Amount
            </label>

            <input
                type="number"
                id="orderAmount"
                placeholder="Enter total amount">

        </div>


        <div class="modal-actions">

            <button
                class="cancel-button"
                onclick="closeOrderModal()">

                Cancel

            </button>

            <button
                class="save-button"
                onclick="createOrder()">

                Create Order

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
   ORDER SEARCH + FILTER
========================================================= */

function filterOrders() {

    const search =
        document
            .getElementById("orderSearch")
            .value
            .toLowerCase();

    const status =
        document
            .getElementById("statusFilter")
            .value;

    const rows =
        document.querySelectorAll(
            "#ordersTable tr"
        );


    rows.forEach(function(row) {

        const rowText =
            row
                .getAttribute("data-search")
                .toLowerCase();

        const rowStatus =
            row.getAttribute("data-status");


        const searchMatch =
            rowText.includes(search);


        const statusMatch =
            status === "all" ||
            rowStatus === status;


        if (searchMatch && statusMatch) {

            row.style.display = "";

        } else {

            row.style.display = "none";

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
            .getElementById("orderSearch")
            .value = this.value;

        filterOrders();

    });


/* =========================================================
   VIEW ORDER
========================================================= */

function viewOrder(orderId) {

    alert(
        "Order Details\n\n" +
        "Order ID: #" +
        orderId +
        "\n\n" +
        "Customer and order details will be connected to the database later."
    );

}


/* =========================================================
   EDIT ORDER
========================================================= */

function editOrder(orderId) {

    alert(
        "Edit Order\n\n" +
        "Order #" +
        orderId +
        " selected for editing."
    );

}


/* =========================================================
   DELETE ORDER
========================================================= */

function deleteOrder(button) {

    const confirmDelete =
        confirm(
            "Are you sure you want to remove this order?"
        );


    if (confirmDelete) {

        button
            .closest("tr")
            .remove();

    }

}


/* =========================================================
   MODAL
========================================================= */

function openOrderModal() {

    document
        .getElementById("orderModal")
        .classList.add("show");

}


function closeOrderModal() {

    document
        .getElementById("orderModal")
        .classList.remove("show");

}


/* =========================================================
   CREATE ORDER
========================================================= */

function createOrder() {

    const customer =
        document
            .getElementById("customerName")
            .value
            .trim();

    const item =
        document
            .getElementById("menuItem")
            .value;

    const amount =
        document
            .getElementById("orderAmount")
            .value;


    if (
        customer === "" ||
        item === "" ||
        amount === ""
    ) {

        alert(
            "Please fill all required fields."
        );

        return;

    }


    alert(
        "New order created successfully for " +
        customer +
        "."
    );


    document
        .getElementById("customerName")
        .value = "";

    document
        .getElementById("menuItem")
        .value = "";

    document
        .getElementById("orderAmount")
        .value = "";


    closeOrderModal();

}


/* =========================================================
   CLOSE MODAL WHEN CLICKING OUTSIDE
========================================================= */

document
    .getElementById("orderModal")
    .addEventListener(
        "click",
        function(event) {

            if (
                event.target === this
            ) {

                closeOrderModal();

            }

        }
    );

</script>


</body>

</html>