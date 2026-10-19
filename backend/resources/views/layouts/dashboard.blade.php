<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Admin Dashboard</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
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
   COLOR SYSTEM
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
    --blue: #4b82ce;
    --red: #d95d4c;
}


/* =========================================================
   MAIN APP
========================================================= */

.admin-app {
    min-height: 100vh;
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
   MAIN CONTENT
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


/* PAGE TITLE */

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


/* =========================================================
   TOPBAR RIGHT
========================================================= */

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


.search-box input::placeholder {

    color: #a3a7a3;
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


/* =========================================================
   MOBILE MENU
========================================================= */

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
   DASHBOARD CONTENT
========================================================= */

.dashboard-content {

    padding: 28px 30px 40px;
}


/* =========================================================
   WELCOME BANNER
========================================================= */

.welcome-banner {

    min-height: 160px;

    background: var(--yellow);

    border-radius: 20px;

    padding: 28px 30px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    position: relative;

    overflow: hidden;

    margin-bottom: 22px;
}


.welcome-banner::before {

    content: "";

    position: absolute;

    width: 270px;
    height: 270px;

    background: rgba(255,255,255,0.12);

    border-radius: 50%;

    right: -100px;
    top: -140px;
}


.welcome-banner::after {

    content: "";

    position: absolute;

    width: 170px;
    height: 170px;

    border: 27px solid rgba(255,255,255,0.10);

    border-radius: 50%;

    left: 45%;
    bottom: -125px;
}


.welcome-text {

    position: relative;

    z-index: 2;
}


.welcome-text small {

    color: rgba(0,0,0,0.52);

    font-size: 9px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: 1.4px;
}


.welcome-text h2 {

    font-size: 27px;

    font-weight: 800;

    letter-spacing: -0.8px;

    margin: 6px 0 7px;
}


.welcome-text p {

    color: rgba(0,0,0,0.58);

    font-size: 11px;

    line-height: 1.6;

    max-width: 580px;
}


.welcome-icon {

    position: relative;

    z-index: 2;

    width: 115px;
    height: 115px;

    margin-right: 40px;

    background: rgba(255,255,255,0.30);

    border-radius: 50%;

    display: flex;

    align-items: center;
    justify-content: center;
}


.welcome-icon i {

    font-size: 45px;

    color: #ffffff;

    filter:
        drop-shadow(0 7px 8px rgba(0,0,0,0.10));
}


/* =========================================================
   STATISTICS
========================================================= */

.stats-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 16px;

    margin-bottom: 20px;
}


.stat-card {

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 18px;

    transition: all 0.25s ease;
}


.stat-card:hover {

    transform: translateY(-3px);

    box-shadow:
        0 12px 28px rgba(0,0,0,0.06);
}


.stat-card-top {

    display: flex;

    align-items: center;

    justify-content: space-between;
}


.stat-icon {

    width: 42px;
    height: 42px;

    background: var(--yellow-light);

    color: var(--yellow-dark);

    border-radius: 12px;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 15px;
}


.stat-card:nth-child(2) .stat-icon {

    background: #eaf7ed;

    color: var(--green);
}


.stat-card:nth-child(3) .stat-icon {

    background: #edf4ff;

    color: var(--blue);
}


.stat-card:nth-child(4) .stat-icon {

    background: #fff0ec;

    color: var(--red);
}


.stat-menu {

    color: #b0b4b0;

    font-size: 13px;
}


.stat-number {

    font-size: 23px;

    font-weight: 800;

    margin-top: 15px;

    letter-spacing: -0.4px;
}


.stat-label {

    color: #858985;

    font-size: 10px;

    margin-top: 3px;
}


.stat-change {

    color: var(--green);

    font-size: 8px;

    font-weight: 700;

    margin-top: 11px;
}


.stat-change.neutral {

    color: #858985;
}


/* =========================================================
   DASHBOARD TWO COLUMN
========================================================= */

.dashboard-columns {

    display: grid;

    grid-template-columns:
        minmax(0, 1.6fr)
        minmax(280px, 0.8fr);

    gap: 18px;

    margin-bottom: 20px;
}


/* =========================================================
   PANEL
========================================================= */

.panel {

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    overflow: hidden;
}


.panel-header {

    min-height: 68px;

    padding: 16px 20px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom: 1px solid #eef0ed;
}


.panel-title h3 {

    font-size: 13px;

    font-weight: 800;
}


.panel-title p {

    color: #999d99;

    font-size: 9px;

    margin-top: 3px;
}


.panel-action {

    border: none;

    background: transparent;

    color: var(--yellow-dark);

    font-size: 9px;

    font-weight: 800;
}


/* =========================================================
   REVENUE CHART
========================================================= */

.chart-wrapper {

    padding: 22px 20px 26px;
}


.chart-area {

    height: 245px;

    display: flex;

    align-items: flex-end;

    gap: 13px;

    padding: 0 8px;

    border-bottom: 1px solid #e9ebe8;
}


.chart-bar {

    flex: 1;

    background: var(--yellow);

    border-radius: 7px 7px 0 0;

    min-width: 15px;

    position: relative;

    transition: 0.25s;
}


.chart-bar:hover {

    background: var(--yellow-dark);

    transform: translateY(-3px);
}


.chart-bar::after {

    content: attr(data-value);

    position: absolute;

    top: -19px;

    left: 50%;

    transform: translateX(-50%);

    color: #8e928e;

    font-size: 7px;

    opacity: 0;

    transition: 0.2s;
}


.chart-bar:hover::after {

    opacity: 1;
}


.chart-day {

    position: absolute;

    bottom: -23px;

    left: 50%;

    transform: translateX(-50%);

    color: #999d99;

    font-size: 8px;

    font-weight: 500;
}


/* =========================================================
   ORDER STATUS
========================================================= */

.status-body {

    padding: 21px;
}


.status-item {

    margin-bottom: 20px;
}


.status-item:last-child {

    margin-bottom: 0;
}


.status-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 7px;
}


.status-name {

    font-size: 10px;

    color: #555a56;

    font-weight: 700;
}


.status-percentage {

    font-size: 9px;

    color: #999d99;
}


.progress {

    width: 100%;

    height: 7px;

    background: #f0f1ef;

    border-radius: 20px;

    overflow: hidden;
}


.progress-bar {

    height: 100%;

    border-radius: 20px;

    background: var(--yellow);
}


.progress-green {

    background: var(--green);
}


.progress-blue {

    background: var(--blue);
}


.progress-red {

    background: var(--red);
}


/* =========================================================
   RECENT ORDERS
========================================================= */

.orders-panel {

    margin-bottom: 20px;
}


.table-wrapper {

    overflow-x: auto;
}


.orders-table {

    width: 100%;

    border-collapse: collapse;

    min-width: 750px;
}


.orders-table th {

    background: #fafbf9;

    padding: 13px 20px;

    text-align: left;

    color: #989c98;

    font-size: 8px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: 0.6px;

    border-bottom: 1px solid #eceeeb;
}


.orders-table td {

    padding: 13px 20px;

    border-bottom: 1px solid #f0f1ef;

    color: #686d69;

    font-size: 9px;
}


.orders-table tr:last-child td {

    border-bottom: none;
}


.orders-table tr:hover {

    background: #fffdf4;
}


.order-id {

    font-weight: 800;

    color: #252825 !important;
}


/* CUSTOMER */

.customer-info {

    display: flex;

    align-items: center;

    gap: 8px;
}


.customer-avatar {

    width: 31px;
    height: 31px;

    border-radius: 50%;

    background: var(--yellow-light);

    color: #7d6900;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 8px;

    font-weight: 800;
}


.customer-name {

    color: #303431;

    font-size: 9px;

    font-weight: 700;
}


.customer-email {

    color: #a1a5a1;

    font-size: 7px;

    margin-top: 2px;
}


.order-amount {

    color: #252825;

    font-weight: 800;
}


/* =========================================================
   STATUS BADGES
========================================================= */

.status-badge {

    display: inline-flex;

    align-items: center;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 7px;

    font-weight: 800;
}


.status-completed {

    background: #eaf8ee;

    color: #329050;
}


.status-preparing {

    background: #edf4ff;

    color: #3f73b8;
}


.status-pending {

    background: #fff6d9;

    color: #c28d00;
}


.status-cancelled {

    background: #ffefec;

    color: #cc5847;
}


/* =========================================================
   POPULAR ITEMS
========================================================= */

.food-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 13px;

    padding: 18px 20px 21px;
}


.food-card {

    background: #ffffff;

    border: 1px solid #e8eae7;

    border-radius: 13px;

    overflow: hidden;

    transition: 0.25s;
}


.food-card:hover {

    transform: translateY(-3px);

    box-shadow:
        0 10px 22px rgba(0,0,0,0.06);
}


.food-image {

    height: 105px;

    background: #f0f1ef;

    overflow: hidden;
}


.food-image img {

    width: 100%;
    height: 100%;

    object-fit: cover;

    display: block;

    transition: 0.3s;
}


.food-card:hover .food-image img {

    transform: scale(1.06);
}


.food-details {

    padding: 11px;
}


.food-details h4 {

    color: #2d312e;

    font-size: 10px;

    font-weight: 800;

    margin-bottom: 4px;
}


.food-category {

    color: #999d99;

    font-size: 8px;
}


.food-bottom {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-top: 8px;
}


.food-price {

    color: var(--yellow-dark);

    font-size: 9px;

    font-weight: 800;
}


.food-rating {

    color: #e3a900;

    font-size: 8px;

    font-weight: 700;
}


/* =========================================================
   NOTIFICATION DROPDOWN
========================================================= */

.notification-dropdown {

    display: none;

    position: fixed;

    top: 66px;

    right: 95px;

    width: 290px;

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 15px;

    box-shadow:
        0 15px 40px rgba(0,0,0,0.12);

    z-index: 2000;

    overflow: hidden;
}


.notification-dropdown.show {

    display: block;
}


.notification-header {

    padding: 15px;

    border-bottom: 1px solid #eef0ed;

    display: flex;

    justify-content: space-between;
}


.notification-header strong {

    font-size: 11px;
}


.notification-header span {

    color: var(--yellow-dark);

    font-size: 8px;

    font-weight: 700;
}


.notification-item {

    padding: 12px 15px;

    display: flex;

    gap: 10px;

    border-bottom: 1px solid #f1f2ef;
}


.notification-icon {

    width: 31px;
    height: 31px;

    border-radius: 10px;

    background: var(--yellow-light);

    color: var(--yellow-dark);

    display: flex;

    align-items: center;
    justify-content: center;

    flex-shrink: 0;
}


.notification-text strong {

    display: block;

    font-size: 9px;

    color: #333633;
}


.notification-text p {

    color: #969a96;

    font-size: 8px;

    line-height: 1.4;

    margin-top: 3px;
}


/* =========================================================
   RESPONSIVE 1150
========================================================= */

@media (max-width: 1150px) {

    .stats-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }


    .food-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }


    .dashboard-columns {

        grid-template-columns: 1fr;
    }

}


/* =========================================================
   RESPONSIVE 850
========================================================= */

@media (max-width: 850px) {

    .sidebar {

        transform: translateX(-100%);
    }


    .sidebar.open {

        transform: translateX(0);

        box-shadow:
            12px 0 35px rgba(0,0,0,0.15);
    }


    .main-content {

        margin-left: 0;
    }


    .mobile-menu-button {

        display: block;
    }


    .page-title {

        display: none;
    }


    .topbar {

        padding: 0 18px;
    }

}


/* =========================================================
   RESPONSIVE 600
========================================================= */

@media (max-width: 600px) {

    .dashboard-content {

        padding: 18px 13px 30px;
    }


    .topbar {

        padding: 0 13px;
    }


    .search-box {

        display: none;
    }


    .top-profile-info {

        display: none;
    }


    .stats-grid {

        grid-template-columns: 1fr;
    }


    .welcome-banner {

        padding: 24px;

        min-height: 180px;
    }


    .welcome-text h2 {

        font-size: 22px;
    }


    .welcome-text p {

        font-size: 10px;
    }


    .welcome-icon {

        width: 78px;
        height: 78px;

        margin-right: 0;
    }


    .welcome-icon i {

        font-size: 30px;
    }


    .food-grid {

        grid-template-columns:
            repeat(2, 1fr);

        padding: 13px;

        gap: 10px;
    }


    .food-image {

        height: 95px;
    }


    .panel-header {

        padding: 15px;
    }

}


/* =========================================================
   RESPONSIVE 400
========================================================= */

@media (max-width: 400px) {

    .topbar {

        height: 68px;
    }


    .top-avatar {

        width: 35px;
        height: 35px;
    }


    .notification-button {

        width: 35px;
        height: 35px;
    }


    .welcome-banner {

        border-radius: 17px;

        padding: 20px;
    }


    .welcome-icon {

        display: none;
    }


    .food-grid {

        grid-template-columns: 1fr;
    }

}


/* =========================================================
   OVERLAY
========================================================= */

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


</style>

</head>


<body>


<div class="admin-app">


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


                <!-- Dashboard -->

                <li>

                    <a
                        href="/dashboard"
                        class="navigation-link active">

                        <i class="fa-solid fa-chart-pie"></i>

                        <span>Dashboard</span>

                    </a>

                </li>


                <!-- Orders -->

                <li>

                    <a
                        href="/orders"
                        class="navigation-link">

                        <i class="fa-solid fa-receipt"></i>

                        <span>Orders</span>

                    </a>

                </li>


                <!-- Menu -->

                <li>

                    <a
                        href="/menu"
                        class="navigation-link">

                        <i class="fa-solid fa-bowl-food"></i>

                        <span>Menu Items</span>

                    </a>

                </li>


                <!-- Categories -->

                <li>

                    <a
                        href="/categories"
                        class="navigation-link">

                        <i class="fa-solid fa-layer-group"></i>

                        <span>Categories</span>

                    </a>

                </li>


                <!-- Offers -->

                <li>

                    <a
                        href="/offers"
                        class="navigation-link">

                        <i class="fa-solid fa-tags"></i>

                        <span>Offers</span>

                    </a>

                </li>


                <!-- Customers -->

                <li>

                    <a
                        href="/customers"
                        class="navigation-link">

                        <i class="fa-solid fa-users"></i>

                        <span>Customers</span>

                    </a>

                </li>


                <!-- Reports -->

                <li>

                    <a
                        href="/reports"
                        class="navigation-link">

                        <i class="fa-solid fa-chart-column"></i>

                        <span>Reports</span>

                    </a>

                </li>


                <!-- Settings -->

                <li>

                    <a
                        href="/settings"
                        class="navigation-link">

                        <i class="fa-solid fa-gear"></i>

                        <span>Settings</span>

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
                        Restaurant Admin
                    </span>

                </div>


            </div>


        </div>


    </aside>



    <!-- SIDEBAR OVERLAY -->

    <div
        class="sidebar-overlay"
        id="sidebarOverlay">
    </div>



    <!-- =====================================================
         MAIN
    ====================================================== -->

    <main class="main-content">


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <header class="topbar">


            <!-- MOBILE BUTTON -->

            <button
                class="mobile-menu-button"
                id="mobileMenuButton">

                <i class="fa-solid fa-bars"></i>

            </button>


            <!-- PAGE TITLE -->

            <div class="page-title">

                <h1>
                    Dashboard
                </h1>

                <p>
                    Restaurant overview and performance
                </p>

            </div>


            <!-- TOPBAR RIGHT -->

            <div class="topbar-right">


                <!-- SEARCH -->

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="orderSearch"
                        placeholder="Search orders...">

                </div>


                <!-- NOTIFICATION -->

                <button
                    class="notification-button"
                    id="notificationButton">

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
             NOTIFICATION DROPDOWN
        ================================================== -->

        <div
            class="notification-dropdown"
            id="notificationDropdown">


            <div class="notification-header">

                <strong>
                    Notifications
                </strong>

                <span>
                    3 New
                </span>

            </div>


            <div class="notification-item">

                <div class="notification-icon">

                    <i class="fa-solid fa-receipt"></i>

                </div>


                <div class="notification-text">

                    <strong>
                        New order received
                    </strong>

                    <p>
                        Order #FM-1024 has just been placed.
                    </p>

                </div>

            </div>


            <div class="notification-item">

                <div class="notification-icon">

                    <i class="fa-solid fa-bowl-food"></i>

                </div>


                <div class="notification-text">

                    <strong>
                        Menu update
                    </strong>

                    <p>
                        Burger Combo stock is running low.
                    </p>

                </div>

            </div>


            <div class="notification-item">

                <div class="notification-icon">

                    <i class="fa-solid fa-user-plus"></i>

                </div>


                <div class="notification-text">

                    <strong>
                        New customer
                    </strong>

                    <p>
                        A new customer registered today.
                    </p>

                </div>

            </div>


        </div>



        <!-- =================================================
             DASHBOARD CONTENT
        ================================================== -->

        <section class="dashboard-content">


            <!-- =================================================
                 WELCOME
            ================================================== -->

            <div class="welcome-banner">


                <div class="welcome-text">

                    <small>
                        FoodMate Restaurant Management
                    </small>


                    <h2>
                        Welcome back, Noor! 👋
                    </h2>


                    <p>
                        Manage your restaurant, monitor orders,
                        track revenue and keep your menu running
                        smoothly from one place.
                    </p>

                </div>


                <div class="welcome-icon">

                    <i class="fa-solid fa-burger"></i>

                </div>


            </div>



            <!-- =================================================
                 STAT CARDS
            ================================================== -->

            <div class="stats-grid">


                <!-- TOTAL ORDERS -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <div class="stat-icon">

                            <i class="fa-solid fa-receipt"></i>

                        </div>


                        <i class="fa-solid fa-ellipsis stat-menu"></i>

                    </div>


                    <div class="stat-number">
                        1,284
                    </div>


                    <div class="stat-label">
                        Total Orders
                    </div>


                    <div class="stat-change">

                        <i class="fa-solid fa-arrow-up"></i>

                        12.8% this month

                    </div>

                </div>



                <!-- REVENUE -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <div class="stat-icon">

                            <i class="fa-solid fa-wallet"></i>

                        </div>


                        <i class="fa-solid fa-ellipsis stat-menu"></i>

                    </div>


                    <div class="stat-number">
                        PKR 48,750
                    </div>


                    <div class="stat-label">
                        Today's Revenue
                    </div>


                    <div class="stat-change">

                        <i class="fa-solid fa-arrow-up"></i>

                        8.4% from yesterday

                    </div>

                </div>



                <!-- CUSTOMERS -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <div class="stat-icon">

                            <i class="fa-solid fa-users"></i>

                        </div>


                        <i class="fa-solid fa-ellipsis stat-menu"></i>

                    </div>


                    <div class="stat-number">
                        856
                    </div>


                    <div class="stat-label">
                        Total Customers
                    </div>


                    <div class="stat-change">

                        <i class="fa-solid fa-arrow-up"></i>

                        5.6% this month

                    </div>

                </div>



                <!-- MENU -->

                <div class="stat-card">

                    <div class="stat-card-top">

                        <div class="stat-icon">

                            <i class="fa-solid fa-bowl-food"></i>

                        </div>


                        <i class="fa-solid fa-ellipsis stat-menu"></i>

                    </div>


                    <div class="stat-number">
                        42
                    </div>


                    <div class="stat-label">
                        Menu Items
                    </div>


                    <div class="stat-change neutral">
                        39 available today
                    </div>

                </div>


            </div>



            <!-- =================================================
                 REVENUE + ORDER STATUS
            ================================================== -->

            <div class="dashboard-columns">


                <!-- REVENUE -->

                <div class="panel">


                    <div class="panel-header">

                        <div class="panel-title">

                            <h3>
                                Revenue Overview
                            </h3>

                            <p>
                                Weekly restaurant revenue
                            </p>

                        </div>


                        <button
                            class="panel-action">

                            This Week
                            <i class="fa-solid fa-chevron-down"></i>

                        </button>

                    </div>


                    <div class="chart-wrapper">


                        <div class="chart-area">


                            <div
                                class="chart-bar"
                                style="height:42%;"
                                data-value="18k">

                                <span class="chart-day">
                                    Mon
                                </span>

                            </div>


                            <div
                                class="chart-bar"
                                style="height:57%;"
                                data-value="24k">

                                <span class="chart-day">
                                    Tue
                                </span>

                            </div>


                            <div
                                class="chart-bar"
                                style="height:50%;"
                                data-value="21k">

                                <span class="chart-day">
                                    Wed
                                </span>

                            </div>


                            <div
                                class="chart-bar"
                                style="height:73%;"
                                data-value="31k">

                                <span class="chart-day">
                                    Thu
                                </span>

                            </div>


                            <div
                                class="chart-bar"
                                style="height:65%;"
                                data-value="28k">

                                <span class="chart-day">
                                    Fri
                                </span>

                            </div>


                            <div
                                class="chart-bar"
                                style="height:90%;"
                                data-value="38k">

                                <span class="chart-day">
                                    Sat
                                </span>

                            </div>


                            <div
                                class="chart-bar"
                                style="height:76%;"
                                data-value="32k">

                                <span class="chart-day">
                                    Sun
                                </span>

                            </div>


                        </div>

                    </div>

                </div>



                <!-- ORDER STATUS -->

                <div class="panel">


                    <div class="panel-header">

                        <div class="panel-title">

                            <h3>
                                Order Status
                            </h3>

                            <p>
                                Today's order distribution
                            </p>

                        </div>

                    </div>


                    <div class="status-body">


                        <!-- COMPLETED -->

                        <div class="status-item">

                            <div class="status-row">

                                <span class="status-name">
                                    Completed
                                </span>

                                <span class="status-percentage">
                                    58%
                                </span>

                            </div>


                            <div class="progress">

                                <div
                                    class="progress-bar progress-green"
                                    style="width:58%;">
                                </div>

                            </div>

                        </div>


                        <!-- PREPARING -->

                        <div class="status-item">

                            <div class="status-row">

                                <span class="status-name">
                                    Preparing
                                </span>

                                <span class="status-percentage">
                                    21%
                                </span>

                            </div>


                            <div class="progress">

                                <div
                                    class="progress-bar progress-blue"
                                    style="width:21%;">
                                </div>

                            </div>

                        </div>


                        <!-- PENDING -->

                        <div class="status-item">

                            <div class="status-row">

                                <span class="status-name">
                                    Pending
                                </span>

                                <span class="status-percentage">
                                    14%
                                </span>

                            </div>


                            <div class="progress">

                                <div
                                    class="progress-bar"
                                    style="width:14%;">
                                </div>

                            </div>

                        </div>


                        <!-- CANCELLED -->

                        <div class="status-item">

                            <div class="status-row">

                                <span class="status-name">
                                    Cancelled
                                </span>

                                <span class="status-percentage">
                                    7%
                                </span>

                            </div>


                            <div class="progress">

                                <div
                                    class="progress-bar progress-red"
                                    style="width:7%;">
                                </div>

                            </div>

                        </div>


                    </div>

                </div>


            </div>



            <!-- =================================================
                 RECENT ORDERS
            ================================================== -->

            <div class="panel orders-panel">


                <div class="panel-header">


                    <div class="panel-title">

                        <h3>
                            Recent Orders
                        </h3>

                        <p>
                            Latest orders received by your restaurant
                        </p>

                    </div>


                    <a
                        href="/orders"
                        class="panel-action">

                        View All

                    </a>


                </div>


                <div class="table-wrapper">


                    <table
                        class="orders-table"
                        id="ordersTable">


                        <thead>

                            <tr>

                                <th>
                                    Order ID
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Items
                                </th>

                                <th>
                                    Amount
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Time
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <!-- ORDER 1 -->

                            <tr>

                                <td class="order-id">
                                    #FM-1024
                                </td>


                                <td>

                                    <div class="customer-info">

                                        <div class="customer-avatar">
                                            AH
                                        </div>

                                        <div>

                                            <div class="customer-name">
                                                Ali Hassan
                                            </div>

                                            <div class="customer-email">
                                                ali@example.com
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    2 Items
                                </td>


                                <td class="order-amount">
                                    PKR 1,250
                                </td>


                                <td>

                                    <span
                                        class="status-badge status-completed">

                                        Completed

                                    </span>

                                </td>


                                <td>
                                    10:42 AM
                                </td>

                            </tr>



                            <!-- ORDER 2 -->

                            <tr>

                                <td class="order-id">
                                    #FM-1023
                                </td>


                                <td>

                                    <div class="customer-info">

                                        <div class="customer-avatar">
                                            SK
                                        </div>

                                        <div>

                                            <div class="customer-name">
                                                Sara Khan
                                            </div>

                                            <div class="customer-email">
                                                sara@example.com
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    3 Items
                                </td>


                                <td class="order-amount">
                                    PKR 1,850
                                </td>


                                <td>

                                    <span
                                        class="status-badge status-preparing">

                                        Preparing

                                    </span>

                                </td>


                                <td>
                                    10:18 AM
                                </td>

                            </tr>



                            <!-- ORDER 3 -->

                            <tr>

                                <td class="order-id">
                                    #FM-1022
                                </td>


                                <td>

                                    <div class="customer-info">

                                        <div class="customer-avatar">
                                            UH
                                        </div>

                                        <div>

                                            <div class="customer-name">
                                                Usman Haider
                                            </div>

                                            <div class="customer-email">
                                                usman@example.com
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    1 Item
                                </td>


                                <td class="order-amount">
                                    PKR 550
                                </td>


                                <td>

                                    <span
                                        class="status-badge status-pending">

                                        Pending

                                    </span>

                                </td>


                                <td>
                                    09:56 AM
                                </td>

                            </tr>



                            <!-- ORDER 4 -->

                            <tr>

                                <td class="order-id">
                                    #FM-1021
                                </td>


                                <td>

                                    <div class="customer-info">

                                        <div class="customer-avatar">
                                            MA
                                        </div>

                                        <div>

                                            <div class="customer-name">
                                                Maryam Ali
                                            </div>

                                            <div class="customer-email">
                                                maryam@example.com
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td>
                                    4 Items
                                </td>


                                <td class="order-amount">
                                    PKR 2,450
                                </td>


                                <td>

                                    <span
                                        class="status-badge status-completed">

                                        Completed

                                    </span>

                                </td>


                                <td>
                                    09:30 AM
                                </td>

                            </tr>


                        </tbody>

                    </table>


                </div>

            </div>



            <!-- =================================================
                 POPULAR MENU ITEMS
            ================================================== -->

            <div class="panel">


                <div class="panel-header">


                    <div class="panel-title">

                        <h3>
                            Popular Menu Items
                        </h3>

                        <p>
                            Best performing food items
                        </p>

                    </div>


                    <a
                        href="/menu"
                        class="panel-action">

                        Manage Menu

                    </a>


                </div>


                <div class="food-grid">


                    <!-- BURGER -->

                    <div class="food-card">

                        <div class="food-image">

                            <img
                                src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=500&q=80"
                                alt="Classic Beef Burger">

                        </div>


                        <div class="food-details">

                            <h4>
                                Classic Beef Burger
                            </h4>

                            <span class="food-category">
                                Fast Food
                            </span>


                            <div class="food-bottom">

                                <span class="food-price">
                                    PKR 550
                                </span>

                                <span class="food-rating">
                                    ★ 4.9
                                </span>

                            </div>

                        </div>

                    </div>



                    <!-- PIZZA -->

                    <div class="food-card">

                        <div class="food-image">

                            <img
                                src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=500&q=80"
                                alt="Cheese Pizza">

                        </div>


                        <div class="food-details">

                            <h4>
                                Cheese Pizza
                            </h4>

                            <span class="food-category">
                                Pizza
                            </span>


                            <div class="food-bottom">

                                <span class="food-price">
                                    PKR 1,200
                                </span>

                                <span class="food-rating">
                                    ★ 4.8
                                </span>

                            </div>

                        </div>

                    </div>



                    <!-- SALAD -->

                    <div class="food-card">

                        <div class="food-image">

                            <img
                                src="https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=500&q=80"
                                alt="Fresh Garden Salad">

                        </div>


                        <div class="food-details">

                            <h4>
                                Fresh Garden Salad
                            </h4>

                            <span class="food-category">
                                Healthy
                            </span>


                            <div class="food-bottom">

                                <span class="food-price">
                                    PKR 650
                                </span>

                                <span class="food-rating">
                                    ★ 4.7
                                </span>

                            </div>

                        </div>

                    </div>



                    <!-- DRINK -->

                    <div class="food-card">

                        <div class="food-image">

                            <img
                                src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=500&q=80"
                                alt="Fresh Lemon Drink">

                        </div>


                        <div class="food-details">

                            <h4>
                                Fresh Lemon Drink
                            </h4>

                            <span class="food-category">
                                Drinks
                            </span>


                            <div class="food-bottom">

                                <span class="food-price">
                                    PKR 250
                                </span>

                                <span class="food-rating">
                                    ★ 4.6
                                </span>

                            </div>

                        </div>

                    </div>


                </div>

            </div>


        </section>


    </main>


</div>



<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

/* =========================================================
   SIDEBAR
========================================================= */

const sidebar =
    document.getElementById("sidebar");

const mobileMenuButton =
    document.getElementById("mobileMenuButton");

const sidebarOverlay =
    document.getElementById("sidebarOverlay");


mobileMenuButton.addEventListener("click", function () {

    sidebar.classList.toggle("open");

    sidebarOverlay.classList.toggle("show");

});


sidebarOverlay.addEventListener("click", function () {

    sidebar.classList.remove("open");

    sidebarOverlay.classList.remove("show");

});


/* =========================================================
   NOTIFICATIONS
========================================================= */

const notificationButton =
    document.getElementById("notificationButton");

const notificationDropdown =
    document.getElementById("notificationDropdown");


notificationButton.addEventListener("click", function (event) {

    event.stopPropagation();

    notificationDropdown.classList.toggle("show");

});


document.addEventListener("click", function (event) {

    if (
        !notificationDropdown.contains(event.target) &&
        !notificationButton.contains(event.target)
    ) {

        notificationDropdown.classList.remove("show");

    }

});


/* =========================================================
   ORDER SEARCH
========================================================= */

const orderSearch =
    document.getElementById("orderSearch");

const orderRows =
    document.querySelectorAll("#ordersTable tbody tr");


orderSearch.addEventListener("input", function () {

    const searchValue =
        this.value.toLowerCase().trim();


    orderRows.forEach(function (row) {

        const rowText =
            row.innerText.toLowerCase();


        if (rowText.includes(searchValue)) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

});


/* =========================================================
   SIDEBAR ACTIVE ITEM
========================================================= */

const navigationLinks =
    document.querySelectorAll(".navigation-link");


navigationLinks.forEach(function (link) {

    link.addEventListener("click", function () {

        navigationLinks.forEach(function (item) {

            item.classList.remove("active");

        });


        this.classList.add("active");


        if (window.innerWidth <= 850) {

            sidebar.classList.remove("open");

            sidebarOverlay.classList.remove("show");

        }

    });

});

</script>


</body>

</html>