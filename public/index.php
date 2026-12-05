<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تونس ماركت</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php"><span>TM</span> تونس ماركت</a>
        <nav>
            <a href="products.php">المنتجات</a>
            <a href="vendor/register.php">مساحة التجار</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>دور على ما تحتاجه في تونس</h1>
            <p>تواصل مباشرة مع البائع عبر واتساب أو الهاتف</p>
            <form class="search" action="products.php" method="get">
                <input type="search" name="q" placeholder="شنوة تدور عليه؟">
                <button type="submit">بحث</button>
            </form>
        </section>

        <section class="section">
            <h2>تصنيفات</h2>
            <div class="grid categories">
                <a href="products.php?category=1">إلكترونيات</a>
                <a href="products.php?category=2">ملابس</a>
                <a href="products.php?category=3">منزل</a>
                <a href="products.php?category=4">سيارات وقطع غيار</a>
            </div>
        </section>
    </main>

    <footer>© 2026 تونس ماركت</footer>
</body>
</html>
