<div class="form-review-wrapper">
    <div class="profile">
        <img src="Gallery/profil033.jpg" class="foto-033">
    </div>

    <form id="form033" class="form-033">
        <h3>Review</h3>

        <label>Nama:</label><br>
        <input type="text" name="nama033" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email033" required><br><br>

        <label>Menu yang Dipesan:</label><br>
        <input type="text" name="menu033" required><br><br>
        <select name="rating033" required>
            <option value="">-- Pilih --</option>
            <option value="1">1 ⭐</option>
            <option value="2">2 ⭐⭐</option>
            <option value="3">3 ⭐⭐⭐</option>
            <option value="4">4 ⭐⭐⭐⭐</option>
            <option value="5">5 ⭐⭐⭐⭐⭐</option>
        </select>

        <label>Komentar:</label><br>
        <textarea name="komentar033" rows="3" required></textarea><br><br>

        <input type="submit" value="Kirim">
    </form>
</div>

<div id="output033" class="mt-3"></div>

<hr>

<input type="text" id="search033" class="form-control mb-3" placeholder="Search...">

<table class="table table-bordered">
    <thead class="thead033">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Menu</th>
            <th>Rating</th>
            <th>Komentar</th>
            <th></th>
        </tr>
    </thead>

    <tbody id="table033"></tbody>

</table>

<button id="hapus033" class="btn btn-danger mt-3">Hapus</button>

<script>
    $(document).ready(function () {

        // SEARCH
        $("#search033").on("keyup", function () {
            let keyword = $(this).val().toLowerCase();

            $("#table033 tr").filter(function () {
                $(this).toggle(
                    $(this).text().toLowerCase().indexOf(keyword) > -1
                );
            });
        });

        // SUBMIT
        $("#form033").submit(function (e) {
            e.preventDefault();

            let dataForm033 = {
                nama: $('input[name="nama033"]').val(),
                email: $('input[name="email033"]').val(),
                menu: $('input[name="menu033"]').val(),
                rating: $('select[name="rating033"]').val(),
                komentar: $('textarea[name="komentar033"]').val()
            };

            if (
                dataForm033.nama === "" ||
                dataForm033.email === "" ||
                dataForm033.menu === "" ||
                dataForm033.komentar === ""
            ) {
                $("#output033")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-warning")
                    .html("Semua data wajib diisi!");
                return;
            }

            if (dataForm033.rating < 1 || dataForm033.rating > 5) {
                $("#output033")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-danger")
                    .html("Rating harus antara 1 sampai 5!");
                return;
            }

            $.get("forms/get033.php", dataForm033, function (response) {

                $("#table033").append(response);

                let table033 = $("#table033").closest("table");

                table033.addClass("table-submit033");

                setTimeout(() => {
                    table033.removeClass("table-submit033");
                }, 1500);

                let lastRow = $("#table033 tr:last");

                lastRow
                    .addClass("row033 highlight033")
                    .attr({
                        "data-status": "baru",
                        "data-source": "form033",
                        "data-highlight": "true",
                        "data-waktu": new Date().toLocaleTimeString()
                    });

                lastRow.attr(
                    "title",
                    "Review dikirim pukul " + lastRow.data("waktu")
                );

                lastRow.on("click", function () {
                    Swal.fire({
                        icon: "info",
                        title: "Info Ulasan",
                        text: $(this).attr("title"),
                        confirmButtonColor: "#6f4e37"
                    });
                });

                $("#form033")[0].reset();

                $("#output033")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-info hasil033")
                    .html("Terimakasih sudah mereview");

                Swal.fire({
                    icon: 'success',
                    title: 'Terima Kasih!',
                    text: 'Review Anda berhasil dikirim',
                    confirmButtonColor: '#6f4e37'
                });
            });
        });

        //HAPUS
        $("#hapus033").on("click", function () {

            let checked = $(".check033:checked");

            if (checked.length === 0) {
                $("#output033")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-warning")
                    .html("⚠️ Pilih data yang ingin dihapus terlebih dahulu!");
                return;
            }

            checked.each(function () {
                $(this).closest("tr").fadeOut(300, function () {
                    $(this).remove();
                });
            });

            $("#output033")
                .empty()
                .removeClass()
                .addClass("alert alert-info hasil033")
                .html("🗑️ Data berhasil dihapus");
        });
    });

</script>

<style>
    .thead033 {
        background-color: #9b5f27;
    }

    .thead033 th {
        color: #4e342e;
        font-weight: 600;
        text-align: center;
        padding: 12px;
        border-bottom: 2px solid #d7ccc8;
    }

    .hasil033 {
        border-left: 6px solid #a1887f;
        background-color: #fefcfb;
        color: #5d4037;
        font-weight: 500;
        padding: 12px 16px;
        border-radius: 6px;
        animation: fadeIn033 0.4s ease-in-out;
    }

    @keyframes fadeIn033 {
        from {
            opacity: 0;
            transform: translateX(-8px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    tr[data-status="baru"] {
        background-color: #e6b89c;
        transition: all 0.4s ease;
        animation: rowMasuk033 0.6s ease;
    }

    tr[data-highlight="true"] {
        box-shadow: inset 4px 0 0 #8d6e63;
    }

    tr[data-source="form033"] {
        border-left: 8px solid #a1887f;
    }

    @keyframes rowMasuk033 {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .highlight033 {
        animation: muncul033 0.8s ease-in-out;
    }

    @keyframes muncul033 {
        0% {
            opacity: 0;
            transform: translateY(-8px);
            background-color: #cabb64;
        }

        100% {
            opacity: 1;
            transform: translateY(0);
            background-color: #975820;
        }
    }

    .table-submit033 {
        box-shadow: 0 0 0 2px #8d6e63 inset;
        transition: all 0.4s ease;
    }

    .table-submit033 thead {
        background-color: #6f4e37;
    }

    .table-submit033 thead th {
        color: #f5f5f5;
        font-weight: 600;
    }

    .table-submit033 tbody td {
        background-color: #f1dccb;
        color: #4e342e;
    }

    .row033 {
        cursor: pointer;
    }

    .row033.selected {
        background-color: #ffe0e0;
    }

    .check033:checked {
        accent-color: #6f4e37;
    }

    .check033:checked {
        transform: scale(1.2);
    }

    .check033:checked~td {
        background-color: #f3e5d8;
    }
</style>