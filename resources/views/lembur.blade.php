<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembur</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: width 0.3s ease;
        }

        .nav-link:hover:after {
            width: 100%;
        }

        .nav-link.active {
            color: #3b82f6;
        }

        .nav-link.active:after {
            width: 100%;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900">Toko Sahroni</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="nav-link text-gray-600 hover:text-blue-600 font-medium">Home</a>
                    <a href="gaji" class="nav-link text-gray-600 hover:text-blue-600 font-medium">Gaji</a>
                    <a href="lembur" class="nav-link active text-gray-600 hover:text-blue-600 font-medium">Lembur</a>
                    <a href="pegawai" class="nav-link  font-medium">Pegawai</a>
                    <a href="golongan" class="nav-link text-gray-600 hover:text-blue-600 font-medium">Golongan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="pt-24 pb-8 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-center items-center mb-8">
                <h1 class="flex items-center text-5xl font-extrabold text-gray-900">
                    <svg class="w-12 h-12 text-blue-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                    Lembur
                    <span
                        class="bg-gradient-to-r from-orange-100 to-yellow-200 text-orange-700 text-2xl font-semibold px-3 py-1 rounded-xl ml-4">
                        PRO
                    </span>
                </h1>
            </div>
            <p class="text-center text-xl text-gray-600 max-w-2xl mx-auto">
                Comprehensive employee directory with profiles, positions, and contact information
            </p>
        </div>
    </div>
    <div class="px-4 mb-8">
        <div class="max-w-7xl mx-auto">
            <button
                class="btn btn-primary px-6 py-3 rounded-xl text-white font-semibold flex items-center space-x-2 hover:shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span><a href="/lembur/tambah">Tambah lembur Baru</a></span>
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="max-w-screen-xl mx-auto mt-6 px-4 mb-10">
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">ID</th>
                        <th scope="col" class="px-6 py-3">ID Pegawai</th>
                        <th scope="col" class="px-6 py-3">Bulan Lembur</th>
                        <th scope="col" class="px-6 py-3">Jumlah Lembur</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lembur as $l)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $l->lembur_id }}</td>
                            <td class="px-6 py-4">{{ $l->pegawa_id }}</td>
                            <td class="px-6 py-4">{{ $l->Bulan_lembur }}</td>
                            <td class="px-6 py-4">{{ $l->jumlah_lembur }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="/lembur/edit/{{ $l->lembur_id }}"
                                    class="text-blue-600 hover:underline">Edit</a> |
                                <form action="{{ route('lembur.hapus', $l->lembur_id) }}" method="POST"
                                    class="delete-form inline">
                                    @csrf
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold">Toko Sahroni</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed">
                        Modern employee management system for efficient workforce operations.
                    </p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
                    <ul class="space-y-4">
                        <li><a href="gaji" class="text-gray-400 hover:text-white transition-colors">Salary
                                Management</a></li>
                        <li><a href="lembur" class="text-gray-400 hover:text-white transition-colors">Overtime
                                Tracking</a></li>
                        <li><a href="pegawai" class="text-gray-400 hover:text-white transition-colors">Employee
                                Directory</a></li>
                        <li><a href="golongan" class="text-gray-400 hover:text-white transition-colors">Job
                                Classifications</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Support</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Help Center</a>
                        </li>
                        <li><a href="#"
                                class="text-gray-400 hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contact Us</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">System
                                Status</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Contact Info</h4>
                    <div class="space-y-4 text-gray-400">
                        <div>Email: info@tokosahroni.com</div>
                        <div>Phone: +62 123 456 7890</div>
                        <div>Address: Jakarta, Indonesia</div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Toko Sahroni. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('.delete-form');

            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault(); // tahan submit dulu

                    Swal.fire({
                        title: 'Yakin mau hapus?',
                        text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // baru submit kalo user konfirmasi
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
