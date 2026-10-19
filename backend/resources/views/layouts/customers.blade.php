<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Customers</title>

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
   CUSTOMER CONTENT
========================================================= */

.customers-content {
    padding: 28px 30px 45px;
}


/* INTRO */

.customers-intro {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 23px;
}

.customers-intro h2 {
    font-size: 24px;
    font-weight: 800;

    letter-spacing: -.6px;
}

.customers-intro p {
    color: var(--gray-text);

    font-size: 10px;

    margin-top: 5px;
}

.add-customer-button {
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

.add-customer-button:hover {
    background: var(--yellow-dark);
}


/* =========================================================
   STATS
========================================================= */

.customer-stats {
    display: grid;

    grid-template-columns: repeat(4,1fr);

    gap: 16px;

    margin-bottom: 22px;
}

.customer-stat {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 18px;

    min-height: 110px;

    transition: .2s;
}

.customer-stat:hover {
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

.stat-icon.blue {
    background: #eaf1ff;
    color: #4d73b0;
}

.stat-icon.orange {
    background: #fff0df;
    color: #d47a19;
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
   CUSTOMER PANEL
========================================================= */

.customer-panel {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 17px;

    overflow: hidden;
}


/* TOOLBAR */

.customer-toolbar {
    padding: 17px 18px;

    border-bottom: 1px solid #eef0ed;

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 15px;
}

.customer-search {
    width: 290px;

    height: 39px;

    background: #f7f8f6;

    border: 1px solid #e6e8e5;

    border-radius: 10px;

    display: flex;
    align-items: center;

    padding: 0 12px;
}

.customer-search i {
    color: #999d99;

    font-size: 11px;

    margin-right: 8px;
}

.customer-search input {
    border: none;
    outline: none;

    width: 100%;

    background: transparent;

    font-size: 10px;
}

.customer-filters {
    display: flex;
    gap: 8px;
}

.customer-filter {
    height: 39px;

    padding: 0 12px;

    border-radius: 10px;

    border: 1px solid #e6e8e5;

    background: #f7f8f6;

    color: #626762;

    font-size: 9px;

    outline: none;
}


/* =========================================================
   CUSTOMER TABLE
========================================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.customer-table {
    width: 100%;

    border-collapse: collapse;

    min-width: 900px;
}

.customer-table th {
    text-align: left;

    padding: 14px 18px;

    background: #fafbf9;

    border-bottom: 1px solid #eef0ed;

    color: #929691;

    font-size: 8px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .7px;
}

.customer-table td {
    padding: 15px 18px;

    border-bottom: 1px solid #f0f1ef;

    font-size: 9px;

    color: #555a56;

    vertical-align: middle;
}

.customer-table tr:last-child td {
    border-bottom: none;
}

.customer-table tbody tr {
    transition: .2s;
}

.customer-table tbody tr:hover {
    background: #fffdf3;
}


/* CUSTOMER */

.customer-info {
    display: flex;

    align-items: center;

    gap: 10px;
}

.customer-avatar {
    width: 39px;
    height: 39px;

    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 10px;

    font-weight: 800;

    background: var(--yellow-light);

    color: #8b7100;

    flex-shrink: 0;
}

.customer-name {
    color: #252825;

    font-size: 10px;

    font-weight: 800;
}

.customer-email {
    color: #9a9e9a;

    font-size: 8px;

    margin-top: 3px;
}


/* PHONE */

.phone-info {
    display: flex;

    align-items: center;

    gap: 6px;

    color: #666b67;
}

.phone-info i {
    color: var(--yellow-dark);
}


/* ORDERS */

.order-count {
    font-size: 10px;

    font-weight: 800;

    color: #292c2a;
}

.order-subtext {
    color: #a0a3a0;

    font-size: 8px;

    margin-top: 3px;
}


/* SPENDING */

.spending {
    font-weight: 800;

    color: #292c2a;

    font-size: 10px;
}


/* STATUS */

.customer-status {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 6px 9px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 800;
}

.customer-status.active {
    background: #eaf7ef;

    color: #348952;
}

.customer-status.inactive {
    background: #f0f1ef;

    color: #777c78;
}

.status-dot {
    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: currentColor;
}


/* ACTIONS */

.customer-actions {
    display: flex;

    gap: 6px;
}

.customer-action {
    width: 31px;
    height: 31px;

    border-radius: 8px;

    border: 1px solid #e5e8e4;

    background: #ffffff;

    color: #727772;

    font-size: 9px;

    transition: .2s;
}

.customer-action:hover {
    background: var(--yellow);

    border-color: var(--yellow);

    color: #111;
}

.customer-action.delete:hover {
    background: #fdebea;

    border-color: #fdebea;

    color: var(--red);
}


/* =========================================================
   PAGINATION
========================================================= */

.customer-footer {
    display: flex;

    align-items: center;
    justify-content: space-between;

    padding: 15px 18px;

    border-top: 1px solid #eef0ed;
}

.customer-result {
    color: #999d99;

    font-size: 8px;
}

.pagination {
    display: flex;

    gap: 5px;
}

.page-button {
    width: 30px;
    height: 30px;

    border: 1px solid #e5e8e4;

    background: #ffffff;

    border-radius: 8px;

    font-size: 9px;

    color: #666b67;
}

.page-button.active {
    background: var(--yellow);

    border-color: var(--yellow);

    color: #111;

    font-weight: 800;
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
    width: 500px;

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
.form-group select {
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

.form-group input:focus,
.form-group select:focus {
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

@media (max-width: 1150px) {

    .customer-stats {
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

    .customers-content {
        padding: 24px 18px 40px;
    }

}

@media (max-width: 650px) {

    .customer-stats {
        grid-template-columns: 1fr;
    }

    .customers-intro {
        flex-direction: column;
    }

    .add-customer-button {
        width: 100%;
        justify-content: center;
    }

    .customer-toolbar {
        flex-direction: column;
        align-items: stretch;
    }

    .customer-search {
        width: 100%;
    }

    .customer-filters {
        width: 100%;
    }

    .customer-filter {
        flex: 1;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .top-profile-info {
        display: none;
    }

    .customer-footer {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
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
                <a href="{{ url('/customers') }}" class="navigation-link active">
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
                    Customers
                </h1>

                <p>
                    Manage restaurant customers and their activity
                </p>

            </div>

        </div>


        <div class="topbar-right">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="topSearch"
                    placeholder="Search customers...">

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

    <section class="customers-content">


        <!-- INTRO -->

        <div class="customers-intro">

            <div>

                <h2>
                    Customer Management
                </h2>

                <p>
                    View customers, track their orders and manage restaurant relationships.
                </p>

            </div>


            <button
                class="add-customer-button"
                onclick="openCustomerModal()">

                <i class="fa-solid fa-user-plus"></i>

                Add Customer

            </button>

        </div>


        <!-- =================================================
             STATISTICS
        ================================================== -->

        <div class="customer-stats">


            <div class="customer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Total Customers
                    </div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </div>

                <div class="stat-number">
                    1,284
                </div>

                <div class="stat-note">
                    Registered customers
                </div>

            </div>


            <div class="customer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Active Customers
                    </div>

                    <div class="stat-icon green">

                        <i class="fa-solid fa-user-check"></i>

                    </div>

                </div>

                <div class="stat-number">
                    946
                </div>

                <div class="stat-note">
                    Ordered recently
                </div>

            </div>


            <div class="customer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        New This Month
                    </div>

                    <div class="stat-icon blue">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>

                </div>

                <div class="stat-number">
                    137
                </div>

                <div class="stat-note">
                    September registrations
                </div>

            </div>


            <div class="customer-stat">

                <div class="stat-top">

                    <div class="stat-label">
                        Average Spend
                    </div>

                    <div class="stat-icon orange">

                        <i class="fa-solid fa-wallet"></i>

                    </div>

                </div>

                <div class="stat-number">
                    PKR 2,840
                </div>

                <div class="stat-note">
                    Per customer
                </div>

            </div>


        </div>


        <!-- =================================================
             CUSTOMER PANEL
        ================================================== -->

        <div class="customer-panel">


            <!-- TOOLBAR -->

            <div class="customer-toolbar">

                <div class="customer-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="customerSearch"
                        placeholder="Search name, email or phone..."
                        onkeyup="filterCustomers()">

                </div>


                <div class="customer-filters">

                    <select
                        class="customer-filter"
                        id="statusFilter"
                        onchange="filterCustomers()">

                        <option value="all">
                            All Customers
                        </option>

                        <option value="active">
                            Active
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                    </select>


                    <select
                        class="customer-filter"
                        id="sortFilter"
                        onchange="sortCustomers()">

                        <option value="recent">
                            Recently Joined
                        </option>

                        <option value="orders">
                            Most Orders
                        </option>

                        <option value="spending">
                            Highest Spending
                        </option>

                    </select>

                </div>

            </div>


            <!-- TABLE -->

            <div class="table-wrapper">

                <table class="customer-table">

                    <thead>

                        <tr>

                            <th>
                                Customer
                            </th>

                            <th>
                                Phone
                            </th>

                            <th>
                                Orders
                            </th>

                            <th>
                                Total Spent
                            </th>

                            <th>
                                Last Order
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody id="customerTable">


                        <!-- CUSTOMER 1 -->

                        <tr
                            class="customer-row"
                            data-status="active"
                            data-search="Ali Raza ali.raza@gmail.com 03001234567"
                            data-orders="24"
                            data-spending="15840">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        AR
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Ali Raza
                                        </div>

                                        <div class="customer-email">
                                            ali.raza@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0300-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    24 Orders
                                </div>

                                <div class="order-subtext">
                                    Regular customer
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 15,840
                                </div>

                            </td>

                            <td>
                                19 Sep 2026
                            </td>

                            <td>

                                <span class="customer-status active">

                                    <span class="status-dot"></span>

                                    Active

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Ali Raza')"
                                        title="View">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Ali Raza')"
                                        title="Edit">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)"
                                        title="Delete">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 2 -->

                        <tr
                            class="customer-row"
                            data-status="active"
                            data-search="Sana Ahmed sana.ahmed@gmail.com 03111234567"
                            data-orders="18"
                            data-spending="12450">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        SA
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Sana Ahmed
                                        </div>

                                        <div class="customer-email">
                                            sana.ahmed@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0311-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    18 Orders
                                </div>

                                <div class="order-subtext">
                                    Frequent buyer
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 12,450
                                </div>

                            </td>

                            <td>
                                18 Sep 2026
                            </td>

                            <td>

                                <span class="customer-status active">

                                    <span class="status-dot"></span>

                                    Active

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Sana Ahmed')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Sana Ahmed')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 3 -->

                        <tr
                            class="customer-row"
                            data-status="active"
                            data-search="Ayesha Malik ayesha.malik@gmail.com 03221234567"
                            data-orders="31"
                            data-spending="21980">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        AM
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Ayesha Malik
                                        </div>

                                        <div class="customer-email">
                                            ayesha.malik@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0322-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    31 Orders
                                </div>

                                <div class="order-subtext">
                                    VIP customer
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 21,980
                                </div>

                            </td>

                            <td>
                                20 Sep 2026
                            </td>

                            <td>

                                <span class="customer-status active">

                                    <span class="status-dot"></span>

                                    Active

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Ayesha Malik')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Ayesha Malik')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 4 -->

                        <tr
                            class="customer-row"
                            data-status="active"
                            data-search="Hamza Khan hamza.khan@gmail.com 03331234567"
                            data-orders="15"
                            data-spending="9870">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        HK
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Hamza Khan
                                        </div>

                                        <div class="customer-email">
                                            hamza.khan@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0333-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    15 Orders
                                </div>

                                <div class="order-subtext">
                                    Returning customer
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 9,870
                                </div>

                            </td>

                            <td>
                                17 Sep 2026
                            </td>

                            <td>

                                <span class="customer-status active">

                                    <span class="status-dot"></span>

                                    Active

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Hamza Khan')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Hamza Khan')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 5 -->

                        <tr
                            class="customer-row"
                            data-status="inactive"
                            data-search="Maryam Iqbal maryam.iqbal@gmail.com 03441234567"
                            data-orders="7"
                            data-spending="4260">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        MI
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Maryam Iqbal
                                        </div>

                                        <div class="customer-email">
                                            maryam.iqbal@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0344-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    7 Orders
                                </div>

                                <div class="order-subtext">
                                    No recent order
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 4,260
                                </div>

                            </td>

                            <td>
                                28 Aug 2026
                            </td>

                            <td>

                                <span class="customer-status inactive">

                                    <span class="status-dot"></span>

                                    Inactive

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Maryam Iqbal')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Maryam Iqbal')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 6 -->

                        <tr
                            class="customer-row"
                            data-status="active"
                            data-search="Usman Tariq usman.tariq@gmail.com 03051234567"
                            data-orders="22"
                            data-spending="14350">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        UT
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Usman Tariq
                                        </div>

                                        <div class="customer-email">
                                            usman.tariq@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0305-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    22 Orders
                                </div>

                                <div class="order-subtext">
                                    Regular customer
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 14,350
                                </div>

                            </td>

                            <td>
                                19 Sep 2026
                            </td>

                            <td>

                                <span class="customer-status active">

                                    <span class="status-dot"></span>

                                    Active

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Usman Tariq')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Usman Tariq')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 7 -->

                        <tr
                            class="customer-row"
                            data-status="active"
                            data-search="Hina Shah hina.shah@gmail.com 03151234567"
                            data-orders="12"
                            data-spending="7680">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        HS
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Hina Shah
                                        </div>

                                        <div class="customer-email">
                                            hina.shah@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0315-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    12 Orders
                                </div>

                                <div class="order-subtext">
                                    Returning customer
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 7,680
                                </div>

                            </td>

                            <td>
                                16 Sep 2026
                            </td>

                            <td>

                                <span class="customer-status active">

                                    <span class="status-dot"></span>

                                    Active

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Hina Shah')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Hina Shah')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- CUSTOMER 8 -->

                        <tr
                            class="customer-row"
                            data-status="inactive"
                            data-search="Bilal Ahmed bilal.ahmed@gmail.com 03211234567"
                            data-orders="4"
                            data-spending="2180">

                            <td>

                                <div class="customer-info">

                                    <div class="customer-avatar">
                                        BA
                                    </div>

                                    <div>

                                        <div class="customer-name">
                                            Bilal Ahmed
                                        </div>

                                        <div class="customer-email">
                                            bilal.ahmed@gmail.com
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="phone-info">

                                    <i class="fa-solid fa-phone"></i>

                                    0321-1234567

                                </div>

                            </td>

                            <td>

                                <div class="order-count">
                                    4 Orders
                                </div>

                                <div class="order-subtext">
                                    No recent order
                                </div>

                            </td>

                            <td>

                                <div class="spending">
                                    PKR 2,180
                                </div>

                            </td>

                            <td>
                                05 Aug 2026
                            </td>

                            <td>

                                <span class="customer-status inactive">

                                    <span class="status-dot"></span>

                                    Inactive

                                </span>

                            </td>

                            <td>

                                <div class="customer-actions">

                                    <button
                                        class="customer-action"
                                        onclick="viewCustomer('Bilal Ahmed')">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                    <button
                                        class="customer-action"
                                        onclick="editCustomer('Bilal Ahmed')">

                                        <i class="fa-solid fa-pen"></i>

                                    </button>

                                    <button
                                        class="customer-action delete"
                                        onclick="deleteCustomer(this)">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                    </tbody>

                </table>

            </div>


            <!-- FOOTER -->

            <div class="customer-footer">

                <div class="customer-result">
                    Showing 8 of 1,284 customers
                </div>

                <div class="pagination">

                    <button class="page-button">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <button class="page-button active">
                        1
                    </button>

                    <button class="page-button">
                        2
                    </button>

                    <button class="page-button">
                        3
                    </button>

                    <button class="page-button">
                        ...
                    </button>

                    <button class="page-button">
                        12
                    </button>

                    <button class="page-button">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                </div>

            </div>


        </div>

    </section>

</main>


<!-- =====================================================
     ADD CUSTOMER MODAL
====================================================== -->

<div class="modal" id="customerModal">

    <div class="modal-box">

        <div class="modal-header">

            <h3>
                Add New Customer
            </h3>

            <button
                class="close-modal"
                onclick="closeCustomerModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <div class="form-row">

            <div class="form-group">

                <label>
                    First Name
                </label>

                <input
                    type="text"
                    id="firstName"
                    placeholder="e.g. Ahmed">

            </div>


            <div class="form-group">

                <label>
                    Last Name
                </label>

                <input
                    type="text"
                    id="lastName"
                    placeholder="e.g. Khan">

            </div>

        </div>


        <div class="form-group">

            <label>
                Email Address
            </label>

            <input
                type="email"
                id="customerEmail"
                placeholder="customer@example.com">

        </div>


        <div class="form-group">

            <label>
                Phone Number
            </label>

            <input
                type="text"
                id="customerPhone"
                placeholder="03XX-XXXXXXX">

        </div>


        <div class="form-row">

            <div class="form-group">

                <label>
                    Customer Type
                </label>

                <select id="customerType">

                    <option>
                        Regular Customer
                    </option>

                    <option>
                        VIP Customer
                    </option>

                    <option>
                        New Customer
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>
                    Status
                </label>

                <select id="customerStatus">

                    <option>
                        Active
                    </option>

                    <option>
                        Inactive
                    </option>

                </select>

            </div>

        </div>


        <div class="modal-actions">

            <button
                class="cancel-button"
                onclick="closeCustomerModal()">

                Cancel

            </button>

            <button
                class="save-button"
                onclick="createCustomer()">

                Add Customer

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
   CUSTOMER SEARCH
========================================================= */

function filterCustomers() {

    const search =
        document
            .getElementById("customerSearch")
            .value
            .toLowerCase();

    const status =
        document
            .getElementById("statusFilter")
            .value;

    const rows =
        document.querySelectorAll(".customer-row");


    rows.forEach(function(row) {

        const text =
            row
                .getAttribute("data-search")
                .toLowerCase();

        const rowStatus =
            row.getAttribute("data-status");


        const searchMatch =
            text.includes(search);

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
            .getElementById("customerSearch")
            .value = this.value;

        filterCustomers();

    });


/* =========================================================
   SORT CUSTOMERS
========================================================= */

function sortCustomers() {

    const sortValue =
        document
            .getElementById("sortFilter")
            .value;

    const table =
        document.getElementById("customerTable");

    const rows =
        Array.from(
            table.querySelectorAll(".customer-row")
        );


    rows.sort(function(a, b) {

        if (sortValue === "orders") {

            return Number(
                b.getAttribute("data-orders")
            ) -
            Number(
                a.getAttribute("data-orders")
            );

        }


        if (sortValue === "spending") {

            return Number(
                b.getAttribute("data-spending")
            ) -
            Number(
                a.getAttribute("data-spending")
            );

        }


        return 0;

    });


    rows.forEach(function(row) {

        table.appendChild(row);

    });

}


/* =========================================================
   VIEW CUSTOMER
========================================================= */

function viewCustomer(customerName) {

    alert(
        "Customer Details\n\n" +
        customerName +
        "\n\nCustomer profile details will be connected to the database later."
    );

}


/* =========================================================
   EDIT CUSTOMER
========================================================= */

function editCustomer(customerName) {

    alert(
        "Edit Customer\n\n" +
        customerName +
        "\n\nCustomer editing will be connected to the database later."
    );

}


/* =========================================================
   DELETE CUSTOMER
========================================================= */

function deleteCustomer(button) {

    const confirmDelete =
        confirm(
            "Are you sure you want to delete this customer?"
        );


    if (confirmDelete) {

        button
            .closest(".customer-row")
            .remove();

    }

}


/* =========================================================
   MODAL
========================================================= */

function openCustomerModal() {

    document
        .getElementById("customerModal")
        .classList.add("show");

}


function closeCustomerModal() {

    document
        .getElementById("customerModal")
        .classList.remove("show");

}


/* =========================================================
   CREATE CUSTOMER
========================================================= */

function createCustomer() {

    const firstName =
        document
            .getElementById("firstName")
            .value
            .trim();

    const lastName =
        document
            .getElementById("lastName")
            .value
            .trim();

    const email =
        document
            .getElementById("customerEmail")
            .value
            .trim();

    const phone =
        document
            .getElementById("customerPhone")
            .value
            .trim();


    if (
        firstName === "" ||
        lastName === "" ||
        email === "" ||
        phone === ""
    ) {

        alert(
            "Please fill all customer information."
        );

        return;

    }


    alert(
        "Customer added successfully!\n\n" +
        firstName + " " + lastName
    );


    document
        .getElementById("firstName")
        .value = "";

    document
        .getElementById("lastName")
        .value = "";

    document
        .getElementById("customerEmail")
        .value = "";

    document
        .getElementById("customerPhone")
        .value = "";


    closeCustomerModal();

}


/* =========================================================
   CLOSE MODAL OUTSIDE CLICK
========================================================= */

document
    .getElementById("customerModal")
    .addEventListener(
        "click",
        function(event) {

            if (event.target === this) {

                closeCustomerModal();

            }

        }
    );

</script>

</body>
</html>