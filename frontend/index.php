<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SG Housing Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <img src="images/house.png" alt="Home Logo">
            <h1>Singapore Housing Explorer</h1>
        </div>
        <nav>
            <a class="active" href="#">Home</a>
            <a href="#">Find a Flat</a>
            <a href="#">My Profile</a>
            <a href="#">Calculators</a>
            <a href="#">About</a>
        </nav>
        <div class="nav-icons">
            <a href="#"><span class="icon">🔍</span></a>
            <a href="#"><span class="icon">🔒 Login</span></a>
            <a href="#"><span class="alert">⚠️</span></a>
        </div>
    </header>

    <section class="search-section">
        <h2>Find your HDB home here!</h2>
        <form class="search-form" action="#" method="get">
            <div class="form-group">
                <label>Location</label>
                <select>
                    <option>Search by</option>
                    <option>Ang Mo Kio</option>
                    <option>Bedok</option>
                    <option>Tampines</option>
                </select>
            </div>
            <div class="form-group">
                <label>Price</label>
                <select>
                    <option>Any price</option>
                    <option>Below $400k</option>
                    <option>$400k - $600k</option>
                    <option>Above $600k</option>
                </select>
            </div>
            <div class="form-group">
                <label>Flat type</label>
                <select>
                    <option>Any</option>
                    <option>3 ROOM</option>
                    <option>4 ROOM</option>
                    <option>5 ROOM</option>
                </select>
            </div>
            <button type="submit" class="search-btn">Search</button>
        </form>

        <p class="note">New and resale flat listings are now available on the HDB Flat Portal.</p>
    </section>

    <footer>
        <p>© 2025 Group 38 | INF2003 Database Systems Project</p>
    </footer>
</body>
</html>
