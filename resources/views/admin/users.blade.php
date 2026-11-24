@extends('admin.template')

@section('title', 'Data Users')
@section('page-heading', 'Data Users')

@section('content')
    <div class="admin-panel">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h2 class="h5 fw-bold mb-0">Daftar Users</h2>
            <button class="btn btn-primary" id="btnAdd">+ Tambah Users</button>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-sm-8 col-md-5 col-lg-4">
                <input type="search" id="searchInput" class="form-control" placeholder="Cari nama, email, role..." aria-label="Cari">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" type="button" id="btnSearch">Cari</button>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary" type="button" id="btnReset">Reset</button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabel_user" class="table table-bordered table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width:60px">No</th>
                        <th style="min-width:170px">Name</th>
                        <th style="min-width:170px">Email</th>
                        <th style="min-width:140px">Phone</th>
                        <th style="min-width:200px">Address</th>
                        <th style="min-width:120px">Role</th>
                        <th style="width:150px">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>

    {{-- Modal Tambah/Edit User --}}
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="userForm" class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Save changes</button>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    <script>
        $(document).ready(function () {
            const authHeaders = {
                'Authorization': 'Bearer ' + API_TOKEN,
                'Accept': 'application/json'
            };

            const userModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('userModal'));

            // Ambil pesan error dari response API (validasi atau pesan umum)
            function getErrorMessage(xhr, fallback) {
                const res = xhr.responseJSON;
                if (res && res.errors) return Object.values(res.errors).flat().join('<br>');
                if (res && res.message) return res.message;
                return fallback;
            }

            const table = $('#tabel_user').DataTable({
                autoWidth: false,
                // l = pilihan jumlah baris, t = tabel, i = info, p = pagination (tanpa kotak search bawaan)
                dom: "<'row mb-3'<'col-sm-6'l>>t<'row mt-3 align-items-center'<'col-sm-5'i><'col-sm-7'p>>",
                order: [[1, 'asc']],
                ajax: {
                    url: '{{ route("list-users") }}',
                    dataSrc: 'data',
                    type: 'GET',
                    headers: authHeaders,
                    error: function () {
                        toastr.error('Terjadi kesalahan saat memuat data.');
                    }
                },
                columns: [
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'name' },
                    { data: 'email' },
                    {
                        data: 'phone',
                        defaultContent: '-',
                        render: function (d) { return d || '-'; }
                    },
                    {
                        data: 'address',
                        defaultContent: '-',
                        render: function (d) { return d || '-'; }
                    },
                    {
                        data: 'role',
                        defaultContent: '-',
                        render: function (d) { return d || '-'; }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-nowrap',
                        render: function (data, type, row) {
                            return `
                                <button class="btn btn-sm btn-outline-primary btn-edit" data-id="${row.id}">Edit</button>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${row.id}">Delete</button>
                            `;
                        }
                    }
                ]
            });

            // Tombol Tambah
            $('#btnAdd').on('click', function () {
                $('#userForm')[0].reset();
                $('#id').val('');
                $('#userModalLabel').text('Tambah User');
                userModal.show();
            });

            // Tombol Edit
            $('#tabel_user').on('click', '.btn-edit', function () {
                const row = table.row($(this).closest('tr')).data();

                $('#userForm')[0].reset();
                $('#id').val(row.id);
                $('#name').val(row.name);
                $('#email').val(row.email);
                $('#phone').val(row.phone);
                $('#address').val(row.address);
                $('#role').val(row.role);
                $('#userModalLabel').text('Edit User');
                userModal.show();
            });

            // Tombol Delete
            $('#tabel_user').on('click', '.btn-delete', function () {
                const id = $(this).data('id');
                if (!confirm('Yakin ingin menghapus user ini?')) return;

                $.ajax({
                    url: `/api/users/${id}`,
                    method: 'DELETE',
                    headers: authHeaders,
                    success: function (response) {
                        table.ajax.reload(null, false);
                        toastr.success((response && response.message) || 'User berhasil dihapus.');
                    },
                    error: function (xhr) {
                        toastr.error(getErrorMessage(xhr, 'Gagal menghapus user.'));
                    }
                });
            });

            // Simpan (tambah / edit)
            $('#userForm').on('submit', function (e) {
                e.preventDefault();

                const id = $('#id').val();
                const url = id ? `/api/users/${id}` : '/api/users';
                const method = id ? 'PUT' : 'POST';
                const $btn = $('#btnSave').prop('disabled', true);

                $.ajax({
                    url: url,
                    method: method,
                    data: $(this).serialize(),
                    headers: authHeaders,
                    success: function (response) {
                        userModal.hide();
                        table.ajax.reload(null, false);
                        toastr.success((response && response.message) || 'Data berhasil disimpan.');
                    },
                    error: function (xhr) {
                        toastr.error(getErrorMessage(xhr, 'Terjadi kesalahan saat menyimpan data.'));
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });

            // Cari saat mengetik
            $('#searchInput').on('keyup', function () {
                table.search(this.value).draw();
            });

            // Tombol Cari
            $('#btnSearch').on('click', function () {
                table.search($('#searchInput').val()).draw();
            });

            // Tombol Reset
            $('#btnReset').on('click', function () {
                $('#searchInput').val('');
                table.search('').draw();
            });
        });
    </script>
@endpush