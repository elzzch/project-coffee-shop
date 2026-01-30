<div class="form-reservasi-wrapper">
    <div class="profile">
        <img src="Gallery/profil056.jpeg" class="foto-056">
    </div>

    <form id="form056" class="form-056">
        <h3>Reservasi</h3>

        <label>Nama Pemesan:</label><br>
        <input type="text" name="nama056" required><br><br>

        <label>Tanggal Reservasi:</label><br>
        <input type="date" name="tanggal056" required><br><br>

        <label>Waktu Reservasi:</label><br>
        <input type="time" name="waktu056" required><br><br>

        <label>Meja Pesanan:</label><br>
        <input type="text" name="mejapesanan056" required><br><br>

        <label>Jumlah Orang:</label><br>
        <input type="number" name="jumlah_orang056" required><br><br>

        <label>Catatan Tambahan:</label><br>
        <textarea name="catatan056" rows="3"></textarea><br><br>

        <input type="submit" value="Reservasi">
    </form>
</div>

<div id="output056" class="mt-3"></div>

<hr>

<input type="text" id="search056" placeholder="Search..." class="form-control mb-3">

<table class="table table-bordered">
    <thead class="thead056">
        <tr>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>No Meja</th>
            <th>Jumlah</th>
            <th>Catatan</th>
            <th></th>
        </tr>
    </thead>

    <tbody id="table056"></tbody>
</table>

<script>
    $("#search056").on("keyup", function () {
        let keyword = $(this).val().toLowerCase();

        $("#table056 tr").filter(function () {
            $(this).toggle(
                $(this).text().toLowerCase().indexOf(keyword) > -1
            );
        });
    });
</script>

<button id="hapus056" class="btn btn-danger mt-3">Hapus</button>

<script>
    // SUBMIT
    $("#form056").submit(function (e) {
        e.preventDefault();

        let dataForm056 = {
            nama: $('input[name="nama056"]').val(),
            tanggal: $('input[name="tanggal056"]').val(),
            waktu: $('input[name="waktu056"]').val(),
            meja: $('input[name="mejapesanan056"]').val(),
            jumlah: $('input[name="jumlah_orang056"]').val(),
            catatan: $('textarea[name="catatan056"]').val()
        };

        if (dataForm056.nama === "" || dataForm056.jumlah === "") {
            $("#output056")
                .empty()
                .removeClass()
                .addClass("alert alert-warning")
                .html("Data tidak boleh kosong!");
            return;
        }

        if (dataForm056.jumlah <= 0) {
            $("#output056")
                .empty()
                .removeClass()
                .addClass("alert alert-danger")
                .html("Jumlah orang tidak valid!");
            return;
        }

        $.post("forms/post056.php", dataForm056, function (response) {

            $("#table056").append(response);

            let table056 = $("#table056").closest("table");

            table056.addClass("table-submit056");

            setTimeout(function () {
                table056.removeClass("table-submit056");
            }, 1500);

            let lastRow = $("#table056 tr:last");

            lastRow
                .addClass("row056 highlight056")
                .attr({
                    "data-status": "baru",
                    "data-source": "form056",
                    "data-highlight": "true",
                    "data-waktu": new Date().toLocaleTimeString()
                });

            lastRow.attr(
                "title",
                "Reservasi dikirim pukul " + lastRow.data("waktu")
            );

            lastRow.on("click", function () {
                Swal.fire({
                    icon: "info",
                    title: "Info Reservasi",
                    text: $(this).attr("title"),
                    confirmButtonColor: "#6f4e37"
                });
            });

            $("#form056")[0].reset();

            $("#output056")
                .empty()
                .removeClass()
                .addClass("alrt alert-info hasil056")
                .html("Reservasi berhasil");

            Swal.fire({
                icon: 'success',
                title: 'Reservasi Berhasil',
                text: 'Data reservasi berhasil disimpan',
                confirmButtonColor: '#6f4e37'
            });
        });
    });

    // HAPUS
    $("#hapus056").on("click", function () {

        let checked = $(".check056:checked");

        if (checked.length === 0) {
            $("#output056")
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

        $("#output056")
            .empty()
            .removeClass()
            .addClass("alert alert-info")
            .html("🗑️ Data berhasil dihapus");
    });

</script>

<style>
    .thead056 {
        background-color: #9b5f27;
    }

    .thead056 th {
        color: #4e342e;
        font-weight: 600;
        text-align: center;
        padding: 12px;
        border-bottom: 2px solid #d7ccc8;
    }

    .hasil056 {
        border-left: 6px solid #8d6e63;
        background-color: #daaa92;
        color: #4e342e;
        font-weight: 500;
        padding: 12px 16px;
        border-radius: 6px;
        animation: fadeIn056 0.4s ease-in-out;
    }

    @keyframes fadeIn056 {
        from {
            opacity: 0;
            transform: scale(0.97);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    tr[data-status="baru"] {
        background-color: #e49c59;
        transition: all 0.4s ease;
    }

    tr[data-highlight="true"] {
        box-shadow: inset 4px 0 0 #c28e6a;
        font-weight: 500;
    }

    tr[data-source="form056"] {
        border-left: 10px solid #bb8c6b;
    }

    tr[data-status="baru"] {
        animation: fadeRow056 0.6s ease;
    }

    .table-submit056 {
        box-shadow: 0 0 0 2px #a17420 inset;
        transition: all 0.4s ease;
        background-color: #2c1908;
        border-color: #a47148;
        transition: all 0.4s ease
    }

    @keyframes fadeRow056 {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .highlight056 {
        animation: muncul056 0.8s ease-in-out;
    }

    @keyframes muncul056 {
        0% {
            opacity: 0;
            transform: translateY(-8px);
            background-color: #9b8c37;
        }

        100% {
            opacity: 1;
            transform: translateY(0);
            background-color: #8f511a;
        }
    }

    .table-submit056 thead {
        background-color: #6f4e37;
    }

    .table-submit056 thead th {
        color: #834841;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .table-submit056 tbody td {
        background-color: #ad8155;
        color: #4e342e;
    }

    .check056:checked {
        accent-color: #4e796b;
        transform: scale(1.15);
    }

    .row056 {
        cursor: pointer;
    }

    .row056.selected {
        background-color: #ffe0e0;
    }

    .check056:checked {
        accent-color: #6f4e37;
    }

    .check056:checked {
        transform: scale(1.2);
    }

    .check056:checked~td {
        background-color: #f3e5d8;
    }
</style>