<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rasa Loka Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="kelompok8.css">
</head>

<body>

    <header class="headerkelompok8 fixed-top">
        <div class="header-inner">
            <img src="Gallery/Logo.png" class="logo-rasa-loka">
            <h1 class="titlekelompok8">Rasa Loka Coffee</h1>
        </div>
    </header>

    <div class="container-fluid pt-5">
        <div class="row g-0">

            <!-- SIDEBAR -->
            <aside class="col-12 col-md-3 col-lg-2 sidebar">
                <a href="#" class="load-page" data-file="konten/home.php">Home</a>
                <a href="#" class="load-page" data-file="konten/menu.php">Menu</a>
                <a href="#" class="load-page" data-file="konten/gallery.php">Gallery</a>
                <a href="#" class="load-page" data-file="forms/045.php">Pemesanan</a>
                <a href="#" class="load-page" data-file="forms/056.php">Reservasi</a>
                <a href="#" class="load-page" data-file="forms/033.php">Review</a>
                <a href="#" class="load-page" data-file="konten/tentang.php">Tentang Kami</a>
            </aside>

            <!-- CONTENT -->
            <main class="col-12 col-md-9 col-lg-10 main-content">
                <div id="content-area"></div>
            </main>

        </div>
    </div>

    <footer class="footer">
        <p>© 2026 Rasa Loka Coffee | Kelompok 8</p>
    </footer>

    <script>
        $(document).ready(function () {
            $("#content-area")
                .empty()
                .load("konten/home.php");

            $(".load-page").click(function (e) {
                e.preventDefault();

                let file = $(this).data("file");

                $("#content-area")
                    .empty()
                    .load(file, function (response, status, xhr) {
                        if (status === "error") {
                            $("#content-area").html(`
                        <div class="alert alert-danger">
                            <b>Error ${xhr.status}</b><br>
                            File <i>${file}</i> tidak ditemukan
                        </div>
                    `);
                        }
                    });
            });

        });
    </script>

    <script>
        $(document).on("click", ".menu-item", function () {

            let namaMenu = $(this).data("menu");
            let harga = $(this).data("harga");

            $("#content-area").empty().load("forms/045.php", function () {

                // isi otomatis
                $('input[name="menu045"]').val(namaMenu);
                $('input[name="harga045"]').val(harga);
                $('input[name="total045"]').val(harga);

                // scroll ke form
                $("html, body").animate({
                    scrollTop: $("#content-area").offset().top - 80
                }, 600);
            });
        });

        $(document).on("change", 'select[name="metode045"]', function () {

            let metode = $(this).val();

            if (metode === "QRIS") {
                $("#qris045").slideDown();
                $("#bankWrapper045").slideUp();
                $('input[name="bank045"]').prop("checked", false);
            }
            else if (metode === "M-Banking") {
                $("#bankWrapper045").slideDown();
                $("#qris045").slideUp();
            }
            else {
                $("#qris045").slideUp();
                $("#bankWrapper045").slideUp();
                $('input[name="bank045"]').prop("checked", false);
            }
        });

    </script>

</body>

</html>