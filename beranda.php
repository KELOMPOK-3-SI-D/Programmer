<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Nusantara</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
body {
    margin: 0;
    font-family: verdana;
    line-height: 1.6;
}

/* Header Styles */
header {
    background: #ff6347;
    color: #fff;
    padding: 10px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header .logo {
    font-size: 24px;
    font-weight: bold;
}

header .nav-links {
    list-style: none;
    display: flex;
    gap: 15px;
}

header .nav-links a {
    color: #fff;
    text-decoration: none;
}

/* Hero Section */
#hero {
    text-align: center;
    padding: 50px 20px;
    background: #f9f9f9;
}

#hero h1 {
    font-size: 36px;
}

#hero .cta {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background: #ff6347;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}

/* Kategori Section */
#Kategori {
    padding: 20px;
    text-align: center;
    background: #fff;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
}

.category-card {
    background: #f4f4f4;
    padding: 20px;
    border-radius: 5px;
    font-weight: bold;
}

/* Popular Recipes Section */
#popular-recipes {
    padding: 20px;
    background: #f9f9f9;
}

.recipe-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.recipe-card {
    background: #fff;
    border-radius: 5px;
    overflow: hidden;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.recipe-card img {
    width: 100%;
    height: auto;
}

.recipe-card h3 {
    margin: 10px 0;
}

/* Footer Styles */
footer {
    background: #333;
    color: #fff;
    text-align: center;
    padding: 10px 20px;
}
</style>

<body>
    <header>
        <div class="logo">ResepNusantara</div>
        <nav>
            <ul class="nav-links">
                <li><a href="#Kategori">Kategori</a></li>
                <li><a href="#popular-recipes">Popular Recipes</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section id="hero">
            <h1>Welcome to Resep Nusantara</h1>
            <p>Discover delicious recipes from around the world!</p>
            <a href="#Kategori" class="cta">Explore Recipes</a>
        </section>
        <section id="Kategori">
            <h2>Recipe Kategori</h2>
            <div class="category-grid">
                <div class="category-card">Appetizers</div>
                <div class="category-card">Main Courses</div>
                <div class="category-card">Desserts</div>
                <div class="category-card">Beverages</div>
            </div>
        </section>
        <section id="popular-recipes">
            <h2>Popular Recipes</h2>
            <div class="recipe-grid">
                <div class="recipe-card">
                    <img src="recipe1.jpg" alt="Recipe 1">
                    <h3>Spaghetti Carbonara</h3>
                </div>
                <div class="recipe-card">
                    <img src="recipe2.jpg" alt="Recipe 2">
                    <h3>Chocolate Cake</h3>
                </div>
                <div class="recipe-card">
                    <img src="recipe3.jpg" alt="Recipe 3">
                    <h3>Caesar Salad</h3>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2024 Resep Nusantara. All rights reserved.</p>
    </footer>
</body>

</html>