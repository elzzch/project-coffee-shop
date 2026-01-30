<div class="form-pemesanan-wrapper">
    <div class="profile">
        <img src="Gallery/profil045.jpeg" class="foto-045">
    </div>

    <form id="form045" class="form-045">
        <h3>Pemesanan</h3>

        <label>Nama:</label><br>
        <input type="text" name="nama045" required><br><br>

        <label>Menu dipesan:</label><br>
        <input type="text" name="menu045" required><br><br>

        <label>No Meja:</label><br>
        <input type="text" name="meja045" required><br><br>

        <label>Jumlah Pesanan:</label><br>
        <input type="number" name="jumlah045" required><br><br>

        <input type="hidden" name="harga045">

        <label>Total Pembayaran:</label><br>
        <input type="number" name="total045" required><br><br>

        <label>Metode Pembayaran:</label><br>
        <select name="metode045" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Cash">Cash</option>
            <option value="QRIS">QRIS</option>
            <option value="M-Banking">M-Banking</option>
        </select><br><br>

        <div id="bankWrapper045" style="display:none">
            <label>Pilih Bank:</label>

            <div class="bank-list">
                <label class="bank-item">
                    <input type="radio" name="bank045" value="BCA">
                    <img src="Gallery/Bank/bca.png" alt="BCA">
                    <span>BCA</span>
                </label>

                <label class="bank-item">
                    <input type="radio" name="bank045" value="BRI">
                    <img src="Gallery/Bank/bri.png" alt="BRI">
                    <span>BRI</span>
                </label>

                <label class="bank-item">
                    <input type="radio" name="bank045" value="BNI">
                    <img src="Gallery/Bank/bni.png" alt="BNI">
                    <span>BNI</span>
                </label>

                <label class="bank-item">
                    <input type="radio" name="bank045" value="Mandiri">
                    <img src="Gallery/Bank/mandiri.png" alt="Mandiri">
                    <span>MANDIRI</span>
                </label>

                <label class="bank-item">
                    <input type="radio" name="bank045" value="Seabank">
                    <img src="Gallery/Bank/seabank.png" alt="Seabank">
                    <span>SEABANK</span>
                </label>

                <label class="bank-item">
                    <input type="radio" name="bank045" value="BSI">
                    <img src="Gallery/Bank/bsi.png" alt="BSI">
                    <span>BSI</span>
                </label>
            </div>
        </div>

        <div id="qris045" class="qris-box">
            <p><b>Scan QRIS untuk Pembayaran</b></p>
            <img src="Gallery/qr.jpg" alt="">
        </div>

        <input type="submit" value="Pesan">
    </form>
</div>

<hr>

<input type="text" id="search045" placeholder="Search..." class="form-control mb-3">

<table class="table table-bordered">
    <thead class="thead045">
        <tr>
            <th>Nama</th>
            <th>Menu</th>
            <th>Meja</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Bank</th>
            <th></th>
        </tr>
    </thead>

    <tbody id="table045"></tbody>

</table>

<div id="output045" class="mt-3"></div>
<button id="hapus045" class="btn btn-danger mt-3">Hapus</button>

<script>
    $(document).on("input", 'input[name="jumlah045"]', function () {

        let jumlah = $(this).val();
        let harga = $('input[name="harga045"]').val();

        if (jumlah > 0) {
            $('input[name="total045"]').val(jumlah * harga);
        }
    });
</script>

<script>
    // SEARCH
    $("#search045").on("keyup", function () {
        let keyword = $(this).val().toLowerCase();

        $("#table045 tr").filter(function () {
            $(this).toggle(
                $(this).text().toLowerCase().indexOf(keyword) > -1
            );
        });
    });
</script>

<script>
    $('select[name="metode045"]').on("change", function () {
        if ($(this).val() === "QRIS") {
            $("#qris045").slideDown();
        } else {
            $("#qris045").slideUp();
        }
    });

    $(document).ready(function () {
        // SUBMIT
        $("#form045").submit(function (e) {
            e.preventDefault();

            let bank = $('input[name="bank045"]:checked').val() || "-";

            let dataForm045 = {
                nama: $('input[name="nama045"]').val(),
                menu: $('input[name="menu045"]').val(),
                meja: $('input[name="meja045"]').val(),
                jumlah: $('input[name="jumlah045"]').val(),
                total: $('input[name="total045"]').val(),
                metode: $('select[name="metode045"]').val(),
                bank: bank
            };

            if (dataForm045.metode === "M-Banking" && bank === "-") {
                $("#output045")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-warning")
                    .html("Silakan pilih bank!");
                return;
            }

            if (
                dataForm045.nama === "" ||
                dataForm045.menu === "" ||
                dataForm045.jumlah <= 0 ||
                dataForm045.total <= 0
            ) {
                $("#output045")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-danger hasil045")
                    .html("Data tidak valid!");
                return;
            }

            $.get("forms/get045.php", dataForm045, function (response) {

                let table = $("table.table").closest("table");

                table.addClass("table-submit045");

                setTimeout(function () {
                    table.removeClass("table-submit045");
                }, 2000);

                $("#table045").append(response);

                let lastRow = $("#table045 tr:last");

                lastRow
                    .addClass("row045")
                    .attr({
                        "data-status": "baru",
                        "data-source": "form045",
                        "data-highlight": "true",
                        "data-waktu": new Date().toLocaleTimeString()
                    });

                lastRow.attr(
                    "title",
                    "Pesanan dikirim pukul " + lastRow.data("waktu")
                );

                lastRow.on("click", function () {
                    Swal.fire({
                        icon: "info",
                        title: "Info Pesanan",
                        text: $(this).attr("title"),
                        confirmButtonColor: "#6f4e37"
                    });
                });

                $("#output045")
                    .empty()
                    .removeClass()
                    .addClass("alert alert-info hasil045")
                    .html("Pesanan diterima");

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pesanan berhasil',
                    confirmButtonColor: '#6f4e37'
                });

                $("#form045")[0].reset();
                $("#qris045").hide();
            });
        });
    });

    //HAPUS
    $("#hapus045").on("click", function () {

        let checked = $(".check045:checked");

        if (checked.length === 0) {
            $("#output045")
                .empty()
                .removeClass()
                .addClass("alert alert-warning hasil045")
                .html("⚠️ Pilih data yang ingin dihapus terlebih dahulu!");
            return;
        }

        checked.each(function () {
            $(this).closest("tr").fadeOut(300, function () {
                $(this).remove();
            });
        });

        $("#output045")
            .empty()
            .removeClass()
            .addClass("alert alert-info")
            .html("🗑️ Data berhasil dihapus");
    });

</script>

<style>
    tr[data-status="baru"] {
        background-color: #e29d5b;
        transition: all 0.4s ease;
    }

    tr[data-highlight="true"] {
        box-shadow: inset 4px 0 0 #6f4e37;
        font-weight: 500;
    }

    tr[data-source="form045"] {
        border-left: 10px solid #6f4e37;
    }

    tr[data-status="baru"] {
        animation: fadeRow045 0.6s ease;
    }

    @keyframes fadeRow045 {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .thead045 {
        background-color: #a56a33;
    }

    .thead045 th {
        color: #4e342e;
        font-weight: 600;
        text-align: center;
        padding: 12px;
        border-bottom: 2px solid #855d42;
    }

    .hasil045 {
        background-color: #fff8e1;
        transition: background-color 0.5s ease;
    }

    .highlight045 {
        animation: muncul045 0.8s ease-in-out;
    }

    .hasil045:hover {
        background-color: #e28c0c;
    }

    @keyframes muncul045 {
        0% {
            opacity: 0;
            transform: translateY(-8px);
            background-color: #d19471;
        }

        100% {
            opacity: 1;
            transform: translateY(0);
            background-color: #3b2716;
        }
    }

    .table-submit045 {
        background-color: #2c1908;
        border-color: #a47148;
        transition: all 0.4s ease;
    }

    .table-submit045 thead {
        background-color: #6f4e37;
    }

    .table-submit045 thead th {
        color: #fbe9e7;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .table-submit045 tbody td {
        background-color: #c78a4c;
        color: #4e342e;
    }

    .row045 {
        cursor: pointer;
    }

    .row045.selected {
        background-color: #ffe0e0;
    }

    .check045:checked {
        accent-color: #6f4e37;
    }

    .check045:checked {
        transform: scale(1.2);
    }

    .check045:checked~td {
        background-color: #f3e5d8;
    }
</style>