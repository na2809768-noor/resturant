
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Reports</title>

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
    --blue: #4d73b0;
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


/* TOP PROFILE */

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
   REPORT CONTENT
========================================================= */

.reports-content {
    padding: 28px 30px 45px;
}


/* INTRO */

.reports-intro {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 23px;
}

.reports-intro h2 {
    font-size: 24px;
    font-weight: 800;

    letter-spacing: -.6px;
}

.reports-intro p {
    color: var(--gray-text);

    font-size: 10px;

    margin-top: 5px;
}

.report-actions {
    display: flex;
    gap: 8px;
}

.date-filter {
    height: 41px;

    border: 1px solid #e1e4e1;

    background: #ffffff;

    border-radius: 10px;

    padding: 0 13px;

    color: #555a56;

    font-size: 9px;

    outline: none;
}

.export-button {
    height: 41px;

    padding: 0 17px;

    border: none;

    border-radius: 10px;

    background: var(--yellow);

    color: #111;

    font-size: 10px;

    font-weight: 800;

    display: flex;
    align-items: center;

    gap: 7px;
}

.export-button:hover {
    background: var(--yellow-dark);
}


/* =========================================================
   SUMMARY CARDS
========================================================= */

.report-stats {
    display: grid;

    grid-template-columns: repeat(4,1fr);

    gap: 16px;

    margin-bottom: 22px;
}

.report-stat {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 18px;

    min-height: 122px;

    transition: .2s;
}

.report-stat:hover {
    transform: translateY(-2px);

    box-shadow: 0 10px 25px rgba(0,0,0,.05);
}

.report-stat-top {
    display: flex;

    align-items: center;
    justify-content: space-between;
}

.report-stat-label {
    color: #858985;

    font-size: 9px;
    font-weight: 700;
}

.report-stat-icon {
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

.report-stat-icon.green {
    background: #eaf7ef;
    color: #3c9a58;
}

.report-stat-icon.blue {
    background: #eaf1ff;
    color: #4d73b0;
}

.report-stat-icon.orange {
    background: #fff0df;
    color: #d47a19;
}

.report-stat-number {
    font-size: 22px;

    font-weight: 800;

    margin-top: 12px;
}

.report-stat-change {
    color: #3c9a58;

    font-size: 8px;

    margin-top: 3px;

    font-weight: 700;
}


/* =========================================================
   CHARTS
========================================================= */

.report-grid {
    display: grid;

    grid-template-columns: 1.65fr 1fr;

    gap: 18px;

    margin-bottom: 18px;
}

.report-card {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 17px;

    overflow: hidden;
}

.report-card-header {
    padding: 18px 20px;

    display: flex;

    align-items: center;
    justify-content: space-between;

    border-bottom: 1px solid #eef0ed;
}

.report-card-title h3 {
    font-size: 13px;

    font-weight: 800;
}

.report-card-title p {
    color: #999d99;

    font-size: 8px;

    margin-top: 4px;
}

.report-card-header select {
    height: 32px;

    border: 1px solid #e4e7e3;

    background: #f7f8f6;

    border-radius: 8px;

    padding: 0 9px;

    outline: none;

    font-size: 8px;

    color: #626762;
}


/* BAR CHART */

.chart-area {
    padding: 20px;

    height: 285px;

    display: flex;

    align-items: flex-end;

    gap: 17px;
}

.chart-column {
    flex: 1;

    height: 100%;

    display: flex;

    flex-direction: column;

    justify-content: flex-end;

    align-items: center;

    gap: 8px;
}

.chart-bars {
    width: 100%;

    height: 220px;

    display: flex;

    align-items: flex-end;

    justify-content: center;

    gap: 4px;

    border-bottom: 1px solid #e8ebe7;
}

.bar {
    width: 14px;

    border-radius: 5px 5px 0 0;

    background: var(--yellow);

    transition: .3s;
}

.bar.secondary {
    background: #e9ece8;
}

.bar:hover {
    opacity: .75;
}

.chart-label {
    color: #999d99;

    font-size: 8px;

    font-weight: 600;
}


/* DONUT */

.donut-content {
    height: 285px;

    padding: 20px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 24px;
}

.donut {
    width: 155px;
    height: 155px;

    border-radius: 50%;

    background:
        conic-gradient(
            var(--yellow) 0deg 135deg,
            #4d73b0 135deg 225deg,
            #45a45f 225deg 300deg,
            #d95d4c 300deg 360deg
        );

    display: flex;

    align-items: center;

    justify-content: center;

    position: relative;
}

.donut::after {
    content: "";

    width: 92px;
    height: 92px;

    border-radius: 50%;

    background: #ffffff;

    position: absolute;
}

.donut-center {
    position: absolute;

    z-index: 2;

    text-align: center;
}

.donut-center strong {
    display: block;

    font-size: 20px;

    font-weight: 800;
}

.donut-center span {
    color: #999d99;

    font-size: 8px;
}

.legend {
    display: flex;

    flex-direction: column;

    gap: 12px;
}

.legend-item {
    display: flex;

    align-items: center;

    gap: 8px;
}

.legend-dot {
    width: 8px;
    height: 8px;

    border-radius: 50%;
}

.legend-dot.yellow {
    background: var(--yellow);
}

.legend-dot.blue {
    background: #4d73b0;
}

.legend-dot.green {
    background: #45a45f;
}

.legend-dot.red {
    background: #d95d4c;
}

.legend-item span {
    color: #666b67;

    font-size: 8px;
}

.legend-item strong {
    margin-left: auto;

    font-size: 9px;
}


/* =========================================================
   LOWER REPORT CARDS
========================================================= */

.lower-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 18px;
}

.report-list {
    padding: 5px 0;
}

.report-list-item {
    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 14px 20px;

    border-bottom: 1px solid #f0f1ef;
}

.report-list-item:last-child {
    border-bottom: none;
}

.report-list-left {
    display: flex;

    align-items: center;

    gap: 11px;
}

.report-list-icon {
    width: 36px;
    height: 36px;

    border-radius: 10px;

    background: var(--yellow-light);

    color: var(--yellow-dark);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 12px;
}

.report-list-name strong {
    display: block;

    font-size: 9px;

    font-weight: 800;
}

.report-list-name span {
    display: block;

    color: #999d99;

    font-size: 8px;

    margin-top: 3px;
}

.report-list-value {
    font-size: 10px;

    font-weight: 800;

    color: #292c2a;
}


/* PERFORMANCE TABLE */

.performance-table-wrapper {
    overflow-x: auto;
}

.performance-table {
    width: 100%;

    border-collapse: collapse;

    min-width: 500px;
}

.performance-table th {
    text-align: left;

    padding: 13px 18px;

    background: #fafbf9;

    border-bottom: 1px solid #eef0ed;

    color: #929691;

    font-size: 8px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .6px;
}

.performance-table td {
    padding: 14px 18px;

    border-bottom: 1px solid #f0f1ef;

    font-size: 9px;

    color: #555a56;
}

.performance-table tr:last-child td {
    border-bottom: none;
}

.food-name {
    font-weight: 800;

    color: #292c2a;
}

.sales-value {
    font-weight: 800;

    color: #292c2a;
}

.performance-bar {
    width: 85px;

    height: 6px;

    background: #edf0ed;

    border-radius: 10px;

    overflow: hidden;
}

.performance-progress {
    height: 100%;

    background: var(--yellow);

    border-radius: 10px;
}


/* =========================================================
   REPORT BUTTONS
========================================================= */

.generate-report {
    margin-top: 18px;

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 18px 20px;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.generate-report-info {
    display: flex;

    align-items: center;

    gap: 12px;
}

.generate-report-icon {
    width: 40px;
    height: 40px;

    background: var(--yellow-light);

    color: var(--yellow-dark);

    border-radius: 11px;

    display: flex;

    align-items: center;
    justify-content: center;
}

.generate-report-info strong {
    display: block;

    font-size: 10px;
}

.generate-report-info span {
    display: block;

    color: #999d99;

    font-size: 8px;

    margin-top: 3px;
}

.generate-button {
    height: 37px;

    padding: 0 15px;

    border: none;

    background: var(--yellow);

    color: #111;

    border-radius: 9px;

    font-size: 9px;

    font-weight: 800;
}

.generate-button:hover {
    background: var(--yellow-dark);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1150px) {

    .report-stats {
        grid-template-columns: repeat(2,1fr);
    }

    .report-grid {
        grid-template-columns: 1fr;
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

    .reports-content {
        padding: 24px 18px 40px;
    }

}

@media (max-width: 650px) {

    .report-stats {
        grid-template-columns: 1fr;
    }

    .reports-intro {
        flex-direction: column;
    }

    .report-actions {
        width: 100%;
        flex-direction: column;
    }

    .date-filter,
    .export-button {
        width: 100%;
        justify-content: center;
    }

    .lower-grid {
        grid-template-columns: 1fr;
    }

    .donut-content {
        flex-direction: column;

        height: auto;

        padding: 25px;
    }

    .top-profile-info {
        display: none;
    }

    .generate-report {
        flex-direction: column;

        align-items: flex-start;

        gap: 15px;
    }

    .generate-button {
        width: 100%;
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
                <a href="{{ url('/offers') }}" class="navigation-link">
                    <i class="fa-solid fa-tags"></i>
                    <span>Offers</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/customers') }}" class="navigation-link">
                    <i class="fa-solid fa-users"></i>
                    <span>Customers</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/reports') }}" class="navigation-link active">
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
                    Reports
                </h1>

                <p>
                    Analyze restaurant performance and sales activity
                </p>

            </div>

        </div>


        <div class="topbar-right">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="topSearch"
                    placeholder="Search reports...">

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
         REPORT CONTENT
    ================================================== -->

    <section class="reports-content">


        <!-- INTRO -->

        <div class="reports-intro">

            <div>

                <h2>
                    Reports & Analytics
                </h2>

                <p>
                    Monitor sales, orders, customers and menu performance.
                </p>

            </div>


            <div class="report-actions">

                <select
                    class="date-filter"
                    id="dateFilter"
                    onchange="changePeriod()">

                    <option value="today">
                        Today
                    </option>

                    <option value="week" selected>
                        This Week
                    </option>

                    <option value="month">
                        This Month
                    </option>

                    <option value="year">
                        This Year
                    </option>

                </select>


                <button
                    class="export-button"
                    onclick="exportReport()">

                    <i class="fa-solid fa-download"></i>

                    Export Report

                </button>

            </div>

        </div>


        <!-- =================================================
             SUMMARY STATS
        ================================================== -->

        <div class="report-stats">


            <div class="report-stat">

                <div class="report-stat-top">

                    <div class="report-stat-label">
                        Total Revenue
                    </div>

                    <div class="report-stat-icon">

                        <i class="fa-solid fa-wallet"></i>

                    </div>

                </div>

                <div class="report-stat-number">
                    PKR 248,650
                </div>

                <div class="report-stat-change">
                    <i class="fa-solid fa-arrow-up"></i>
                    12.8% from last week
                </div>

            </div>


            <div class="report-stat">

                <div class="report-stat-top">

                    <div class="report-stat-label">
                        Total Orders
                    </div>

                    <div class="report-stat-icon green">

                        <i class="fa-solid fa-receipt"></i>

                    </div>

                </div>

                <div class="report-stat-number">
                    486
                </div>

                <div class="report-stat-change">
                    <i class="fa-solid fa-arrow-up"></i>
                    8.4% from last week
                </div>

            </div>


            <div class="report-stat">

                <div class="report-stat-top">

                    <div class="report-stat-label">
                        Average Order
                    </div>

                    <div class="report-stat-icon blue">

                        <i class="fa-solid fa-chart-line"></i>

                    </div>

                </div>

                <div class="report-stat-number">
                    PKR 511
                </div>

                <div class="report-stat-change">
                    <i class="fa-solid fa-arrow-up"></i>
                    5.2% from last week
                </div>

            </div>


            <div class="report-stat">

                <div class="report-stat-top">

                    <div class="report-stat-label">
                        New Customers
                    </div>

                    <div class="report-stat-icon orange">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>

                </div>

                <div class="report-stat-number">
                    137
                </div>

                <div class="report-stat-change">
                    <i class="fa-solid fa-arrow-up"></i>
                    16.3% this month
                </div>

            </div>


        </div>


        <!-- =================================================
             CHARTS
        ================================================== -->

        <div class="report-grid">


            <!-- SALES CHART -->

            <div class="report-card">

                <div class="report-card-header">

                    <div class="report-card-title">

                        <h3>
                            Revenue Overview
                        </h3>

                        <p>
                            Daily revenue performance
                        </p>

                    </div>

                    <select id="revenueFilter">

                        <option>
                            This Week
                        </option>

                        <option>
                            Last Week
                        </option>

                        <option>
                            This Month
                        </option>

                    </select>

                </div>


                <div class="chart-area">


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar"
                                style="height:48%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Mon
                        </span>

                    </div>


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar"
                                style="height:66%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Tue
                        </span>

                    </div>


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar"
                                style="height:58%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Wed
                        </span>

                    </div>


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar"
                                style="height:78%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Thu
                        </span>

                    </div>


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar"
                                style="height:70%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Fri
                        </span>

                    </div>


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar"
                                style="height:91%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Sat
                        </span>

                    </div>


                    <div class="chart-column">

                        <div class="chart-bars">

                            <div
                                class="bar secondary"
                                style="height:74%;">
                            </div>

                        </div>

                        <span class="chart-label">
                            Sun
                        </span>

                    </div>

                </div>

            </div>


            <!-- ORDER DISTRIBUTION -->

            <div class="report-card">

                <div class="report-card-header">

                    <div class="report-card-title">

                        <h3>
                            Order Distribution
                        </h3>

                        <p>
                            Orders by category
                        </p>

                    </div>

                </div>


                <div class="donut-content">

                    <div class="donut">

                        <div class="donut-center">

                            <strong>
                                486
                            </strong>

                            <span>
                                Orders
                            </span>

                        </div>

                    </div>


                    <div class="legend">

                        <div class="legend-item">

                            <span class="legend-dot yellow"></span>

                            <span>
                                Burgers
                            </span>

                            <strong>
                                37%
                            </strong>

                        </div>


                        <div class="legend-item">

                            <span class="legend-dot blue"></span>

                            <span>
                                Pizza
                            </span>

                            <strong>
                                25%
                            </strong>

                        </div>


                        <div class="legend-item">

                            <span class="legend-dot green"></span>

                            <span>
                                Drinks
                            </span>

                            <strong>
                                21%
                            </strong>

                        </div>


                        <div class="legend-item">

                            <span class="legend-dot red"></span>

                            <span>
                                Others
                            </span>

                            <strong>
                                17%
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =================================================
             LOWER REPORTS
        ================================================== -->

        <div class="lower-grid">


            <!-- TOP MENU ITEMS -->

            <div class="report-card">

                <div class="report-card-header">

                    <div class="report-card-title">

                        <h3>
                            Top Selling Items
                        </h3>

                        <p>
                            Best performing menu items
                        </p>

                    </div>

                    <i
                        class="fa-solid fa-arrow-trend-up"
                        style="color:#45a45f;">
                    </i>

                </div>


                <div class="report-list">


                    <div class="report-list-item">

                        <div class="report-list-left">

                            <div class="report-list-icon">

                                <i class="fa-solid fa-burger"></i>

                            </div>

                            <div class="report-list-name">

                                <strong>
                                    Zinger Burger
                                </strong>

                                <span>
                                    128 orders
                                </span>

                            </div>

                        </div>

                        <div class="report-list-value">
                            PKR 64,000
                        </div>

                    </div>


                    <div class="report-list-item">

                        <div class="report-list-left">

                            <div class="report-list-icon">

                                <i class="fa-solid fa-pizza-slice"></i>

                            </div>

                            <div class="report-list-name">

                                <strong>
                                    Chicken Pizza
                                </strong>

                                <span>
                                    94 orders
                                </span>

                            </div>

                        </div>

                        <div class="report-list-value">
                            PKR 56,400
                        </div>

                    </div>


                    <div class="report-list-item">

                        <div class="report-list-left">

                            <div class="report-list-icon">

                                <i class="fa-solid fa-drumstick-bite"></i>

                            </div>

                            <div class="report-list-name">

                                <strong>
                                    Chicken Broast
                                </strong>

                                <span>
                                    76 orders
                                </span>

                            </div>

                        </div>

                        <div class="report-list-value">
                            PKR 38,000
                        </div>

                    </div>


                    <div class="report-list-item">

                        <div class="report-list-left">

                            <div class="report-list-icon">

                                <i class="fa-solid fa-mug-hot"></i>

                            </div>

                            <div class="report-list-name">

                                <strong>
                                    Cold Coffee
                                </strong>

                                <span>
                                    63 orders
                                </span>

                            </div>

                        </div>

                        <div class="report-list-value">
                            PKR 18,900
                        </div>

                    </div>


                </div>

            </div>


            <!-- CATEGORY PERFORMANCE -->

            <div class="report-card">

                <div class="report-card-header">

                    <div class="report-card-title">

                        <h3>
                            Category Performance
                        </h3>

                        <p>
                            Revenue generated by category
                        </p>

                    </div>

                    <i
                        class="fa-solid fa-chart-column"
                        style="color:#e9ad00;">
                    </i>

                </div>


                <div class="performance-table-wrapper">

                    <table class="performance-table">

                        <thead>

                            <tr>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Orders
                                </th>

                                <th>
                                    Revenue
                                </th>

                                <th>
                                    Performance
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <tr>

                                <td>
                                    <span class="food-name">
                                        Burgers
                                    </span>
                                </td>

                                <td>
                                    182
                                </td>

                                <td>
                                    <span class="sales-value">
                                        PKR 91,200
                                    </span>
                                </td>

                                <td>

                                    <div class="performance-bar">

                                        <div
                                            class="performance-progress"
                                            style="width:92%;">
                                        </div>

                                    </div>

                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <span class="food-name">
                                        Pizza
                                    </span>
                                </td>

                                <td>
                                    121
                                </td>

                                <td>
                                    <span class="sales-value">
                                        PKR 72,600
                                    </span>
                                </td>

                                <td>

                                    <div class="performance-bar">

                                        <div
                                            class="performance-progress"
                                            style="width:76%;">
                                        </div>

                                    </div>

                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <span class="food-name">
                                        Fast Food
                                    </span>
                                </td>

                                <td>
                                    96
                                </td>

                                <td>
                                    <span class="sales-value">
                                        PKR 48,500
                                    </span>
                                </td>

                                <td>

                                    <div class="performance-bar">

                                        <div
                                            class="performance-progress"
                                            style="width:61%;">
                                        </div>

                                    </div>

                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <span class="food-name">
                                        Drinks
                                    </span>
                                </td>

                                <td>
                                    87
                                </td>

                                <td>
                                    <span class="sales-value">
                                        PKR 36,350
                                    </span>
                                </td>

                                <td>

                                    <div class="performance-bar">

                                        <div
                                            class="performance-progress"
                                            style="width:48%;">
                                        </div>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- =================================================
             GENERATE REPORT
        ================================================== -->

        <div class="generate-report">

            <div class="generate-report-info">

                <div class="generate-report-icon">

                    <i class="fa-solid fa-file-lines"></i>

                </div>

                <div>

                    <strong>
                        Generate Detailed Report
                    </strong>

                    <span>
                        Create a complete restaurant performance report for the selected period.
                    </span>

                </div>

            </div>


            <button
                class="generate-button"
                onclick="generateDetailedReport()">

                <i class="fa-solid fa-file-export"></i>

                Generate Report

            </button>

        </div>


    </section>

</main>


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
   PERIOD FILTER
========================================================= */

function changePeriod() {

    const period =
        document
            .getElementById("dateFilter")
            .value;

    const messages = {

        today: "Report period changed to Today.",

        week: "Report period changed to This Week.",

        month: "Report period changed to This Month.",

        year: "Report period changed to This Year."

    };

    alert(messages[period]);

}


/* =========================================================
   EXPORT REPORT
========================================================= */

function exportReport() {

    alert(
        "Export Report\n\n" +
        "Your restaurant report will be exported here.\n\n" +
        "Database/PDF export functionality can be connected later."
    );

}


/* =========================================================
   GENERATE DETAILED REPORT
========================================================= */

function generateDetailedReport() {

    alert(
        "Detailed Report\n\n" +
        "Detailed restaurant performance report generated successfully.\n\n" +
        "PDF generation can be connected to Laravel later."
    );

}


/* =========================================================
   TOP SEARCH
========================================================= */

document
    .getElementById("topSearch")
    .addEventListener("keyup", function() {

        const value =
            this.value
                .toLowerCase()
                .trim();

        const rows =
            document.querySelectorAll(
                ".performance-table tbody tr"
            );

        rows.forEach(function(row) {

            const text =
                row.innerText.toLowerCase();

            if (text.includes(value)) {

                row.style.display = "";

            } else {

                row.style.display = "none";

            }

        });

    });

</script>

</body>
</html>

