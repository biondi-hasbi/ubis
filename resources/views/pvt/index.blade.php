<!DOCTYPE html>
<html>
<head>
    <title>Data Pembayaran PVT</title>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 20px;
        }

        /* === NEW: Action bar + Home button === */
        .action-bar {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            margin-bottom: 10px;
            position: sticky;
            top: 0;
            background: #f4f6f9;
            z-index: 3;
            padding-bottom: 6px;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            background: #22a06b;
            color: #fff;
            text-decoration: none;
            padding: .45rem .8rem;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(34,160,107,.25);
            font-weight: 700;
            letter-spacing: .2px;
        }
        .btn-home:hover { background:#157a52; }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 13px;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background-color: #007BFF;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #eef5ff; }

        tfoot input {
            width: 100%;
            padding: 4px;
            box-sizing: border-box;
        }

        /* Highlight warna merah untuk kurang bayar > 0 */
        .highlight-kurang-bayar {
            color: #b30000;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- NEW: Tombol Home -->
    <div class="action-bar">
        <a class="btn-home" href="{{ route('input_transaksi.step1') }}">
            🏠 Home
        </a>
    </div>

    <h2>Data Pembayaran PVT</h2>

    <table id="datatable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>sertifikat_penerima</th>
                <th>pemegang_hak_pvt</th>
                <th>jenis_tanaman</th>
                <th>nama_varietas</th>
                <th>tanggal_pengesahan</th>
                <th>status</th>
                <th>total_tahun_dibayar</th>
                <th>total_seharusnya_bayar</th>
                <th>kurang_bayar</th>
                @for ($i = 1; $i <= 31; $i++)
                    <th>{{ $i }}</th>
                @endfor
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>sertifikat_penerima</th>
                <th>pemegang_hak_pvt</th>
                <th>jenis_tanaman</th>
                <th>nama_varietas</th>
                <th>tanggal_pengesahan</th>
                <th>status</th>
                <th>total_tahun_dibayar</th>
                <th>total_seharusnya_bayar</th>
                <th>kurang_bayar</th>
                @for ($i = 1; $i <= 31; $i++)
                    <th>{{ $i }}</th>
                @endfor
            </tr>
        </tfoot>
        <tbody>
            @foreach ($data as $row)
                <tr>
                    <td>{{ $row->sertifikat_penerima }}</td>
                    <td>{{ $row->pemegang_hak_pvt }}</td>
                    <td>{{ $row->jenis_tanaman }}</td>
                    <td>{{ $row->nama_varietas }}</td>
                    <td>{{ $row->tanggal_pengesahan }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->total_tahun_dibayar }}</td>
                    <td>{{ $row->total_seharusnya_bayar }}</td>
                    <td class="{{ $row->kurang_bayar > 0 ? 'highlight-kurang-bayar' : '' }}">
                        {{ $row->kurang_bayar }}
                    </td>
                    @for ($i = 1; $i <= 31; $i++)
                        <td>{{ $row->{$i} ?? '' }}</td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- jQuery + DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#datatable').DataTable({
                scrollX: true,
                initComplete: function () {
                    this.api().columns().every(function () {
                        var column = this;
                        var input = $('<input type="text" placeholder="Cari..." />')
                            .appendTo($(column.footer()).empty())
                            .on('keyup change clear', function () {
                                if (column.search() !== this.value) {
                                    column.search(this.value).draw();
                                }
                            });
                    });
                }
            });
        });
    </script>
</body>
</html>
