<?php
if (!isset($_COOKIE['login'])) {
    header('Location: /register.php');
    exit();
}
?>

<!doctype html>
<html lang="en" xmlns="http://www.w3.org/1999/html">
<head>
    <?php
    $website_title = "Add article";
    require "blocks/head.php";
    ?>
</head>
<body>
<?php require "blocks/header.php"; ?>
<main>
    <p>
    <h1>Add article</h1>
    <form>
        <label for="title">article title</label>
        <input type="text" name="title" id="title">

        <label for="anons">article anons</label>
        <textarea name="anons" id="anons"></textarea>

        <label for="full_text">Main text</label>
        <input name="full_text" id="full_text">

        <div class="error-mess" id="error-block"></div>

        <button type="button" id="add_article">Add</button>
    </form>
    <p>
</main>

<?php require "blocks/aside.php"; ?>
<?php require "blocks/footer.php"; ?>
<script>
    $('#add_article').click(function () {
        let title = $('#title').val();
        let anons = $('#anons').val();
        let full_text = $('#full_text').val();

        $.ajax({
            url: '/ajax/add_article.php',
            type: 'POST',
            cache: false,
            data: {
                'title': title,
                'anons': anons,
                'full_text': full_text,
            },
            dataType: 'html',
            success: function (data) {
                if (data === "Done") {
                    $("#add_article").text("Done!");
                    $("#error-block").hide();
                    $('#title').val("");
                    $('#anons').val("");
                    $('#full_text').val("");
                } else {
                    $("#error-block").show();
                    $("#error-block").text(data);
                }
            }
        });
    });
</script>
</body>
</html>
