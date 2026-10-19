<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FoodMate | Categories</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"DM Sans",sans-serif;background:#eee;color:#171717}
a{text-decoration:none;color:inherit}
.app{width:430px;max-width:100%;min-height:100vh;margin:auto;background:#fff;position:relative;padding-bottom:95px;overflow-x:hidden}
.header{padding:20px 20px 12px}
.top-header{display:flex;align-items:center;justify-content:space-between}
.back-btn,.cart-btn{width:40px;height:40px;border-radius:12px;background:#f5f5f5;display:flex;align-items:center;justify-content:center;position:relative}
.page-title{font-size:19px;font-weight:800}
.cart-count{position:absolute;top:-5px;right:-4px;min-width:18px;height:18px;padding:0 4px;border-radius:20px;background:#e53935;color:white;font-size:9px;display:flex;align-items:center;justify-content:center;font-weight:700}
.intro{padding:12px 20px 20px}
.intro small{color:#888;font-size:11px}
.intro h1{font-size:25px;font-weight:800;margin-top:4px}
.intro p{color:#777;font-size:11px;line-height:1.5;margin-top:5px}
.search{margin:0 20px 23px;height:47px;background:#f5f5f5;border-radius:13px;display:flex;align-items:center;padding:0 14px}
.search i{color:#888;font-size:14px}
.search input{width:100%;border:none;outline:none;background:transparent;font-family:inherit;font-size:12px;padding-left:10px}
.section{padding:0 20px;margin-bottom:25px}
.section-title{display:flex;align-items:center;justify-content:space-between;margin-bottom:13px}
.section-title h2{font-size:17px;font-weight:800}
.section-title span{font-size:10px;color:#888}
.categories{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
.category-card{height:155px;border-radius:18px;overflow:hidden;position:relative;background:#222;cursor:pointer;display:block}
.category-card img{width:100%;height:100%;object-fit:cover;transition:transform .3s}
.category-card:hover img{transform:scale(1.04)}
.category-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.78),rgba(0,0,0,.04))}
.category-content{position:absolute;left:13px;right:35px;bottom:12px;color:#fff}
.category-content h3{font-size:15px;font-weight:800}
.category-content p{font-size:9px;color:#ddd;margin-top:3px}
.category-arrow{position:absolute;right:11px;bottom:12px;width:27px;height:27px;border-radius:50%;background:#ffc900;color:#111;display:flex;align-items:center;justify-content:center;font-size:10px}
.quick-list{display:flex;gap:10px;overflow-x:auto;scrollbar-width:none}
.quick-list::-webkit-scrollbar{display:none}
.quick-item{flex:0 0 auto;display:flex;align-items:center;gap:7px;padding:8px 11px 8px 8px;border:1px solid #eee;border-radius:12px;background:white;font-size:10px;font-weight:700}
.quick-item img{width:28px;height:28px;border-radius:8px;object-fit:cover}
.no-results{display:none;text-align:center;padding:25px;color:#888;font-size:12px}
.item-count{margin:0 20px 25px;background:#111;border-radius:16px;padding:15px 17px;color:white;display:flex;align-items:center;justify-content:space-between}
.count-left{display:flex;align-items:center;gap:11px}
.count-icon{width:38px;height:38px;border-radius:10px;background:#ffc900;color:#111;display:flex;align-items:center;justify-content:center}
.count-text small{display:block;color:#999;font-size:9px}
.count-text strong{font-size:15px}
.item-count>i{color:#ffc900;font-size:12px}
.bottom-nav{position:fixed;bottom:0;width:min(430px,100%);height:72px;background:rgba(255,255,255,.98);border-top:1px solid #eee;display:flex;align-items:center;justify-content:space-around;z-index:100}
.nav-item{min-width:45px;display:flex;flex-direction:column;align-items:center;gap:5px;color:#999;font-size:9px;font-weight:600}
.nav-item i{font-size:16px}
.nav-item.active{color:#111}
.nav-item.active i{color:#ffc900}
</style>
</head>
<body>
<div class="app">
<header class="header"><div class="top-header">
<a href="{{ url('/') }}" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
<div class="page-title">Categories</div>
<a href="{{ url('/cart') }}" class="cart-btn"><i class="fa-solid fa-cart-shopping"></i><span class="cart-count" id="cartCount">0</span></a>
</div></header>

<div class="intro">
<small>FoodMate Menu</small>
<h1>What are you craving?</h1>
<p>Choose a category to explore all its available food items.</p>
</div>

<div class="search">
<i class="fa-solid fa-magnifying-glass"></i>
<input type="text" id="categorySearch" placeholder="Search categories..." oninput="searchCategories()">
</div>

<section class="section">
<div class="section-title"><h2>All Categories</h2><span>{{ $categories->count() }} categories</span></div>
<div class="categories" id="categoryGrid">
@forelse($categories as $category)
<a href="{{ url('/menu') }}?category={{ urlencode($category->name) }}" class="category-card" data-name="{{ strtolower($category->name) }}">
<img src="{{ $category->image ?: 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=700&q=85' }}" alt="{{ $category->name }}" loading="lazy">
<div class="category-overlay"></div>
<div class="category-content">
<h3>{{ $category->name }}</h3>
<p>{{ $category->description ?: 'Explore our delicious options' }}</p>
</div>
<div class="category-arrow"><i class="fa-solid fa-arrow-right"></i></div>
</a>
@empty
<p>No categories available yet.</p>
@endforelse
</div>
<div class="no-results" id="noResults">No category found.</div>
</section>

<section class="section">
<div class="section-title"><h2>Quick Browse</h2><span>Explore</span></div>
<div class="quick-list">
@foreach($categories as $category)
<a href="{{ url('/menu') }}?category={{ urlencode($category->name) }}" class="quick-item">
<img src="{{ $category->image ?: 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=100&q=80' }}" alt="">
{{ $category->name }}
</a>
@endforeach
</div>
</section>

<div class="item-count">
<div class="count-left">
<div class="count-icon"><i class="fa-solid fa-bowl-food"></i></div>
<div class="count-text"><small>FoodMate Menu</small><strong id="productCount">Loading items...</strong></div>
</div>
<i class="fa-solid fa-arrow-right"></i>
</div>

<nav class="bottom-nav">
<a href="{{ url('/') }}" class="nav-item"><i class="fa-solid fa-house"></i><span>Home</span></a>
<a href="{{ url('/menu') }}" class="nav-item active"><i class="fa-solid fa-utensils"></i><span>Menu</span></a>
<a href="{{ url('/cart') }}" class="nav-item"><i class="fa-solid fa-cart-shopping"></i><span>Cart</span></a>
<a href="{{ url('/orders') }}" class="nav-item"><i class="fa-solid fa-receipt"></i><span>Orders</span></a>
<a href="{{ url('/profile') }}" class="nav-item"><i class="fa-solid fa-user"></i><span>Profile</span></a>
</nav>
</div>

<script>
function searchCategories(){
    const input=document.getElementById('categorySearch').value.toLowerCase().trim();
    const cards=document.querySelectorAll('#categoryGrid .category-card');
    let found=0;
    cards.forEach(card=>{
        const match=(card.dataset.name||'').includes(input);
        card.style.display=match?'block':'none';
        if(match) found++;
    });
    document.getElementById('noResults').style.display=found===0?'block':'none';
}

async function loadProductCount(){
    try{
        const response=await fetch('http://127.0.0.1:8001/api/products');
        if(!response.ok) throw new Error('API error');
        const result=await response.json();
        if(result.status && Array.isArray(result.data)){
            document.getElementById('productCount').innerText=result.data.length+' Items Available';
        }else{
            document.getElementById('productCount').innerText='Items unavailable';
        }
    }catch(error){
        document.getElementById('productCount').innerText='Menu items';
        console.log('Product count could not be loaded.');
    }
}
loadProductCount();
</script>
</body>
</html>