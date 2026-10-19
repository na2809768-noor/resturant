<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Cart</title>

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
            padding: 20px 18px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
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
            flex-shrink: 0;
        }

        .back-btn:hover {
            background: #ffc900;
            border-color: #ffc900;
        }

        .header-title {
            flex: 1;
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


        /* =========================
           INTRO
        ========================= */

        .cart-intro {
            padding: 8px 18px 18px;
        }

        .cart-intro h2 {
            font-size: 25px;
            line-height: 1.15;
            color: #171717;
            font-weight: 800;
        }

        .cart-intro p {
            margin-top: 6px;
            color: #858585;
            font-size: 11px;
            line-height: 1.5;
        }


        /* =========================
           CART
        ========================= */

        .cart-section {
            padding: 0 18px;
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }


        /* =========================
           CART ITEM
        ========================= */

        .cart-item {
            background: #fff;
            border: 1px solid #ededeb;
            border-radius: 18px;
            padding: 11px;
            display: flex;
            align-items: center;
            gap: 11px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        }

        .cart-item-image {
            width: 70px;
            height: 70px;
            border-radius: 14px;
            overflow: hidden;
            background: #eeeeeb;
            flex-shrink: 0;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .cart-item-info {
            flex: 1;
            min-width: 0;
        }

        .cart-item-info h3 {
            font-size: 13px;
            color: #171717;
            font-weight: 800;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-category {
            margin-top: 3px;
            color: #999;
            font-size: 9px;
        }

        .cart-item-price {
            margin-top: 6px;
            color: #171717;
            font-size: 12px;
            font-weight: 800;
        }


        /* =========================
           QUANTITY
        ========================= */

        .quantity-box {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 8px;
        }

        .quantity-btn {
            width: 25px;
            height: 25px;
            border: none;
            border-radius: 8px;
            background: #f1f1ee;
            color: #171717;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }

        .quantity-btn:hover {
            background: #ffc900;
        }

        .quantity-number {
            min-width: 15px;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            color: #171717;
        }


        /* =========================
           DELETE
        ========================= */

        .remove-btn {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 10px;
            background: #fff1f0;
            color: #e04444;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .remove-btn:hover {
            background: #ff3b30;
            color: #fff;
        }


        /* =========================
           EMPTY CART
        ========================= */

        .empty-cart {
            background: #fff;
            border: 1px solid #ededeb;
            border-radius: 20px;
            padding: 55px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            border-radius: 20px;
            background: #fff6cf;
            color: #171717;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .empty-cart h3 {
            font-size: 17px;
            color: #171717;
            font-weight: 800;
        }

        .empty-cart p {
            margin-top: 6px;
            color: #999;
            font-size: 10px;
            line-height: 1.5;
        }

        .browse-btn {
            margin-top: 17px;
            height: 43px;
            padding: 0 22px;
            border: none;
            border-radius: 13px;
            background: #ffc900;
            color: #171717;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }


        /* =========================
           SUMMARY
        ========================= */

        .summary-card {
            margin-top: 15px;
            background: #fff;
            border: 1px solid #ededeb;
            border-radius: 19px;
            padding: 17px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        }

        .summary-title {
            font-size: 15px;
            color: #171717;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 9px;
            font-size: 11px;
            color: #777;
        }

        .summary-row strong {
            color: #222;
            font-weight: 700;
        }

        .summary-divider {
            border: none;
            border-top: 1px solid #ededeb;
            margin: 13px 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-row span:first-child {
            color: #171717;
            font-size: 14px;
            font-weight: 800;
        }

        .total-price {
            color: #171717;
            font-size: 18px;
            font-weight: 800;
        }

        .checkout-btn {
            width: 100%;
            height: 47px;
            margin-top: 15px;
            border: none;
            border-radius: 14px;
            background: #171717;
            color: #ffc900;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }


        /* =========================
           CHECKOUT FORM
        ========================= */

        .checkout-card {
            margin-top: 15px;
            background: #fff;
            border: 1px solid #ededeb;
            border-radius: 19px;
            padding: 17px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        }

        .checkout-title {
            font-size: 16px;
            font-weight: 800;
            color: #171717;
        }

        .checkout-subtitle {
            margin-top: 4px;
            margin-bottom: 15px;
            color: #999;
            font-size: 10px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #444;
            font-size: 10px;
            font-weight: 700;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            border: 1px solid #e5e5e1;
            border-radius: 11px;
            background: #f8f8f5;
            padding: 11px 12px;
            font-family: inherit;
            font-size: 11px;
            color: #171717;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #ffc900;
            background: #fff;
        }

        .form-group textarea {
            min-height: 75px;
            resize: vertical;
        }

        .place-order-btn {
            width: 100%;
            height: 47px;
            margin-top: 4px;
            border: none;
            border-radius: 14px;
            background: #ffc900;
            color: #171717;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .place-order-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .cancel-checkout {
            width: 100%;
            height: 40px;
            margin-top: 8px;
            border: none;
            background: transparent;
            color: #888;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }


        /* =========================
           SUCCESS
        ========================= */

        .order-success {
            background: #fff;
            border: 1px solid #ededeb;
            border-radius: 20px;
            padding: 35px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .035);
        }

        .success-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #fff6cf;
            color: #171717;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .order-success h3 {
            font-size: 18px;
            font-weight: 800;
            color: #171717;
        }

        .order-success p {
            margin-top: 7px;
            color: #888;
            font-size: 10px;
            line-height: 1.5;
        }

        .success-order-id {
            display: inline-block;
            margin-top: 13px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #f5f5f2;
            color: #171717;
            font-size: 11px;
            font-weight: 800;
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

        .nav-cart-icon {
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -7px;
            right: -9px;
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

    </style>

</head>


<body>

<div class="app-screen">

    <div class="app-content">

        <!-- HEADER -->

        <div class="top-header">

            <button
                type="button"
                class="back-btn"
                onclick="goMenu()"
            >
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <div class="header-title">

                <small>FoodMate</small>

                <h1>Your Cart</h1>

            </div>

        </div>


        <!-- INTRO -->

        <div class="cart-intro">

            <h2>Review your order</h2>

            <p>
                Check your items and quantity before
                placing your order.
            </p>

        </div>


        <!-- CART -->

        <div class="cart-section">

            <div id="cartContainer"></div>

        </div>

    </div>


    <!-- BOTTOM NAV -->

    <nav class="bottom-nav">

        <a
            href="/home"
            class="nav-item"
        >
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>


        <a
            href="/menu"
            class="nav-item"
        >
            <i class="fa-solid fa-utensils"></i>
            <span>Menu</span>
        </a>


        <a
            href="/cart"
            class="nav-item active"
        >
            <div class="nav-cart-icon">

                <i class="fa-solid fa-bag-shopping"></i>

                <span
                    class="cart-badge"
                    id="cartBadge"
                >
                    0
                </span>

            </div>

            <span>Cart</span>
        </a>


        <a
            href="javascript:void(0)"
            class="nav-item"
            onclick="showToast('Orders page coming soon')"
        >
            <i class="fa-solid fa-receipt"></i>
            <span>Orders</span>
        </a>


        <a
            href="javascript:void(0)"
            class="nav-item"
            onclick="showToast('Profile page coming soon')"
        >
            <i class="fa-regular fa-user"></i>
            <span>Profile</span>
        </a>

    </nav>


    <!-- TOAST -->

    <div
        class="toast"
        id="toast"
    ></div>

</div>


<script>

    /* =========================
       CART STORAGE
    ========================= */

    let cart = [];

    let currentTotal = 0;


    function loadCart() {

        const savedCart =
            localStorage.getItem("foodmate_cart");

        if (savedCart) {

            try {

                cart = JSON.parse(savedCart);

                if (!Array.isArray(cart)) {
                    cart = [];
                }

            } catch (error) {

                cart = [];

            }

        }

    }


    function saveCart() {

        localStorage.setItem(
            "foodmate_cart",
            JSON.stringify(cart)
        );

    }


    /* =========================
       RENDER CART
    ========================= */

    function renderCart() {

        const container =
            document.getElementById("cartContainer");

        const badge =
            document.getElementById("cartBadge");


        const totalQuantity =
            cart.reduce(
                (total, item) =>
                    total + Number(item.quantity || 0),
                0
            );


        badge.innerText = totalQuantity;


        if (cart.length === 0) {

            currentTotal = 0;

            container.innerHTML = `

                <div class="empty-cart">

                    <div class="empty-icon">

                        <i class="fa-solid fa-bag-shopping"></i>

                    </div>

                    <h3>
                        Your cart is empty
                    </h3>

                    <p>
                        You haven't added anything yet.
                        Browse our menu and choose your favourite food.
                    </p>

                    <button
                        type="button"
                        class="browse-btn"
                        onclick="goMenu()"
                    >
                        Browse Menu
                    </button>

                </div>

            `;

            return;
        }


        let subtotal = 0;

        let itemsHtml = `

            <div class="cart-items">

        `;


        cart.forEach(function(item, index) {

            const quantity =
                Number(item.quantity || 1);

            const price =
                Number(item.price || 0);

            const itemTotal =
                price * quantity;

            subtotal += itemTotal;


            const image =
                item.image ||
                "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=80";


            itemsHtml += `

                <div class="cart-item">

                    <div class="cart-item-image">

                        <img
                            src="${escapeHtml(image)}"
                            alt="${escapeHtml(item.name)}"
                            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=80';"
                        >

                    </div>


                    <div class="cart-item-info">

                        <h3>
                            ${escapeHtml(item.name)}
                        </h3>

                        <div class="cart-item-category">
                            ${escapeHtml(item.category || "Food")}
                        </div>

                        <div class="cart-item-price">
                            PKR ${itemTotal.toLocaleString()}
                        </div>


                        <div class="quantity-box">

                            <button
                                type="button"
                                class="quantity-btn"
                                onclick="decreaseQuantity(${index})"
                            >
                                <i class="fa-solid fa-minus"></i>
                            </button>


                            <span class="quantity-number">
                                ${quantity}
                            </span>


                            <button
                                type="button"
                                class="quantity-btn"
                                onclick="increaseQuantity(${index})"
                            >
                                <i class="fa-solid fa-plus"></i>
                            </button>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="remove-btn"
                        onclick="removeItem(${index})"
                    >
                        <i class="fa-solid fa-trash"></i>
                    </button>

                </div>

            `;

        });


        itemsHtml += `</div>`;


        const delivery = 0;

        const total = subtotal + delivery;

        currentTotal = total;


        /* =========================
           SUMMARY
        ========================= */

        itemsHtml += `

            <div class="summary-card">

                <div class="summary-title">
                    Order Summary
                </div>


                <div class="summary-row">

                    <span>
                        Items
                    </span>

                    <strong>
                        ${totalQuantity}
                    </strong>

                </div>


                <div class="summary-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                        PKR ${subtotal.toLocaleString()}
                    </strong>

                </div>


                <div class="summary-row">

                    <span>
                        Delivery
                    </span>

                    <strong>
                        Free
                    </strong>

                </div>


                <hr class="summary-divider">


                <div class="total-row">

                    <span>
                        Total
                    </span>

                    <span class="total-price">
                        PKR ${total.toLocaleString()}
                    </span>

                </div>


                <button
                    type="button"
                    class="checkout-btn"
                    onclick="showCheckout()"
                >
                    Proceed to Checkout
                </button>

            </div>

        `;


        container.innerHTML = itemsHtml;

    }


    /* =========================
       CHECKOUT FORM
    ========================= */

    function showCheckout() {

        if (cart.length === 0) {

            showToast("Your cart is empty");

            return;
        }


        const container =
            document.getElementById("cartContainer");


        container.innerHTML = `

            <div class="checkout-card">

                <div class="checkout-title">
                    Customer Details
                </div>

                <div class="checkout-subtitle">
                    Enter your details to place the order.
                </div>


                <div class="form-group">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="customerName"
                        placeholder="Enter your name"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Phone Number
                    </label>

                    <input
                        type="tel"
                        id="customerPhone"
                        placeholder="03XXXXXXXXX"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Delivery Address
                    </label>

                    <textarea
                        id="customerAddress"
                        placeholder="Enter your complete address"
                    ></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Payment Method
                    </label>

                    <select id="paymentMethod">

                        <option value="Cash on Delivery">
                            Cash on Delivery
                        </option>

                    </select>

                </div>


                <div class="summary-row">

                    <span>
                        Order Total
                    </span>

                    <strong>
                        PKR ${currentTotal.toLocaleString()}
                    </strong>

                </div>


                <button
                    type="button"
                    class="place-order-btn"
                    id="placeOrderButton"
                    onclick="placeOrder()"
                >
                    Place Order
                </button>


                <button
                    type="button"
                    class="cancel-checkout"
                    onclick="renderCart()"
                >
                    Back to Cart
                </button>

            </div>

        `;

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }


    /* =========================
       PLACE ORDER
    ========================= */

    async function placeOrder() {

        const customerName =
            document.getElementById("customerName").value.trim();

        const customerPhone =
            document.getElementById("customerPhone").value.trim();

        const customerAddress =
            document.getElementById("customerAddress").value.trim();

        const paymentMethod =
            document.getElementById("paymentMethod").value;


        if (!customerName) {

            showToast("Please enter your name");

            return;
        }


        if (!customerPhone) {

            showToast("Please enter your phone number");

            return;
        }


        if (!customerAddress) {

            showToast("Please enter your address");

            return;
        }


        if (cart.length === 0) {

            showToast("Your cart is empty");

            return;
        }


        const button =
            document.getElementById("placeOrderButton");


        button.disabled = true;

        button.innerText = "Placing Order...";


        const orderItems =
            cart.map(function(item) {

                return {
                    name: item.name,
                    price: Number(item.price || 0),
                    quantity: Number(item.quantity || 1)
                };

            });


        try {

            const response =
                await fetch(
                    "http://127.0.0.1:8001/api/orders",
                    {
                        method: "POST",

                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        },

                        body: JSON.stringify({

                            customer_name: customerName,

                            customer_phone: customerPhone,

                            customer_address: customerAddress,

                            items: orderItems,

                            total_amount: currentTotal,

                            payment_method: paymentMethod

                        })

                    }
                );


            const result =
                await response.json();


            if (!response.ok) {

                console.error(result);

                showToast(
                    result.message ||
                    "Unable to place order"
                );

                button.disabled = false;

                button.innerText = "Place Order";

                return;
            }


            /* =========================
               ORDER SUCCESS
            ========================= */

            const orderId =
                result.data?.id || "N/A";


            localStorage.removeItem(
                "foodmate_cart"
            );


            cart = [];

            currentTotal = 0;


            document.getElementById(
                "cartContainer"
            ).innerHTML = `

                <div class="order-success">

                    <div class="success-icon">

                        <i class="fa-solid fa-check"></i>

                    </div>


                    <h3>
                        Order Placed!
                    </h3>


                    <p>
                        Your order has been received successfully.
                        We will process it shortly.
                    </p>


                    <div class="success-order-id">
                        Order #${orderId}
                    </div>


                    <button
                        type="button"
                        class="browse-btn"
                        onclick="goMenu()"
                    >
                        Continue Shopping
                    </button>

                </div>

            `;


            document.getElementById(
                "cartBadge"
            ).innerText = "0";


        } catch (error) {

            console.error(error);

            showToast(
                "Unable to connect to the server"
            );


            button.disabled = false;

            button.innerText = "Place Order";

        }

    }


    /* =========================
       INCREASE
    ========================= */

    function increaseQuantity(index) {

        if (!cart[index]) {
            return;
        }

        cart[index].quantity =
            Number(cart[index].quantity || 1) + 1;

        saveCart();

        renderCart();

    }


    /* =========================
       DECREASE
    ========================= */

    function decreaseQuantity(index) {

        if (!cart[index]) {
            return;
        }

        const currentQuantity =
            Number(cart[index].quantity || 1);


        if (currentQuantity <= 1) {

            removeItem(index);

            return;

        }


        cart[index].quantity =
            currentQuantity - 1;

        saveCart();

        renderCart();

    }


    /* =========================
       REMOVE ITEM
    ========================= */

    function removeItem(index) {

        if (!cart[index]) {
            return;
        }


        const itemName =
            cart[index].name;


        cart.splice(index, 1);

        saveCart();

        renderCart();

        showToast(
            itemName + " removed from cart"
        );

    }


    /* =========================
       MENU
    ========================= */

    function goMenu() {

        window.location.href = "/menu";

    }


    /* =========================
       ESCAPE HTML
    ========================= */

    function escapeHtml(value) {

        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");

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
       INITIALIZE
    ========================= */

    document.addEventListener(
        "DOMContentLoaded",
        function() {

            loadCart();

            renderCart();

        }
    );

</script>


</body>

</html>
