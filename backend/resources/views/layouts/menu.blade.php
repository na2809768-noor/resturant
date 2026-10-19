<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Menu Items</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DM Sans", sans-serif;
            background: #f6f7f9;
            color: #1d2433;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        textarea,
        select {
            font-family: inherit;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e9ebef;
            padding: 24px 16px;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: #ffc900;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1d2433;
            font-size: 20px;
        }

        .logo-text h2 {
            font-size: 20px;
            font-weight: 700;
        }

        .logo-text span {
            font-size: 11px;
            color: #8a909b;
        }

        .nav-title {
            padding: 0 12px;
            font-size: 11px;
            text-transform: uppercase;
            color: #9ca1aa;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #69707d;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .nav-link:hover {
            background: #fff8d9;
            color: #1d2433;
        }

        .nav-link.active {
            background: #ffc900;
            color: #1d2433;
        }

        /* ================= MAIN ================= */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            height: 76px;
            background: #ffffff;
            border-bottom: 1px solid #e9ebef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .top-search {
            width: 320px;
            position: relative;
        }

        .top-search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0a5ae;
        }

        .top-search input {
            width: 100%;
            height: 42px;
            border: 1px solid #e4e6ea;
            border-radius: 10px;
            padding: 0 15px 0 42px;
            outline: none;
            font-size: 13px;
        }

        .top-search input:focus {
            border-color: #ffc900;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .notification {
            width: 38px;
            height: 38px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #656c78;
            position: relative;
        }

        .notification span {
            position: absolute;
            top: 5px;
            right: 6px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ff4d4f;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #1d2433;
            color: #ffc900;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
        }

        .profile-info span {
            display: block;
            font-size: 11px;
            color: #9298a3;
        }

        /* ================= CONTENT ================= */

        .content {
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .page-title p {
            color: #8a909b;
            font-size: 13px;
        }

        .btn-primary {
            background: #ffc900;
            color: #1d2433;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #e9b900;
        }

        /* ================= FILTER ================= */

        .filters {
            background: #ffffff;
            border: 1px solid #e9ebef;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
        }

        .filter-search {
            flex: 1;
            position: relative;
        }

        .filter-search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ba1aa;
        }

        .filter-search input,
        .category-filter {
            height: 42px;
            border: 1px solid #e2e5e9;
            border-radius: 9px;
            background: #fff;
            outline: none;
            font-size: 13px;
        }

        .filter-search input {
            width: 100%;
            padding: 0 14px 0 40px;
        }

        .category-filter {
            padding: 0 14px;
            min-width: 180px;
        }

        /* ================= PRODUCTS ================= */

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #e9ebef;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.2s;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 36, 50, 0.08);
        }

        .product-image {
            height: 190px;
            position: relative;
            background: #f1f2f4;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .availability {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            background: #e9f8ef;
            color: #168449;
        }

        .availability.off {
            background: #ffe9e9;
            color: #d83a3a;
        }

        .product-body {
            padding: 17px;
        }

        .product-category {
            color: #a18a00;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .product-name {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .product-description {
            color: #858b96;
            font-size: 12px;
            line-height: 1.5;
            min-height: 36px;
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 17px;
            padding-top: 14px;
            border-top: 1px solid #eef0f2;
        }

        .price {
            font-size: 17px;
            font-weight: 700;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border: 1px solid #e2e5e9;
            background: #fff;
            border-radius: 8px;
            cursor: pointer;
            color: #646b76;
            transition: 0.2s;
        }

        .action-btn:hover {
            background: #f5f6f7;
        }

        .action-btn.delete:hover {
            background: #fff0f0;
            color: #d73535;
            border-color: #ffd0d0;
        }

        /* ================= EMPTY ================= */

        .empty-state {
            display: none;
            background: #fff;
            border: 1px dashed #dfe2e7;
            border-radius: 15px;
            padding: 55px 20px;
            text-align: center;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 42px;
            color: #c5c9d0;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            margin-bottom: 6px;
        }

        .empty-state p {
            color: #8c929c;
            font-size: 13px;
        }

        /* ================= MODAL ================= */

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.55);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 20px 22px;
            border-bottom: 1px solid #eceef1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            font-size: 19px;
        }

        .close-btn {
            border: none;
            background: transparent;
            font-size: 20px;
            color: #777d87;
            cursor: pointer;
        }

        .modal-body {
            padding: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            border: 1px solid #dfe2e6;
            border-radius: 9px;
            padding: 11px 12px;
            outline: none;
            font-size: 13px;
        }

        .form-group textarea {
            min-height: 90px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #ffc900;
        }

        .availability-check {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .modal-footer {
            padding: 17px 22px;
            border-top: 1px solid #eceef1;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            background: #f1f2f4;
            color: #4d5460;
            border: none;
            border-radius: 9px;
            padding: 11px 17px;
            font-weight: 600;
            cursor: pointer;
        }

        /* ================= TOAST ================= */

        .toast {
            position: fixed;
            right: 25px;
            bottom: 25px;
            background: #1d2433;
            color: #fff;
            padding: 13px 17px;
            border-radius: 10px;
            font-size: 13px;
            z-index: 3000;
            display: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .toast.show {
            display: block;
        }

        /* ================= LOADING ================= */

        .loading {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
            color: #858b96;
        }

        .loading i {
            margin-right: 8px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 1100px) {
            .products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {

            .sidebar {
                width: 72px;
                padding: 20px 10px;
            }

            .logo {
                justify-content: center;
                padding: 0;
            }

            .logo-text,
            .nav-title,
            .nav-link span,
            .profile-info {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 8px;
            }

            .main {
                margin-left: 72px;
            }

            .topbar {
                padding: 0 18px;
            }

            .top-search {
                width: 220px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {

            .topbar {
                height: auto;
                min-height: 70px;
                gap: 10px;
            }

            .top-search {
                width: 100%;
            }

            .notification {
                display: none;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .filters {
                flex-direction: column;
            }

            .category-filter {
                width: 100%;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .modal {
                max-height: 90vh;
                overflow-y: auto;
            }
        }
    </style>
</head>

<body>

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-utensils"></i>
            </div>

            <div class="logo-text">
                <h2>FoodMate</h2>
                <span>Restaurant Admin</span>
            </div>

        </div>

        <div class="nav-title">Main Menu</div>

        <a href="/dashboard" class="nav-link">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="/orders" class="nav-link">
            <i class="fa-solid fa-receipt"></i>
            <span>Orders</span>
        </a>

        <a href="/menu" class="nav-link active">
            <i class="fa-solid fa-bowl-food"></i>
            <span>Menu Items</span>
        </a>

        <a href="/categories" class="nav-link">
            <i class="fa-solid fa-layer-group"></i>
            <span>Categories</span>
        </a>

        <a href="/offers" class="nav-link">
            <i class="fa-solid fa-tags"></i>
            <span>Offers</span>
        </a>

        <a href="/customers" class="nav-link">
            <i class="fa-solid fa-users"></i>
            <span>Customers</span>
        </a>

        <a href="/reports" class="nav-link">
            <i class="fa-solid fa-chart-column"></i>
            <span>Reports</span>
        </a>

        <a href="/settings" class="nav-link">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

    </aside>


    <!-- ================= MAIN ================= -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="top-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="topSearch"
                    placeholder="Search menu items..."
                >

            </div>

            <div class="top-right">

                <div class="notification">
                    <i class="fa-regular fa-bell"></i>
                    <span></span>
                </div>

                <div class="profile">

                    <div class="profile-avatar">
                        N
                    </div>

                    <div class="profile-info">
                        <strong>Noor</strong>
                        <span>Restaurant Admin</span>
                    </div>

                </div>

            </div>

        </header>


        <!-- CONTENT -->

        <section class="content">

            <div class="page-header">

                <div class="page-title">

                    <h1>Menu Items</h1>

                    <p>
                        Add, edit and remove products from your restaurant menu.
                    </p>

                </div>

                <button
                    class="btn-primary"
                    onclick="openAddModal()"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add Product
                </button>

            </div>


            <!-- FILTERS -->

            <div class="filters">

                <div class="filter-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="productSearch"
                        placeholder="Search products..."
                    >

                </div>

                <select
                    id="categoryFilter"
                    class="category-filter"
                >

                    <option value="all">
                        All Categories
                    </option>

                </select>

            </div>


            <!-- PRODUCTS -->

            <div
                class="products-grid"
                id="productsGrid"
            >

                <div class="loading" id="loading">

                    <i class="fa-solid fa-spinner fa-spin"></i>

                    Loading products...

                </div>

                <div
                    class="empty-state"
                    id="emptyState"
                >

                    <i class="fa-solid fa-utensils"></i>

                    <h3>No products found</h3>

                    <p>
                        Add your first menu item to get started.
                    </p>

                </div>

            </div>

        </section>

    </main>


    <!-- ================= MODAL ================= -->

    <div
        class="modal-overlay"
        id="modalOverlay"
    >

        <div class="modal">

            <div class="modal-header">

                <h2 id="modalTitle">
                    Add Product
                </h2>

                <button
                    class="close-btn"
                    onclick="closeModal()"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>


            <form id="productForm">

                <div class="modal-body">

                    <div class="form-grid">

                        <div class="form-group">

                            <label>
                                Product Name
                            </label>

                            <input
                                type="text"
                                id="productName"
                                placeholder="e.g. Chicken Burger"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Price (PKR)
                            </label>

                            <input
                                type="number"
                                id="productPrice"
                                placeholder="550"
                                min="0"
                                step="0.01"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Category
                            </label>

                            <input
                                type="text"
                                id="productCategory"
                                placeholder="e.g. Burgers"
                            >

                        </div>


                        <div class="form-group">

                            <label>
                                Image URL
                            </label>

                            <input
                                type="text"
                                id="productImage"
                                placeholder="https://..."
                            >

                        </div>


                        <div class="form-group full">

                            <label>
                                Description
                            </label>

                            <textarea
                                id="productDescription"
                                placeholder="Describe your product..."
                            ></textarea>

                        </div>


                        <div class="form-group full">

                            <label class="availability-check">

                                <input
                                    type="checkbox"
                                    id="productAvailable"
                                    checked
                                >

                                Product is available

                            </label>

                        </div>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-secondary"
                        onclick="closeModal()"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn-primary"
                        id="saveButton"
                    >
                        <i class="fa-solid fa-check"></i>
                        Save Product
                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- TOAST -->

    <div
        class="toast"
        id="toast"
    ></div>


    <script>

        /* ==================================================
           API
        ================================================== */

        const API_URL = "http://127.0.0.1:8001/api/products";


        /* ==================================================
           VARIABLES
        ================================================== */

        let allProducts = [];
        let editingProductId = null;


        /* ==================================================
           LOAD PRODUCTS
        ================================================== */

        async function loadProducts() {

            const loading = document.getElementById("loading");

            loading.style.display = "block";

            try {

                const response = await fetch(API_URL);

                if (!response.ok) {
                    throw new Error("Failed to load products");
                }

                const result = await response.json();

                allProducts = result.data || [];

                updateCategories();

                renderProducts();

            } catch (error) {

                console.error(error);

                showToast(
                    "Products load nahi ho sake. Backend check karo."
                );

            } finally {

                loading.style.display = "none";

            }
        }


        /* ==================================================
           UPDATE CATEGORIES
        ================================================== */

        function updateCategories() {

            const categoryFilter =
                document.getElementById("categoryFilter");

            const currentValue =
                categoryFilter.value;

            const categories = [
                ...new Set(
                    allProducts
                        .map(product => product.category)
                        .filter(category => category)
                )
            ];

            categoryFilter.innerHTML =
                `<option value="all">All Categories</option>`;

            categories.forEach(category => {

                const option =
                    document.createElement("option");

                option.value = category;

                option.textContent = category;

                categoryFilter.appendChild(option);

            });

            if (
                categories.includes(currentValue)
            ) {
                categoryFilter.value = currentValue;
            }

        }


        /* ==================================================
           RENDER PRODUCTS
        ================================================== */

        function renderProducts() {

            const grid =
                document.getElementById("productsGrid");

            const emptyState =
                document.getElementById("emptyState");

            const searchValue =
                document.getElementById("productSearch")
                    .value
                    .toLowerCase()
                    .trim();

            const categoryValue =
                document.getElementById("categoryFilter")
                    .value;


            const filteredProducts =
                allProducts.filter(product => {

                    const name =
                        String(product.name || "")
                            .toLowerCase();

                    const description =
                        String(product.description || "")
                            .toLowerCase();

                    const category =
                        String(product.category || "");


                    const matchesSearch =
                        name.includes(searchValue) ||
                        description.includes(searchValue);

                    const matchesCategory =
                        categoryValue === "all" ||
                        category === categoryValue;

                    return (
                        matchesSearch &&
                        matchesCategory
                    );

                });


            grid.querySelectorAll(
                ".product-card"
            ).forEach(card => card.remove());


            if (filteredProducts.length === 0) {

                emptyState.style.display = "block";

                return;

            }


            emptyState.style.display = "none";


            filteredProducts.forEach(product => {

                grid.insertAdjacentHTML(
                    "beforeend",
                    createProductCard(product)
                );

            });

        }


        /* ==================================================
           PRODUCT CARD
        ================================================== */

        function createProductCard(product) {

            const image =
                product.image ||
                "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80";

            const available =
                product.available === true ||
                product.available === 1 ||
                product.available === "1";


            const safeName =
                escapeHtml(product.name || "Unnamed Product");

            const safeDescription =
                escapeHtml(
                    product.description ||
                    "No description available."
                );

            const safeCategory =
                escapeHtml(
                    product.category ||
                    "Uncategorized"
                );


            return `

                <div class="product-card">

                    <div class="product-image">

                        <img
                            src="${escapeAttribute(image)}"
                            alt="${escapeAttribute(safeName)}"
                            onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80'"
                        >

                        <span
                            class="availability ${available ? "" : "off"}"
                        >
                            ${available ? "Available" : "Unavailable"}
                        </span>

                    </div>


                    <div class="product-body">

                        <div class="product-category">
                            ${safeCategory}
                        </div>

                        <div class="product-name">
                            ${safeName}
                        </div>

                        <div class="product-description">
                            ${safeDescription}
                        </div>


                        <div class="product-bottom">

                            <div class="price">
                                PKR ${Number(product.price || 0).toLocaleString()}
                            </div>


                            <div class="actions">

                                <button
                                    class="action-btn"
                                    title="Edit Product"
                                    onclick="openEditModal(${product.id})"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </button>


                                <button
                                    class="action-btn delete"
                                    title="Delete Product"
                                    onclick="deleteProduct(${product.id})"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            `;

        }


        /* ==================================================
           OPEN ADD MODAL
        ================================================== */

        function openAddModal() {

            editingProductId = null;

            document.getElementById("modalTitle").textContent =
                "Add Product";

            document.getElementById("saveButton").innerHTML =
                `<i class="fa-solid fa-check"></i> Save Product`;

            document.getElementById("productForm").reset();

            document.getElementById("productAvailable").checked =
                true;

            document.getElementById("modalOverlay")
                .classList.add("show");

        }


        /* ==================================================
           OPEN EDIT MODAL
        ================================================== */

        function openEditModal(id) {

            const product =
                allProducts.find(
                    item => Number(item.id) === Number(id)
                );


            if (!product) {

                showToast("Product nahi mila.");

                return;

            }


            editingProductId = id;


            document.getElementById("modalTitle").textContent =
                "Edit Product";


            document.getElementById("saveButton").innerHTML =
                `<i class="fa-solid fa-pen"></i> Update Product`;


            document.getElementById("productName").value =
                product.name || "";


            document.getElementById("productPrice").value =
                product.price || "";


            document.getElementById("productCategory").value =
                product.category || "";


            document.getElementById("productDescription").value =
                product.description || "";


            document.getElementById("productImage").value =
                product.image || "";


            document.getElementById("productAvailable").checked =
                product.available === true ||
                product.available === 1 ||
                product.available === "1";


            document.getElementById("modalOverlay")
                .classList.add("show");

        }


        /* ==================================================
           CLOSE MODAL
        ================================================== */

        function closeModal() {

            document.getElementById("modalOverlay")
                .classList.remove("show");

            editingProductId = null;

        }


        /* ==================================================
           SAVE / UPDATE PRODUCT
        ================================================== */

        document.getElementById("productForm")
            .addEventListener(
                "submit",
                async function (event) {

                    event.preventDefault();


                    const saveButton =
                        document.getElementById("saveButton");

                    saveButton.disabled = true;


                    const productData = {

                        name:
                            document.getElementById(
                                "productName"
                            ).value.trim(),

                        price:
                            document.getElementById(
                                "productPrice"
                            ).value,

                        category:
                            document.getElementById(
                                "productCategory"
                            ).value.trim(),

                        description:
                            document.getElementById(
                                "productDescription"
                            ).value.trim(),

                        image:
                            document.getElementById(
                                "productImage"
                            ).value.trim(),

                        available:
                            document.getElementById(
                                "productAvailable"
                            ).checked

                    };


                    try {

                        let response;


                        /* ==========================
                           EDIT
                        ========================== */

                        if (editingProductId) {

                            response = await fetch(
                                `${API_URL}/${editingProductId}`,
                                {
                                    method: "PUT",

                                    headers: {
                                        "Content-Type":
                                            "application/json",

                                        "Accept":
                                            "application/json"
                                    },

                                    body:
                                        JSON.stringify(productData)
                                }
                            );

                        }

                        /* ==========================
                           ADD
                        ========================== */

                        else {

                            response = await fetch(
                                API_URL,
                                {
                                    method: "POST",

                                    headers: {
                                        "Content-Type":
                                            "application/json",

                                        "Accept":
                                            "application/json"
                                    },

                                    body:
                                        JSON.stringify(productData)
                                }
                            );

                        }


                        const result =
                            await response.json();


                        if (!response.ok) {

                            throw new Error(
                                result.message ||
                                "Request failed"
                            );

                        }


                        showToast(
                            editingProductId
                                ? "Product updated successfully."
                                : "Product added successfully."
                        );


                        closeModal();


                        await loadProducts();


                    } catch (error) {

                        console.error(error);

                        showToast(
                            error.message ||
                            "Product save nahi ho saka."
                        );

                    } finally {

                        saveButton.disabled = false;

                    }

                }
            );


        /* ==================================================
           DELETE PRODUCT
        ================================================== */

        async function deleteProduct(id) {

            const product =
                allProducts.find(
                    item => Number(item.id) === Number(id)
                );


            if (!product) {

                showToast("Product nahi mila.");

                return;

            }


            const confirmed =
                confirm(
                    `"${product.name}" ko delete karna hai?`
                );


            if (!confirmed) {
                return;
            }


            try {

                const response =
                    await fetch(
                        `${API_URL}/${id}`,
                        {
                            method: "DELETE",

                            headers: {
                                "Accept":
                                    "application/json"
                            }
                        }
                    );


                const result =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        "Delete failed"
                    );

                }


                showToast(
                    "Product deleted successfully."
                );


                await loadProducts();


            } catch (error) {

                console.error(error);

                showToast(
                    error.message ||
                    "Product delete nahi ho saka."
                );

            }

        }


        /* ==================================================
           SEARCH
        ================================================== */

        document.getElementById("productSearch")
            .addEventListener(
                "input",
                renderProducts
            );


        document.getElementById("topSearch")
            .addEventListener(
                "input",
                function () {

                    document.getElementById(
                        "productSearch"
                    ).value = this.value;

                    renderProducts();

                }
            );


        /* ==================================================
           CATEGORY FILTER
        ================================================== */

        document.getElementById("categoryFilter")
            .addEventListener(
                "change",
                renderProducts
            );


        /* ==================================================
           CLOSE MODAL ON OUTSIDE CLICK
        ================================================== */

        document.getElementById("modalOverlay")
            .addEventListener(
                "click",
                function (event) {

                    if (
                        event.target === this
                    ) {

                        closeModal();

                    }

                }
            );


        /* ==================================================
           TOAST
        ================================================== */

        function showToast(message) {

            const toast =
                document.getElementById("toast");

            toast.textContent = message;

            toast.classList.add("show");


            setTimeout(
                () => {

                    toast.classList.remove("show");

                },
                3000
            );

        }


        /* ==================================================
           HTML SECURITY
        ================================================== */

        function escapeHtml(value) {

            return String(value)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");

        }


        function escapeAttribute(value) {

            return String(value)
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");

        }


        /* ==================================================
           START
        ================================================== */

        loadProducts();

    </script>

</body>

</html>