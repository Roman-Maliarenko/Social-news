<header>
    <span class="logo">Blog Master</span>
    <nav>
        <a href="/">Main</a>
        <a href="../contacts.php">Contacts</a>
        <?php if (isset($_COOKIE['login'])): ?>
            <a href="../add-article.php">add article</a>
            <a href="../login.php" class="btn">User account</a>
        <?php else: ?>
            <a href="../login.php" class="btn">Enter</a>
            <a href="../register.php" class="btn">Registration</a>
        <?php endif; ?>
    </nav>
</header>
