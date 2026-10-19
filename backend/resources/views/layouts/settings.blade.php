
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Settings</title>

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


/* =========================================================
   NAVIGATION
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


/* =========================================================
   PROFILE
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


/* MOBILE */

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
   SETTINGS CONTENT
========================================================= */

.settings-content {
    padding: 28px 30px 45px;
}


/* HEADER */

.settings-intro {
    margin-bottom: 23px;
}

.settings-intro h2 {
    font-size: 24px;

    font-weight: 800;

    letter-spacing: -.6px;
}

.settings-intro p {
    color: var(--gray-text);

    font-size: 10px;

    margin-top: 5px;
}


/* =========================================================
   SETTINGS LAYOUT
========================================================= */

.settings-layout {
    display: grid;

    grid-template-columns: 220px 1fr;

    gap: 18px;

    align-items: start;
}


/* SETTINGS NAV */

.settings-nav {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 16px;

    padding: 9px;
}

.settings-nav-title {
    padding: 10px 11px 8px;

    color: #a0a49f;

    font-size: 8px;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: 1px;
}

.settings-nav-button {
    width: 100%;

    height: 43px;

    border: none;

    background: transparent;

    border-radius: 10px;

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 0 11px;

    color: #777c78;

    font-size: 10px;

    font-weight: 700;

    text-align: left;

    margin-bottom: 3px;

    transition: .2s;
}

.settings-nav-button i {
    width: 18px;

    text-align: center;

    font-size: 12px;
}

.settings-nav-button:hover {
    background: #fff8dd;

    color: #171717;
}

.settings-nav-button.active {
    background: var(--yellow);

    color: #171717;

    box-shadow: 0 5px 13px rgba(255,201,0,.18);
}


/* =========================================================
   SETTINGS PANEL
========================================================= */

.settings-panel {
    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 17px;

    overflow: hidden;
}

.settings-section {
    padding: 22px;

    border-bottom: 1px solid #eef0ed;
}

.settings-section:last-child {
    border-bottom: none;
}

.section-heading {
    margin-bottom: 18px;
}

.section-heading h3 {
    font-size: 14px;

    font-weight: 800;
}

.section-heading p {
    color: #999d99;

    font-size: 8px;

    margin-top: 4px;
}


/* =========================================================
   RESTAURANT PROFILE
========================================================= */

.restaurant-profile {
    display: flex;

    align-items: center;

    gap: 15px;

    background: #fafbf9;

    border: 1px solid #eef0ed;

    border-radius: 13px;

    padding: 14px;

    margin-bottom: 18px;
}

.restaurant-logo {
    width: 58px;
    height: 58px;

    border-radius: 14px;

    background: var(--yellow);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 21px;

    color: #171717;

    box-shadow: 0 6px 16px rgba(255,201,0,.18);
}

.restaurant-profile-text strong {
    display: block;

    font-size: 13px;
}

.restaurant-profile-text span {
    display: block;

    color: #999d99;

    font-size: 8px;

    margin-top: 4px;
}

.change-logo {
    margin-left: auto;

    height: 32px;

    padding: 0 12px;

    background: #ffffff;

    border: 1px solid #e2e5e1;

    border-radius: 8px;

    font-size: 8px;

    font-weight: 700;
}

.change-logo:hover {
    background: #fff8dd;

    border-color: var(--yellow);
}


/* =========================================================
   FORM GRID
========================================================= */

.form-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 15px;
}

.form-group {
    display: flex;

    flex-direction: column;

    gap: 6px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 9px;

    font-weight: 800;

    color: #555a56;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;

    border: 1px solid #e2e5e1;

    background: #fafbf9;

    border-radius: 9px;

    outline: none;

    padding: 0 11px;

    height: 39px;

    font-size: 9px;

    color: #292c2a;

    transition: .2s;
}

.form-group textarea {
    height: 75px;

    resize: vertical;

    padding-top: 10px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    background: #ffffff;

    border-color: var(--yellow);

    box-shadow: 0 0 0 3px rgba(255,201,0,.10);
}


/* =========================================================
   TOGGLE SETTINGS
========================================================= */

.toggle-list {
    display: flex;

    flex-direction: column;

    gap: 10px;
}

.toggle-row {
    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 13px 14px;

    background: #fafbf9;

    border: 1px solid #eef0ed;

    border-radius: 11px;
}

.toggle-info {
    display: flex;

    align-items: center;

    gap: 11px;
}

.toggle-icon {
    width: 35px;
    height: 35px;

    background: var(--yellow-light);

    color: var(--yellow-dark);

    border-radius: 9px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 11px;
}

.toggle-text strong {
    display: block;

    font-size: 9px;
}

.toggle-text span {
    display: block;

    color: #999d99;

    font-size: 7px;

    margin-top: 3px;
}


/* TOGGLE */

.switch {
    position: relative;

    width: 38px;
    height: 21px;

    flex-shrink: 0;
}

.switch input {
    opacity: 0;

    width: 0;
    height: 0;
}

.slider {
    position: absolute;

    cursor: pointer;

    inset: 0;

    background: #dfe2df;

    border-radius: 20px;

    transition: .2s;
}

.slider:before {
    content: "";

    position: absolute;

    width: 15px;
    height: 15px;

    left: 3px;
    top: 3px;

    background: white;

    border-radius: 50%;

    transition: .2s;

    box-shadow: 0 1px 4px rgba(0,0,0,.15);
}

.switch input:checked + .slider {
    background: var(--yellow);
}

.switch input:checked + .slider:before {
    transform: translateX(17px);
}


/* =========================================================
   SECURITY CARD
========================================================= */

.security-item {
    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 14px;

    background: #fafbf9;

    border: 1px solid #eef0ed;

    border-radius: 11px;

    margin-bottom: 9px;
}

.security-left {
    display: flex;

    align-items: center;

    gap: 11px;
}

.security-icon {
    width: 36px;
    height: 36px;

    border-radius: 10px;

    background: #eaf1ff;

    color: var(--blue);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 12px;
}

.security-left strong {
    display: block;

    font-size: 9px;
}

.security-left span {
    display: block;

    color: #999d99;

    font-size: 7px;

    margin-top: 3px;
}

.security-button {
    height: 31px;

    padding: 0 11px;

    border: 1px solid #dfe2df;

    background: #ffffff;

    border-radius: 8px;

    font-size: 8px;

    font-weight: 700;
}

.security-button:hover {
    background: #fff8dd;

    border-color: var(--yellow);
}


/* =========================================================
   SAVE BAR
========================================================= */

.save-bar {
    margin-top: 18px;

    background: #ffffff;

    border: 1px solid var(--border);

    border-radius: 15px;

    padding: 15px 18px;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.save-info {
    display: flex;

    align-items: center;

    gap: 10px;
}

.save-info i {
    color: var(--green);

    font-size: 14px;
}

.save-info span {
    color: #858985;

    font-size: 8px;
}

.save-button {
    height: 38px;

    padding: 0 17px;

    border: none;

    border-radius: 9px;

    background: var(--yellow);

    color: #111;

    font-size: 9px;

    font-weight: 800;
}

.save-button:hover {
    background: var(--yellow-dark);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {

    .settings-layout {
        grid-template-columns: 190px 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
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

    .settings-content {
        padding: 24px 18px 40px;
    }

    .settings-layout {
        grid-template-columns: 1fr;
    }

    .settings-nav {
        display: grid;

        grid-template-columns: repeat(3, 1fr);

        gap: 4px;
    }

    .settings-nav-title {
        display: none;
    }

    .settings-nav-button {
        margin-bottom: 0;
        justify-content: center;
    }

    .settings-nav-button i {
        margin: 0;
    }

}


@media (max-width: 650px) {

    .settings-intro h2 {
        font-size: 21px;
    }

    .settings-nav {
        grid-template-columns: 1fr 1fr;
    }

    .settings-nav-button {
        justify-content: flex-start;
    }

    .settings-nav-button i {
        margin-right: 0;
    }

    .restaurant-profile {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .change-logo {
        margin-left: 73px;
        margin-top: -5px;
    }

    .save-bar {
        flex-direction: column;

        align-items: flex-start;

        gap: 13px;
    }

    .save-button {
        width: 100%;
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
                <a href="{{ url('/reports') }}" class="navigation-link">

                    <i class="fa-solid fa-chart-column"></i>

                    <span>Reports</span>

                </a>
            </li>


            <li>
                <a href="{{ url('/settings') }}" class="navigation-link active">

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
                    Settings
                </h1>

                <p>
                    Manage your restaurant account and application preferences
                </p>

            </div>

        </div>


        <div class="topbar-right">


            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="settingsSearch"
                    placeholder="Search settings...">

            </div>


            <button
                class="notification-button"
                onclick="showNotification()">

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
         SETTINGS CONTENT
    ================================================== -->

    <section class="settings-content">


        <div class="settings-intro">

            <h2>
                Restaurant Settings
            </h2>

            <p>
                Configure your restaurant information, orders, notifications and account preferences.
            </p>

        </div>



        <div class="settings-layout">


            <!-- SETTINGS NAV -->

            <aside class="settings-nav">

                <div class="settings-nav-title">
                    Settings Menu
                </div>


                <button
                    class="settings-nav-button active"
                    onclick="showSection('restaurant', this)">

                    <i class="fa-solid fa-store"></i>

                    Restaurant

                </button>


                <button
                    class="settings-nav-button"
                    onclick="showSection('orders', this)">

                    <i class="fa-solid fa-receipt"></i>

                    Orders

                </button>


                <button
                    class="settings-nav-button"
                    onclick="showSection('notifications', this)">

                    <i class="fa-regular fa-bell"></i>

                    Notifications

                </button>


                <button
                    class="settings-nav-button"
                    onclick="showSection('payments', this)">

                    <i class="fa-solid fa-credit-card"></i>

                    Payments

                </button>


                <button
                    class="settings-nav-button"
                    onclick="showSection('security', this)">

                    <i class="fa-solid fa-shield-halved"></i>

                    Security

                </button>

            </aside>



            <!-- SETTINGS PANEL -->

            <div class="settings-panel">



                <!-- =================================================
                     RESTAURANT SETTINGS
                ================================================== -->

                <div
                    class="settings-section"
                    id="restaurantSection">

                    <div class="section-heading">

                        <h3>
                            Restaurant Information
                        </h3>

                        <p>
                            Update your restaurant's basic information and contact details.
                        </p>

                    </div>


                    <div class="restaurant-profile">

                        <div class="restaurant-logo">

                            <i class="fa-solid fa-utensils"></i>

                        </div>


                        <div class="restaurant-profile-text">

                            <strong>
                                FoodMate Restaurant
                            </strong>

                            <span>
                                Restaurant profile image
                            </span>

                        </div>


                        <button
                            class="change-logo"
                            onclick="changeLogo()">

                            Change Logo

                        </button>

                    </div>



                    <div class="form-grid">


                        <div class="form-group">

                            <label>
                                Restaurant Name
                            </label>

                            <input
                                type="text"
                                value="FoodMate Restaurant">

                        </div>


                        <div class="form-group">

                            <label>
                                Restaurant Phone
                            </label>

                            <input
                                type="text"
                                value="+92 300 1234567">

                        </div>


                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="email"
                                value="info@foodmate.pk">

                        </div>


                        <div class="form-group">

                            <label>
                                Opening Hours
                            </label>

                            <input
                                type="text"
                                value="11:00 AM - 11:30 PM">

                        </div>


                        <div class="form-group full">

                            <label>
                                Restaurant Address
                            </label>

                            <textarea>College Road, Hafizabad, Punjab, Pakistan</textarea>

                        </div>


                        <div class="form-group">

                            <label>
                                Restaurant Category
                            </label>

                            <select>

                                <option selected>
                                    Fast Food & Restaurant
                                </option>

                                <option>
                                    Pizza Restaurant
                                </option>

                                <option>
                                    Pakistani Cuisine
                                </option>

                                <option>
                                    Cafe
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label>
                                Currency
                            </label>

                            <select>

                                <option selected>
                                    PKR - Pakistani Rupee
                                </option>

                                <option>
                                    USD - US Dollar
                                </option>

                            </select>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     ORDER SETTINGS
                ================================================== -->

                <div
                    class="settings-section"
                    id="ordersSection"
                    style="display:none;">

                    <div class="section-heading">

                        <h3>
                            Order Preferences
                        </h3>

                        <p>
                            Control how incoming restaurant orders are handled.
                        </p>

                    </div>


                    <div class="toggle-list">


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-bell"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        New Order Alerts
                                    </strong>

                                    <span>
                                        Receive an alert whenever a new order arrives.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>



                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Auto Accept Orders
                                    </strong>

                                    <span>
                                        Automatically accept orders from customers.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox">

                                <span class="slider"></span>

                            </label>

                        </div>



                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-clock"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Preparation Time
                                    </strong>

                                    <span>
                                        Show estimated preparation time to customers.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>



                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-motorcycle"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Delivery Orders
                                    </strong>

                                    <span>
                                        Allow customers to place delivery orders.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>



                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-bag-shopping"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Pickup Orders
                                    </strong>

                                    <span>
                                        Allow customers to collect orders from restaurant.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     NOTIFICATIONS
                ================================================== -->

                <div
                    class="settings-section"
                    id="notificationsSection"
                    style="display:none;">

                    <div class="section-heading">

                        <h3>
                            Notification Preferences
                        </h3>

                        <p>
                            Choose which restaurant activities should generate notifications.
                        </p>

                    </div>


                    <div class="toggle-list">


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-receipt"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        New Orders
                                    </strong>

                                    <span>
                                        Notify me about every new customer order.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-user-plus"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        New Customers
                                    </strong>

                                    <span>
                                        Receive alerts when new customers register.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-tags"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Offers & Promotions
                                    </strong>

                                    <span>
                                        Receive updates related to promotional campaigns.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox">

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-chart-line"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Weekly Reports
                                    </strong>

                                    <span>
                                        Receive weekly restaurant performance summaries.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     PAYMENT SETTINGS
                ================================================== -->

                <div
                    class="settings-section"
                    id="paymentsSection"
                    style="display:none;">

                    <div class="section-heading">

                        <h3>
                            Payment Settings
                        </h3>

                        <p>
                            Configure the payment methods available for customer orders.
                        </p>

                    </div>


                    <div class="toggle-list">


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Cash on Delivery
                                    </strong>

                                    <span>
                                        Customers can pay when their order arrives.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-credit-card"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Card Payments
                                    </strong>

                                    <span>
                                        Accept debit and credit card payments.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox"
                                    checked>

                                <span class="slider"></span>

                            </label>

                        </div>


                        <div class="toggle-row">

                            <div class="toggle-info">

                                <div class="toggle-icon">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </div>

                                <div class="toggle-text">

                                    <strong>
                                        Mobile Wallets
                                    </strong>

                                    <span>
                                        Enable digital wallet payments.
                                    </span>

                                </div>

                            </div>


                            <label class="switch">

                                <input
                                    type="checkbox">

                                <span class="slider"></span>

                            </label>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     SECURITY
                ================================================== -->

                <div
                    class="settings-section"
                    id="securitySection"
                    style="display:none;">

                    <div class="section-heading">

                        <h3>
                            Security
                        </h3>

                        <p>
                            Manage your administrator account security preferences.
                        </p>

                    </div>


                    <div class="security-item">

                        <div class="security-left">

                            <div class="security-icon">
                                <i class="fa-solid fa-key"></i>
                            </div>

                            <div>

                                <strong>
                                    Password
                                </strong>

                                <span>
                                    Last changed 24 days ago
                                </span>

                            </div>

                        </div>


                        <button
                            class="security-button"
                            onclick="changePassword()">

                            Change Password

                        </button>

                    </div>



                    <div class="security-item">

                        <div class="security-left">

                            <div class="security-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>

                                <strong>
                                    Two-Factor Authentication
                                </strong>

                                <span>
                                    Add another layer of account protection.
                                </span>

                            </div>

                        </div>


                        <label class="switch">

                            <input
                                type="checkbox">

                            <span class="slider"></span>

                        </label>

                    </div>



                    <div class="security-item">

                        <div class="security-left">

                            <div class="security-icon">
                                <i class="fa-solid fa-desktop"></i>
                            </div>

                            <div>

                                <strong>
                                    Login Sessions
                                </strong>

                                <span>
                                    2 active devices are currently signed in.
                                </span>

                            </div>

                        </div>


                        <button
                            class="security-button"
                            onclick="manageSessions()">

                            Manage

                        </button>

                    </div>

                </div>


            </div>

        </div>



        <!-- SAVE BAR -->

        <div class="save-bar">

            <div class="save-info">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    Your changes are currently stored as demo settings.
                </span>

            </div>


            <button
                class="save-button"
                onclick="saveSettings()">

                <i class="fa-solid fa-floppy-disk"></i>

                Save Changes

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
   SETTINGS TABS
========================================================= */

function showSection(section, button) {

    const sections = [

        "restaurant",
        "orders",
        "notifications",
        "payments",
        "security"

    ];


    sections.forEach(function(item) {

        const element =
            document.getElementById(item + "Section");

        if (element) {

            element.style.display = "none";

        }

    });


    document
        .getElementById(section + "Section")
        .style.display = "block";


    document
        .querySelectorAll(".settings-nav-button")
        .forEach(function(item) {

            item.classList.remove("active");

        });


    button.classList.add("active");

}


/* =========================================================
   SAVE SETTINGS
========================================================= */

function saveSettings() {

    alert(
        "Settings Saved\n\n" +
        "Your FoodMate restaurant settings have been updated successfully.\n\n" +
        "Database saving can be connected later."
    );

}


/* =========================================================
   CHANGE LOGO
========================================================= */

function changeLogo() {

    alert(
        "Change Restaurant Logo\n\n" +
        "Image upload functionality can be connected to Laravel storage later."
    );

}


/* =========================================================
   CHANGE PASSWORD
========================================================= */

function changePassword() {

    alert(
        "Change Password\n\n" +
        "Password update functionality can be connected to Laravel authentication later."
    );

}


/* =========================================================
   MANAGE SESSIONS
========================================================= */

function manageSessions() {

    alert(
        "Active Sessions\n\n" +
        "2 active devices:\n\n" +
        "• Chrome - Windows\n" +
        "• Chrome - Android\n\n" +
        "Session management can be connected to Laravel authentication later."
    );

}


/* =========================================================
   NOTIFICATION
========================================================= */

function showNotification() {

    alert(
        "Notifications\n\n" +
        "You have 3 new restaurant notifications."
    );

}


/* =========================================================
   SETTINGS SEARCH
========================================================= */

document
    .getElementById("settingsSearch")
    .addEventListener("keyup", function() {

        const value =
            this.value
                .toLowerCase()
                .trim();


        const rows =
            document.querySelectorAll(
                ".settings-section"
            );


        if (value === "") {

            rows.forEach(function(row) {

                row.style.display = "";

            });

            return;

        }


        rows.forEach(function(row) {

            const text =
                row.innerText.toLowerCase();


            if (text.includes(value)) {

                row.style.display = "block";

            } else {

                row.style.display = "none";

            }

        });

    });


</script>

</body>

</html>

