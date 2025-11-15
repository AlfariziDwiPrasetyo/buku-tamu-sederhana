<!DOCTYPE html>
<html lang="id" x-data>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100" x-init="
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endif
">

    <div class="max-w-md mx-auto mt-16 p-6 bg-white rounded shadow">
        <h1 class="text-2xl font-bold mb-4 text-center">Form Buku Tamu</h1>

        <form action="{{ route('guest.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="nama" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block font-medium">Instansi</label>
                <input type="text" name="instansi" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium">Keperluan</label>
                <textarea name="keperluan" class="w-full border rounded px-3 py-2" required></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Kirim
            </button>
        </form>
    </div>
</body>
</html>
