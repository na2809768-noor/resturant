<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FoodMate | Home</title>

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

body {
    font-family: "DM Sans", sans-serif;
    background: #eeeeee;
    color: #171717;
}

a {
    text-decoration: none;
    color: inherit;
}

button {
    font-family: inherit;
}

.app {
    width: 430px;
    max-width: 100%;
    min-height: 100vh;
    margin: auto;
    background: #ffffff;
    position: relative;
    overflow-x: hidden;
    padding-bottom: 88px;
}

.header {
    padding: 20px 20px 10px;
}

.top-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.brand {
    display: flex;
    align-items: center;
    gap: 9px;
}

.brand-logo {
    width: 38px;
    height: 38px;
    background: #ffc900;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #111111;
    font-size: 18px;
}

.brand-name {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.cart-button {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    background: #f6f6f6;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    color: #171717;
}

.cart-button i {
    font-size: 17px;
}

.cart-count {
    position: absolute;
    top: -5px;
    right: -4px;
    min-width: 18px;
    height: 18px;
    border-radius: 20px;
    background: #e53935;
    color: white;
    font-size: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
    font-weight: 700;
}

.welcome {
    margin-top: 18px;
}

.welcome-small {
    color: #888888;
    font-size: 12px;
}

.welcome-location {
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
}

.welcome-location i {
    color: #e5ae00;
}

.hero {
    margin: 18px 20px 24px;
    height: 205px;
    border-radius: 22px;
    overflow: hidden;
    position: relative;
    background-image:
        linear-gradient(
            90deg,
            rgba(0,0,0,0.78) 0%,
            rgba(0,0,0,0.53) 43%,
            rgba(0,0,0,0.08) 100%
        ),
        url("https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=1000");
    background-size: cover;
    background-position: center;
}

.hero-content {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    width: 230px;
    color: white;
}

.hero-content small {
    color: #ffc900;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-content h1 {
    font-size: 25px;
    line-height: 1.12;
    margin: 7px 0 8px;
    font-weight: 800;
}

.hero-content p {
    font-size: 11px;
    color: #eeeeee;
    line-height: 1.4;
    margin-bottom: 14px;
}

.order-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #ffc900;
    color: #111111;
    border: none;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
}

.order-btn i {
    font-size: 10px;
}

.section {
    padding: 0 20px;
    margin-bottom: 27px;
}

.section-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.section-title h2 {
    font-size: 18px;
    font-weight: 800;
}

.section-title span {
    color: #a77e00;
    font-size: 11px;
    font-weight: 700;
}

.deals {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    scrollbar-width: none;
}

.deals::-webkit-scrollbar {
    display: none;
}

.deal-card {
    flex: 0 0 275px;
    height: 145px;
    border-radius: 17px;
    overflow: hidden;
    position: relative;
    color: white;
}

.deal-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.deal-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0,0,0,0.78),
        rgba(0,0,0,0.12)
    );
}

.discount {
    position: absolute;
    top: 11px;
    right: 11px;
    background: #ffc900;
    color: #111111;
    padding: 5px 8px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 800;
}

.deal-content {
    position: absolute;
    left: 14px;
    bottom: 13px;
}

.deal-content h3 {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 4px;
}

.deal-content p {
    font-size: 9px;
    color: #dddddd;
    margin-bottom: 7px;
}

.deal-price {
    display: flex;
    align-items: center;
    gap: 8px;
}

.old-price {
    color: #cccccc;
    text-decoration: line-through;
    font-size: 10px;
}

.new-price {
    color: #ffc900;
    font-size: 14px;
    font-weight: 800;
}

.deal-add {
    position: absolute;
    right: 13px;
    bottom: 12px;
    border: none;
    background: white;
    color: #111111;
    padding: 8px 10px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.popular-items {
    display: flex;
    gap: 13px;
    overflow-x: auto;
    scrollbar-width: none;
}

.popular-items::-webkit-scrollbar {
    display: none;
}

.food-card {
    flex: 0 0 220px;
    border: 1px solid #eeeeee;
    border-radius: 17px;
    background: #ffffff;
    overflow: hidden;
}

.food-image {
    height: 138px;
    position: relative;
}

.food-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.available {
    position: absolute;
    left: 9px;
    top: 9px;
    background: #ffffff;
    color: #16803b;
    padding: 5px 8px;
    border-radius: 7px;
    font-size: 9px;
    font-weight: 800;
}

.favorite {
    position: absolute;
    right: 9px;
    top: 9px;
    width: 30px;
    height: 30px;
    border: none;
    background: rgba(255,255,255,0.95);
    border-radius: 50%;
    cursor: pointer;
}

.favorite i {
    font-size: 13px;
    color: #555555;
}

.favorite.active i {
    color: #e53935;
}

.food-info {
    padding: 11px;
}

.food-info h3 {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 5px;
}

.food-description {
    color: #888888;
    font-size: 9px;
    line-height: 1.4;
    height: 25px;
    overflow: hidden;
}

.food-meta {
    display: flex;
    gap: 10px;
    margin-top: 8px;
    color: #777777;
    font-size: 9px;
}

.food-meta i {
    color: #ffc900;
    margin-right: 2px;
}

.food-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 10px;
}

.food-price {
    font-size: 15px;
    font-weight: 800;
}

.add-button {
    width: 33px;
    height: 33px;
    border: none;
    background: #ffc900;
    border-radius: 9px;
    cursor: pointer;
    font-size: 13px;
}

.categories {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}

.category {
    height: 92px;
    border: 1px solid #eeeeee;
    border-radius: 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: white;
    cursor: pointer;
}

.category-image {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    overflow: hidden;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.category span {
    font-size: 10px;
    font-weight: 700;
}

.item-count {
    margin: 0 20px 25px;
    background: #111111;
    border-radius: 16px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: white;
}

.item-count-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.count-icon {
    width: 39px;
    height: 39px;
    border-radius: 11px;
    background: #ffc900;
    color: #111111;
    display: flex;
    align-items: center;
    justify-content: center;
}

.item-count small {
    display: block;
    color: #aaaaaa;
    font-size: 9px;
    margin-bottom: 2px;
}

.item-count strong {
    font-size: 16px;
}

.item-count i {
    color: #ffc900;
    font-size: 13px;
}

.full-menu {
    margin: 0 20px 28px;
}

.full-menu-btn {
    width: 100%;
    height: 48px;
    border: 1.5px solid #ffc900;
    background: #ffc900;
    color: #111111;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    font-size: 12px;
    font-weight: 800;
}

.bottom-nav {
    position: fixed;
    bottom: 0;
    width: 430px;
    max-width: 100%;
    height: 72px;
    background: rgba(255,255,255,0.98);
    border-top: 1px solid #eeeeee;
    display: flex;
    align-items: center;
    justify-content: space-around;
    z-index: 100;
}

.nav-item {
    min-width: 55px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    color: #999999;
    font-size: 9px;
    font-weight: 600;
    position: relative;
}

.nav-item i {
    font-size: 16px;
}

.nav-item.active {
    color: #111111;
}

.nav-item.active i {
    color: #ffc900;
}

.toast {
    position: fixed;
    bottom: 88px;
    left: 50%;
    transform: translateX(-50%) translateY(20px);
    background: #111111;
    color: white;
    padding: 11px 17px;
    border-radius: 10px;
    font-size: 11px;
    opacity: 0;
    pointer-events: none;
    transition: 0.25s;
    z-index: 200;
    white-space: nowrap;
}

.toast.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

@media (min-width: 431px) {

    .app {
        box-shadow: 0 0 35px rgba(0,0,0,0.08);
    }

}

</style>

</head>

<body>

<div class="app">

<header class="header">

```
<div class="top-header">

    <div class="brand">

        <div class="brand-logo">
            <i class="fa-solid fa-utensils"></i>
        </div>

        <div class="brand-name">
            FoodMate
        </div>

    </div>

    <a href="{{ url('/cart') }}" class="cart-button">

        <i class="fa-solid fa-cart-shopping"></i>

        <span class="cart-count" id="cartCount">
            0
        </span>

    </a>

</div>

<div class="welcome">

    <div class="welcome-small">
        Welcome back 👋
    </div>

    <div class="welcome-location">

        <i class="fa-solid fa-location-dot"></i>

        <span>
            Hafizabad, Punjab
        </span>

    </div>

</div>
```

</header>

<section class="hero">

```
<div class="hero-content">

    <small>
        Fresh • Fast • Delicious
    </small>

    <h1>
        Delicious food,<br>
        delivered to you
    </h1>

    <p>
        Your favourite meals are just a few taps away.
    </p>

    <a href="{{ url('/menu') }}" class="order-btn">

        Order Now

        <i class="fa-solid fa-arrow-right"></i>

    </a>

</div>
```

</section>

<section class="section">

```
<div class="section-title">

    <h2>
        Today's Deals
    </h2>

    <span>
        Limited time
    </span>

</div>

<div class="deals">

    <div class="deal-card">

        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=700"
             alt="Burger Deal">

        <div class="deal-overlay"></div>

        <div class="discount">
            20% OFF
        </div>

        <div class="deal-content">

            <h3>
                Classic Burger
            </h3>

            <p>
                Juicy burger with cheese & fresh vegetables
            </p>

            <div class="deal-price">

                <span class="old-price">
                    Rs. 650
                </span>

                <span class="new-price">
                    Rs. 520
                </span>

            </div>

        </div>

        <button class="deal-add"
                onclick="addToCart('Classic Burger Deal')">

            Add to Cart

        </button>

    </div>

    <div class="deal-card">

        <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=700"
             alt="Pizza Deal">

        <div class="deal-overlay"></div>

        <div class="discount">
            15% OFF
        </div>

        <div class="deal-content">

            <h3>
                Cheese Pizza
            </h3>

            <p>
                Freshly baked with extra cheese
            </p>

            <div class="deal-price">

                <span class="old-price">
                    Rs. 1000
                </span>

                <span class="new-price">
                    Rs. 850
                </span>

            </div>

        </div>

        <button class="deal-add"
                onclick="addToCart('Cheese Pizza Deal')">

            Add to Cart

        </button>

    </div>

    <div class="deal-card">

        <img src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=700"
             alt="Loaded Fries Deal">

        <div class="deal-overlay"></div>

        <div class="discount">
            10% OFF
        </div>

        <div class="deal-content">

            <h3>
                Loaded Fries
            </h3>

            <p>
                Crispy fries with cheese & sauces
            </p>

            <div class="deal-price">

                <span class="old-price">
                    Rs. 500
                </span>

                <span class="new-price">
                    Rs. 450
                </span>

            </div>

        </div>

        <button class="deal-add"
                onclick="addToCart('Loaded Fries Deal')">

            Add to Cart

        </button>

    </div>

</div>
```

</section>

<section class="section">

```
<div class="section-title">

    <h2>
        Popular Items
    </h2>

    <span>
        Customer favourites
    </span>

</div>

<div class="popular-items" id="popularItems">

    <div class="food-card">

        <div class="food-image">

            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=700"
                 alt="Burger">

            <span class="available">
                Available
            </span>

            <button class="favorite"
                    onclick="toggleFavorite(this)">

                <i class="fa-regular fa-heart"></i>

            </button>

        </div>

        <div class="food-info">

            <h3>
                Classic Burger
            </h3>

            <p class="food-description">
                Juicy beef patty with cheese and fresh vegetables.
            </p>

            <div class="food-meta">

                <span>
                    <i class="fa-solid fa-star"></i>
                    4.8
                </span>

                <span>
                    <i class="fa-regular fa-clock"></i>
                    20 min
                </span>

            </div>

            <div class="food-bottom">

                <span class="food-price">
                    Rs. 550
                </span>

                <button class="add-button"
                        onclick="addToCart('Classic Burger')">

                    <i class="fa-solid fa-plus"></i>

                </button>

            </div>

        </div>

    </div>

    <div class="food-card">

        <div class="food-image">

            <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=700"
                 alt="Pizza">

            <span class="available">
                Available
            </span>

            <button class="favorite"
                    onclick="toggleFavorite(this)">

                <i class="fa-regular fa-heart"></i>

            </button>

        </div>

        <div class="food-info">

            <h3>
                Cheese Pizza
            </h3>

            <p class="food-description">
                Freshly baked pizza loaded with melted cheese.
            </p>

            <div class="food-meta">

                <span>
                    <i class="fa-solid fa-star"></i>
                    4.7
                </span>

                <span>
                    <i class="fa-regular fa-clock"></i>
                    25 min
                </span>

            </div>

            <div class="food-bottom">

                <span class="food-price">
                    Rs. 850
                </span>

                <button class="add-button"
                        onclick="addToCart('Cheese Pizza')">

                    <i class="fa-solid fa-plus"></i>

                </button>

            </div>

        </div>

    </div>

    <div class="food-card">

        <div class="food-image">

            <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=700"
                 alt="Fried Chicken">

            <span class="available">
                Available
            </span>

            <button class="favorite"
                    onclick="toggleFavorite(this)">

                <i class="fa-regular fa-heart"></i>

            </button>

        </div>

        <div class="food-info">

            <h3>
                Fried Chicken
            </h3>

            <p class="food-description">
                Crispy golden chicken with special seasoning.
            </p>

            <div class="food-meta">

                <span>
                    <i class="fa-solid fa-star"></i>
                    4.8
                </span>

                <span>
                    <i class="fa-regular fa-clock"></i>
                    18 min
                </span>

            </div>

            <div class="food-bottom">

                <span class="food-price">
                    Rs. 650
                </span>

                <button class="add-button"
                        onclick="addToCart('Fried Chicken')">

                    <i class="fa-solid fa-plus"></i>

                </button>

            </div>

        </div>

    </div>

</div>
```

</section>

<section class="section">

```
<div class="section-title">

    <h2>
        Categories
    </h2>

    <a href="http://127.0.0.1:8001/customer/categories"
       style="color:#a77e00; font-size:11px; font-weight:700;">

        View All

    </a>

</div>

<div class="categories">

    <a href="http://127.0.0.1:8001/customer/categories"
       class="category">

        <div class="category-image">

            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=200"
                 alt="Burger">

        </div>

        <span>
            Burger
        </span>

    </a>

    <a href="http://127.0.0.1:8001/customer/categories"
       class="category">

        <div class="category-image">

            <img src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=200"
                 alt="Pizza">

        </div>

        <span>
            Pizza
        </span>

    </a>

    <a href="http://127.0.0.1:8001/customer/categories"
       class="category">

        <div class="category-image">

            <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=200"
                 alt="Chicken">

        </div>

        <span>
            Chicken
        </span>

    </a>

    <a href="http://127.0.0.1:8001/customer/categories"
       class="category">

        <div class="category-image">

            <img src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=200"
                 alt="Fast Food">

        </div>

        <span>
            Fast Food
        </span>

    </a>

    <a href="http://127.0.0.1:8001/customer/categories"
       class="category">

        <div class="category-image">

            <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?w=200"
                 alt="Drinks">

        </div>

        <span>
            Drinks
        </span>

    </a>

    <a href="http://127.0.0.1:8001/customer/categories"
       class="category">

        <div class="category-image">

            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=200"
                 alt="Dessert">

        </div>

        <span>
            Desserts
        </span>

    </a>

</div>
```

</section>

<div class="item-count">

```
<div class="item-count-left">

    <div class="count-icon">

        <i class="fa-solid fa-bowl-food"></i>

    </div>

    <div>

        <small>
            Our menu
        </small>

        <strong id="productCount">
            42 Items Available
        </strong>

    </div>

</div>

<i class="fa-solid fa-arrow-right"></i>
```

</div>

<div class="full-menu">

```
<a href="{{ url('/menu') }}" class="full-menu-btn">

    View Full Menu

    <i class="fa-solid fa-arrow-right"></i>

</a>
```

</div>

<nav class="bottom-nav">

```
<a href="{{ url('/') }}" class="nav-item active">

    <i class="fa-solid fa-house"></i>

    <span>
        Home
    </span>

</a>

<a href="{{ url('/menu') }}" class="nav-item">

    <i class="fa-solid fa-utensils"></i>

    <span>
        Menu
    </span>

</a>

<a href="{{ url('/cart') }}" class="nav-item">

    <i class="fa-solid fa-cart-shopping"></i>

    <span>
        Cart
    </span>

</a>

<a href="{{ url('/orders') }}" class="nav-item">

    <i class="fa-solid fa-receipt"></i>

    <span>
        Orders
    </span>

</a>

<a href="{{ url('/profile') }}" class="nav-item">

    <i class="fa-solid fa-user"></i>

    <span>
        Profile
    </span>

</a>
```

</nav>

<div class="toast" id="toast">
    Added to cart
</div>

</div>

<script>

let cartCount = 0;

function addToCart(itemName) {

    cartCount++;

    document.getElementById("cartCount").innerText = cartCount;

    showToast(itemName + " added to cart");

}

function showToast(message) {

    const toast = document.getElementById("toast");

    toast.innerText = message;

    toast.classList.add("show");

    setTimeout(function () {

        toast.classList.remove("show");

    }, 1800);

}

function toggleFavorite(button) {

    button.classList.toggle("active");

    const icon = button.querySelector("i");

    if (button.classList.contains("active")) {

        icon.classList.remove("fa-regular");
        icon.classList.add("fa-solid");

    } else {

        icon.classList.remove("fa-solid");
        icon.classList.add("fa-regular");

    }

}

async function loadProductCount() {

    try {

        const response = await fetch(
            "http://127.0.0.1:8001/api/products"
        );

        if (!response.ok) {
            throw new Error("API error");
        }

        const result = await response.json();

        if (result.status && Array.isArray(result.data)) {

            const count = result.data.length;

            document.getElementById("productCount").innerText =
                count + " Items Available";

        }

    } catch (error) {

        console.log("Product count could not be loaded.");

    }

}

loadProductCount();

</script>

</body>
</html>
